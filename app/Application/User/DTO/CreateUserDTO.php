<?php
declare(strict_types=1);

namespace App\Application\User\DTO;

/**
 *
 */
class CreateUserDTO
{
    /**
     * @param string $name
     * @param string $email
     * @param string $password
     */
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password
    ) {}
}
