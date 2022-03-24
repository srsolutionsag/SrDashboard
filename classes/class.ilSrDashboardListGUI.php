<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Config\IConfig;
use srag\Plugins\SrDashboard\ITranslator;
use Psr\Http\Message\ServerRequestInterface;
use ILIAS\UI\Component\ViewControl\Mode;
use ILIAS\UI\Factory as UIFactory;
use ILIAS\UI\Renderer;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardListGUI
{
    protected const DASHBOARD_CMD = 'jumpToSelectedItems';
    protected const QUERY_PARAM_FILTER = 'filter_by';

    protected const FILTER_ALL = 'filter_all';
    protected const FILTER_OTHERS = 'filter_others';

    protected const ACTION_SHOW = 'action_show';

    /**
     * @var array<string, ilObjectListGUI>
     */
    protected static $cache = [];

    /**
     * @var ITranslator
     */
    protected $translator;

    /**
     * @var IMetadataRepository
     */
    protected $repository;

    /**
     * @var IConfig
     */
    protected $config;

    /**
     * @var ServerRequestInterface
     */
    protected $request;

    /**
     * @var UIFactory
     */
    protected $ui_factory;

    /**
     * @var Renderer
     */
    protected $renderer;

    /**
     * @var ilPDSelectedItemsBlockProvider
     */
    protected $item_provider;

    /**
     * @var ilCtrl
     */
    protected $ctrl;

    /**
     * @var string
     */
    protected $filter;

    /**
     * @param ITranslator                    $translator
     * @param IMetadataRepository            $repository
     * @param IConfig                        $config
     * @param ServerRequestInterface         $request
     * @param UIFactory                      $ui_factory
     * @param Renderer                       $renderer
     * @param ilPDSelectedItemsBlockProvider $item_provider
     * @param ilCtrl                         $ctrl
     */
    public function __construct(
        ITranslator $translator,
        IMetadataRepository $repository,
        IConfig $config,
        ServerRequestInterface $request,
        UIFactory $ui_factory,
        Renderer $renderer,
        ilPDSelectedItemsBlockProvider $item_provider,
        ilCtrl $ctrl
    ) {
        $this->translator = $translator;
        $this->repository = $repository;
        $this->config = $config;
        $this->request = $request;
        $this->ui_factory = $ui_factory;
        $this->renderer = $renderer;
        $this->item_provider = $item_provider;
        $this->ctrl = $ctrl;
        $this->filter = $this->getActiveFilter();
    }

    /**
     * @return string
     */
    public function render() : string
    {
        $list_items = [];
        $list_items[] = $this->getViewControls();

        foreach ($this->getListObjects() as $object_data) {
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

        return $this->renderer->render(
            $this->ui_factory->panel()->standard(
                $this->config->getTitle() ?? 'SrDashboard',
                $list_items
            )
        );
    }

    /**
     * @return ILIAS\UI\Component\ViewControl\Mode
     */
    protected function getViewControls() : Mode
    {
        $filters[$this->translator->txt(self::FILTER_ALL)] = $this->getFilterTarget(self::FILTER_ALL);
        $filters[$this->translator->txt(self::FILTER_OTHERS)] = $this->getFilterTarget(self::FILTER_OTHERS);

        foreach ($this->config->getMetadataSet() as $metadata) {
            $filters[$metadata] = $this->getFilterTarget($metadata);
        }

        return $this->ui_factory
            ->viewControl()
            ->mode($filters, '')
            ->withActive($this->getActiveFilter())
        ;
    }

    /**
     * @param string $filter
     * @return string
     */
    protected function getFilterTarget(string $filter) : string
    {
        $this->ctrl->setParameterByClass(
            ilDashboardGUI::class,
            self::QUERY_PARAM_FILTER,
            $filter
        );

        return $this->ctrl->getLinkTargetByClass(
            ilDashboardGUI::class,
            self::DASHBOARD_CMD
        );
    }

    /**
     * Returns the current data according to the active filter.
     * @return array<int, array<string, mixed>>
     */
    protected function getListObjects() : array
    {
        $objects = $this->item_provider->getItems($this->config->getVisibleObjectTypes());

        $objects_with_filtered_metadata = [];
        $objects_without_metadata = [];

        foreach ($objects as $object_data) {
            $metadata_values = $this->repository->getMetadataByObject(
                (int) $object_data['ref_id'],
                $object_data['type']
            );

            if (empty($metadata_values)) {
                $objects_without_metadata[] = $object_data;
                continue;
            }

            foreach ($metadata_values as $metadata) {
                if ($this->filter === $metadata->getValue()) {
                    $objects_with_filtered_metadata[] = $object_data;
                    continue 2;
                }
            }
        }

        switch ($this->filter) {
            case self::FILTER_OTHERS:
                return $objects_without_metadata;
            case self::FILTER_ALL:
                return $objects;
            default:
                return $objects_with_filtered_metadata;
        }
    }

    /**
     * @param string $type
     * @return ilObjectListGUI
     */
    protected function getListGUIByType(string $type) : ilObjectListGUI
    {
        if (isset(self::$cache[$type])) {
            return self::$cache[$type];
        }

        $list_gui = ilObjectListGUIFactory::_getListGUIByType($type);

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
        $list_gui->enableSubscribe(false);
        $list_gui->enableCommands(true);

        return $list_gui;
    }

    /**
     * Returns the submitted filter or 'all' by default.
     * @return string
     */
    protected function getActiveFilter() : string
    {
        return
            $this->request->getQueryParams()[self::QUERY_PARAM_FILTER] ??
            $this->config->getDefaultFilter() ??
            self::FILTER_ALL;
    }
}