<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Metadata;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IMetadataRepository
{
    /**
     * @param int    $ref_id
     * @param string $obj_type
     * @return IMetadataValue[]
     */
    public function getMetadataByObject(int $ref_id, string $obj_type) : array;

    /**
     * @param string $term
     * @return array
     */
    public function getMetadataByTerm(string $term) : array;
}