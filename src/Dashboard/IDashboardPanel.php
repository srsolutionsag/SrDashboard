<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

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
