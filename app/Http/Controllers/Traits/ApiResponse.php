<?php

namespace App\Http\Controllers\Traits;

trait ApiResponse
{
    protected function success($data = [], string $message = '', int $status = 200)
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        return response()->json($payload, $status);
    }

    protected function error(string $message = '', $errors = [], int $status = 500)
    {
        $payload = [
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ];

        return response()->json($payload, $status);
    }
}
