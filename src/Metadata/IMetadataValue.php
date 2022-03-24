<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Metadata;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IMetadataValue
{
    /**
     * @return mixed
     */
    public function getValue();
}