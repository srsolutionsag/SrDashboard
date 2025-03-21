<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use srag\Plugins\SrDashboard\ITranslator;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardPlugin extends ilUserInterfaceHookPlugin implements ITranslator
{
    private static ?ilSrDashboardPlugin $instance = null;

    public static function getInstance(): self
    {
        if (!self::$instance instanceof self) {
            global $DIC;
            // ILIAS 8
            if (isset($DIC['component.factory']) && $DIC['component.factory'] instanceof ilComponentFactory) {
                $component_factory = $DIC['component.factory'];
                self::$instance = $component_factory->getPlugin('srdashboard');
            } // ILIAS 7
            else {
                self::$instance = new self();
            }
        }

        return self::$instance;
    }

    /**
     * @return string
     */
    #[\Override]
    public function getPluginName(): string
    {
        return 'SrDashboard';
    }

    protected function afterUninstall(): void
    {
        global $DIC;
        $DIC->database()->dropTable('srdashboard_config', false);
    }

}
