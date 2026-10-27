<?php

use App\Modules\Common\Exceptions\InvalidWorkflowTransitionException;

it('creates a descriptive workflow transition exception', function () {
    $exception = InvalidWorkflowTransitionException::fromState('purchase_request', 'draft', 'approved');

    expect($exception)->toBeInstanceOf(InvalidWorkflowTransitionException::class)
        ->and($exception->getMessage())->toBe('Workflow [purchase_request] cannot transition from [draft] to [approved].');
});
