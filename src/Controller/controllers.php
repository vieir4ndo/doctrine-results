<?php

/**
 * ResultsDoctrine - controllers.php
 *
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use Symfony\Component\HttpFoundation\Request;

function funcionCrearUsuario(): void
{
    $request = Request::createFromGlobals();

    $data = json_decode($request->getContent(), true);

    header('Content-Type: application/json');

    if ($data === null) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON"]);
        return;
    }

    if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" => "Username email and password are required"
        ]);
        return;
    }

    $entityManager = DoctrineConnector::getEntityManager();

    $user = new User();
    $user->setUsername($data['username']);
    $user->setEmail($data['email']);
    $user->setPassword($data['password']);
    $user->setEnabled($data['enabled'] ?? true);
    $user->setIsAdmin($data['isAdmin'] ?? false);

    $entityManager->persist($user);
    $entityManager->flush();

    http_response_code(201);
    echo json_encode([
        "success" => true,
        "data" => $user,
        "message" => null
    ]);
}

function funcionListadoUsuarios(): void
{
    $entityManager = DoctrineConnector::getEntityManager();

    $userRepository = $entityManager->getRepository(User::class);
    $users = $userRepository->findAll();

    header('Content-Type: application/json');
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => $users,
        "message" => null
    ]);
}

function funcionBuscarUsuarioPorId(string $name): void
{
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

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode([
        "success" => true,
        "data" => $user,
        "message" =>  null
    ]);
}

function funcionBorrarUsuario(string $name)
{
    $entityManager = DoctrineConnector::getEntityManager();

    $userRepository = $entityManager->getRepository(User::class);
    $user = $userRepository->findOneBy(['id' => $name]);

    header('Content-Type: application/json');

    if ($user === null) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" =>  "User not found"
        ]);
    }
    else {
        $entityManager->remove($user);
        $entityManager->flush();

        http_response_code(204);
    }
}

function funcionActualizarUsuario(string $name)
{
    $request = Request::createFromGlobals();

    $data = json_decode($request->getContent(), true);

    header('Content-Type: application/json');

    if ($data === null) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON"]);
        return;
    }

    if (empty($data['username']) || empty($data['email']) || empty($data['password'])
    || !isset($data['enabled']) || !isset($data['isAdmin'])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" => "Username, email, password, enabled and isAdmin are required"
        ]);
        return;
    }

    $entityManager = DoctrineConnector::getEntityManager();

    $userRepository = $entityManager->getRepository(User::class);
    $user = $userRepository->findOneBy(['id' => $name]);

    if ($user == null){
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "data" => null,
            "message" =>  "User not found"
        ]);
        return;
    }

    $user->setUsername($data['username']);
    $user->setEmail($data['email']);
    $user->setPassword($data['password']);
    $user->setEnabled($data['enabled']);
    $user->setIsAdmin($data['isAdmin']);

    $entityManager->persist($user);
    $entityManager->flush();

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => $user,
        "message" => null
    ]);

}
function funcionListadoResultados(): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $resultRepository = $entityManager->getRepository(\MiW\Results\Entity\Result::class);
    $results = $resultRepository->findAll();

    header('Content-Type: application/json');
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => $results,
        "message" => null
    ]);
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

