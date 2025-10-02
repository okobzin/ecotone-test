<?php declare(strict_types=1);

namespace Tests;

use App\Converter\CombinedFeeConverter;
use App\Ecotone\MessagingChannel;
use App\Entity\User;
use App\Projection\UserProjection;
use Ecotone\Lite\EcotoneLite;
use Ecotone\Lite\Test\FlowTestSupport;
use Ecotone\Messaging\Config\ServiceConfiguration;
use Ecotone\Messaging\Conversion\MediaType;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Tests\Ecotone\EcotoneFlowTestConfiguration;

#[CoversClass(UserProjection::class)]
class UserProjectionTest extends KernelTestCase
{
    private FlowTestSupport $ecotone;

    protected function setUp(): void
    {
        parent::setUp();


        $this->ecotone = EcotoneLite::bootstrapFlowTesting(
            classesToResolve: [
                EcotoneFlowTestConfiguration::class,
                User::class,
                UserProjection::class,
                CombinedFeeConverter::class,
            ],
            containerOrAvailableServices: self::getContainer(),
            configuration: ServiceConfiguration::createWithDefaults()
                ->withEnvironment('test')
                ->withFailFast(true)
                ->withDefaultSerializationMediaType(MediaType::APPLICATION_JSON)
                ->withDefaultErrorChannel(MessagingChannel::Error->value)
                ->withConsumerMemoryLimit(512)
                ->withSkippedModulePackageNames([])
                ->withServiceName('test_service'),
            addInMemoryStateStoredRepository: false,
            addInMemoryEventSourcedRepository: false,
        )
            ->discardRecordedMessages()
        ;
    }


    public function test(): void
    {
        self::assertTrue(true);
    }

}
