#! /bin/bash

# # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # #
#
#   This script is run on the host machine (Digitalocean Droplet).
#   It will stop and remove running containers and images, pull down the latest/newest
#   and start a new one with required environment variables.
#
#   This script is expecting the following environment variables:
#   
#   $ENV                                    This is usually 'dev', 'staging', 'prod'.
#   $CONTAINER_REGISTRY_ACCESS_TOKEN        Access token to container registry
#   $CONTAINER_REGISTRY_USERNAME            User name to container registry
#   
#   $IMAGE_REGISTRY                         The location of the container registry. Something like: `registry.digitalocean.com/kob-registry`
#   $IMAGE_NAME                             The name of the Docker image. Somethig like: `kob-app`.
#   $TAG                                    The Docker container tag. Something like `<github-sha1>` or `latest`
#   
#   $DATABASE_HOST                          Database host URL. (kob-postgres-cluster-do-user-1913450-0.k.db.ondigitalocean.com)
#   $DATABASE_PORT                          Database port (25060)
#   $DATABASE_NAME                          Database name (kob-db-database-<$ENV>)
#   $DATABASE_USER                          Database user name (kob-db-user-<$ENV>)
#   $DATABASE_PASSWORD                      Database password
#   
#   $BUCKET_KEY
#   $BUCKET_SECRET
#   $BUCKET_ENDPOINT
#   $BUCKET_REGION
#   $BUCKET_NAME
#
# # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # #

#
# Stop and remove containers/images if they exist
#
api_container_count=$(docker ps -a | grep $IMAGE_NAME -c)
if [ $api_container_count -ne 0 ]; then
    docker stop $IMAGE_NAME
    docker rm $IMAGE_NAME
    docker rmi $IMAGE_REGISTRY/$IMAGE_NAME:$TAG
fi

#
# Log into Container registry
#
echo $CONTAINER_REGISTRY_ACCESS_TOKEN | docker login -u $CONTAINER_REGISTRY_USERNAME --password-stdin registry.digitalocean.com

#
# Pull latest Docker image
#
docker pull $IMAGE_REGISTRY/$IMAGE_NAME:$TAG

#
# Start container in detached mode
#
docker run  -d \
    --name $IMAGE_NAME \
    -e SYSTEM_NAME=$ENV \
    -e DATABASE_USER=$DATABASE_USER \
    -e DATABASE_PASSWORD=$DATABASE_PASSWORD \
    -e DATABASE_HOST=$DATABASE_HOST \
    -e DATABASE_PORT=$DATABASE_PORT \
    -e DATABASE_NAME=$DATABASE_NAME \
    -e BUCKET_KEY=$BUCKET_KEY \
    -e BUCKET_SECRET=$BUCKET_SECRET \
    -e BUCKET_ENDPOINT=$BUCKET_ENDPOINT \
    -e BUCKET_REGION=$BUCKET_REGION \
    -e BUCKET_NAME=$BUCKET_NAME \
    -p 8080:80 \
    --restart=always \
    $IMAGE_REGISTRY/$IMAGE_NAME:$TAG

