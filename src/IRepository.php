<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\SrDashboard;

use srag\Plugins\SrDashboard\Config\IConfigRepository;
use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IRepository
{
    /**
     * @return IConfigRepository
     */
    public function config(): IConfigRepository;

    /**
     * @return IMetadataRepository
     */
    public function metadata(): IMetadataRepository;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getJoinedObjects(): array;
}
