<?php

/**
 * src/scripts/list_users.php
 *
 * @category Scripts
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Utility\UserService;
use MiW\Results\Utility\Utils;

// Carga las variables de entorno
Utils::loadEnv(dirname(__DIR__, 2));

$options = getopt("", ["json"]);
$useJson = isset($options['json']);

try {
    $response = UserService::getAllUsers();
    $response->print($useJson);
} catch (Throwable $exception) {
    echo $exception->getMessage() . PHP_EOL;
}
