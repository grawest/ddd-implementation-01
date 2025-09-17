<?php
declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Application\User\DTO\CreateUserDTO;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\Service\PasswordHasher;
use App\Domain\User\Entity\User;
use App\Domain\User\ValueObject\Email;
use App\Domain\User\ValueObject\PasswordHash;
use App\Domain\User\ValueObject\UserName;

/**
 *
 */
class CreateUserHandler
{
    /**
     * @param UserRepositoryInterface $repository
     */
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    /**
     * @param CreateUserDTO $dto
     * @return User
     */
    public function handle(CreateUserDTO $dto): User
    {
        $user = new User(
            new UserName($dto->name),
            new Email($dto->email),
            PasswordHash::fromPlain($dto->password)
        );

        $this->repository->save($user);

        return $user;
    }
}
