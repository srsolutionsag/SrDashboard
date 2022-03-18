<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\ICommandClass;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardConfigGUI extends ilPluginConfigGUI implements ICommandClass
{
    /**
     * Forwards the request to @see ilSrConfigGUI and sets the
     * corresponding command.
     *
     * @param string $cmd
     * @throws ilCtrlException
     */
    public function performCommand($cmd) : void
    {
        global $DIC;

        if (strtolower(ilSrLifeCycleManagerDispatcher::class) === $DIC->ctrl()->getNextClass($this)) {
            // forward the request to the plugin dispatcher if it's ilCtrl's
            // next command class, because this means a further command class
            // is already provided.
            $DIC->ctrl()->forwardCommand(new ilSrLifeCycleManagerDispatcher());
        } else {
            // whenever ilCtrl's next class is not the plugin dispatcher the
            // request comes from ILIAS (ilAdministrationGUI) itself, in which
            // case the request is redirected to the plugins actual config GUI.
            $DIC->ctrl()->redirectByClass(
                [ilSrLifeCycleManagerDispatcher::class, ilSrConfigGUI::class],
                ilSrConfigGUI::CMD_INDEX
            );
        }
    }

}