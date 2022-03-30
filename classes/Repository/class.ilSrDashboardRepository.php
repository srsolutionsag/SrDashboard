<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Config\IConfigRepository;
use srag\Plugins\SrDashboard\IRepository;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardRepository implements IRepository
{
    /**
     * @var IConfigRepository
     */
    protected $config_repository;

    /**
     * @var IMetadataRepository
     */
    protected $metadata_repository;

    /**
     * @var ilPDSelectedItemsBlockMembershipsProvider
     */
    protected $provider;

    /**
     * @param ilPDSelectedItemsBlockMembershipsProvider $provider
     * @param ilDBInterface                             $database
     */
    public function __construct(
        ilPDSelectedItemsBlockMembershipsProvider $provider,
        ilDBInterface $database
    ) {
        $this->provider = $provider;
        $this->config_repository = new ilSrDashboardConfigRepository($database);
        $this->metadata_repository = new ilSrDashboardMetadataRepository(
            $this->config()->get(),
            $database
        );
    }

    /**
     * @inheritDoc
     */
    public function config() : IConfigRepository
    {
        return $this->config_repository;
    }

    /**
     * @inheritDoc
     */
    public function metadata() : IMetadataRepository
    {
        return $this->metadata_repository;
    }

    /**
     * @inheritdoc
     */
    public function getJoinedObjects() : array
    {
        return $this->provider->getItems(
            $this->config()->get()->getVisibleObjectTypes()
        );
    }
}