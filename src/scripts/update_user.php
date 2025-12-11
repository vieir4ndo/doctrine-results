<?php

/**
 * src/scripts/update_user.php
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

$data = [];

echo "Enter id: ";
$id = trim(fgets(STDIN));

echo "Enter username: ";
$data["username"] = trim(fgets(STDIN));

echo "Enter email: ";
$data["email"] = trim(fgets(STDIN));

echo "Enter password: ";
$data["password"] = trim(fgets(STDIN));

echo "Is user admin? (y/n) ";
$data["isAdmin"] = trim(fgets(STDIN)) == 'y';

echo "Is user enabled? (y/n) ";
$data["enabled"] = trim(fgets(STDIN)) == 'y';

try {
    $response = UserService::updateUser($id, $data);
    $response->print($useJson);
}
catch (Throwable $exception) {
    echo $exception->getMessage() . PHP_EOL;
}