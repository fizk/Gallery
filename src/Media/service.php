<?php

namespace App\Media;

use App\Media\{
    Controller\ImageController,
    Controller\ImagesController,
    Service\LocalMediaService,
    Service\MediaServiceInterface
};
use App\Media\Service\SpacesMediaService;
use Aws\S3\S3Client;
use Psr\Container\ContainerInterface;

return [
    __NAMESPACE__ => [
        ImageController::class => function (ContainerInterface $container) {
            return new ImageController()
                ->setMediaService($container->get(MediaServiceInterface::class));
        },
        ImagesController::class => function (ContainerInterface $container) {
            return new ImagesController()
                ->setMediaService($container->get(MediaServiceInterface::class));
        },
        MediaServiceInterface::class => function (ContainerInterface $container) {
      
            $BUCKET_REGION = getenv('BUCKET_REGION'); #'us-east-1'
            $BUCKET_NAME = getenv('BUCKET_NAME'); #'my-local-bucket'
            $BUCKET_KEY = getenv('BUCKET_KEY'); #'dummy-key'
            $BUCKET_SECRET = getenv('BUCKET_SECRET'); #'dummy-secret'
            $BUCKET_ENDPOINT = getenv('BUCKET_ENDPOINT'); #'http://s3mock:9090'

            return new SpacesMediaService(new S3Client([
                'version'                 => 'latest',
                'region'                  => $BUCKET_REGION,
                'endpoint'                => 'https://' . $BUCKET_ENDPOINT , // Use 'http://s3mock:9090' inside Docker network
                'use_path_style_endpoint' => true, // Required so the SDK doesn't prepend the bucket to the hostname
                'credentials'             => [
                    'key'    => $BUCKET_KEY,
                    'secret' => $BUCKET_SECRET,
                ],
            ]), $BUCKET_NAME);
            // return new LocalMediaService();
        }
    ],
];
