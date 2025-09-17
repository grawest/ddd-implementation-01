<?php
declare(strict_types=1);

namespace App\Domain\User\Entity;

use App\Domain\User\ValueObject\Email;
use App\Domain\User\ValueObject\UserName;
use App\Domain\User\ValueObject\PasswordHash;
use InvalidArgumentException;

/**
 *
 */
class User
{
    /**
     * @var UserName
     */
    private UserName $name;
    /**
     * @var Email
     */
    private Email $email;
    /**
     * @var PasswordHash
     */
    private PasswordHash $passwordHash;
    /**
     * @var bool
     */
    private bool $active = false;

    /**
     * @param UserName $name
     * @param Email $email
     * @param PasswordHash $passwordHash
     */
    public function __construct(UserName $name, Email $email, PasswordHash $passwordHash)
    {
        $this->name = $name;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
    }

    /**
     * @return void
     */
    public function activate(): void
    {
        if ($this->active) {
            throw new InvalidArgumentException('Пользователь уже активен.');
        }
        $this->active = true;
    }

    /**
     * @return void
     */
    public function deactivate(): void
    {
        if (!$this->active) {
            throw new InvalidArgumentException('Пользователь уже не активен.');
        }
        $this->active = false;
    }

    /**
     * @param Email $newEmail
     * @return void
     */
    public function changeEmail(Email $newEmail): void
    {
        if ($this->email->equals($newEmail)) {
            throw new InvalidArgumentException('Новый адрес электронной почты должен отличаться.');
        }
        $this->email = $newEmail;
    }

    /**
     * @param UserName $newName
     * @return void
     */
    public function rename(UserName $newName): void
    {
        $this->name = $newName;
    }

    /**
     * @param string $oldPassword
     * @param string $newPassword
     * @return void
     */
    public function changePassword(string $oldPassword, string $newPassword): void
    {
        if (!$this->passwordHash->verify($oldPassword)) {
            throw new InvalidArgumentException('Старый пароль введен неверно.');
        }
        $this->passwordHash = PasswordHash::fromPlain($newPassword);
    }

    /**
     * @return UserName
     */
    public function getName(): UserName
    {
        return $this->name;
    }

    /**
     * @return Email
     */
    public function getEmail(): Email
    {
        return $this->email;
    }

    /**
     * @return PasswordHash
     */
    public function getPasswordHash(): PasswordHash
    {
        return $this->passwordHash;
    }

    /**
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->active;
    }
}
