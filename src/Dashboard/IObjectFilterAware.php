<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Dashboard;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IObjectFilterAware
{
    /**
     * @param array<int, array<string, mixed>> $objects
     * @return array<int, array<string, mixed>>
     */
    public function filter(array $objects): array;
}
