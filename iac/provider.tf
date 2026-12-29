
terraform {
  backend "s3" {
    endpoints = {
      s3 = "https://fra1.digitaloceanspaces.com/"
    }

    bucket = "fizk-general-purpose-bucket"
    key    = "kob"

    # Deactivate a few AWS-specific checks
    skip_credentials_validation = true
    skip_requesting_account_id  = true
    skip_metadata_api_check     = true
    skip_region_validation      = true
    skip_s3_checksum            = true
    region                      = "fra1"
  }

  required_providers {
    digitalocean = {
      source  = "digitalocean/digitalocean"
      version = "~> 2.40"
    }
    random = {
      source  = "hashicorp/random"
      version = "3.7.2"
    }
    postgresql = {
      source  = "cyrilgdn/postgresql"
      version = "~> 1.22"
    }
  }
}

provider "digitalocean" {
  token = var.access_token

  spaces_access_id  = var.spaces_access_id
  spaces_secret_key = var.spaces_secret_key
}

provider "postgresql" {
  host            = digitalocean_database_cluster.postgres.host
  port            = digitalocean_database_cluster.postgres.port
  database        = digitalocean_database_db.kob_db_database.name
  username        = digitalocean_database_cluster.postgres.user
  password        = digitalocean_database_cluster.postgres.password
  sslmode         = "require" # Change from "require" to "disable"
  connect_timeout = 15
  superuser       = false
}
