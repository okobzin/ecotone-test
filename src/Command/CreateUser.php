<?php declare(strict_types=1);

namespace App\Command;

readonly class CreateUser
{
    public function __construct(
        public int $no,
        public string $name,
    ) {}
}
