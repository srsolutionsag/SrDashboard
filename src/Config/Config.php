<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Config;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class Config implements IConfig
{
    /**
     * @var string|null
     */
    protected $title;

    /**
     * @var array
     */
    protected $metadata_set;

    /**
     * @param array       $metadata_set
     * @param string|null $title
     */
    public function __construct(array $metadata_set, string $title = null)
    {
        $this->metadata_set = $metadata_set;
        $this->title = $title;
    }

    /**
     * @inheritdoc
     */
    public function getTitle() : ?string
    {
        return $this->title;
    }

    /**
     * @inheritdoc
     */
    public function setTitle(string $title) : IConfig
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function getMetadataSet() : array
    {
        return $this->metadata_set;
    }

    /**
     * @inheritdoc
     */
    public function setMetadataSet(array $set) : IConfig
    {
        $this->metadata_set = $set;
        return $this;
    }
}