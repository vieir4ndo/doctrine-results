<?php

namespace MiW\Results\Utility;
use MiW\Results\Utility\BaseService;
use MiW\Results\Entity\Result;
use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;

class ResultService extends BaseService
{
    public static function getAllResults() : Response
    {
        $entityManager = DoctrineConnector::getEntityManager();
        $resultRepository = $entityManager->getRepository(Result::class);
        $results = $resultRepository->findAll();

        return self::success($results, 200);
    }
}