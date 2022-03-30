<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Metadata\MetadataValueWrapper;
use srag\Plugins\SrDashboard\Config\IConfig;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardMetadataRepository implements IMetadataRepository
{
    /**
     * @var IConfig
     */
    protected $config;

    /**
     * @param IConfig $config
     */
    public function __construct(IConfig $config)
    {
        $this->config = $config;
    }

    /**
     * @inheritdoc
     */
    public function getRecordsByTerm(string $term) : array
    {
        $query = "
            SELECT record_id as value, title as display, title as searchBy FROM adv_md_record 
                WHERE title like %s
                AND parent_obj IS NULL 
                AND active = 1 
            ;
        ";

        return $this->database->fetchAll(
            $this->database->queryF(
                $query,
                ['text'],
                [
                    '%' . htmlspecialchars($term) . '%',
                ]
            )
        );
    }

    /**
     * @inheritdoc
     */
    public function getPossibleFieldValues(array $objects) : array
    {
        $metadata = [];
        foreach ($objects as $object) {
            foreach ($this->getFieldValuesByObject((int) $object['obj_id']) as $value) {
                $metadata[] = $value;
            }
        }

        return $metadata;
    }

    /**
     * @inheritDoc
     */
    public function getFieldValuesByObject(int $obj_id) : array
    {
        $metadata_set = $this->config->getMetadataSet();
        $value_wrappers = [];

        /** @var $md_values ilAdvancedMDValues[] */
        $md_values = ilAdvancedMDValues::getInstancesForObjectId($obj_id);
        foreach ($md_values as $md_value) {
            // getInstancesForObjectId() doesn't READ the records from the
            // database (why I cannot tell, it's ridiculous).
            $md_value->read();

            /** @var $md_definitions ilAdvancedMDFieldDefinition[] */
            $md_definitions = $md_value->getDefinitions();
            foreach ($md_definitions as $md_definition) {
                $md_record_id = (int) $md_definition->getRecordId();
                if (!in_array($md_record_id, $metadata_set, true)) {
                    continue;
                }

                $md_adt = $md_definition->getADT();
                $value = $this->getAdtValue($md_adt);
                if (null !== $value) {
                    $value_wrappers[] = new MetadataValueWrapper(
                        $md_record_id,
                        $md_definition->getFieldId(),
                        $value
                    );
                }
            }
        }

        return $value_wrappers;
    }

    /**
     * @inheritDoc
     */
    public function getRecordIdsByObject(int $ref_id, string $type) : array
    {
        $md_record_ids = [];

        /** @var $md_records ilAdvancedMDRecord[] */
        $md_records = ilAdvancedMDRecord::_getSelectedRecordsByObject($type, $ref_id);
        foreach ($md_records as $md_record) {
            $md_record_ids[] = (int) $md_record->getRecordId();
        }

        return $md_record_ids;
    }

    /**
     * @param ilADT $field
     * @return mixed
     */
    protected function getAdtValue(ilADT $field)
    {
        switch (true) {
            case ($field instanceof ilADTText):
                return $field->getText();

            default:
                return null;
        }
    }
}