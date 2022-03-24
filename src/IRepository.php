<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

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
    public function config() : IConfigRepository;

    /**
     * @return IMetadataRepository
     */
    public function metadata() : IMetadataRepository;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getJoinedObjects() : array;
}