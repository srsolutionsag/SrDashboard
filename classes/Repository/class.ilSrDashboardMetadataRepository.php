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
     * @var ilDBInterface
     */
    protected $database;

    /**
     * @param IConfig       $config
     * @param ilDBInterface $database
     */
    public function __construct(IConfig $config, ilDBInterface $database)
    {
        $this->config = $config;
        $this->database = $database;
    }

    /**
     * @inheritdoc
     */
    public function getRecordsByTerm(string $term) : array
    {
        $query = "
            SELECT DISTINCT(vals.field_id) as value, field.title as display, field.title as searchBy 
                FROM adv_md_values_ltext AS vals
                LEFT JOIN adv_md_field_int AS field ON field.field_id = vals.field_id
                WHERE field.title like %s
                AND vals.disabled = 0 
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
                $md_record_id = (int) $md_definition->getFieldId();
                if (!in_array($md_record_id, $metadata_set, true)) {
                    continue;
                }

                $md_adt = $md_definition->getADT();
                $value = $this->getAdtValue($md_adt);
                if (null !== $value && '' !== $value) {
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

    public function getFieldsAsArray() : array
    {
        $query = "
            SELECT
                field_id,
                adv_mdf_definition.title as field_name,
                adv_md_record.title as record_name,
                CONCAT( adv_md_record.title, ': ',adv_mdf_definition.title) as field_record_name
            FROM adv_mdf_definition
            LEFT JOIN adv_md_record ON adv_mdf_definition.record_id = adv_md_record.record_id
            WHERE adv_md_record.active = 1 AND adv_md_record.title IS NOT NULL AND adv_md_record.title != '';
        ";
        $result = $this->database->query($query);
        $fields = [];
        while ($row = $this->database->fetchAssoc($result)) {
            $fields[(int) $row['field_id']] = $row['field_record_name'];
        }

        return $fields;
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
