<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Metadata;

use ilAdvancedMDRecord;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IMetadataRepository
{
    /**
     * @param string $term
     * @return ilAdvancedMDRecord[]
     */
    public function getRecordsByTerm(string $term) : array;

    /**
     * @param array $objects
     * @return MetadataValueWrapper[]
     */
    public function getPossibleFieldValues(array $objects) : array;

    /**
     * @param int $obj_id
     * @return MetadataValueWrapper[]
     */
    public function getFieldValuesByObject(int $obj_id) : array;

    /**
     * @return <int Field-ID, string Title>
     */
    public function getFieldsAsArray() : array;
}
