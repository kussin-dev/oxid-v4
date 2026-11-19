<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidEsales\EshopCommunity\Tests\Unit\Internal\Framework\Theme\Command;

use OxidEsales\EshopCommunity\Internal\Framework\Module\Cache\ModuleCacheServiceInterface;
use OxidEsales\EshopCommunity\Internal\Framework\Templating\Cache\TemplateCacheServiceInterface;
use OxidEsales\EshopCommunity\Internal\Framework\Theme\Command\ThemeActivateCommand;
use OxidEsales\EshopCommunity\Internal\Framework\Theme\Event\ThemeSettingTypeChangeCollectorInterface;
use OxidEsales\EshopCommunity\Internal\Framework\Theme\Event\ThemeSettingTypeChangedEvent;
use OxidEsales\EshopCommunity\Internal\Transition\Adapter\ShopAdapterInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class ThemeActivateCommandTest extends TestCase
{
    public function testShowsWarningForSettingWithChangedType(): void
    {
        $shopAdapter = $this->createStub(ShopAdapterInterface::class);
        $shopAdapter->method('themeExists')->willReturn(true);

        $typeChangeCollector = $this->createStub(ThemeSettingTypeChangeCollectorInterface::class);
        $typeChangeCollector->method('getTypeChanges')->willReturn([
            new ThemeSettingTypeChangedEvent(1, 'testTheme', 'someSetting', 'bool', 'select'),
        ]);

        $commandTester = new CommandTester(new ThemeActivateCommand(
            $shopAdapter,
            $this->createStub(TemplateCacheServiceInterface::class),
            $this->createStub(ModuleCacheServiceInterface::class),
            $typeChangeCollector
        ));

        $commandTester->execute(['theme-id' => 'testTheme']);

        $this->assertStringContainsString(
            '"someSetting" changed from "bool" to "select"',
            $commandTester->getDisplay()
        );
    }
}
