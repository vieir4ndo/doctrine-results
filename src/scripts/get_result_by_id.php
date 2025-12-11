<?php

/**
 * src/get_result_by_id.php
 *
 * @category Utils
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://miw.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Utility\ResultService;
use MiW\Results\Utility\Utils;

// Carga las variables de entorno
Utils::loadEnv(dirname(__DIR__, 2));

$options = getopt("", ["json"]);
$useJson = isset($options['json']);

echo "Enter id: ";
$id = trim(fgets(STDIN));

try {
    $response = ResultService::getResultById($id);
    $response->print($useJson);
} catch (Throwable $exception) {
    echo $exception->getMessage() . PHP_EOL;
}