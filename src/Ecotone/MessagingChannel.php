<?php declare(strict_types=1);

namespace App\Ecotone;

enum MessagingChannel: string
{
    case DB = 'db';
    case DeadLetter = 'dbal_dead_letter';
    case Error = 'error';
}
