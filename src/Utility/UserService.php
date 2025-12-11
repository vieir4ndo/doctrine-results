<?php

namespace MiW\Results\Utility;
use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;

class UserService {

    public static function createUser($data) : Response
    {
        if ($data === null) {
            return self::error("Invalid JSON", 400);
        }

        if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
            return self::error("Username email and password are required", 400);
        }

        $entityManager = DoctrineConnector::getEntityManager();

        $userRepository = $entityManager->getRepository(User::class);
        $duplicateUsername = $userRepository->findOneBy(['username' => $data['username']]);

        if ($duplicateUsername !== null) {
            return self::error("Username already exists", 400);
        }

        $duplicateEmail = $userRepository->findOneBy(['email' => $data['email']]);
        if ($duplicateEmail !== null) {
            return self::error("Email already exists", 400);
        }

        $user = new User();
        $user->setUsername($data['username']);
        $user->setEmail($data['email']);
        $user->setPassword($data['password']);
        $user->setEnabled($data['enabled'] ?? true);
        $user->setIsAdmin($data['isAdmin'] ?? false);

        $entityManager->persist($user);
        $entityManager->flush();

        return self::success($user, 201);
    }

    public static function getAllUsers() : Response
    {
        $entityManager = DoctrineConnector::getEntityManager();

        $userRepository = $entityManager->getRepository(User::class);
        $users = $userRepository->findAll();

        return self::success($users,200);
    }

    public static function getUserById($id) : Response
    {
        $entityManager = DoctrineConnector::getEntityManager();

        $userRepository = $entityManager->getRepository(User::class);
        $user = $userRepository->findOneBy(['id' => $id]);

        if ($user == null) {
            return self::error("User not found", 404);
        }

        return self::success($user,200);
    }

    public static function deleteUser($id) : Response
    {
        $entityManager = DoctrineConnector::getEntityManager();

        $userRepository = $entityManager->getRepository(User::class);
        $user = $userRepository->findOneBy(['id' => $id]);

        if ($user === null) {
            return self::error("User not found", 404);
        }
        else {
            $entityManager->remove($user);
            $entityManager->flush();

            return self::success([], 204);
        }
    }

    public static function updateUser($id, $data) : Response
    {
        if ($data === null) {
            return self::error("Invalid JSON", 400);
        }

        if (empty($data['username']) || empty($data['email']) || empty($data['password'])
            || !isset($data['enabled']) || !isset($data['isAdmin'])) {
            return self::error("Username, email, password, enabled and isAdmin are required", 400);
        }

        $entityManager = DoctrineConnector::getEntityManager();

        $userRepository = $entityManager->getRepository(User::class);

        $user = $userRepository->findOneBy(['id' => $id]);
        if ($user == null){
            return self::error("User not found", 404);
        }

        if ($data["username"] != $user->getUsername()) {
            $duplicateUsername = $userRepository->findOneBy(['username' => $data['username']]);

            if ($duplicateUsername !== null) {
                return self::error("Username already exists", 400);
            }
        }

        if ($data["email"] != $user->getEmail()) {
            $duplicateEmail = $userRepository->findOneBy(['email' => $data['email']]);
            if ($duplicateEmail !== null) {
                return self::error("Email already exists", 400);
            }
        }

        $user->setUsername($data['username']);
        $user->setEmail($data['email']);
        $user->setPassword($data['password']);
        $user->setEnabled($data['enabled']);
        $user->setIsAdmin($data['isAdmin']);

        $entityManager->persist($user);
        $entityManager->flush();

        return self::success($user, 200);
    }
    private static function error(string $message, ?int $statusCode = null) : Response {
        return new Response(false, [], $message, $statusCode);
    }

    private static function success($data, ?int $statusCode = null, ?string $message = null) : Response {
        return new Response(true, $data, $message, $statusCode);
    }
}