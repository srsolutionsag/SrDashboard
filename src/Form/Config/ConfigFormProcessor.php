<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrDashboard\Form\Config;

use srag\Plugins\SrDashboard\Form\AbstractFormProcessor;
use srag\Plugins\SrDashboard\Config\IConfigRepository;
use srag\Plugins\SrDashboard\Config\Config;
use Psr\Http\Message\ServerRequestInterface;
use ILIAS\UI\Component\Input\Container\Form\Form as UIForm;
use srag\Plugins\SrDashboard\Config\IConfig;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
class ConfigFormProcessor extends AbstractFormProcessor
{
    /**
     * @param IConfigRepository      $repository
     * @param ServerRequestInterface $request
     * @param UIForm                 $form
     */
    public function __construct(
        protected IConfigRepository $repository,
        ServerRequestInterface $request,
        UIForm $form
    ) {
        parent::__construct($request, $form);
    }

    /**
     * @inheritDoc
     */
    protected function isValid(array $post_data): bool
    {
        return !empty($post_data[IConfig::CNF_METADATA_SET]);
    }

    /**
     * @inheritDoc
     */
    protected function processData(array $post_data): void
    {
        $this->repository->store(
            new Config(
                $post_data[IConfig::CNF_METADATA_SET] ?? [],
                $post_data[IConfig::CNF_VISIBLE_TYPES] ?? [],
                $post_data[IConfig::CNF_DEFAULT_FILTER] ?? null,
                $post_data[IConfig::CNF_STORE_ACTIVE_FILTER_IN_SESSION] ?? false,
                $post_data[IConfig::CNF_TITLE] ?? null,
                $post_data[IConfig::CNF_UNCATEGORISED_LABEL] ?? null,
                $post_data[IConfig::CNF_FILTER_CASE_SENSITIVE] ?? false,
                $post_data[IConfig::CNF_SHOW_FAVORITES_MODE] === true ? 1 : 0
            )
        );
    }
}
