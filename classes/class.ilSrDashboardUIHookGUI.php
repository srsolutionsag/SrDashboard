<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Config\Config;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardUIHookGUI extends ilUIHookPluginGUI
{
    protected const MAIN_COMP = 'Services/Dashboard';
    protected const MAIN_PART = 'center_column';


    /**
     * @param string $a_comp
     * @param string $a_part
     * @param array $a_par
     * @return array
     */
    public function getHTML($a_comp, $a_part, $a_par = []) : array
    {
        global $DIC;

        if (self::MAIN_COMP !== $a_comp || self::MAIN_PART !== $a_part) {
            return [];
        }

        $repository = new ilSrDashboardRepository(
            new ilPDSelectedItemsBlockMembershipsProvider($DIC->user()),
            $DIC->database()
        );

        $translator = ilSrDashboardPlugin::getInstance();
        $config = $repository->config()->get();
        $objects = $repository->getJoinedObjects();

        // sort objects by title, in a future version we could offer a configuration option for sorting
        usort($objects, static function ($a, $b) {
            return strcasecmp($a['title'], $b['title']);
        });

        // the parameter must be saved in case other commands
        // are executed on the dashboard. Otherwise, the filters
        // would reset.
        $DIC->ctrl()->saveParameterByClass(
            ilDashboardGUI::class,
            ilSrDashboardMode::QUERY_PARAM_SHOW_BY
        );

        $filter = new ilSrDashboardFilter(
            new ilUIService($DIC->http()->request(), $DIC->ui()),
            $DIC->ui()->factory()->input()->field(),
            $DIC->ctrl(),
            $translator,
            $config,
            $DIC->ctrl()->getLinkTargetByClass(
                ilDashboardGUI::class,
                ilSrDashboardFilter::QUERY_PARAM_FILTER_CMD
            )
        );

        $mode = new ilSrDashboardMode(
            $DIC->http()->request(),
            $repository->metadata(),
            $DIC->ui()->factory()->viewControl(),
            $DIC->ctrl(),
            $translator,
            $config,
            $repository->metadata()->getPossibleFieldValues($objects)
        );

        $panel = new ilSrDashboardPanel(
            $filter,
            $mode,
            $DIC->ui()->factory()->panel(),
            $translator,
            $config,
            $objects
        );

        $content = $DIC->ui()->renderer()->render($panel->getPanel());

        if ($config->getShowFavoritesMode() === Config::FAVORITES_MODE_CORE) {
            $content = $this->prependCoreFavorites($content);
        }

        return $this->replace(
            $content
        );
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

    private function prependCoreFavorites(string $content) : string
    {
        $block = new ilPDSelectedItemsBlockGUI();

        return $block->getHTML() . $content;
    }
}
