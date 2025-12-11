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
class ResultServiceTest extends TestCase
{
    private $entityManager;
    private ?User $user = null;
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
            $resultToRemove = $this->entityManager->find(Result::class, $result->getId());
            if ($resultToRemove) {
                $this->entityManager->remove($resultToRemove);
            }
        }
        if ($this->user) {
            $userToRemove = $this->entityManager->find(User::class, $this->user->getId());
            if ($userToRemove) {
                $this->entityManager->remove($userToRemove);
            }
        }
        $this->entityManager->flush();
        $this->createdResults = [];
        $this->user = null;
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
        $this->createdResults[] = $result;
    }

    public function testCreateResultWithInvalidData(): void
    {
        $response = ResultService::createResult($this->user->getId(), null);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::createResult($this->user->getId(), ['result' => 100]);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::createResult(null, ['result' => 100, 'time' => '2023-01-01 12:00:00']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::createResult($this->user->getId(), ['result' => 'abc', 'time' => '2023-01-01 12:00:00']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::createResult($this->user->getId(), ['result' => 100, 'time' => 'invalid-date']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
    }

    public function testCreateResultWithNonExistentUser(): void
    {
        $data = [
            'result' => 100,
            'time' => (new DateTime())->format('Y-m-d H:i:s')
        ];
        $response = ResultService::createResult(-1, $data);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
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

    public function testGetResultByIdNotFound(): void
    {
        $response = ResultService::getResultById(-1);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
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

    public function testDeleteResultNotFound(): void
    {
        $response = ResultService::deleteResult(-1);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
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

    public function testUpdateResultNotFound(): void
    {
        $response = ResultService::updateResult(-1, [
            'result' => 150,
            'time' => (new DateTime())->format('Y-m-d H:i:s')
        ]);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
    }

    public function testUpdateResultWithInvalidData(): void
    {
        $result = new Result(50, $this->user, new DateTime());
        $this->entityManager->persist($result);
        $this->entityManager->flush();
        $this->createdResults[] = $result;

        $response = ResultService::updateResult($result->getId(), null);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::updateResult($result->getId(), ['result' => 100]);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::updateResult($result->getId(), ['result' => 'abc', 'time' => '2023-01-01 12:00:00']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = ResultService::updateResult($result->getId(), ['result' => 100, 'time' => 'invalid-date']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
    }

    public function testGetAllResults(): void
    {
        $result1 = new Result(100, $this->user, new DateTime());
        $this->entityManager->persist($result1);
        $this->createdResults[] = $result1;

        $result2 = new Result(200, $this->user, new DateTime());
        $this->entityManager->persist($result2);
        $this->createdResults[] = $result2;

        $this->entityManager->flush();

        $response = ResultService::getAllResults();

        $this->assertTrue($response->success);
        $this->assertEquals(200, $response->statusCode);
        $this->assertGreaterThan(2, $response->data);
    }
}
