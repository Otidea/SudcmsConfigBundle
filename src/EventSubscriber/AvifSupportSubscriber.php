<?php

namespace Otd\SudcmsConfigBundle\EventSubscriber;

use Otd\SudcmsConfigBundle\Service\AvifSupportDetector;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpFoundation\RequestStack;

class AvifSupportSubscriber implements EventSubscriberInterface
{
    private AvifSupportDetector $detector;
    private RequestStack $requestStack;

    public function __construct(AvifSupportDetector $detector, RequestStack $requestStack)
    {
        $this->detector = $detector;
        $this->requestStack = $requestStack;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            RequestEvent::class => 'onKernelRequest',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return;
        }

        $request->attributes->set('avif_supported', $this->detector->isSupported());
    }
}
