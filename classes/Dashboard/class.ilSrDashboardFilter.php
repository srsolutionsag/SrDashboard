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
use srag\Plugins\SrDashboard\ITranslator;
use ILIAS\UI\Component\Input\Container\Filter\Filter;
use ILIAS\UI\Component\Input\Field\Factory as FieldFactory;
use srag\Plugins\SrDashboard\Config\IConfig;
use ILIAS\UI\Component\Input\Container\Filter\FilterInput;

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

    public function __construct(
        protected \ilUIService $ui_wrapper,
        protected FieldFactory $field_factory,
        protected \ilCtrl $ctrl,
        protected ITranslator $translator,
        protected IConfig $config,
        protected string $base_action
    ) {
    }

    public function getFilter(): Filter
    {
        return $this->ui_wrapper->filter()->standard(
            self::class,
            $this->base_action,
            $this->getFilterInputs(),
            $this->getFilterInputsVisibility()
        );
    }

    public function filter(array $objects): array
    {
        $data = $this->getSubmittedData();

        if (null === $data) {
            return $objects;
        }

        return array_filter($objects, function (array $object) use ($data): bool {
            $keep = true;

            // check if the given term is contained within the object title.
            // note that this method only recognizes EXACT matches.
            if (!empty($data[self::FILTER_INPUT_TITLE])) {
                // since v1.3.0 we can configure the case-sensitivity which must be considered here.
                if (!$this->config->isFilterCaseSensitive()) {
                    $keep = (false !== stripos((string) $object['title'], (string) $data[self::FILTER_INPUT_TITLE]));
                } else {
                    $keep = (str_contains((string) $object['title'], (string) $data[self::FILTER_INPUT_TITLE]));
                }
            }

            // check if the object status is equal to the one submitted.
            if (!empty($data[self::FILTER_INPUT_STATUS])) {
                $is_online = (!ilObject::lookupOfflineStatus($object['obj_id']));
                $keep = (self::STATUS_ONLINE === $data[self::FILTER_INPUT_STATUS]) ?
                    ($keep && $is_online) :
                    ($keep && !$is_online);
            }

            return $keep;
        });
    }

    /**
     * @return FilterInput[]
     */
    protected function getFilterInputs(): array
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
    protected function getFilterInputsVisibility(): array
    {
        return [true, true];
    }

    protected function getSubmittedData(): ?array
    {
        /** @var $filter Standard */
        $filter = $this->getFilter();

        return $this->ui_wrapper
            ->filter()
            ->getData($filter);
    }
}
