<?php declare(strict_types=1);

namespace App\Event;

readonly class UserCreated
{
    public function __construct(
        public int $no,
        public string $name,
    ) {}
}
