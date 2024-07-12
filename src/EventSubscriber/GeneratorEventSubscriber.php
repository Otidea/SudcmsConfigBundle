<?php

namespace Otd\SudcmsConfigBundle\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class GeneratorEventSubscriber implements EventSubscriberInterface
{

    public static function getSubscribedEvents(): array
    {
        $events[KernelEvents::RESPONSE][] = ['RemoveXGenerator', -10];
        return $events;
    }

    /**
     * @description Supprime l'entête X-Generator afin de ne pas exposer la version de Sulu utilisée
     */
    public function RemoveXGenerator(ResponseEvent $event): void
    {
        $response = $event->getResponse();
        $response->headers->remove('X-Generator');
    }

}
