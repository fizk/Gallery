#!/usr/local/bin/php

<?php

chdir(dirname(__DIR__));
include __DIR__ . '/../vendor/autoload.php';
set_error_handler(function ($severity, $message, $file, $line)
{
    if (!(error_reporting() & $severity)) {
        return;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

use Library\Container\Container;

$retry = 3;
$waitInSeconds = 5;
$isMetaTable = false;

$scriptDirectory = $argv[1] ?? './schema';

$serviceManager = new Container(require './config/service.php');

/** @var PDO | null */
$pdo = null;

while($retry > 0) {
    try {
        
        $pdo = $serviceManager->get(PDO::class);
        $validateSchemaStatement = $pdo->prepare("SELECT EXISTS (
            SELECT FROM pg_tables 
            WHERE schemaname = 'public' 
            AND tablename = '__history'
        );");
        $validateSchemaStatement->execute();
        $validateSchemaResult = $validateSchemaStatement->fetchAll();

        $validateSchemaStatement->closeCursor();
        if ($validateSchemaResult[0]['exists'] !== true) {
            // throw new Exception();

            $createSchemaStatement = $pdo->prepare("CREATE TABLE __history (
                id TEXT PRIMARY KEY
            );");
            $createSchemaStatement->execute();

        }
        $isMetaTable = true;
        break;
    } catch (Exception $exception) {
        $retry--;
        echo "Database not ready ($retry tries left)" . PHP_EOL;
        echo $exception->getMessage() . PHP_EOL;
        sleep($waitInSeconds);
    }
}

if ($pdo === null) {
    echo "Could not connect to database " . PHP_EOL;
    exit(1);
}

if ($isMetaTable === false) {
    echo "Meta table not available " . PHP_EOL;
    exit(1);
}

echo "Database up and running " . PHP_EOL;
echo "Starting database migration" . PHP_EOL;

$scriptPaths = array_filter(
    array_map(
        fn (string $path) => new SplFileInfo(realpath("$scriptDirectory/$path")),
        scandir(realpath($scriptDirectory))
    ),
    fn($fileInfo) => $fileInfo->getExtension() === 'sql'
);

foreach ($scriptPaths as $fileInfo) {
    try {
        $statusStatement = $pdo->prepare('select count(*) as count from __history where id = :name');
        $statusStatement->execute(['name' => $fileInfo->getFilename()]);
        $statusResult = $statusStatement->fetchAll();
        $statusStatement->closeCursor();
        $resultCount = $statusResult[0]['count'];

        if ($resultCount !== 0) {
            echo "Skipping " . $fileInfo->getFilename() . PHP_EOL;
            continue;
        }

        echo "Processing " . $fileInfo->getFilename() . PHP_EOL;

        $script = file_get_contents($fileInfo->getPathname());
        
        $mainStatement = $pdo->prepare($script);
        $mainStatement->execute();
        $mainStatement->closeCursor();

        $updateStatement = $pdo->prepare('insert into __history (id) values (:name)');
        $updateStatement->execute(['name' => $fileInfo->getFilename()]);
        $updateStatement->closeCursor();
    } catch (Throwable $e) {
        echo $e->getMessage() . ' in migration file "' . $fileInfo->getFilename() .'"' . PHP_EOL;
        // print_r($e->getTrace());
    }
}

echo "Ending database migration " . PHP_EOL;
