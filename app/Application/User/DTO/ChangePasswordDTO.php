<?php
declare(strict_types=1);

namespace App\Application\User\DTO;

/**
 *
 */
class ChangePasswordDTO
{
    /**
     * @param int $id
     * @param string $old_password
     * @param string $new_password
     */
    public function __construct(
        public readonly int $id,
        public readonly string $old_password,
        public readonly string $new_password
    ) {}
}
