<?php

namespace MiW\Results\Utility;

use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

class Response
{
    public bool $success;
    public array $data;
    public ?string $message;
    public ?int $statusCode;

    private array $hiddenFields = ['password'];

    function __construct(bool $success, $data, ?string $message, ?int $statusCode = null)
    {
        $this->success = $success;
        $this->data = is_array($data) ? $data : [$data];
        $this->message = $message;
        $this->statusCode = $statusCode;
    }

    public function print(bool $useJson = true): void
    {
        $normalizedData = array_map(fn($item) => $this->normalizeObject($item), $this->data);

        if ($useJson) {
            echo json_encode([
                'success' => $this->success,
                'data' => count($normalizedData) === 1 ? $normalizedData[0] : $normalizedData,
                'message' => $this->message,
                'statusCode' => $this->statusCode
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        echo "Success: " . ($this->success ? "true" : "false") . PHP_EOL;
        echo "Data:" . PHP_EOL;

        if (empty($normalizedData)) {
            echo "  (empty)" . PHP_EOL;
        } else {
            $this->printTable($normalizedData);
        }

        echo "Message: " . ($this->message ?? "(none)") . PHP_EOL;
    }

    private function normalizeObject($object): array
    {
        if (!is_object($object)) return (array)$object;

        $serializer = new Serializer([new ObjectNormalizer()]);
        $data = $serializer->normalize($object);

        foreach ($this->hiddenFields as $field) {
            if (isset($data[$field])) unset($data[$field]);
        }

        return $data;
    }

    private function printTable(array $data): void
    {
        if ($this->isAssoc($data)) $data = [$data];

        $headers = array_keys($data[0]);
        $widths = [];

        foreach ($headers as $header) {
            $widths[$header] = strlen($header);
            foreach ($data as $row) {
                $len = strlen((string)($row[$header] ?? ''));
                if ($len > $widths[$header]) $widths[$header] = $len;
            }
        }

        echo "  ";
        foreach ($headers as $header) {
            echo str_pad($header, $widths[$header] + 2);
        }
        echo PHP_EOL;

        echo "  ";
        foreach ($headers as $header) {
            echo str_repeat("-", $widths[$header] + 2);
        }
        echo PHP_EOL;

        // linhas
        foreach ($data as $row) {
            echo "  ";
            foreach ($headers as $header) {
                $value = $row[$header] ?? '';
                if (is_bool($value)) $value = $value ? 'true' : 'false';
                echo str_pad((string)$value, $widths[$header] + 2);
            }
            echo PHP_EOL;
        }
    }

    private function isAssoc(array $arr): bool
    {
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}
