<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardUIHookGUI extends ilUIHookPluginGUI
{
    protected const COMP_DASHBOARD = 'Services/Dashboard';
    protected const MAIN_CONTENT = 'center_column';

    /**
     * @param string $a_comp
     * @param string $a_part
     * @param array $a_par
     * @return array
     */
    public function getHTML($a_comp, $a_part, $a_par = []) : array
    {
        if (self::COMP_DASHBOARD === $a_comp && self::MAIN_CONTENT === $a_part) {
            return $this->replace('hello world');
        }

        return [];
    }

    /**
     * @param string $html
     * @return array
     */
    protected function replace(string $html) : array
    {
        return [
            'mode' => self::REPLACE,
            'html' => $html,
        ];
    }
}