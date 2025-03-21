<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\SrDashboard\Dashboard;

use ILIAS\UI\Component\Panel\Panel;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IDashboardPanel
{
    /**
     * @return Panel
     */
    public function getPanel(): Panel;
}
