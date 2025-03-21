<?php

declare(strict_types=1);

/* Copyright (c) 2021 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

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

    protected function __wakeup()
    {
    }
    protected function __clone()
    {
    }
}
