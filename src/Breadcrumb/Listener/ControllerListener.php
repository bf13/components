<?php

namespace BF13\Component\Breadcrumb\Listener;

use BF13\Component\Breadcrumb\Breadcrumb;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;

class ControllerListener
{
    protected $service;

    public function __construct(Breadcrumb $service)
    {
        $this->service = $service;
    }

    /**
     * @deprecated version
     *
     * @param ControllerEvent $event
     * @return void
     */
    public function onKernelController(ControllerEvent $event)
    {
        if (HttpKernelInterface::MAIN_REQUEST !== $event->getRequestType()) {

            return;
        }

        $data = $event->getController();

        $Controller = $data[0];

        $interface = 'BF13\Component\Breadcrumb\BreadcrumbControllerInterface';

        $interfaces = class_implements($Controller);

        if (in_array($interface, $interfaces)) {

            $activeRoute = $event->getRequest()->get('_route');

            $this->service->setActiveRoute($activeRoute);
        }
    }
}
