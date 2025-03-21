<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use srag\Plugins\SrDashboard\Form\Config\ConfigFormProcessor;
use srag\Plugins\SrDashboard\Form\Config\ConfigFormBuilder;
use srag\Plugins\SrDashboard\Config\IConfigRepository;
use srag\Plugins\SrDashboard\ICommandClass;
use Psr\Http\Message\ServerRequestInterface;
use ILIAS\HTTP\Response\Sender\ResponseSendingException;
use ILIAS\Filesystem\Stream\Streams;
use ILIAS\DI\HTTPServices;
use ILIAS\DI\UIServices;

/**
 * @author            Thibeau Fuhrer <thibeau@sr.solutions>
 * @ilCtrl_isCalledBy ilSrDashboardConfigGUI : ilObjComponentSettingsGUI
 * @noinspection      AutoloadingIssuesInspection
 */
class ilSrDashboardConfigGUI extends ilPluginConfigGUI implements ICommandClass
{
    public const CMD_SEARCH = 'searchMetadata';
    public const CMD_INDEX = 'configure';
    public const CMD_SAVE = 'save';

    protected const MSG_SUCCESS = 'msg_config_success';

    /**
     * @var ConfigFormBuilder
     */
    protected $form_builder;

    /**
     * @var IConfigRepository
     */
    protected \ilSrDashboardRepository $repository;

    protected \ilSrDashboardPlugin $translator;

    /**
     * @var ServerRequestInterface
     */
    protected $request;

    /**
     * @var HTTPServices
     */
    protected $http;

    /**
     * @var ilCtrl
     */
    protected $ctrl;

    /**
     * @var UIServices
     */
    protected $ui;

    /**
     * Initializes dependencies.
     */
    public function __construct()
    {
        global $DIC;

        $this->request = $DIC->http()->request();
        $this->http = $DIC->http();
        $this->ctrl = $DIC->ctrl();
        $this->ui = $DIC->ui();

        $this->translator = ilSrDashboardPlugin::getInstance();
        $this->repository = new ilSrDashboardRepository(
            new ilPDSelectedItemsBlockMembershipsProvider($DIC->user()),
            $DIC->database()
        );
    }

    /**
     * @param string $cmd
     */
    public function performCommand($cmd): void
    {
        $this->initFormBuilder();

        match ($cmd) {
            self::CMD_SEARCH, self::CMD_INDEX, self::CMD_SAVE => $this->{$cmd}(),
            default => throw new LogicException("Command '$cmd' is not yet implemented."),
        };
    }

    /**
     * Displays the configuration form on the current page.
     */
    protected function configure(): void
    {
        $this->ui->mainTemplate()->setContent(
            $this->ui->renderer()->render(
                $this->form_builder->getForm()
            )
        );
    }

    /**
     * Processes the configuration form submissions, displays the form
     * with errors on the same page or redirects to index on success.
     */
    protected function save(): void
    {
        $processor = new ConfigFormProcessor(
            $this->repository->config(),
            $this->request,
            $this->form_builder->getForm()
        );

        if ($processor->processForm()) {
            $this->ui->mainTemplate()->setOnScreenMessage(
                'success',
                $this->translator->txt(self::MSG_SUCCESS),
                true
            );

            $this->ctrl->redirectByClass(
                self::class,
                self::CMD_INDEX
            );
        }

        $this->ui->mainTemplate()->setContent(
            $this->ui->renderer()->render(
                $processor->getProcessedForm()
            )
        );
    }

    /**
     * Finds possible metadata asynchronously for the requested term
     * and sends the result as a json response.
     *
     * @throws ResponseSendingException
     */
    protected function searchMetadata(): void
    {
        $body = $this->request->getQueryParams();
        $term = $body['term'] ?? '';

        $this->http->saveResponse(
            $this->http
                ->response()
                ->withBody(
                    Streams::ofString(
                        json_encode(
                            $this->repository->metadata()->getRecordsByTerm($term)
                        )
                    )
                )
                ->withHeader('Content-Type', 'application/json; charset=utf-8')
        );

        $this->http->sendResponse();
        $this->http->close();
    }

    /**
     * This is trash, but it cannot be done in the constructor because
     * the query parameters are not set until executeCommand().
     */
    protected function initFormBuilder(): void
    {
        global $DIC;
        $this->form_builder = new ConfigFormBuilder(
            $this->translator,
            $DIC->ui()->factory()->input()->container()->form(),
            $DIC->ui()->factory()->input()->field(),
            $DIC->refinery(),
            $this->repository->config()->get(),
            $this->repository->metadata(),
            $this->getFormAction(),
            $this->getAjaxSource()
        );
    }

    /**
     * @return string
     */
    protected function getAjaxSource(): string
    {
        return $this->ctrl->getLinkTargetByClass(
            self::class,
            self::CMD_SEARCH,
            "",
            true
        );
    }

    /**
     * @return string
     */
    protected function getFormAction(): string
    {
        return $this->ctrl->getFormActionByClass(
            self::class,
            self::CMD_SAVE
        );
    }
}
