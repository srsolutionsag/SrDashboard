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
use srag\Plugins\SrDashboard\Dashboard\Hasher;

/**
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrDashboardMode implements IDashboardMode
{
    use Hasher;

    public const QUERY_PARAM_SHOW_BY = 'show';
    public const QUERY_PARAM_SHOW_CMD = 'jumpToSelectedItems';

    public const MODE_ALL = 'all';
    public const MODE_FIRST = 'first';
    public const MODE_UNDEFINED = 'undefined';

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
    }

    /**
     * @return void
     */
    private function sortFieldValues() : void
    {
        $regex = '/[\D]+(?<sorting>[\d]+)/';
        usort($this->field_values, function (MetadataValueWrapper $m1, MetadataValueWrapper $m2) use ($regex) {
            preg_match($regex, $m1->getValue(), $first_matches);
            preg_match($regex, $m2->getValue(), $second_matches);
            $first_value = $first_matches['sorting'] ?? null;
            $second_value = $second_matches['sorting'] ?? null;

            return strnatcasecmp(
                $first_value . $m1->getValue(),
                $second_value . $m2->getValue()
            ) * -1; // remove * -1 to flip
        });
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
        switch ($active_mode) {
            case self::MODE_ALL:
                $active_mode = $this->translator->txt(self::MODE_ALL);
                break;
            case self::MODE_UNDEFINED:
                $active_mode = $this->getUndefinedLabel();
                break;
        }

        return $this->view_controls->mode(
            iterator_to_array($this->getModes()),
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
     * @return Generator
     */
    protected function getModes() : Generator
    {
        yield "{$this->translator->txt(self::MODE_ALL)}" => "{$this->getModeTarget(self::MODE_ALL)}";

        $this->sortFieldValues();

        foreach ($this->field_values as $field_value) {
            $value = $field_value->getValue();
            // NOTE that duplicate field-names will simply be overwritten.
            // if you want this improved, take a look at:
            // https://git.sr.solutions/ILIAS/Plugins/Custom/SrLifeCycleManager/-/blob/master/classes/Routine/class.ilSrRoutineList.php#L131
            yield $value => $this->getModeTarget((string) $value);
        }

        yield $this->getUndefinedLabel() => $this->getModeTarget(self::MODE_UNDEFINED);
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
            $this->hash($filter)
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
        $query_param = $this->request->getQueryParams()[self::QUERY_PARAM_SHOW_BY] ?? null;

        if ($this->config->storeActiveFilterInSession()) {
            if ($query_param !== null) {
                ilSession::set(
                    self::QUERY_PARAM_SHOW_BY,
                    $query_param
                );
            } else {
                $query_param = ilSession::get(self::QUERY_PARAM_SHOW_BY);
            }
        }

        $query_param = $query_param !== null ? $this->unhash($query_param) : null;

        $default_filter = $this->config->getDefaultFilter();

        // if the default filter is set to 'first', we will use the first field value as default.
        if ($default_filter === self::MODE_FIRST) {
            $default_filter = isset($this->field_values[0]) ? $this->field_values[0]->getValue() : null;
        }

        return
            $query_param ??
            $default_filter ??
            self::MODE_ALL
        ;
    }

    /**
     * helper function that returns the correct 'undefined' label name.
     *
     * @return string
     */
    protected function getUndefinedLabel() : string
    {
        // use empty-check instead of null-coalescing operator because
        // default value after installation will be '' in the database.
        return (empty(($configured_label = $this->config->getUncategorisedLabel()))) ?
            $this->translator->txt(self::MODE_UNDEFINED) :
            $configured_label
            ;
    }
}
