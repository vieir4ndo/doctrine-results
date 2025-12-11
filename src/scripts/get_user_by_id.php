<?php


require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Utility\UserService;
use MiW\Results\Utility\Utils;

// Carga las variables de entorno
Utils::loadEnv(dirname(__DIR__, 2));

$options = getopt("", ["json"]);
$useJson = isset($options['json']);

echo "Enter id: ";
$id = trim(fgets(STDIN));

try {
    $response = UserService::getUserById($id);
    $response->print($useJson);
} catch (Throwable $exception) {
    echo $exception->getMessage() . PHP_EOL;
}