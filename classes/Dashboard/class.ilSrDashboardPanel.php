<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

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
    protected static $list_gui_cache = [];
    /**
     * @var ilPDMembershipBlockGUI
     */
    protected $container;

    /**
     * @var IDashboardFilter
     */
    protected $filter;

    /**
     * @var IDashboardMode
     */
    protected $mode;

    /**
     * @var ITranslator
     */
    protected $translator;

    /**
     * @var IConfig
     */
    protected $config;

    /**
     * @var PanelFactory
     */
    protected $panel_factory;

    /**
     * @var Renderer
     */
    protected $renderer;

    /**
     * @var array[]
     */
    protected $objects;

    /**
     * @param IDashboardFilter $filter
     * @param IDashboardMode   $mode
     * @param PanelFactory     $panel_factory
     * @param ITranslator      $translator
     * @param IConfig          $config
     * @param array            $objects
     */
    public function __construct(
        IDashboardFilter $filter,
        IDashboardMode $mode,
        PanelFactory $panel_factory,
        ITranslator $translator,
        IConfig $config,
        array $objects
    ) {
        $this->filter = $filter;
        $this->mode = $mode;
        $this->translator = $translator;
        $this->config = $config;
        $this->panel_factory = $panel_factory;
        $this->objects = $mode->filter(
            $filter->filter($objects)
        );
        $this->container = new ilPDMembershipBlockGUI();
    }

    /**
     * @return Panel
     */
    public function getPanel() : Panel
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
    protected function getListItems() : array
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

    /**
     * @param string $type
     * @return ilObjectListGUI
     */
    protected function getListGUIByType(string $type) : ilObjectListGUI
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
