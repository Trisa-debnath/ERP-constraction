<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ActivityLogDataTable;
use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(ActivityLogDataTable $dataTable)
    {
        return $dataTable->render('admin.activity-log.index');
    }

    public function show(Activity $activity)
    {
        $activity->load('causer');

        return view('admin.activity-log.show', compact('activity'));
    }
}
