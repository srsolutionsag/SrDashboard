<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Dashboard;

use ILIAS\UI\Component\Input\Container\Filter\Filter;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
trait Hasher
{
    public function hash(string $data) : string
    {
        return bin2hex($data);
    }
    
    public function unhash(string $hashed_data) : string
    {
        return hex2bin($hashed_data);
    }
}
