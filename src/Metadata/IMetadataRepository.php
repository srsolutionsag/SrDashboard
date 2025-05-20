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
     * @return ilAdvancedMDRecord[]
     */
    public function getRecordsByTerm(string $term): array;

    /**
     * @return MetadataValueWrapper[]
     */
    public function getPossibleFieldValues(array $objects): array;

    /**
     * @return MetadataValueWrapper[]
     */
    public function getFieldValuesByObject(int $obj_id): array;

    /**
     * @return <int Field-ID, string Title>
     */
    public function getFieldsAsArray(): array;
}
