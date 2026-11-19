<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidEsales\EshopCommunity\Internal\Framework\Theme\Event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * @deprecated
 */
class ThemeSettingTypeChangeCollector implements ThemeSettingTypeChangeCollectorInterface, EventSubscriberInterface
{
    /** @var ThemeSettingTypeChangedEvent[] */
    private array $typeChanges = [];

    public function collect(ThemeSettingTypeChangedEvent $event): void
    {
        $this->typeChanges[] = $event;
    }

    /**
     * @return ThemeSettingTypeChangedEvent[]
     */
    public function getTypeChanges(): array
    {
        return $this->typeChanges;
    }

    /**
     * @return string[]
     */
    public static function getSubscribedEvents(): array
    {
        return [ThemeSettingTypeChangedEvent::class => 'collect'];
    }
}
