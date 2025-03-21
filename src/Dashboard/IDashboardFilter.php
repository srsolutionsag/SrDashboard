<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Dashboard;

use ILIAS\UI\Component\Input\Container\Filter\Filter;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IDashboardFilter extends IObjectFilterAware
{
    /**
     * @return Filter
     */
    public function getFilter(): Filter;
}
