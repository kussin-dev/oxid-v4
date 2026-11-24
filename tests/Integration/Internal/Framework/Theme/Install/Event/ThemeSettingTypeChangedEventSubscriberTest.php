<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidEsales\EshopCommunity\Tests\Integration\Internal\Framework\Theme\Install\Event;

use OxidEsales\EshopCommunity\Internal\Framework\Theme\Configuration\Dao\ThemeConfigurationDaoInterface;
use OxidEsales\EshopCommunity\Internal\Framework\Theme\Install\Event\ThemeSettingTypeChangedEventSubscriber;
use OxidEsales\EshopCommunity\Internal\Framework\Theme\Install\Service\ThemeConfigurationInstallerInterface;
use OxidEsales\EshopCommunity\Tests\ContainerTrait;
use OxidEsales\EshopCommunity\Tests\Integration\IntegrationTestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class ThemeSettingTypeChangedEventSubscriberTest extends IntegrationTestCase
{
    use ContainerTrait;

    private string $themePath;
    private string $themeId = 'testTheme';
    private int $shopId = 1;

    public function setUp(): void
    {
        parent::setUp();

        $this->themePath = realpath(__DIR__ . '/../Fixtures/testTheme');
    }

    public function testReinstallWritesMessageForSettingWithChangedType(): void
    {
        $installer = $this->get(ThemeConfigurationInstallerInterface::class);
        $installer->install($this->themePath);
        $this->changeStoredSettingType('testBoolSetting', 'str');
        $messages = [];
        $this->get(EventDispatcherInterface::class)->addSubscriber(
            new ThemeSettingTypeChangedEventSubscriber(function (string $message) use (&$messages): void {
                $messages[] = $message;
            })
        );

        $installer->install($this->themePath);

        $this->assertSame(
            [
                'Type of theme setting testBoolSetting in shop 1 changed from str to bool. ' .
                'Its value was replaced with the value from config.yaml.',
            ],
            $messages
        );
    }

    private function changeStoredSettingType(string $settingName, string $type): void
    {
        $dao = $this->get(ThemeConfigurationDaoInterface::class);
        $configuration = $dao->get($this->themeId, $this->shopId);
        foreach ($configuration->getThemeSettings() as $setting) {
            if ($setting->getName() === $settingName) {
                $setting->setType($type);
            }
        }
        $dao->save($configuration, $this->shopId);
    }
}
