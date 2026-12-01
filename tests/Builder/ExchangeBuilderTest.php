<?php
/**
 * This disaster was designed by
 * @author Juan G. Rodríguez Carrión
 */
declare(strict_types=1);
namespace Pccomponentes\Amqp\Tests\Builder;

use Pccomponentes\Amqp\Builder\ExchangeBuilder;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Wire\AMQPTable;
use PHPUnit\Framework\TestCase;

class ExchangeBuilderTest extends TestCase
{
    private $channel;

    public function setUp(): void
    {
        $this->channel = $this->getMockBuilder(AMQPChannel::class)
            ->disableOriginalConstructor()
            ->getMock();
        $this->channel
           ->method('exchange_declare')
           ->will(
               $this->returnCallback(function () {
                return \func_get_args();
               })
           );
    }

    /**
     * @test
     */
    public function happyPath()
    {
        $builder = new ExchangeBuilder('example', ExchangeBuilder::TYPE_FANOUT);
        $builder
            ->durable()
            ->autoDelete()
            ->wait()
            ->passive()
            ->alternateExchange('alternate_exchange_name')
            ->internal();

        $returned = $builder->build($this->channel);
        $this->assertEquals(
            [
                'example',
                'fanout',
                true,
                true,
                true,
                true,
                false,
                new AMQPTable([
                    'alternate-exchange' => 'alternate_exchange_name'
                ]),
                null
            ],
            $returned
        );
    }

    /**
     * @test
     */
    public function acceptsCustomExchangeType()
    {
        $builder = new ExchangeBuilder('example', 'x-delayed-message');

        $this->assertSame('x-delayed-message', $builder->build($this->channel)[1]);
    }
}
