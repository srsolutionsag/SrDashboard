<?php

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Config;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IConfigRepository
{
    /**
     * @return IConfig
     */
    public function get() : IConfig;

    /**
     * @param IConfig $config
     * @return IConfig
     */
    public function store(IConfig $config) : IConfig;

    /**
     * @param IConfig $config
     * @return IConfig
     */
    public function reset(IConfig $config) : IConfig;
}