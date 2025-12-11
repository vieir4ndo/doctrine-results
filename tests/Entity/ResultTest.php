<?php

/**
 * tests/Entity/ResultTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Entity;

use PHPUnit\Framework\Attributes\{ CoversClass, Group };
use MiW\Results\Entity\{ Result, User };

/**
 * Class ResultTest
 *
 * @package MiW\Results\Tests\Entity
 */
#[Group("results")]
#[CoversClass(Result::class)]
class ResultTest extends \PHPUnit\Framework\TestCase
{
    private User $user;

    private Result $result;

    private const USERNAME = 'uSeR ñ¿?Ñ';
    private const POINTS = 2025;

    private \DateTime $time;

    /**
     * Sets up the fixture.
     * This method is called before a test is executed.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $this->user = new User();
        $this->user->setUsername(self::USERNAME);
        $this->time = new \DateTime('now');
        $this->result = new Result(
            self::POINTS,
            $this->user,
            $this->time
        );
    }

    public function testConstructor(): void
    {
        $result = new Result(self::POINTS, $this->user, $this->time);

        $this->assertEquals(0, $result->getId());
        $this->assertEquals(self::POINTS, $result->getResult());
        $this->assertEquals(self::USERNAME, $result->getUsername());
        $this->assertEquals($this->time->format('Y-m-d H:i:s'), $result->getTime());
    }

    public function testGetId(): void
    {
        $this->assertEquals(0, $this->result->getId());
    }

    public function testResult(): void
    {
        $this->assertEquals(self::POINTS, $this->result->getResult());

        $this->result->setResult(999);
        $this->assertEquals(999, $this->result->getResult());
    }

    public function testUser(): void
    {
        $this->assertEquals(self::USERNAME, $this->result->getUsername());

        $newUser = new User();
        $newUser->setUsername('novoUser');
        $this->result->setUser($newUser);
        $this->assertEquals('novoUser', $this->result->getUsername());
    }

    public function testTime(): void
    {
        $this->assertEquals($this->time->format('Y-m-d H:i:s'), $this->result->getTime());

        $newTime = new \DateTime('2025-01-01 12:34:56');
        $this->result->setTime($newTime);
        $this->assertEquals('2025-01-01 12:34:56', $this->result->getTime());
    }

    public function testToString(): void
    {
        $expected = sprintf(
            '%3d - %6d - %22s - %s',
            0,
            self::POINTS,
            self::USERNAME,
            $this->time->format('Y-m-d H:i:s')
        );

        $this->assertEquals($expected, (string)$this->result);
    }

    public function testJsonSerialize(): void
    {
        $serialized = $this->result->jsonSerialize();

        $this->assertIsArray($serialized);
        $this->assertArrayHasKey('id', $serialized);
        $this->assertArrayHasKey('result', $serialized);
        $this->assertArrayHasKey('user', $serialized);
        $this->assertArrayHasKey('time', $serialized);

        $this->assertEquals(0, $serialized['id']);
        $this->assertEquals(self::POINTS, $serialized['result']);
        $this->assertEquals($this->user, $serialized['user']);
        $this->assertEquals($this->time->format('Y-m-d H:i:s'), $serialized['time']);
    }

}
