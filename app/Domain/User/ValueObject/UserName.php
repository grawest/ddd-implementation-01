<?php
declare(strict_types=1);

namespace App\Domain\User\ValueObject;

use InvalidArgumentException;

/**
 *
 */
class UserName
{
    /**
     * @param string $value
     */
    public function __construct(private string $value)
    {
        if (mb_strlen($value) < 2) {
            throw new InvalidArgumentException('Длина имени должна быть не меньше 2 символов');
        }
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
