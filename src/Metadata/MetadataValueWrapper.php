<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrDashboard\Metadata;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class MetadataValueWrapper
{
    /**
     * @param mixed|null $value
     */
    public function __construct(protected int $record_id, protected int $field_id, protected $value)
    {
    }

    public function getRecordId(): int
    {
        return $this->record_id;
    }

    public function getFieldId(): int
    {
        return $this->field_id;
    }

    /**
     * @return mixed|null
     */
    public function getValue()
    {
        return $this->value;
    }
}
