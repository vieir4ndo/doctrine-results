<?php

/**
 * tests/Utility/UserServiceTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Utility;

use MiW\Results\Entity\User;
use MiW\Results\Utility\UserService;
use MiW\Results\Utility\DoctrineConnector;
use PHPUnit\Framework\Attributes\{CoversClass, Group};
use PHPUnit\Framework\TestCase;

#[Group("usersService")]
#[CoversClass(UserService::class)]
#[CoversMethod('createUser')]
#[CoversMethod('getUserById')]
#[CoversMethod('deleteUser')]
#[CoversMethod('updateUser')]
class UserServiceTest extends TestCase
{
    private $entityManager;
    private array $createdUsers = [];

    protected function setUp(): void
    {
        $this->entityManager = DoctrineConnector::getEntityManager();
    }

    protected function tearDown(): void
    {
        foreach ($this->createdUsers as $user) {
            $this->entityManager->remove($user);
        }
        $this->entityManager->flush();
    }

    private function createUniqueUserData(): array
    {
        $unique = uniqid('testUser_');
        return [
            'username' => $unique,
            'email' => "$unique@example.com",
            'password' => '123456',
            'enabled' => true,
            'isAdmin' => false
        ];
    }

    public function testCreateUserSuccess(): void
    {
        $data = $this->createUniqueUserData();
        $response = UserService::createUser($data);

        $this->assertTrue($response->success);
        $this->assertEquals(201, $response->statusCode);

        $user = $response->data[0];
        $this->createdUsers[] = $user;
    }

    public function testGetUserByIdSuccess(): void
    {
        $data = $this->createUniqueUserData();
        $user = new User($data['username'], $data['email'], $data['password']);
        $user->setEnabled($data['enabled']);
        $user->setIsAdmin($data['isAdmin']);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        $this->createdUsers[] = $user;

        $response = UserService::getUserById($user->getId());

        $this->assertTrue($response->success);
        $this->assertEquals(200, $response->statusCode);
    }

    public function testDeleteUserSuccess(): void
    {
        $data = $this->createUniqueUserData();
        $user = new User($data['username'], $data['email'], $data['password']);
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $id = $user->getId();
        $response = UserService::deleteUser($id);

        $this->assertTrue($response->success);
        $this->assertEquals(204, $response->statusCode);

        $found = $this->entityManager->getRepository(User::class)->find($id);
        $this->assertNull($found);
    }

    public function testUpdateUserSuccess(): void
    {
        $data = $this->createUniqueUserData();
        $user = new User($data['username'], $data['email'], $data['password']);
        $user->setEnabled($data['enabled']);
        $user->setIsAdmin($data['isAdmin']);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        $this->createdUsers[] = $user;

        $newData = [
            'username' => uniqid('updatedUser_'),
            'email' => uniqid('updatedEmail_') . '@example.com',
            'password' => '654321',
            'enabled' => false,
            'isAdmin' => true
        ];

        $response = UserService::updateUser($user->getId(), $newData);

        $this->assertTrue($response->success);
        $this->assertEquals(200, $response->statusCode);
    }

    public function testGetAllUsersSuccess(): void
    {
        for ($i = 0; $i < 2; $i++) {
            $data = $this->createUniqueUserData();
            $user = new User($data['username'], $data['email'], $data['password']);
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $this->createdUsers[] = $user;
        }

        $response = UserService::getAllUsers();

        $this->assertTrue($response->success);
        $this->assertEquals(200, $response->statusCode);
    }
}
