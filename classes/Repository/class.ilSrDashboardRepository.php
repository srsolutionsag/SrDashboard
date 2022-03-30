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
        $this->metadata_repository = new ilSrDashboardMetadataRepository($this->config()->get());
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
        $config = $this->config()->get();
        $metadata_set = $config->getMetadataSet();
        $joined_objects = $this->provider->getItems(
            $config->getVisibleObjectTypes()
        );

        $objects = [];
        foreach ($joined_objects as $object_data) {
            $md_record_ids = $this->metadata()->getRecordIdsByObject(
                (int) $object_data['ref_id'],
                $object_data['type']
            );

            foreach ($md_record_ids as $record_id) {
                if (in_array($record_id, $metadata_set, true)) {
                    $objects[] = $object_data;
                    continue 2;
                }
            }
        }

        return $objects;
    }
}