<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SystemLogDataTable;
use App\Http\Controllers\Controller;
use App\Repositories\SystemLogRepository;

class SystemLogController extends Controller
{
    public function index(SystemLogDataTable $dataTable)
    {
        return $dataTable->render('admin.system-log.index');
    }

    public function show($id)
    {
        $log = SystemLogRepository::query()->with('user')->findOrFail($id);
        return view('admin.system-log.show', compact('log'));
    }

    public function destroy($id)
    {
        SystemLogRepository::delete($id);
        return back()->withSuccess(__('Log deleted successfully'));
    }
}
