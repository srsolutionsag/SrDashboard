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
interface IConfig
{
    /**
     * @var string config identifier for custom dashboard titles.
     */
    public const CNF_TITLE = 'title';

    /**
     * @var string config identifier for metadata considered by the filters.
     */
    public const CNF_METADATA_SET = 'metadata_set';

    /**
     * @var string config identifier for visible object types considered by the dashboard.
     */
    public const CNF_VISIBLE_TYPES = 'visible_obj_types';

    /**
     * @var string config identifier the default filter that is active on the dashboard.
     */
    public const CNF_DEFAULT_FILTER = 'default_filter';

    /**
     * @var string config identifier for whether the active filter shall be stored in the session.
     */
    public const CNF_STORE_ACTIVE_FILTER_IN_SESSION = 'store_active_filter_in_session';

    /**
     * @var string config identifier for the label of uncategorsied category.
     */
    public const CNF_UNCATEGORISED_LABEL = 'uncategorised_label';

    /**
     * @var string config identifier for whether ilSrDashboardFilter should filter case-sensitive.
     */
    public const CNF_FILTER_CASE_SENSITIVE = 'filter_case_sensitive';

    /**
     * @var string config identifier for whether ilSrDashboardFilter should filter case-sensitive.
     */
    public const CNF_SHOW_FAVORITES_MODE = 'show_favorites_mode';

    /**
     * @return string|null
     */
    public function getTitle(): ?string;

    /**
     * @param string|null $title
     * @return IConfig
     */
    public function setTitle(?string $title): IConfig;

    /**
     * @return int[]
     */
    public function getMetadataSet(): array;

    /**
     * @param int[] $set
     * @return IConfig
     */
    public function setMetadataSet(array $set): IConfig;

    /**
     * @return string|null
     */
    public function getDefaultFilter(): ?string;

    /**
     * @param string|null $filter
     * @return IConfig
     */
    public function setDefaultFilter(?string $filter): IConfig;

    /**
     * @return bool
     */
    public function storeActiveFilterInSession(): bool;

    /**
     * @param bool $store_active_filter_in_session
     * @return IConfig
     */
    public function setStoreActiveFilterInSession(bool $store_active_filter_in_session): IConfig;

    /**
     * @return array
     */
    public function getVisibleObjectTypes(): array;

    /**
     * @param array $types
     * @return IConfig
     */
    public function setVisibleObjectTypes(array $types): IConfig;

    public function getUncategorisedLabel(): ?string;

    public function setUncategorisedLabel(?string $label): IConfig;

    public function isFilterCaseSensitive(): bool;

    public function setFilterCaseSensitive(bool $is_case_sensitive): IConfig;

    public function setShowFavoritesMode(int $mode): IConfig;

    public function getShowFavoritesMode(): int;
}
