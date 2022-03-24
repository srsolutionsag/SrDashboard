<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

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
     * @var ilDBInterface
     */
    protected $database;

    /**
     * @param ilDBInterface $database
     */
    public function __construct(ilDBInterface $database)
    {
        $this->database = $database;
    }

    /**
     * @inheritdoc
     */
    public function get() : IConfig
    {
        return new Config(
            [],
            [],
            null,
            null
        );
    }

    /**
     * @inheritdoc
     */
    public function store(IConfig $config) : bool
    {
        return true;
    }

    /**
     * @inheritdoc
     */
    public function reset(IConfig $config) : IConfig
    {
        return new Config(
            [],
            [],
            null,
            null
        );
    }
}