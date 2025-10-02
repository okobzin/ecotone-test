<?php declare(strict_types=1);

namespace App\Entity;

use App\Command\CreateUser;
use App\Event\UserCreated;
use Ecotone\Modelling\Attribute\CommandHandler;
use Ecotone\Modelling\Attribute\EventSourcingHandler;
use Ecotone\Modelling\Attribute\Identifier;
use Ecotone\Modelling\WithAggregateVersioning;

class User
{
    use WithAggregateVersioning;


    #[Identifier]
    private int $no;
    private string $name;

    /**
     * @return UserCreated[]
     */
    #[CommandHandler]
    public static function create(CreateUser $command): array
    {
        return [new UserCreated($command->no, $command->name)];
    }

    #[EventSourcingHandler]
    public function applyCreated(UserCreated $event): void
    {
        $this->no = $event->no;
        $this->name = $event->name;
    }
}
