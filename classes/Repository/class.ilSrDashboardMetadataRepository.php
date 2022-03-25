<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Metadata\IMetadataValue;
use srag\Plugins\SrDashboard\Metadata\MetadataValue;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardMetadataRepository implements IMetadataRepository
{
    /**
     * @var array<int, IMetadataValue[]>
     */
    protected static $cache = [];

    /**
     * @inheritDoc
     */
    public function getMetadataByObject(int $ref_id, string $obj_type) : array
    {
        if (isset(self::$cache[$ref_id])) {
            return self::$cache[$ref_id];
        }

        $obj_id = ilObject::_lookupObjectId($ref_id);
        $metadata = [];

        $adt_factory = ilADTFactory::getInstance();
        foreach ($this->getRecords($ref_id, $obj_type) as $record) {
            foreach ($this->getRecordDefinitions((int) $record->getRecordId(), $obj_id) as $definition) {
                try {
                    $bridge = $adt_factory->getPresentationBridgeForInstance(
                        $definition->getADT()
                    );
                } catch (Exception $e) {
                    continue;
                }

                $metadata[] = new MetadataValue(
                    // I don't really know if we are supposed to use this,
                    // but other than this there is not a unique "getValue"
                    // method over all definitions.
                    $bridge->getHTML()
                );
            }
        }

        self::$cache[$ref_id] = $metadata;

        return $metadata;
    }

    /**
     * @inheritDoc
     */
    public function getMetadataByTerm(string $term) : array
    {
        return [];
    }

    /**
     * @param int $record_id
     * @param int $obj_id
     * @return ilAdvancedMDFieldDefinition[]
     */
    protected function getRecordDefinitions(int $record_id, int $obj_id) : array
    {
        $record_values = new ilAdvancedMDValues($record_id, $obj_id);
        $record_values->read();

        return $record_values->getDefinitions();
    }

    /**
     * @return ilAdvancedMDRecord[]
     */
    protected function getRecords(int $ref_id, string $obj_type) : array
    {
        return ilAdvancedMDRecord::_getSelectedRecordsByObject($obj_type, $ref_id);
    }
}