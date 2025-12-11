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
            $userToRemove = $this->entityManager->find(User::class, $user->getId());
            if ($userToRemove) {
                $this->entityManager->remove($userToRemove);
            }
        }
        $this->entityManager->flush();
        $this->createdUsers = [];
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

    public function testCreateUserWithInvalidData(): void
    {
        $response = UserService::createUser(null);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = UserService::createUser(['username' => 'test']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
    }

    public function testCreateUserWithDuplicateUsername(): void
    {
        $data = $this->createUniqueUserData();
        $response = UserService::createUser($data);
        $this->createdUsers[] = $response->data[0];

        $response = UserService::createUser($data);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
    }

    public function testCreateUserWithDuplicateEmail(): void
    {
        $data1 = $this->createUniqueUserData();
        $response1 = UserService::createUser($data1);
        $this->createdUsers[] = $response1->data[0];

        $data2 = $this->createUniqueUserData();
        $data2['email'] = $data1['email'];
        $response2 = UserService::createUser($data2);
        $this->assertFalse($response2->success);
        $this->assertEquals(400, $response2->statusCode);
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

    public function testGetUserByIdNotFound(): void
    {
        $response = UserService::getUserById(-1);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
    }

    public function testDeleteUserSuccess(): void
    {
        $data = $this->createUniqueUserData();
        $user = new User($data['username'], $data['email']);
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $id = $user->getId();
        $response = UserService::deleteUser($id);

        $this->assertTrue($response->success);
        $this->assertEquals(204, $response->statusCode);

        $found = $this->entityManager->getRepository(User::class)->find($id);
        $this->assertNull($found);
    }

    public function testDeleteUserNotFound(): void
    {
        $response = UserService::deleteUser(-1);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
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

    public function testUpdateUserNotFound(): void
    {
        $response = UserService::updateUser(-1, [
            'username' => uniqid('updatedUser_'),
            'email' => uniqid('updatedEmail_'),
            'password' => '654321',
            'enabled' => false,
            'isAdmin' => true
        ]);
        $this->assertFalse($response->success);
        $this->assertEquals(404, $response->statusCode);
    }

    public function testUpdateUserWithInvalidData(): void
    {
        $data = $this->createUniqueUserData();
        $response = UserService::createUser($data);
        $user = $response->data[0];
        $this->createdUsers[] = $user;

        $response = UserService::updateUser($user->getId(), null);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);

        $response = UserService::updateUser($user->getId(), ['username' => 'test']);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
    }

    public function testUpdateUserWithDuplicateUsername(): void
    {
        $data1 = $this->createUniqueUserData();
        $response1 = UserService::createUser($data1);
        $user1 = $response1->data[0];
        $this->createdUsers[] = $user1;

        $data2 = $this->createUniqueUserData();
        $response2 = UserService::createUser($data2);
        $user2 = $response2->data[0];
        $this->createdUsers[] = $user2;

        $updateData = [
            'username' => $data1['username'],
            'email' => $data2['email'],
            'password' => $data2['password'],
            'enabled' => $data2['enabled'],
            'isAdmin' => $data2['isAdmin'],
        ];

        $response = UserService::updateUser($user2->getId(), $updateData);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
    }

    public function testUpdateUserWithDuplicateEmail(): void
    {
        $data1 = $this->createUniqueUserData();
        $response1 = UserService::createUser($data1);
        $user1 = $response1->data[0];
        $this->createdUsers[] = $user1;

        $data2 = $this->createUniqueUserData();
        $response2 = UserService::createUser($data2);
        $user2 = $response2->data[0];
        $this->createdUsers[] = $user2;

        $updateData = [
            'username' => $data2['username'],
            'email' => $data1['email'],
            'password' => $data2['password'],
            'enabled' => $data2['enabled'],
            'isAdmin' => $data2['isAdmin'],
        ];

        $response = UserService::updateUser($user2->getId(), $updateData);
        $this->assertFalse($response->success);
        $this->assertEquals(400, $response->statusCode);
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
