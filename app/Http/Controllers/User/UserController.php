<?php
declare(strict_types=1);

namespace app\Http\Controllers\User;

use App\Application\User\DTO\ChangePasswordDTO;
use App\Application\User\UseCase\ChangePasswordHandler;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Psr\Http\Message\ResponseInterface;

/**
 *
 */
class UserController extends BaseController
{
    /**
     * @param ChangePasswordHandler $handler
     */
    public function __construct(
        private ChangePasswordHandler $handler
    ) {}

    /**
     * Изменить пароля
     *
     *  @OA\Post(
     *     path="/api/user/change-password",
     *     tags={"Изменить пароля"},
     *     summary="Изменить пароля",
     *     description="",
     *     operationId="changePassword",
     *     security={{"bearerAuth":{}}},
     *     т.д...
     *
     * @param ChangePasswordDTO $dto
     * @return ResponseInterface
     */
    public function changePassword(ChangePasswordDTO $dto): ResponseInterface
    {
        $this->handler->handle($dto);

        return ApiResponse::success(null, 'Пароль изменен успешно');
    }
}
