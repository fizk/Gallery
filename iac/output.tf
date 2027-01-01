
output "env" {
  value = var.env
}

# - - - [ HOST / URL ] - - - - - - - - - - - 

output "fqdn" {
  value = digitalocean_record.a_record.fqdn
  description = <<EOF
    Fully qualified domain name of the system.
    This is the domain of the system, not the 'URL' since it does not contain the protocol (http/https)
    EOF
}

# - - - [ LOADBALANCER ] - - - - - - - - - - 

output "loadbalancer_ip" {
  value = digitalocean_loadbalancer.loadbalancer.ip
  description = "The IP address of the loadbalancer which is the entry-point to the system from external resources"
}

# - - - [ DROPLET ] - - - - - - - - - - - - -

output "api_ip4" {
  value = digitalocean_droplet.machine.ipv4_address
  description = "The IPv4 address"
}
output "api_ip4_private" {
  value = digitalocean_droplet.machine.ipv4_address_private
  description = "The private networking IPv4 address"
}
output "api_id" {
  value = digitalocean_droplet.machine.id
  description = "The ID of the Droplet"
}

# - - - [ DATABASE ] - - - - - - - - - - - - - 

output "database_host" {
    value = digitalocean_database_cluster.postgres.host
    description = "Database cluster's hostname"
}
output "database_port" {
    value = digitalocean_database_cluster.postgres.port
    description = "Network port that the database cluster is listening on"
}
output "database_cluster" {
    value = digitalocean_database_cluster.postgres.name
    description = "The name of the database cluster"
}
output "database_name" {
    value = digitalocean_database_db.kob_db_database.name
    description = "The name for the database."
}
output "database_user" {
    value = digitalocean_database_user.kob_db_user.name
    description = "he name for the database user"
}
output "database_password" {
    value = digitalocean_database_user.kob_db_user.password
    description = "Password for the database user"
    sensitive = true
}

# - - - [ BUCKET ] - - - - - - - - - - - - - - - 

output "bucket_endpoint" {
  value = digitalocean_spaces_bucket.static_assets.endpoint
  description = "The FQDN of the bucket without the bucket name (e.g. nyc3.digitaloceanspaces.com)"
}
output "bucket_name" {
  value = digitalocean_spaces_bucket.static_assets.name
  description = "The name of the bucket"
}
output "bucket_domain_name" {
  value = digitalocean_spaces_bucket.static_assets.bucket_domain_name
  description = "The FQDN of the bucket (e.g. bucket-name.nyc3.digitaloceanspaces.com)"
}
output "bucket_domain_urn" {
  value = digitalocean_spaces_bucket.static_assets.urn
  description = "The uniform resource name for the bucket"
}
output "bucket_region" {
  value = digitalocean_spaces_bucket.static_assets.region
  description = "The name of the region"
}