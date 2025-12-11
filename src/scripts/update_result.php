<?php

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Utility\ResultService;
use MiW\Results\Utility\Utils;

// Carga las variables de entorno
Utils::loadEnv(dirname(__DIR__, 2));

$options = getopt("", ["json"]);
$useJson = isset($options['json']);

$data = [];

echo "Enter id: ";
$id = trim(fgets(STDIN));

echo "Enter result: ";
$data["result"] = trim(fgets(STDIN));

echo "Enter time: (Eg. 2025-12-31 23:59:59) ";
$data["time"] = trim(fgets(STDIN));

try {
    $response = ResultService::updateResult($id, $data);
    $response->print($useJson);
}
catch (Throwable $exception) {
    echo $exception->getMessage() . PHP_EOL;
}
