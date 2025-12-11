<?php

/**
 * src/Utility/BaseService.php
 *
 * @category Scripts
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Utility;

class BaseService
{
    protected static function error(string $message, ?int $statusCode = null): Response
    {
        return new Response(false, [], $message, $statusCode);
    }

    protected static function success($data, ?int $statusCode = null, ?string $message = null): Response
    {
        return new Response(true, $data, $message, $statusCode);
    }
}