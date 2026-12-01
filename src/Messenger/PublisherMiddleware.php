<?php
/**
 * This disaster was designed by
 * @author Juan G. Rodríguez Carrión
 */
declare(strict_types=1);
namespace Pccomponentes\Amqp\Messenger;

use Pccomponentes\Amqp\Publisher\Publisher;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

class PublisherMiddleware implements MiddlewareInterface
{
    private $publisher;
    private $serializer;

    public function __construct(
        Publisher $publisher,
        MessageSerializer $serializer
    ) {
        $this->publisher = $publisher;
        $this->serializer = $serializer;
    }

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        $message = $envelope->getMessage();
        $this->publisher->send(
            $this->serializer->serialize($message),
            $this->serializer->routingKey($message)
        );

        return $stack->next()->handle($envelope, $stack);
    }
}
