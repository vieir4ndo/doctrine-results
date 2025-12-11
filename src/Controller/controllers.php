<?php

/**
 * ResultsDoctrine - controllers.php
 *
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Response;
use MiW\Results\Utility\ResultService;
use MiW\Results\Utility\UserService;
use Symfony\Component\HttpFoundation\Request;

function funcionCrearUsuario(): void
{
    try {
        $request = Request::createFromGlobals();
        $data = json_decode($request->getContent(), true);
        $response = UserService::createUser($data);
        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionListadoUsuarios(): void
{
    try {
        $response = UserService::getAllUsers();

        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionBuscarUsuarioPorId(string $name): void
{
    try {
        $response = UserService::getUserById($name);

        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionBorrarUsuario(string $name)
{
    try {
        $response = UserService::deleteUser($name);

        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        if ($response->statusCode != 204) {
            $response->print();
        }
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionActualizarUsuario(string $name)
{
    try {
        $request = Request::createFromGlobals();
        $data = json_decode($request->getContent(), true);
        $response = UserService::updateUser($name, $data);
        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionListadoResultados(): void
{
    try {
        $response = ResultService::getAllResults();

        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionCrearResultado(string $name)
{
    try {
        $request = Request::createFromGlobals();
        $data = json_decode($request->getContent(), true);
        $response = ResultService::createResult($name, $data);
        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionBuscarResultadoPorId(string $name) : void
{
   try {
        $response = ResultService::getResultById($name);
        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
   }
   catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
   }
}

function funcionBorrarResultado(string $name)
{
    try {
        $response = ResultService::deleteResult($name);

        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        if ($response->statusCode != 204) {
            $response->print();
        }
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionActualizarResultado(string $name)
{
    try {
        $request = Request::createFromGlobals();
        $data = json_decode($request->getContent(), true);
        $response = ResultService::updateResult($name, $data);
        header('Content-Type: application/json');
        http_response_code($response->statusCode);
        $response->print();
    }
    catch (Throwable $exception) {
        header('Content-Type: application/json');
        http_response_code(500);
        $response = new Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

