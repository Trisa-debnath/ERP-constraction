<?php

namespace App\Modules\Approvals\Events;

use App\Models\ApprovalRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ApprovalRequestCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly ApprovalRequest $approvalRequest) {}
}
