<?php

namespace MiW\Results\Utility;
use MiW\Results\Utility\Response;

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