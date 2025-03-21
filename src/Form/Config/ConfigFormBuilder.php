<?php

declare(strict_types=1);

/* Copyright (c) 2022 Thibeau Fuhrer <thibeau@sr.solutions> Extended GPL, see docs/LICENSE */

namespace srag\Plugins\SrDashboard\Form\Config;

use srag\Plugins\SrDashboard\Form\AbstractFormBuilder;
use srag\Plugins\SrDashboard\Config\IConfig;
use srag\Plugins\SrDashboard\ITranslator;
use ILIAS\Refinery\Factory as Refinery;
use ILIAS\UI\Component\Input\Container\Form\Factory as FormFactory;
use ILIAS\UI\Component\Input\Container\Form\Form as UIForm;
use ILIAS\UI\Component\Input\Field\Factory as FieldFactory;
use Closure;
use ILIAS\Refinery\Constraint;
use srag\Plugins\SrDashboard\IRepository;
use srag\Plugins\SrDashboard\Metadata\IMetadataRepository;
use srag\Plugins\SrDashboard\Config\Config;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class ConfigFormBuilder extends AbstractFormBuilder
{
    public const INPUT_TITLE = 'config_input_title';
    public const INPUT_DEFAULT_FILTER = 'config_input_default_filter';
    public const INPUT_STORE_ACTIVE_FILTER_IN_SESSION = 'config_input_store_active_filter_in_session';
    public const INPUT_METADATA_SET = 'config_input_metadata_set';
    public const INPUT_VISIBLE_TYPES = 'config_input_visible_obj_types';
    public const INPUT_UNCATEGORISED_LABEL = 'config_input_uncategorized_label';
    public const INPUT_FILTER_CASE_SENSITIVE = 'config_input_filter_case_sensitive';

    protected const INPUT_METADATA_SET_INFO = 'config_input_metadata_set_info';

    protected const INPUT_SHOW_FAVORITES_MODE = 'config_input_show_favorites_mode';
    protected const MSG_EMPTY_VALUE = 'msg_empty_value';
    /**
     * @var IMetadataRepository
     */
    protected $metadata_repository;

    /**
     * @var string
     */
    protected $ajax_source;

    /**
     * @var IConfig
     */
    protected $config;

    /**
     * @param ITranslator  $translator
     * @param FormFactory  $forms
     * @param FieldFactory $fields
     * @param Refinery     $refinery
     * @param IConfig      $config
     * @param string       $form_action
     * @param string       $ajax_source
     */
    public function __construct(
        ITranslator $translator,
        FormFactory $forms,
        FieldFactory $fields,
        Refinery $refinery,
        IConfig $config,
        IMetadataRepository $metadata_repository,
        string $form_action,
        string $ajax_source
    ) {
        parent::__construct($translator, $forms, $fields, $refinery, $form_action);

        $this->ajax_source = $ajax_source;
        $this->config = $config;
        $this->metadata_repository = $metadata_repository;
    }

    /**
     * @inheritDoc
     */
    public function getForm(): UIForm
    {
        $inputs[IConfig::CNF_TITLE] = $this->fields->text(
            $this->translator->txt(self::INPUT_TITLE),
            $this->translator->txt(self::INPUT_TITLE . '_byline')
        )->withValue(
            $this->config->getTitle() ?? ''
        );

        $fields_as_array = $this->metadata_repository->getFieldsAsArray();
        $inputs[IConfig::CNF_METADATA_SET] = $this->fields->multiSelect(
            $this->translator->txt(self::INPUT_METADATA_SET),
            $fields_as_array
        )->withValue(
            array_intersect($this->config->getMetadataSet(), array_keys($fields_as_array))
        );

        $inputs[IConfig::CNF_VISIBLE_TYPES] = $this->fields->multiSelect(
            $this->translator->txt(self::INPUT_VISIBLE_TYPES),
            $this->getObjectTypeOptions(),
            $this->translator->txt(self::INPUT_VISIBLE_TYPES . '_byline')
        )->withValue(
            $this->config->getVisibleObjectTypes()
        );

        $selectable_defaults = [
            \ilSrDashboardMode::MODE_ALL => $this->translator->txt('all'),
            \ilSrDashboardMode::MODE_FIRST => $this->translator->txt('first')
        ];
        $configured_default_filter = $this->config->getDefaultFilter();
        $inputs[IConfig::CNF_DEFAULT_FILTER] = $this->fields
            ->select(
                $this->translator->txt(self::INPUT_DEFAULT_FILTER),
                $selectable_defaults,
                $this->translator->txt(self::INPUT_DEFAULT_FILTER . '_byline')
            )->withRequired(true)
            ->withValue(
                array_key_exists(
                    $configured_default_filter,
                    $selectable_defaults
                )
                    ? $configured_default_filter
                    : \ilSrDashboardMode::MODE_ALL
            );


        $inputs[IConfig::CNF_STORE_ACTIVE_FILTER_IN_SESSION] = $this->fields->checkbox(
            $this->translator->txt(self::INPUT_STORE_ACTIVE_FILTER_IN_SESSION),
            $this->translator->txt(self::INPUT_STORE_ACTIVE_FILTER_IN_SESSION . '_byline')
        )->withValue(
            $this->config->storeActiveFilterInSession()
        );

        $inputs[IConfig::CNF_UNCATEGORISED_LABEL] = $this->fields->text(
            $this->translator->txt(self::INPUT_UNCATEGORISED_LABEL),
            $this->translator->txt(self::INPUT_UNCATEGORISED_LABEL . '_byline')
        )->withValue(
            $this->config->getUncategorisedLabel() ?? $this->translator->txt('undefined')
        );

        $inputs[IConfig::CNF_FILTER_CASE_SENSITIVE] = $this->fields->checkbox(
            $this->translator->txt(self::INPUT_FILTER_CASE_SENSITIVE),
            $this->translator->txt(self::INPUT_FILTER_CASE_SENSITIVE . '_byline')
        )->withValue(
            $this->config->isFilterCaseSensitive()
        );

        $inputs[IConfig::CNF_SHOW_FAVORITES_MODE] = $this->fields->checkbox(
            $this->translator->txt(self::INPUT_SHOW_FAVORITES_MODE),
            $this->translator->txt(self::INPUT_SHOW_FAVORITES_MODE . '_byline')
        )->withValue(
            $this->config->getShowFavoritesMode() === Config::FAVORITES_MODE_CORE // currently we only use OFF or CORE but we can extend that later to a specific plugin version of favorites
        );

        return $this->forms->standard(
            $this->form_action,
            $inputs
        );
    }

    /**
     * Returns a constraint that ensures a submitted value is not empty.
     * This is primarily done because the withRequired() on tag inputs
     * doesn't quite work yet.
     *
     * @return Constraint
     */
    protected function getNotEmptyValidationConstraint(): Constraint
    {
        return $this->refinery->custom()->constraint(
            static function ($data): bool {
                return !empty($data);
            },
            $this->translator->txt(self::MSG_EMPTY_VALUE)
        );
    }

    /**
     * @return string[]
     */
    protected function getObjectTypeOptions(): array
    {
        return [
            'crs' => $this->translator->txt('crs'),
            'grp' => $this->translator->txt('grp'),
            'frm' => $this->translator->txt('frm'),
        ];
    }

    /**
     * Extends a tag-input instance to load tags or options from the ajax
     * source of this class. The ajax source must return array[], whereas
     * the sub-arrays have the keys 'value', 'display', and 'searchBy'.
     *
     * @return Closure
     */
    protected function getAjaxMetadataClosure(): Closure
    {
        // ILIAS 6 does not yet use the tagify library and without
        // it the ajax source cannot be implemented.
        if (version_compare(ILIAS_VERSION_NUMERIC, '7.0', '<')) {
            return static function ($id): string {
                return '';
            };
        }

        return function ($id): string {
            return "
                var {$id}_requests = [];
                let searchMetadata = async function (event) {
                    let tag = il.UI.Input.tagInput.getTagifyInstance('$id')
                    let value = event.detail.value;

                    // abort if value has not at least two characters.
                    // if (1 < value.length) { return; }

                    // show the loading animation and hide the suggestions.
                    tag.loading(true);
                    tag.dropdown.hide();

                    // kill the last request before starting a new one.
                    if (0 < {$id}_requests.length) {
                        for (let i = 0; i < {$id}_requests.length; i++) {
                            {$id}_requests[i].abort();
                        }
                    }

                    // fetch suggestions asynchronously and store the
                    // current request in the array.
                    {$id}_requests.push($.ajax({
                        type: 'GET',
                        url: encodeURI('$this->ajax_source' + '&term=' + value),
                        success: response => {
                            // update whitelist, hide loading animation and
                            // show the suggestions.
                            tag.settings.whitelist = response;
                            tag.loading(false);
                            tag.dropdown.show();
                        },
                    }));
                }

                $(document).ready(function () {
                    let tag = il.UI.Input.tagInput.getTagifyInstance('$id');
                    tag.on('input', searchMetadata);
                });
            ";
        };
    }
}
