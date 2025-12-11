<?php

namespace MiW\Results\Utility;

class Response
{
    public bool $success;
    public $data;
    public ?string $message;
    public ?int $statusCode;

    function __construct(bool $success, $data, ?string $message, ?int $statusCode = null)
    {
        $this->success = $success;
        $this->data = $data;
        $this->message = $message;
        $this->statusCode = $statusCode;
    }

    public function print(bool $useJson = true): void
    {
        if ($useJson) {
            echo json_encode([
                'success' => $this->success,
                'data' => $this->data,
                'message' => $this->message,
            ], JSON_PRETTY_PRINT);
            return;
        }

        echo "Success: " . ($this->success ? "true" : "false") . PHP_EOL;

        echo "Data:" . PHP_EOL;

        if (empty($this->data)) {
            echo "  (null)" . PHP_EOL;
        } else {
            echo json_encode($this->data, JSON_PRETTY_PRINT) . PHP_EOL;
        }

        echo "Message: " . ($this->message ?? "(null)") . PHP_EOL;
    }

}