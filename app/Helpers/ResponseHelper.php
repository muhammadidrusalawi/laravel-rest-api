<?php

namespace App\Helpers;

class ResponseHelper
{
    public static function success(string $message, $data = null, int $code = 200)
    {
        $response = [
            'message' => $message,
        ];

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    public static function apiError(string $message, $errors = null, int $code = 400)
    {
        $response = [
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
