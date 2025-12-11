<?php

/**
 * tests/Utility/ResultServiceTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Utility;

use DateTime;
use MiW\Results\Entity\User;
use MiW\Results\Entity\Result;
use MiW\Results\Utility\ResultService;
use MiW\Results\Utility\DoctrineConnector;
use PHPUnit\Framework\Attributes\{CoversClass, Group};
use PHPUnit\Framework\TestCase;

#[Group("resultsService")]
#[CoversClass(ResultService::class)]
#[CoversMethod('createResult')]
#[CoversMethod('getResultById')]
#[CoversMethod('updateResult')]
#[CoversMethod('deleteResult')]
class ResultServiceTest extends TestCase
{
    private $entityManager;
    private User $user;
    private array $createdResults = [];

    protected function setUp(): void
    {
        $this->entityManager = DoctrineConnector::getEntityManager();

        $unique = uniqid('testUser_');
        $this->user = new User($unique, "$unique@example.com", '123456');
        $this->entityManager->persist($this->user);
        $this->entityManager->flush();
    }

    protected function tearDown(): void
    {
        foreach ($this->createdResults as $result) {
            $this->entityManager->remove($result);
        }
        $this->entityManager->remove($this->user);
        $this->entityManager->flush();
    }

    public function testCreateResult(): void
    {
        $data = [
            'result' => 100,
            'time' => (new DateTime())->format('Y-m-d H:i:s')
        ];

        $response = ResultService::createResult($this->user->getId(), $data);

        $this->assertTrue($response->success);
        $this->assertEquals(201, $response->statusCode);

        $resultRepository = $this->entityManager->getRepository(Result::class);
        $result = $resultRepository->findOneBy(['id' => $response->data[0]->getId()]);
        $this->entityManager->flush();

        $this->createdResults[] = $result;
    }

    public function testGetResultById(): void
    {
        $result = new Result(200, $this->user, new DateTime());
        $this->entityManager->persist($result);
        $this->entityManager->flush();
        $this->createdResults[] = $result;

        $response = ResultService::getResultById($result->getId());

        $this->assertTrue($response->success);
        $this->assertEquals(200, $response->statusCode);
    }

    public function testDeleteResult(): void
    {
        $result = new Result(300, $this->user, new DateTime());
        $this->entityManager->persist($result);
        $this->entityManager->flush();

        $id = $result->getId();
        $response = ResultService::deleteResult($id);

        $this->assertTrue($response->success);
        $this->assertEquals(204, $response->statusCode);

        $found = $this->entityManager->getRepository(Result::class)->find($id);
        $this->assertNull($found);
    }

    public function testUpdateResult(): void
    {
        $result = new Result(50, $this->user, new DateTime());
        $this->entityManager->persist($result);
        $this->entityManager->flush();
        $this->createdResults[] = $result;

        $newData = [
            'result' => 150,
            'time' => (new DateTime())->format('Y-m-d H:i:s')
        ];

        $response = ResultService::updateResult($result->getId(), $newData);

        $this->assertTrue($response->success);
        $this->assertEquals(200, $response->statusCode);
    }
}
