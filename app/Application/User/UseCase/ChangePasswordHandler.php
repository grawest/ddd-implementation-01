<?php
declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Application\User\DTO\ChangePasswordDTO;
use App\Domain\User\Repository\UserRepositoryInterface;
use InvalidArgumentException;

/**
 *
 */
class ChangePasswordHandler
{
    /**
     * @param UserRepositoryInterface $repository
     */
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    /**
     * @param ChangePasswordDTO $dto
     * @return void
     */
    public function handle(ChangePasswordDTO $dto): void
    {
        $user = $this->repository->findById($dto->id);

        if (!$user) {
            throw new InvalidArgumentException('Пользователь не найден');
        }

        $user->changePassword(
            $dto->old_password,
            $dto->new_password
        );

        $this->repository->save($user);
    }
}
