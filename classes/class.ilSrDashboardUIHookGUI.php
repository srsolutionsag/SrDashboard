<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use srag\Plugins\SrDashboard\Config\Config;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardUIHookGUI extends ilUIHookPluginGUI
{
    protected const MAIN_COMP = 'components/ILIAS/Dashboard';
    protected const MAIN_PART = 'center_column';

    #[\Override]
    public function getHTML(
        string $a_comp,
        string $a_part,
        array $a_par = []
    ): array {
        global $DIC;

        if (self::MAIN_COMP !== $a_comp || self::MAIN_PART !== $a_part) {
            return $this->keep();
        }

        $repository = new ilSrDashboardRepository(
            new ilPDSelectedItemsBlockMembershipsProvider($DIC->user()),
            $DIC->database()
        );

        $translator = ilSrDashboardPlugin::getInstance();
        $config = $repository->config()->get();
        $objects = $repository->getJoinedObjects();

        // sort objects by title, in a future version we could offer a configuration option for sorting
        usort($objects, static fn(array $a, array $b): int => strcasecmp((string) $a['title'], (string) $b['title']));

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

    protected function replace(string $html): array
    {
        return [
            'mode' => self::REPLACE,
            'html' => $html,
        ];
    }

    protected function keep(): array
    {
        return [
            'mode' => self::KEEP
        ];
    }

    private function prependCoreFavorites(string $content): string
    {
        $block = new ilSelectedItemsBlockGUI();

        return $block->getHTML() . $content;
    }
}
