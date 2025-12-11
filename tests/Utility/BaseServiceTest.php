<?php

/**
 * tests/Utility/BaseServiceTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Utility;

use MiW\Results\Utility\BaseService;
use MiW\Results\Utility\Response;
use PHPUnit\Framework\Attributes\{CoversClass, Group};
use PHPUnit\Framework\TestCase;

#[Group("baseService")]
#[CoversClass(BaseService::class)]
class BaseServiceTest extends TestCase
{
    #[CoversMethod('error')]
    public function testError(): void
    {
        $message = 'Erro de teste';
        $status = 400;

        $response = TestableBaseService::errorPublic($message, $status);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertFalse($response->success);
        $this->assertEquals($message, $response->message);
        $this->assertEquals($status, $response->statusCode);
        $this->assertIsArray($response->data);
        $this->assertEmpty($response->data);
    }

    #[CoversMethod('success')]
    public function testSuccess(): void
    {
        $data = ['key' => 'value'];
        $status = 200;
        $message = 'Sucesso';

        $response = TestableBaseService::successPublic($data, $status, $message);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertTrue($response->success);
        $this->assertEquals($message, $response->message);
        $this->assertEquals($status, $response->statusCode);
        $this->assertEquals($data, $response->data);
    }
}

class TestableBaseService extends BaseService
{
    public static function errorPublic(string $message, ?int $statusCode = null): Response
    {
        return parent::error($message, $statusCode);
    }

    public static function successPublic($data, ?int $statusCode = null, ?string $message = null): Response
    {
        return parent::success($data, $statusCode, $message);
    }
}