<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class LogController extends BaseController
{
    public function index()
    {
        $logModel = new ActivityLogModel();
        $perPage  = 50;
        $page     = max(1, (int) ($this->request->getGet('page') ?? 1));
        $offset   = ($page - 1) * $perPage;
        $search   = trim($this->request->getGet('q') ?? '');
        $action   = $this->request->getGet('action') ?? '';

        $total    = $logModel->countLogs($search, $action);
        $logs     = $logModel->getFilteredLogs($search, $action, $perPage, $offset);
        $actions  = $logModel->getDistinctActions();

        return view('admin/logs/index', [
            'title'      => 'Log Aktivitas',
            'logs'       => $logs,
            'total'      => $total,
            'perPage'    => $perPage,
            'page'       => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'search'     => $search,
            'action'     => $action,
            'actions'    => $actions,
        ]);
    }
}
