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
    use SingletonTrait;

    /**
     * @return string
     */
    public function getPluginName() : string
    {
        return 'SrDashboard';
    }
    
    protected function afterUninstall()
    {
        global $DIC;
        $DIC->database()->dropTable('srdashboard_config', false);
    }
    
}
