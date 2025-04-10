<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrDashboard\Util;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
trait SingletonTrait
{
    /**
     * @var self
     */
    protected static $singleton_instance;

    /**
     * @return self
     */
    public static function getInstance(): self
    {
        if (!isset(self::$singleton_instance)) {
            self::$singleton_instance = new self();
        }

        return self::$singleton_instance;
    }

    /**
     * prevents public initialization but keeps compatibility
     * to classes the trait is used in.
     */
    protected function __construct()
    {
        parent::__construct();
    }

    public function __wakeup()
    {
    }
    public function __clone()
    {
    }
}
