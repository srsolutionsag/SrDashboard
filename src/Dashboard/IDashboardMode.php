<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Dashboard;

use ILIAS\UI\Component\ViewControl\Mode;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IDashboardMode extends IObjectFilterAware
{
    /**
     * @return Mode
     */
    public function getMode() : Mode;
}