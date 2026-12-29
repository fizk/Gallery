
# - - - [ ENVIRONMENT ] - - - - - - - - 

variable "env" {
  type = string
  default = "dev"
  description = <<EOF
    The environment that th system will run in. This will be used to prefix the names of resources/services
    as well as being passed to services as a variable
    EOF
}

# - - - [ ACCESS ] - - - - - - - - - - -

variable "access_token" {
    type = string
    description = "The API Access Key to DigitalOcean, usualy starts with `dop_`"
}

variable "spaces_access_id"  {
    type = string
    description = "The Access ID for the bucker that holds the State"
} 

variable "spaces_secret_key" {
  type = string
  description = "The Secret Key for the bucker that holds the State"
}

variable "ssh_keys" {
  type = list(string)
  description = <<EOF
    Fingerprints of SSHs keys that are registered with DO. This is so that developers can SSH into the Droplet.
    An SSH public-key needs to be registered in Digitalocean Web Console. The Console will then provide a
    fingerprint string that is assign to this value (in an array/list). Anyone that has the private-key can then
    SSH into the Droplet that is running the Docker Containers.
    EOF
  default = [ 
    "25:08:24:05:ac:45:17:ef:7c:81:38:41:c9:29:83:5f",
    "6d:12:8b:3d:24:9a:9f:b4:68:bd:c1:43:79:be:05:eb" # <-- Droplet access key
   ]
}

# - - - [ DOMAIN / URL ] - - - - - - - - 

variable "root_domain" {
  type        = string
  default = "einarvalur.co"
  description = <<EOF
    The root domain which the system should run under.
    If the system runs on a sub-domain, provide the top-level domain here and add the sub-domain in `a_record_domain`.
    For example: If the system runs on example.com -- Give this variable the value 'example.com' and the `a_record_domain` should be '@'
    If the system does run under system.example.com -- Give this variable the value 'example.com' and the `a_record_domain` should be 'system'.
    EOF
}

variable "a_record_domain" {
  type        = string
  # default     = "@"
  default     = "kob"
  description = <<EOF
    The name of the DNS record. If the system runs on a sub-domain, provide the sub-domain here.
    If sysem should run on a root domain, this should be '@'
    See description for `root_domain` for more context.
    EOF
}

# - - - [ REGION / IMAGE STATS ] - - - - 

variable "region" {
  type = string
  default = "fra1"
  description = "The region that various services should be deployed to."
}

variable "image" {
  type = string
  default = "ubuntu-24-04-x64"
  description = "The operating system of the Droplet that runs all the Docker Containers."
}

variable "size" {
  type = string
  default = "s-1vcpu-1gb"
  description = "The size of the Droplet that runs all the Docker Containers."
}
