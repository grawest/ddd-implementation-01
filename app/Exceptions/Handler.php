<?php
namespace App\Exceptions;

use App\Support\ApiResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;
use DomainException;
use InvalidArgumentException;

/**
 * Хендлер регистрируется в фреймворке
 */
class Handler extends ExceptionHandler
{
    /**
     * @param ServerRequestInterface $request
     * @param Throwable $e
     * @return ResponseInterface
     */
    public function render(ServerRequestInterface $request, Throwable $e): ResponseInterface
    {
        if (
            $e instanceof DomainException
            || $e instanceof InvalidArgumentException
        ) {
            return ApiResponse::error($e->getMessage(), 422);
        }

        return ApiResponse::error(
            'Server error',
            500,
            config('app.debug') ? $e->getMessage() : null
        );
    }
}
