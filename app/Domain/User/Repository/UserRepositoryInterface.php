<?php
declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\User;

/**
 *
 */
interface UserRepositoryInterface
{
    /**
     * @param User $user
     * @return void
     */
    public function save(User $user): void;

    /**
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User;
}
