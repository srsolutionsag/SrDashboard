<?php

declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Metadata;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class MetadataValueWrapper
{
    /**
     * @var int
     */
    protected $record_id;

    /**
     * @var int
     */
    protected $field_id;

    /**
     * @var mixed|null
     */
    protected $value;

    /**
     * @param int        $record_id
     * @param int        $field_id
     * @param mixed|null $value
     */
    public function __construct(int $record_id, int $field_id, $value)
    {
        $this->record_id = $record_id;
        $this->field_id = $field_id;
        $this->value = $value;
    }

    /**
     * @return int
     */
    public function getRecordId(): int
    {
        return $this->record_id;
    }

    /**
     * @return int
     */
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
