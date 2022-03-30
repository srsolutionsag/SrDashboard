<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Dashboard\IDashboardMode;
use srag\Plugins\SrDashboard\Config\IConfig;
use srag\Plugins\SrDashboard\ITranslator;
use Psr\Http\Message\ServerRequestInterface;
use ILIAS\UI\Component\ViewControl\Factory as ViewControlFactory;
use ILIAS\UI\Component\ViewControl\Mode;
use srag\Plugins\SrDashboard\Metadata\MetadataValueWrapper;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardMode implements IDashboardMode
{
    public const QUERY_PARAM_SHOW_BY = 'show';
    public const QUERY_PARAM_SHOW_CMD = 'jumpToSelectedItems';

    protected const MODE_ALL = 'all';
    protected const MODE_UNDEFINED = 'undefined';

    /**
     * @var ServerRequestInterface
     */
    protected $request;

    /**
     * @var IMetadataRepository
     */
    protected $repository;

    /**
     * @var ViewControlFactory
     */
    protected $view_controls;

    /**
     * @var ITranslator
     */
    protected $translator;

    /**
     * @var IConfig
     */
    protected $config;

    /**
     * @var ilCtrl
     */
    protected $ctrl;

    /**
     * @var MetadataValueWrapper[]
     */
    protected $field_values;

    /**
     * @var string[]
     */
    protected $modes;

    /**
     * @param ServerRequestInterface $request
     * @param IMetadataRepository    $repository
     * @param ViewControlFactory     $view_control_factory
     * @param ilCtrl                 $ctrl
     * @param ITranslator            $translator
     * @param IConfig                $config
     * @param MetadataValueWrapper[] $adv_field_values
     */
    public function __construct(
        ServerRequestInterface $request,
        IMetadataRepository $repository,
        ViewControlFactory $view_control_factory,
        ilCtrl $ctrl,
        ITranslator $translator,
        IConfig $config,
        array $adv_field_values
    ) {
        $this->request = $request;
        $this->repository = $repository;
        $this->view_controls = $view_control_factory;
        $this->translator = $translator;
        $this->config = $config;
        $this->ctrl = $ctrl;
        $this->field_values = $adv_field_values;

        // the parameter must be saved in case other commands
        // are executed on the dashboard. Otherwise, the filters
        // would reset.
        $this->ctrl->saveParameterByClass(
            ilDashboardGUI::class,
            self::QUERY_PARAM_SHOW_BY
        );
    }

    /**
     * @return Mode
     */
    public function getMode() : Mode
    {
        $active_mode = $this->getActiveMode();

        // the mode must be translated, if it's a custom one,
        // because withActive() only knows the labeled names,
        // which are translated in this case.
        $active_mode = (self::MODE_ALL === $active_mode || self::MODE_UNDEFINED === $active_mode) ?
            $this->translator->txt($active_mode) :
            $active_mode
        ;

        return $this->view_controls->mode(
            $this->getModes(),
            ''
        )->withActive($active_mode);
    }

    /**
     * @inheritDoc
     */
    public function filter(array $objects) : array
    {
        $active_mode = $this->getActiveMode();

        if (self::MODE_ALL === $active_mode) {
            return $objects;
        }

        $undefined = [];
        $results = [];
        foreach ($objects as $object_data) {
            $metadata = $this->repository->getFieldValuesByObject((int) $object_data['obj_id']);
            if (empty($metadata)) {
                $undefined[] = $object_data;
                continue;
            }

            foreach ($metadata as $value) {
                if ((string) $value->getValue() === $active_mode) {
                    $results[] = $object_data;
                    continue 2;
                }
            }
        }

        if (self::MODE_UNDEFINED === $active_mode) {
            return $undefined;
        }

        return $results;
    }

    /**
     * @return string[]
     */
    protected function getModes() : array
    {
        $modes[$this->translator->txt(self::MODE_ALL)] = $this->getModeTarget(self::MODE_ALL);

        foreach ($this->field_values as $field_value) {
            $value = $field_value->getValue();
            // NOTE that duplicate field-names will simply be overwritten.
            // if you want this improved, take a look at:
            // https://git.sr.solutions/ILIAS/Plugins/Custom/SrLifeCycleManager/-/blob/master/classes/Routine/class.ilSrRoutineList.php#L131
            $modes[$value] = $this->getModeTarget((string) $value);
        }

        $modes[$this->translator->txt(self::MODE_UNDEFINED)] = $this->getModeTarget(self::MODE_UNDEFINED);

        return $modes;
    }

    /**
     * @param string $filter
     * @return string
     */
    protected function getModeTarget(string $filter) : string
    {
        $this->ctrl->setParameterByClass(
            ilDashboardGUI::class,
            self::QUERY_PARAM_SHOW_BY,
            htmlspecialchars($filter)
        );

        return $this->ctrl->getLinkTargetByClass(
            ilDashboardGUI::class,
            self::QUERY_PARAM_SHOW_CMD
        );
    }

    /**
     * @return string
     */
    protected function getActiveMode() : string
    {
        return
            $this->request->getQueryParams()[self::QUERY_PARAM_SHOW_BY] ??
            $this->config->getDefaultFilter() ??
            self::MODE_ALL
        ;
    }
}