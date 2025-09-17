<?php
declare(strict_types=1);

namespace App\Domain\User\ValueObject;

use InvalidArgumentException;

/**
 *
 */
class PasswordHash
{
    /**
     * @param string $hash
     */
    public function __construct(private string $hash)
    {
        if (empty($hash) || strlen($hash) < 20) {
            throw new InvalidArgumentException('Некорректный хэш');
        }
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->hash;
    }

    /**
     * @param string $plain
     * @return bool
     */
    public function verify(string $plain): bool
    {
        return password_verify($plain, $this->hash);
    }

    /**
     * @param string $plain
     * @return self
     */
    public static function fromPlain(string $plain): self
    {
        if (strlen($plain) < 8) {
            throw new InvalidArgumentException('Длина пароля должна быть не ментше 8 символов');
        }
        return new self(password_hash($plain, PASSWORD_BCRYPT));
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->hash;
    }
}
