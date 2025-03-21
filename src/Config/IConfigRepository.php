<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\SrDashboard\Config;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
interface IConfigRepository
{
    /**
     * @return IConfig
     */
    public function get(): IConfig;

    /**
     * @param IConfig $config
     * @return IConfig
     */
    public function store(IConfig $config): IConfig;

    /**
     * @param IConfig $config
     * @return IConfig
     */
    public function reset(IConfig $config): IConfig;
}
