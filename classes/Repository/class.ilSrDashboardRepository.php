<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Config\IConfigRepository;
use srag\Plugins\SrDashboard\IRepository;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardRepository implements IRepository
{
    protected \ilSrDashboardConfigRepository $config_repository;

    protected \ilSrDashboardMetadataRepository $metadata_repository;

    /**
     * @param ilPDSelectedItemsBlockMembershipsProvider $provider
     * @param ilDBInterface                             $database
     */
    public function __construct(
        protected \ilPDSelectedItemsBlockMembershipsProvider $provider,
        ilDBInterface $database
    ) {
        $this->config_repository = new ilSrDashboardConfigRepository($database);
        $this->metadata_repository = new ilSrDashboardMetadataRepository(
            $this->config()->get(),
            $database
        );
    }

    /**
     * @inheritDoc
     */
    public function config(): IConfigRepository
    {
        return $this->config_repository;
    }

    /**
     * @inheritDoc
     */
    public function metadata(): IMetadataRepository
    {
        return $this->metadata_repository;
    }

    /**
     * @inheritdoc
     */
    public function getJoinedObjects(): array
    {
        return $this->provider->getItems(
            $this->config()->get()->getVisibleObjectTypes()
        );
    }
}
