<?php declare(strict_types=1);

namespace App\Ecotone;

use Doctrine\ORM\OptimisticLockException;
use Ecotone\Amqp\Distribution\AmqpDistributedBusConfiguration;
use Ecotone\AnnotationFinder\Attribute\Environment;
use Ecotone\Dbal\Configuration\DbalConfiguration;
use Ecotone\Dbal\DbalBackedMessageChannelBuilder;
use Ecotone\EventSourcing\EventSourcingConfiguration;
use Ecotone\JMSConverter\JMSConverterConfiguration;
use Ecotone\Messaging\Attribute\ServiceContext;
use Ecotone\Messaging\Config\ServiceConfiguration;
use Ecotone\Messaging\Handler\Recoverability\ErrorHandlerConfiguration;
use Ecotone\Messaging\Handler\Recoverability\RetryTemplateBuilder;
use Ecotone\Messaging\Support\ConcurrencyException;
use Ecotone\Modelling\Config\InstantRetry\InstantRetryConfiguration;
use Ecotone\SymfonyBundle\Config\SymfonyConnectionReference;

class EcotoneConfiguration
{
    #[ServiceContext]
    #[Environment(['dev', 'prod'])]
    public function serviceConfiguration(): ServiceConfiguration
    {
        return ServiceConfiguration::createWithDefaults()
            ->withEnvironment('prod')
        ;
    }

    #[ServiceContext]
    public function dbalChannel(): DbalBackedMessageChannelBuilder
    {
        return DbalBackedMessageChannelBuilder::create(MessagingChannel::DB->value);
    }

    #[ServiceContext]
    public function distributedPublisher(): AmqpDistributedBusConfiguration
    {
        return AmqpDistributedBusConfiguration::createPublisher()
            ->withDefaultPersistentDelivery(true)
        ;
    }

    #[ServiceContext]
    public function distributedConsumer(): AmqpDistributedBusConfiguration
    {
        return AmqpDistributedBusConfiguration::createConsumer()
            ->withDefaultPersistentDelivery(true)
        ;
    }

    #[ServiceContext]
    public function eventSourcingConfiguration(): EventSourcingConfiguration
    {
        return EventSourcingConfiguration::createWithDefaults()
            ->withInitializeEventStoreOnStart(false)
            ->withPartitionStreamPersistenceStrategy()
        ;
    }

    /**
     * @return object[]
     */
    #[ServiceContext]
    public function dbalConfiguration(): array
    {
        return [
            DbalConfiguration::createWithDefaults()
                ->withDoctrineORMRepositories(true)
                ->withDeduplication(expirationTime: 2 * 86400 * 1000),
            SymfonyConnectionReference::defaultManagerRegistry('main'),
        ];
    }

    #[ServiceContext]
    #[Environment(['local', 'dev', 'prod'])]
    public function errorConfiguration(int $initialDelay, int $multiplier, int $maxAttempts): ErrorHandlerConfiguration
    {
        return ErrorHandlerConfiguration::createWithDeadLetterChannel(
            errorChannelName: MessagingChannel::Error->value,
            delayedRetryTemplate: RetryTemplateBuilder::exponentialBackoff($initialDelay, $multiplier)
                ->maxRetryAttempts($maxAttempts),
            deadLetterChannel: MessagingChannel::DeadLetter->value,
        );
    }

    #[ServiceContext]
    #[Environment(['local', 'dev', 'prod'])]
    public function instantRetries(): InstantRetryConfiguration
    {
        return InstantRetryConfiguration::createWithDefaults()
            ->withCommandBusRetry(
                isEnabled: true,
                retryExceptions: [
                    ConcurrencyException::class,
                    OptimisticLockException::class,
                ],
            )
        ;
    }

    #[ServiceContext]
    public function jmsConfiguration(): JMSConverterConfiguration
    {
        return JMSConverterConfiguration::createWithDefaults()
            ->withDefaultNullSerialization(true)
            ->withDefaultEnumSupport(true)
        ;
    }
}
