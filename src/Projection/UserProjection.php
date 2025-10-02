<?php declare(strict_types=1);

namespace App\Projection;

use App\Ecotone\MessagingChannel;
use App\Entity\User;
use App\Event\UserCreated;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Ecotone\EventSourcing\Attribute\Projection;
use Ecotone\Messaging\Attribute\Asynchronous;
use Ecotone\Modelling\Attribute\EventHandler;

#[Asynchronous(MessagingChannel::DB->value)]
#[Projection(name: self::TABLE, fromStreams: User::class)]
readonly class UserProjection
{
    public const string TABLE = 'user_projection';

    public function __construct(
        private Connection $connection,
    ) {}

    /**
     * @throws Exception
     */
    #[EventHandler(endpointId: 'id.user.create')]
    public function onTestCreate(UserCreated $event): void
    {
        $this->connection
            ->insert(self::TABLE, [
                'no' => $event->no,
                'name' => $event->name,
            ])
        ;
    }

}
