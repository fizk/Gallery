# output "loadbalancer_ip" {
#   value = digitalocean_loadbalancer.loadbalancer.ip
#   description = "The IP address of the loadbalancer which is the entry-point to the system from external resources"
# }

# output "fqdn" {
#   value = digitalocean_record.a_record.fqdn
#   description = <<EOF
#     Fully qualified domain name of the system.
#     This is the domain of the system, not the 'URL' since it does not contain the protocol (http/https)
#     EOF
# }


# // - - - - - - - - 

# output "api_ip4" {
#   value = digitalocean_droplet.machine.ipv4_address
# }
# output "api_id" {
#   value = digitalocean_droplet.machine.id
# }

# output "jwt_secret_key" {
#   value = random_bytes.jwt_secret_key
# }

# output "oauth_client_id" {
#   value = random_id.oauth_client_id
# }

# output "database_host" {
#   value = data.digitalocean_database_cluster.database_resource.host
# }
# output "database_port" {
#   value = data.digitalocean_database_cluster.database_resource.port
# }
# output "database_name" {
#   value = digitalocean_database_db.database_database.name
# }
# output "database_user" {
#   value = digitalocean_database_user.database_user.name
# }
# output "database_password" {
#   value = digitalocean_database_user.database_user.password
# }

# output "search_ip4" {
#   value = data.digitalocean_droplet.search.ipv4_address
# }

# output "bucket_domain_name" {
#   value = digitalocean_spaces_bucket.static_assets.bucket_domain_name
# }
