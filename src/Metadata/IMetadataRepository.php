<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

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
    public function getRecordsByTerm(string $term): array;

    /**
     * @param array $objects
     * @return MetadataValueWrapper[]
     */
    public function getPossibleFieldValues(array $objects): array;

    /**
     * @param int $obj_id
     * @return MetadataValueWrapper[]
     */
    public function getFieldValuesByObject(int $obj_id): array;

    /**
     * @return <int Field-ID, string Title>
     */
    public function getFieldsAsArray(): array;
}
