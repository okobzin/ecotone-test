<?php declare(strict_types=1);

namespace Tests\Ecotone;

use App\Ecotone\MessagingChannel;
use Ecotone\Dbal\Configuration\DbalConfiguration;
use Ecotone\Dbal\DbalBackedMessageChannelBuilder;
use Ecotone\JMSConverter\JMSConverterConfiguration;
use Ecotone\Messaging\Attribute\ServiceContext;

class EcotoneFlowTestConfiguration
{
    #[ServiceContext]
    public function dbalConfiguration(): DbalConfiguration
    {
        return DbalConfiguration::createForTesting()
            ->withDoctrineORMRepositories(true, relatedClasses: [])
            ->withFlushWhenPersisting(true)
            ->withTransactionOnCommandBus(true)
            ->withTransactionOnAsynchronousEndpoints(true)
            ;
    }


    #[ServiceContext]
    public function dbalChannel(): DbalBackedMessageChannelBuilder
    {
        return DbalBackedMessageChannelBuilder::create(MessagingChannel::DB->value);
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
