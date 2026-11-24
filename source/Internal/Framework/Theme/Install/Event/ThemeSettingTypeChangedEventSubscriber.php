<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidEsales\EshopCommunity\Internal\Framework\Theme\Install\Event;

use Closure;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

readonly class ThemeSettingTypeChangedEventSubscriber implements EventSubscriberInterface
{
    public function __construct(private Closure $write)
    {
    }

    public function writeMessage(ThemeSettingTypeChangedEvent $event): void
    {
        ($this->write)(sprintf(
            'Type of theme setting %s in shop %d changed from %s to %s. ' .
            'Its value was replaced with the value from config.yaml.',
            $event->getSettingName(),
            $event->getShopId(),
            $event->getPreviousType(),
            $event->getType()
        ));
    }

    /**
     * @return string[]
     */
    public static function getSubscribedEvents(): array
    {
        return [ThemeSettingTypeChangedEvent::class => 'writeMessage'];
    }
}
