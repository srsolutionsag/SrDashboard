<?php declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

use srag\Plugins\SrDashboard\Dashboard\IDashboardFilter;
use srag\Plugins\SrDashboard\ITranslator;
use ILIAS\UI\Component\Input\Container\Filter\Filter;
use ILIAS\UI\Component\Input\Field\Factory as FieldFactory;
use ILIAS\UI\Component\Input\Field\FilterInput;
use ILIAS\UI\Component\Input\Container\Filter\Standard;
use srag\Plugins\SrDashboard\Config\IConfig;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardFilter implements IDashboardFilter
{
    public const QUERY_PARAM_FILTER_CMD = 'jumpToSelectedItems';

    protected const FILTER_INPUT_TITLE = 'filter_input_title';
    protected const FILTER_INPUT_STATUS = 'filter_input_status';

    protected const STATUS_ONLINE = 'status_online';
    protected const STATUS_OFFLINE = 'status_offline';

    /**
     * @var ilUIService
     */
    protected $ui_wrapper;

    /**
     * @var FieldFactory
     */
    protected $field_factory;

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
     * @var string
     */
    protected $base_action;

    /**
     * @param ilUIService  $ui_wrapper
     * @param FieldFactory $field_factory
     * @param ilCtrl       $ctrl
     * @param ITranslator  $translator
     * @param IConfig      $config
     * @param string       $base_action
     */
    public function __construct(
        ilUIService $ui_wrapper,
        FieldFactory $field_factory,
        ilCtrl $ctrl,
        ITranslator $translator,
        IConfig $config,
        string $base_action
    ) {
        $this->ui_wrapper = $ui_wrapper;
        $this->field_factory = $field_factory;
        $this->translator = $translator;
        $this->ctrl = $ctrl;
        $this->config = $config;
        $this->base_action = $base_action;
    }

    /**
     * @return Filter
     */
    public function getFilter() : Filter
    {
        return $this->ui_wrapper->filter()->standard(
            self::class,
            $this->base_action,
            $this->getFilterInputs(),
            $this->getFilterInputsVisibility()
        );
    }

    /**
     * @inheritDoc
     */
    public function filter(array $objects) : array
    {
        $data = $this->getSubmittedData();

        if (null === $data) {
            return $objects;
        }

        return array_filter($objects, function (array $object) use ($data) {
            $keep = true;

            // check if the given term is contained within the object title.
            // note that this method only recognizes EXACT matches.
            if (!empty($data[self::FILTER_INPUT_TITLE])) {
                // since v1.3.0 we can configure the case-sensitivity which must be considered here.
                if (!$this->config->isFilterCaseSensitive()) {
                    $keep = (false !== stripos($object['title'], $data[self::FILTER_INPUT_TITLE]));
                } else {
                    $keep = (false !== strpos($object['title'], $data[self::FILTER_INPUT_TITLE]));
                }
            }

            // check if the object status is equal to the one submitted.
            if (!empty($data[self::FILTER_INPUT_STATUS])) {
                $is_online = (!ilObject::lookupOfflineStatus($object['obj_id']));
                $keep = (self::STATUS_ONLINE === $data[self::FILTER_INPUT_STATUS]) ?
                    ($keep && $is_online) :
                    ($keep && !$is_online)
                ;
            }

            return $keep;
        });
    }

    /**
     * @return FilterInput[]
     */
    protected function getFilterInputs() : array
    {
        return [
            self::FILTER_INPUT_TITLE => $this->field_factory->text(
                $this->translator->txt(self::FILTER_INPUT_TITLE)
            ),

            self::FILTER_INPUT_STATUS => $this->field_factory->select(
                $this->translator->txt(self::FILTER_INPUT_STATUS),
                [
                    self::STATUS_ONLINE => $this->translator->txt(self::STATUS_ONLINE),
                    self::STATUS_OFFLINE => $this->translator->txt(self::STATUS_OFFLINE),
                ]
            ),
        ];
    }

    /**
     * @return bool[]
     */
    protected function getFilterInputsVisibility() : array
    {
        return [true, true];
    }

    /**
     * @return array|null
     */
    protected function getSubmittedData() : ?array
    {
        /** @var $filter Standard */
        $filter = $this->getFilter();

        return $this->ui_wrapper
            ->filter()
            ->getData($filter)
        ;
    }
}