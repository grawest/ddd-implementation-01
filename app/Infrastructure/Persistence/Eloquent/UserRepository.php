<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\Entity\User as DomainUser;
use App\Models\User as EloquentUser;

/**
 *
 */
class UserRepository implements UserRepositoryInterface
{
    /**
     * @param DomainUser $user
     * @return void
     */
    public function save(DomainUser $user): void
    {
        EloquentUser::updateOrCreate(
            ['email' => $user->getEmail()],
            [
                'name' => $user->getName(),
                'password' => $user->getPasswordHash(),
                'active' => $user->isActive(),
            ]
        );
    }

    /**
     * @param int $id
     * @return DomainUser|null
     */
    public function findById(int $id): ?DomainUser
    {
        $model = EloquentUser::find($id);
        if (!$model) {
            return null;
        }
        return new DomainUser($model->name, $model->email, $model->password);
    }
}
