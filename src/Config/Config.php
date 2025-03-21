<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrDashboard\Config;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class Config implements IConfig
{
    public const FAVORITES_MODE_OFF = 0;
    public const FAVORITES_MODE_CORE = 1;

    /**
     * @param int[]       $metadata_set
     * @param string[]    $visible_obj_types
     * @param string|null $default_filter
     * @param bool        $store_active_filter_in_session
     * @param string|null $title
     */
    public function __construct(
        protected array $metadata_set,
        protected array $visible_obj_types = [],
        protected ?string $default_filter = null,
        protected bool $store_active_filter_in_session = false,
        protected ?string $title = null,
        protected ?string $uncategorised_label = null,
        protected bool $is_filter_case_sensitive = false,
        protected int $show_favorites_mode = self::FAVORITES_MODE_OFF
    ) {
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): IConfig
    {
        $this->title = $title;
        return $this;
    }

    public function getMetadataSet(): array
    {
        return $this->metadata_set;
    }

    public function setMetadataSet(array $set): IConfig
    {
        $this->metadata_set = $set;
        return $this;
    }

    public function getDefaultFilter(): ?string
    {
        return $this->default_filter;
    }

    public function setDefaultFilter(?string $filter): IConfig
    {
        $this->default_filter = $filter;
        return $this;
    }

    public function storeActiveFilterInSession(): bool
    {
        return $this->store_active_filter_in_session;
    }

    public function setStoreActiveFilterInSession(bool $store_active_filter_in_session): IConfig
    {
        $this->store_active_filter_in_session = $store_active_filter_in_session;
        return $this;
    }

    public function getVisibleObjectTypes(): array
    {
        return $this->visible_obj_types;
    }

    public function setVisibleObjectTypes(array $types): IConfig
    {
        $this->visible_obj_types = $types;
        return $this;
    }

    public function getUncategorisedLabel(): ?string
    {
        return $this->uncategorised_label;
    }

    public function setUncategorisedLabel(?string $label): IConfig
    {
        $this->uncategorised_label = $label;
        return $this;
    }

    public function isFilterCaseSensitive(): bool
    {
        return $this->is_filter_case_sensitive;
    }

    public function setFilterCaseSensitive(bool $is_case_sensitive): IConfig
    {
        $this->is_filter_case_sensitive = $is_case_sensitive;
        return $this;
    }

    public function setShowFavoritesMode(int $mode): IConfig
    {
        $this->show_favorites_mode = $mode;
        return $this;
    }

    public function getShowFavoritesMode(): int
    {
        return $this->show_favorites_mode;
    }
}
