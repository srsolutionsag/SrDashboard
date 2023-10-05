<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

require_once __DIR__ . '/../vendor/autoload.php';

use srag\Plugins\SrDashboard\Util\SingletonTrait;
use srag\Plugins\SrDashboard\ITranslator;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardPlugin extends ilUserInterfaceHookPlugin implements ITranslator
{
    private static ?ilSrDashboardPlugin $instance = null;
    
    public static function getInstance() : self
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
    public function getPluginName() : string
    {
        return 'SrDashboard';
    }
    
    protected function afterUninstall() : void
    {
        global $DIC;
        $DIC->database()->dropTable('srdashboard_config', false);
    }
    
}
