<?php

namespace App\Modules\Common\Exceptions;

use DomainException;

class InvalidWorkflowTransitionException extends DomainException
{
    public static function fromState(string $workflow, string $from, string $to): self
    {
        return new self("Workflow [{$workflow}] cannot transition from [{$from}] to [{$to}].");
    }
}
