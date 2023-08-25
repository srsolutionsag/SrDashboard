<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Config;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class Config implements IConfig
{
    public const FAVORITES_MODE_OFF = 0;
    public const FAVORITES_MODE_CORE = 1;

    /**
     * @var string|null
     */
    protected $title;

    /**
     * @var int[]
     */
    protected $metadata_set;

    /**
     * @var string|null
     */
    protected $default_filter;

    /**
     * @var bool
     */
    protected $store_active_filter_in_session;

    /**
     * @var string[]
     */
    protected $visible_obj_types;

    /**
     * @var string|null
     */
    protected $uncategorised_label;

    /**
     * @var bool
     */
    protected $is_filter_case_sensitive;

    /**
     * @var int
     */
    protected $show_favorites_mode = self::FAVORITES_MODE_OFF;

    /**
     * @param int[]       $metadata_set
     * @param string[]    $visible_obj_types
     * @param string|null $default_filter
     * @param bool $store_active_filter_in_session
     * @param string|null $title
     */
    public function __construct(
        array $metadata_set,
        array $visible_obj_types = [],
        string $default_filter = null,
        bool $store_active_filter_in_session = false,
        string $title = null,
        string $uncategorised_label = null,
        bool $is_filter_case_sensitive = false,
        int $show_favorites_mode = self::FAVORITES_MODE_OFF
    ) {
        $this->title = $title;
        $this->metadata_set = $metadata_set;
        $this->default_filter = $default_filter;
        $this->store_active_filter_in_session = $store_active_filter_in_session;
        $this->visible_obj_types = $visible_obj_types;
        $this->uncategorised_label = $uncategorised_label;
        $this->is_filter_case_sensitive = $is_filter_case_sensitive;
        $this->show_favorites_mode = $show_favorites_mode;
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
    public function setTitle(?string $title) : IConfig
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

    /**
     * @inheritDoc
     */
    public function getDefaultFilter() : ?string
    {
        return $this->default_filter;
    }

    /**
     * @inheritDoc
     */
    public function setDefaultFilter(?string $filter) : IConfig
    {
        $this->default_filter = $filter;
        return $this;
    }

    public function storeActiveFilterInSession() : bool
    {
        return $this->store_active_filter_in_session;
    }

    public function setStoreActiveFilterInSession(bool $store_active_filter_in_session) : IConfig
    {
        $this->store_active_filter_in_session = $store_active_filter_in_session;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getVisibleObjectTypes() : array
    {
        return $this->visible_obj_types;
    }

    /**
     * @inheritDoc
     */
    public function setVisibleObjectTypes(array $types) : IConfig
    {
        $this->visible_obj_types = $types;
        return $this;
    }

    public function getUncategorisedLabel() : ?string
    {
        return $this->uncategorised_label;
    }

    public function setUncategorisedLabel(?string $label) : IConfig
    {
        $this->uncategorised_label = $label;
        return $this;
    }

    public function isFilterCaseSensitive() : bool
    {
        return $this->is_filter_case_sensitive;
    }

    public function setFilterCaseSensitive(bool $is_case_sensitive) : IConfig
    {
        $this->is_filter_case_sensitive = $is_case_sensitive;
        return $this;
    }

    public function setShowFavoritesMode(int $mode) : IConfig
    {
        $this->show_favorites_mode = $mode;
        return $this;
    }

    public function getShowFavoritesMode() : int
    {
        return $this->show_favorites_mode;
    }
}
