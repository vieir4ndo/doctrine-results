<?php

/**
 * src/Utility/ResultService.php
 *
 * @category Scripts
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Utility;
use DateTime;
use MiW\Results\Entity\Result;
use MiW\Results\Entity\User;

class ResultService extends BaseService
{
    public static function getAllResults() : Response
    {
        $entityManager = DoctrineConnector::getEntityManager();
        $resultRepository = $entityManager->getRepository(Result::class);
        $results = $resultRepository->findAll();

        return self::success($results, 200);
    }

    public static function createResult($userId, $data) : Response
    {
        if ($data === null) {
            return self::error("Invalid JSON", 400);
        }

        if (empty($data['result']) || empty($data['time']) || $userId === null) {
            return self::error("User id, Result and time are required", 400);
        }

        if (!is_numeric($data['result'])){
            return self::error("Result must be a number", 400);
        }

        $date = DateTime::createFromFormat('Y-m-d H:i:s', $data['time']);
        if ($date === false) {
            return self::error("Invalid time format", 400);
        }

        $data['time'] = $date;

        $entityManager = DoctrineConnector::getEntityManager();

        $userRepository = $entityManager->getRepository(User::class);

        $user = $userRepository->findOneBy(['id' => $userId]);

        if ($user == null){
            return self::error("User not found", 404);
        }

        $result = new Result($data['result'], $user, $data['time']);

        $entityManager->persist($result);
        $entityManager->flush();

        return self::success($result, 201);
    }

    public static function getResultById($id) : Response {
        $entityManager = DoctrineConnector::getEntityManager();

        $resultRepository = $entityManager->getRepository(Result::class);
        $result = $resultRepository->findOneBy(['id' => $id]);

        if ($result == null){
            return self::error("Result not found", 404);
        }

        return self::success($result, 200);
    }

    public static function deleteResult($id) : Response
    {
        $entityManager = DoctrineConnector::getEntityManager();
        $resultRepository = $entityManager->getRepository(Result::class);
        $result = $resultRepository->findOneBy(['id' => $id]);

        if ($result === null) {
            return self::error("Result not found", 404);
        }
        else {
            $entityManager->remove($result);
            $entityManager->flush();

            return self::success([], 204);
        }
    }

    public static function updateResult($id, $data) : Response
    {
        if ($data === null) {
            return self::error("Invalid JSON", 400);
        }

        if (empty($data['result']) || empty($data['time']) || $id === null) {
            return self::error("Result and time are required", 400);
        }

        if (!is_numeric($data['result'])){
            return self::error("Result must be a number", 400);
        }

        $date = DateTime::createFromFormat('Y-m-d H:i:s', $data['time']);
        if ($date === false) {
            return self::error("Invalid time format", 400);
        }

        $data['time'] = $date;

        $entityManager = DoctrineConnector::getEntityManager();

        $resultRepository = $entityManager->getRepository(Result::class);

        $result = $resultRepository->findOneBy(['id' => $id]);

        if ($result == null){
            return self::error("Result not found", 404);
        }

        $result->setResult($data['result']);
        $result->setTime($data['time']);

        $entityManager->persist($result);
        $entityManager->flush();

        return self::success($result, 200);
    }
}