<?php

/**
 * ResultsDoctrine - controllers.php
 *
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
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
        $response = new \MiW\Results\Utility\Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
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
        $response = new \MiW\Results\Utility\Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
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
        $response = new \MiW\Results\Utility\Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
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
        $response = new \MiW\Results\Utility\Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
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
        $response = new \MiW\Results\Utility\Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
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
        $response = new \MiW\Results\Utility\Response(false, [], "Oops, an unexpected error occurred: {$exception->getMessage()}");
        $response->print();
    }
}

function funcionCrearResultado(string $name)
{
    $request = Request::createFromGlobals();

    $data = json_decode($request->getContent(), true);

    header('Content-Type: application/json');

    if ($data === null) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON"]);
        return;
    }

    if (empty($data['result']) || empty($data['time'])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" => "Result and time are required"
        ]);
        return;
    }

    $entityManager = DoctrineConnector::getEntityManager();

    $userRepository = $entityManager->getRepository(User::class);

    $user = $userRepository->findOneBy(['id' => $name]);

    if ($user == null){
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" =>  "User not found"
        ]);
        return;
    }

    $result = new \MiW\Results\Entity\Result($data['result'], $user, new \DateTime($data['time']));

    $entityManager->persist($result);
    $entityManager->flush();

    http_response_code(201);
    echo json_encode([
        "success" => true,
        "data" => $result,
        "message" => null
    ]);
}

function funcionBuscarResultadoPorId(string $name) : void
{
    $entityManager = DoctrineConnector::getEntityManager();

    $resultRepository = $entityManager->getRepository(\MiW\Results\Entity\Result::class);
    $result = $resultRepository->findOneBy(['id' => $name]);

    if ($result == null){
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" =>  "Result not found"
            ]);
        return;
    }

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode([
        "success" => true,
        "data" => $result,
        "message" =>  null
    ]);
}

function funcionBorrarResultado(string $name)
{
    $entityManager = DoctrineConnector::getEntityManager();
    $resultRepository = $entityManager->getRepository(\MiW\Results\Entity\Result::class);
    $result = $resultRepository->findOneBy(['id' => $name]);

    header('Content-Type: application/json');
    if ($result === null) {
        http_response_code(404);
        echo json_encode(
            [
                "success" => false,
                "data" => null,
                "message" =>  "Result not found"
            ]
        );
    }
    else {
        $entityManager->remove($result);
        $entityManager->flush();

        http_response_code(204);
    }
}

function funcionActualizarResultado(string $name)
{
    $request = Request::createFromGlobals();

    $data = json_decode($request->getContent(), true);

    header('Content-Type: application/json');

    if ($data === null) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON"]);
        return;
    }

    if (empty($data['result']) || empty($data['time'])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" => 'Result and time are required'
            ]);
        return;
    }

    $entityManager = DoctrineConnector::getEntityManager();

    $resultRepository = $entityManager->getRepository(\MiW\Results\Entity\Result::class);

    $result = $resultRepository->findOneBy(['id' => $name]);

    if ($result == null){
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" =>  "Result not found"
            ]);
        return;
    }

    $result->setResult($data['result']);
    $result->setTime(new \DateTime($data['time']));

    $entityManager->persist($result);
    $entityManager->flush();

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => $result,
        "message" => null
        ]);
}

