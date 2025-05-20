<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrDashboard\Form;

use srag\Plugins\SrDashboard\ITranslator;
use ILIAS\Refinery\Factory as Refinery;
use ILIAS\Refinery\Constraint;
use ilObject2;

/**
 * @author Thibeau Fuhrer <thibeau@sr.solutions>
 */
abstract class AbstractFormBuilder implements IFormBuilder
{
    // AbstractFormBuilder language variables:
    private const MSG_INVALID_REF_ID = 'msg_invalid_ref_id';

    public function __construct(
        protected ITranslator $translator,
        protected \ILIAS\UI\Component\Input\Container\Form\Factory $forms,
        protected \ILIAS\UI\Component\Input\Field\Factory $fields,
        protected Refinery $refinery,
        protected string $form_action
    ) {
    }

    protected function getRefIdValidationConstraint(): Constraint
    {
        return $this->refinery->custom()->constraint(
            static fn(int $ref_id): ?int => (ilObject2::_exists($ref_id, true)) ? $ref_id : null,
            $this->translator->txt(self::MSG_INVALID_REF_ID)
        );
    }

}
