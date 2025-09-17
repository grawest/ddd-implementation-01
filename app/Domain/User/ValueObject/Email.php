<?php
declare(strict_types=1);

namespace App\Domain\User\ValueObject;

use InvalidArgumentException;

/**
 *
 */
class Email
{
    /**
     * @param string $value
     */
    public function __construct(private string $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Некорректный формат адреса электронной почты.');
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
     * @param Email $other
     * @return bool
     */
    public function equals(Email $other): bool
    {
        return strtolower($this->value) === strtolower($other->value());
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
