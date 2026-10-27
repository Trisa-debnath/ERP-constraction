<?php

namespace App\Http\Controllers\Backend\Approvals;

use App\DataTables\ApprovalInboxDataTable;
use App\Http\Controllers\Controller;
use App\Modules\Approvals\Services\ApprovalEligibilityService;

class ApprovalInboxController extends Controller
{
    public function __construct(private readonly ApprovalEligibilityService $approvalEligibilityService) {}

    public function index(ApprovalInboxDataTable $dataTable)
    {
        return $dataTable->render('admin.approvals.inbox.index');
    }
}
