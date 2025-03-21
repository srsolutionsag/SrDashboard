<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use srag\Plugins\SrDashboard\Config\IConfigRepository;
use srag\Plugins\SrDashboard\Config\IConfig;
use srag\Plugins\SrDashboard\Config\Config;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardConfigRepository implements IConfigRepository
{
    /**
     * @param ilDBInterface $database
     */
    public function __construct(protected \ilDBInterface $database)
    {
    }

    /**
     * @inheritdoc
     */
    public function get(): IConfig
    {
        $query = "SELECT identifier, configuration FROM srdashboard_config;";

        $results = $this->database->fetchAll(
            $this->database->query($query)
        );

        $config = $this->empty();
        foreach ($results as $entry) {
            switch ($entry['identifier']) {
                case IConfig::CNF_TITLE:
                    $config->setTitle($entry['configuration']);
                    break;

                case IConfig::CNF_DEFAULT_FILTER:
                    $config->setDefaultFilter($entry['configuration']);
                    break;

                case IConfig::CNF_STORE_ACTIVE_FILTER_IN_SESSION:
                    $config->setStoreActiveFilterInSession((bool) $entry['configuration']);
                    break;

                case IConfig::CNF_METADATA_SET:
                    $config->setMetadataSet(
                        $this->stringToArray($entry['configuration'], true)
                    );
                    break;

                case IConfig::CNF_VISIBLE_TYPES:
                    $config->setVisibleObjectTypes(
                        $this->stringToArray($entry['configuration'])
                    );
                    break;

                case IConfig::CNF_UNCATEGORISED_LABEL:
                    $config->setUncategorisedLabel($entry['configuration']);
                    break;

                case IConfig::CNF_FILTER_CASE_SENSITIVE:
                    $config->setFilterCaseSensitive((bool) $entry['configuration']);
                    break;

                case IConfig::CNF_SHOW_FAVORITES_MODE:
                    $config->setShowFavoritesMode((int) $entry['configuration']);
                    break;
            }
        }

        return $config;
    }

    /**
     * There are no insert statements needed, since a default value should
     * always be added in dbupdate.php.
     *
     * @inheritdoc
     */
    public function store(IConfig $config): IConfig
    {
        $this->updateSingleConfig(IConfig::CNF_TITLE, $config->getTitle());
        $this->updateSingleConfig(IConfig::CNF_DEFAULT_FILTER, $config->getDefaultFilter());
        $this->updateSingleConfig(IConfig::CNF_STORE_ACTIVE_FILTER_IN_SESSION, $config->storeActiveFilterInSession());
        $this->updateSingleConfig(IConfig::CNF_METADATA_SET, $config->getMetadataSet());
        $this->updateSingleConfig(IConfig::CNF_VISIBLE_TYPES, $config->getVisibleObjectTypes());
        $this->updateSingleConfig(IConfig::CNF_UNCATEGORISED_LABEL, $config->getUncategorisedLabel());
        $this->updateSingleConfig(IConfig::CNF_FILTER_CASE_SENSITIVE, $config->isFilterCaseSensitive());
        $this->updateSingleConfig(IConfig::CNF_SHOW_FAVORITES_MODE, $config->getShowFavoritesMode());

        return $config;
    }

    /**
     * @inheritdoc
     */
    public function reset(IConfig $config): IConfig
    {
        $empty_config = $this->empty();
        if ($this->store($empty_config)) {
            return $empty_config;
        }

        return $config;
    }

    /**
     * @param string $identifier
     * @param string|array $configuration
     */
    protected function updateSingleConfig(string $identifier, $configuration): void
    {
        $query = "UPDATE srdashboard_config SET configuration = %s WHERE identifier = %s;";

        $configuration = (is_array($configuration)) ?
            $this->arrayToString($configuration) :
            $configuration;

        $this->database->manipulateF(
            $query,
            ['text', 'text'],
            [
                $configuration,
                $identifier,
            ]
        );
    }

    /**
     * @param string $string
     * @param bool   $is_int
     * @return array
     */
    protected function stringToArray(string $string, bool $is_int = false): array
    {
        if (empty($string)) {
            return [];
        }

        $array = explode(',', $string);

        if ($is_int) {
            return array_map('intval', $array);
        }

        return $array;
    }

    /**
     * @param array $array
     * @return string
     */
    protected function arrayToString(array $array): string
    {
        if (empty($array)) {
            return '';
        }

        return implode(',', $array);
    }

    /**
     * @return IConfig
     */
    protected function empty(): IConfig
    {
        return new Config([], [], null, false, null);
    }
}
