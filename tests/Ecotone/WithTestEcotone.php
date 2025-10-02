<?php declare(strict_types=1);

namespace Tests\Ecotone;

use Ecotone\Lite\EcotoneLite;
use Ecotone\Lite\Test\FlowTestSupport;
use Ecotone\Messaging\Config\ServiceConfiguration;
use Ecotone\Messaging\Conversion\MediaType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Ecotone\MessagingChannel;

/**
 * @mixin KernelTestCase
 */
trait WithTestEcotone
{
    public const string SERVICE_NAME = 'test_service';

    private function bootstrapEcotoneLite(array $classes): FlowTestSupport
    {
        return EcotoneLite::bootstrapFlowTesting(
            classesToResolve: [
                EcotoneFlowTestConfiguration::class,
            ],
            containerOrAvailableServices: self::getContainer(),
            configuration: ServiceConfiguration::createWithDefaults()
                ->withEnvironment('test')
                ->withFailFast(true)
                ->withDefaultSerializationMediaType(MediaType::APPLICATION_JSON)
                ->withDefaultErrorChannel(MessagingChannel::Error->value)
                ->withConsumerMemoryLimit(512)
                ->withSkippedModulePackageNames([])
                ->withServiceName(self::SERVICE_NAME),
            configurationVariables: [
                'serviceName' => self::SERVICE_NAME,
            ],
            addInMemoryStateStoredRepository: false,
            addInMemoryEventSourcedRepository: false,
        )
            ->discardRecordedMessages()
        ;
    }
}
