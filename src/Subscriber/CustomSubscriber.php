<?php

namespace MyPlugin\Subscriber;

use MyPlugin\Service\ConfigService;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Shopware\Core\Content\Product\ProductEvents;
use Shopware\Core\System\SystemConfig\SystemConfigService;
class CustomSubscriber implements EventSubscriberInterface
{

    private SystemConfigService $systemConfigService;

    public function __construct(SystemConfigService $systemConfigService)
    {
        $this->systemConfigService = $systemConfigService;
    }


    public static function getSubscribedEvents(): array
    {
        return [
            ProductEvents::PRODUCT_LOADED_EVENT => 'onProductsLoaded'
        ];
    }


    public function onProductsLoaded(EntityLoadedEvent $event)
    {


        // Do something
        // E.g. work with the loaded entities: $event->getEntities()
        dump($event->getEntities());
    }



}