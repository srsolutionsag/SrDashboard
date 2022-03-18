<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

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
     * @return string|null
     */
    public function getTitle() : ?string;

    /**
     * @param string $title
     * @return IConfig
     */
    public function setTitle(string $title) : IConfig;

    /**
     * @return array
     */
    public function getMetadataSet() : array;

    /**
     * @param array $set
     * @return IConfig
     */
    public function setMetadataSet(array $set) : IConfig;
}