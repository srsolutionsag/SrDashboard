<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use srag\Plugins\SrDashboard\Dashboard\IDashboardFilter;
use srag\Plugins\SrDashboard\Dashboard\IDashboardMode;
use srag\Plugins\SrDashboard\Dashboard\IDashboardPanel;
use srag\Plugins\SrDashboard\Config\IConfig;
use srag\Plugins\SrDashboard\ITranslator;
use ILIAS\UI\Component\Item\Item as ListItem;
use ILIAS\UI\Component\Panel\Factory as PanelFactory;
use ILIAS\UI\Renderer;
use ILIAS\UI\Component\Panel\Panel;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardPanel implements IDashboardPanel
{
    /**
     * @var array<string, ilObjectListGUI>
     */
    protected static array $list_gui_cache = [];
    protected \ilMembershipBlockGUI $container;
    protected Renderer $renderer;

    /**
     * @var array[]
     */
    protected array $objects;

    public function __construct(
        protected IDashboardFilter $filter,
        protected IDashboardMode $mode,
        protected PanelFactory $panel_factory,
        protected ITranslator $translator,
        protected IConfig $config,
        array $objects
    ) {
        $this->objects = $this->mode->filter(
            $this->filter->filter($objects)
        );
        $this->container = new ilMembershipBlockGUI();
    }

    public function getPanel(): Panel
    {
        $panel_content = array_merge([
            $this->mode->getMode(),
            $this->filter->getFilter(),
        ], $this->getListItems());

        return $this->panel_factory->standard(
            $this->config->getTitle() ?? 'SrDashboard',
            $panel_content
        );
    }

    /**
     * @return ListItem[]
     */
    protected function getListItems(): array
    {
        $list_items = [];
        foreach ($this->objects as $object_data) {
            $list_gui = $this->getListGUIByType($object_data['type']);

            $list_item = $list_gui->getAsListItem(
                (int) $object_data['ref_id'],
                (int) $object_data['obj_id'],
                $object_data['type'],
                $object_data['title'],
                $object_data['description']
            );

            if (null !== $list_item) {
                $list_items[] = $list_item;
            }
        }

        return $list_items;
    }

    protected function getListGUIByType(string $type): ilObjectListGUI
    {
        if (isset(self::$list_gui_cache[$type])) {
            return self::$list_gui_cache[$type];
        }

        $list_gui = ilObjectListGUIFactory::_getListGUIByType($type);
        $list_gui->setContainerObject($this->container);

        $list_gui->enableCommands(true, false);
        $list_gui->enableNotes(false);
        $list_gui->enableComments(false);
        $list_gui->enableTags(false);
        $list_gui->enableTimings(false);
        $list_gui->enableIcon(true);
        $list_gui->enableDelete(false);
        $list_gui->enableCut(false);
        $list_gui->enableCopy(false);
        $list_gui->enableLink(false);
        $list_gui->enableInfoScreen(true);
        $list_gui->enableSubscribe(true);

        return $list_gui;
    }
}
