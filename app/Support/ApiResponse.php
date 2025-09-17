<?php
declare(strict_types=1);

namespace App\Support;

use Psr\Http\Message\ResponseInterface;

/**
 *
 */
class ApiResponse
{
    /**
     * @param mixed|null $data
     * @param string $message
     * @return ResponseInterface
     */
    public static function success(mixed $data = null, string $message = 'OK'): ResponseInterface
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data
        ]);
    }

    /**
     * @param string $message
     * @param int $code
     * @param mixed|null $errors
     * @return ResponseInterface
     */
    public static function error(string $message, int $code = 400, mixed $errors = null): ResponseInterface
    {
        return response()->json([
            'status'  => 'error',
            'message' => $message,
            'errors'  => $errors
        ], $code);
    }
}
