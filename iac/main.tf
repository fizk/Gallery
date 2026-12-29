
# /**
#  * This is DNS and Domain management.
#  * The root domain or the Name Servers are managed by DigitalOcean. That resource
#  * is fetched. Then an A record is created. The A record can be either a sub-domain
#  * or a '@' record, meaning that the system is running on a top-level domain and not
#  * a sub-domain.
#  * Lets Encrypt certificate is created and assigned to the DNS A record
#  */
data "digitalocean_domain" "domain" {
  name = var.root_domain
}

locals {
  cert_domain = "%{if var.a_record_domain == "@"}${var.root_domain}%{else}${var.a_record_domain}.${var.root_domain}%{endif}"
}

resource "digitalocean_record" "a_record" {
  domain = data.digitalocean_domain.domain.id
  type   = "A"
  name   = var.a_record_domain
  value  = digitalocean_loadbalancer.loadbalancer.ip
  # ttl    = 43200
  ttl = 1800
}

resource "digitalocean_certificate" "domain_cert" {
  name    = "dolli-${var.env}-cert"
  type    = "lets_encrypt"
  domains = [local.cert_domain]
}

/**
 * The Loadbalacer sits infront of the whole infrastructure and is the
 * only HTTP entry point into the system. It points to the Web Droplet.
 * Attached is a Lets Encrypt certificate.
 */
resource "digitalocean_loadbalancer" "loadbalancer" {
  name   = "kob-loadbalancer-${var.env}"
  region = var.region

  droplet_ids = [digitalocean_droplet.machine.id]

  redirect_http_to_https = true

  forwarding_rule {
    entry_port     = 443
    entry_protocol = "https"

    target_port     = 8080
    target_protocol = "http"

    certificate_name = digitalocean_certificate.domain_cert.name
  }

  forwarding_rule {
    entry_port     = 80
    entry_protocol = "http"

    target_port     = 8080
    target_protocol = "http"
  }

  healthcheck {
    port     = 8080
    protocol = "http"
    path     = "/"
  }
}

/**
 * These are Firewall rules which are attached to the Loadbalacer
 * It Allows for SSH traffic (on port 22), ICMP traffic
 *
 */
resource "digitalocean_firewall" "firewall" {
  name        = "kob-firewall-${var.env}"

  droplet_ids = [digitalocean_droplet.machine.id]

  inbound_rule {
    protocol         = "tcp"
    port_range       = "22"
    source_addresses = ["0.0.0.0/0", "::/0"]
  }
  inbound_rule {
    protocol         = "icmp"
    source_addresses = ["0.0.0.0/0", "::/0"]
  }
  inbound_rule {
    protocol   = "tcp"
    port_range = "8080"
    source_load_balancer_uids = [
      digitalocean_loadbalancer.loadbalancer.id
    ]
  }
  inbound_rule {
    protocol   = "tcp"
    port_range = "15672"
    source_addresses = ["0.0.0.0/0", "::/0"]
  }
  inbound_rule {
    protocol   = "tcp"
    port_range = "5672"
    source_addresses = ["0.0.0.0/0", "::/0"]
  }
  outbound_rule {
    protocol              = "tcp"
    port_range            = "1-65535"
    destination_addresses = ["0.0.0.0/0", "::/0"]
  }
  outbound_rule {
    protocol              = "udp"
    port_range            = "1-65535"
    destination_addresses = ["0.0.0.0/0", "::/0"]
  }
  outbound_rule {
    protocol              = "icmp"
    destination_addresses = ["0.0.0.0/0", "::/0"]
  }
}


/**
 * This is the actual Droplet that will contain all of the running
 * Docker Containers.
 * It's created in the given region and the given size. It will also
 * include SSH keys provided in the Digitalocean Console and reference
 * in the variable file that is used when creating this resource.
 *  Once this resource has been created, Docker will be installed
 * so it is ready to accept Docker commands.
 *
 */
resource "digitalocean_droplet" "machine" {
  name   = "kob-droplet-${var.env}"
  image  = var.image
  size   = var.size
  region = var.region

  tags = [var.env, "app"]

  ssh_keys = var.ssh_keys

  user_data = <<-EOF
    #!/bin/bash
    apt-get update
    apt-get install -y docker.io
    systemctl start docker
    systemctl enable docker
  EOF
}

# 1. Create the Managed PostgreSQL Cluster
resource "digitalocean_database_cluster" "postgres" {
  name       = "kob-postgres-cluster"
  engine     = "pg"
  version    = "18"                # Supported versions include 15, 16, 17, 18
  size       = "db-s-1vcpu-1gb"    # Slug for the hardware tier
  region     = "fra1"              # Datacenter region (e.g., nyc1, fra1, lon1)
  node_count = 1                   # 1 primary node (add more for standby nodes)
}

# 2. Create an Additional Database (Optional: 'defaultdb' is created automatically)
resource "digitalocean_database_db" "kob_db_database" {
  cluster_id = digitalocean_database_cluster.postgres.id
  name       = "kob-db-database-${var.env}"
}

# 3. Create a Dedicated Database User (Optional: 'doadmin' is created automatically)
resource "digitalocean_database_user" "kob_db_user" {
  cluster_id = digitalocean_database_cluster.postgres.id
  name       = "kob-db-user-${var.env}"

  settings {}
}

# Grant USAGE and CREATE on the public schema so the user can create tables
resource "postgresql_grant" "app_user_schema_create" {
  database    = digitalocean_database_db.kob_db_database.name
  role        = digitalocean_database_user.kob_db_user.name
  schema      = "public"
  object_type = "schema"
  privileges  = ["USAGE", "CREATE"]
}

/**
 * Create a Spaces Bucket.
 *  This is mostly for static assets, like images.
 */
resource "digitalocean_spaces_bucket" "static_assets" {
  name   = "kob-bucket-${var.env}"
  region = var.region
  acl = "public-read"
}

/**
 * Adds an `index.html` file into the root of the bucket.
 */
resource "digitalocean_spaces_bucket_object" "index" {
  region       = digitalocean_spaces_bucket.static_assets.region
  bucket       = digitalocean_spaces_bucket.static_assets.name
  key          = "index.html"
  content      = "<html><body><h1>${var.env}</h1><p>This page is empty.</p></body></html>"
  content_type = "text/html"
  acl = "public-read"
}