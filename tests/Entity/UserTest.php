<?php

/**
 * tests/Entity/UserTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Entity;

use MiW\Results\Entity\User;
use PHPUnit\Framework\Attributes\{ CoversClass, Group };

/**
 * Class UserTest
 *
 * @package MiW\Results\Tests\Entity
 */
#[Group("users")]
#[CoversClass(User::class)]
class UserTest extends \PHPUnit\Framework\TestCase
{
    private User $user;

    /**
     * Sets up the fixture.
     * This method is called before a test is executed.
     */
    protected function setUp(): void
    {
        $this->user = new User();
    }

    public function testConstructor(): void
    {
        $username = 'vieir4ndo';
        $email = 'vieir4ndo@gmail.com';
        $password = 'password';
        $enabled = true;
        $isAdmin = true;

        $user = new User($username, $email, $password, $enabled, $isAdmin);

        $this->assertEquals(0, $user->getId());
        $this->assertEquals($username, $user->getUsername());
        $this->assertTrue($user->validatePassword($password));
        $this->assertEquals($email, $user->getEmail());
        $this->assertTrue($user->isEnabled());
        $this->assertTrue($user->isAdmin());
    }

    public function testGetId(): void
    {
        $this->assertEquals(0, $this->user->getId());
    }

    public function testGetSetUsername(): void
    {
        $this->user->setUsername('novoUser');
        $this->assertEquals('novoUser', $this->user->getUsername());
    }

    public function testGetSetEmail(): void
    {
        $this->user->setEmail('novo@example.com');
        $this->assertEquals('novo@example.com', $this->user->getEmail());
    }

    public function testIsSetEnabled(): void
    {
        $this->user->setEnabled(true);
        $this->assertTrue($this->user->isEnabled());

        $this->user->setEnabled(false);
        $this->assertFalse($this->user->isEnabled());
    }

    public function testIsSetAdmin(): void
    {
        $this->user->setIsAdmin(true);
        $this->assertTrue($this->user->isAdmin());

        $this->user->setIsAdmin(false);
        $this->assertFalse($this->user->isAdmin());
    }

    public function testSetValidatePassword(): void
    {
        $password = 'minhaSenha123';
        $this->user->setPassword($password);

        $this->assertTrue($this->user->validatePassword($password));
        $this->assertFalse($this->user->validatePassword('senhaErrada'));
    }

    public function testToString(): void
    {
        $username = 'testeUser';
        $email = 'teste@example.com';
        $password = '123456';
        $enabled = true;
        $isAdmin = false;

        $user = new User($username, $email, $password, $enabled, $isAdmin);

        $expected = sprintf(
            '[%s: %3d - %20s - %30s - %1d - %1d]',
            basename(User::class),
            0,
            mb_convert_encoding($username, 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding($email, 'ISO-8859-1', 'UTF-8'),
            (int)$enabled,
            (int)$isAdmin
        );

        $this->assertEquals($expected, (string)$user);
    }

    public function testJsonSerialize(): void
    {
        $username = 'jsonUser';
        $email = 'json@example.com';
        $password = 'senha123';
        $enabled = true;
        $isAdmin = true;

        $user = new User($username, $email, $password, $enabled, $isAdmin);

        $expected = [
            'id'       => 0,
            'username' => mb_convert_encoding($username, 'ISO-8859-1', 'UTF-8'),
            'email'    => mb_convert_encoding($email, 'ISO-8859-1', 'UTF-8'),
            'enabled'  => $enabled,
            'admin'    => $isAdmin
        ];

        $this->assertEquals($expected, $user->jsonSerialize());
    }
}
