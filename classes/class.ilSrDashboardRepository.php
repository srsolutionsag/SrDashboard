<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Config\IConfigRepository;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardRepository
{
    /**
     * @var ilDBInterface
     */
    protected $database;

    /**
     * @var IConfigRepository
     */
    protected $config_repository;

    /**
     * @param ilDBInterface $database
     */
    public function __construct(ilDBInterface $database)
    {
        $this->config_repository = new ilSrConfigRepository($database);
        $this->database = $database;
    }

    /**
     * @return IConfigRepository
     */
    public function config() : IConfigRepository
    {
        return $this->config_repository;
    }


    /**
     * @return array<int, string[]>
     */
    public function getMetadataByTerm(string $term) : array
    {
        return [
            'sample' => [
                'value' => 'val',
                'display' => 'some nice text',
                'searchBy' => 'keywords for nice text',
            ]
        ];
    }
}