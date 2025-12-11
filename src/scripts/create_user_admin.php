<?php

/**
 * src/create_user_admin.php
 *
 * @category Utils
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
$data["username"] = $_ENV['ADMIN_USER_NAME'];
$data["email"] = $_ENV['ADMIN_USER_EMAIL'];
$data["password"] = $_ENV['ADMIN_USER_PASSWD'];
$data["isAdmin"] = true;
$data["enabled"] = true;

try {
    $response = UserService::createUser($data);
    $response->print($useJson);
} catch (Throwable $exception) {
    echo $exception->getMessage() . PHP_EOL;
}
