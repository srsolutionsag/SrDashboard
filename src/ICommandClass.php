<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface ICommandClass
{
    /**
     * @return void|string
     */
    public function executeCommand();
}
