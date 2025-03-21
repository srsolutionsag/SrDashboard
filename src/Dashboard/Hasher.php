<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\SrDashboard\Dashboard;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
trait Hasher
{
    public function hash(string $data): string
    {
        return bin2hex($data);
    }

    public function unhash(string $hashed_data): string
    {
        return hex2bin($hashed_data);
    }
}
