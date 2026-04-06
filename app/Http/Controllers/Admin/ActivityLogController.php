<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index()
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->paginate(50);

        return view('admin.activity-log.index', compact('logs'));
    }

    /**
     * Export activity logs to CSV
     */
    public function export()
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->get();

        $csvData = "ID,User,Action,Description,Timestamp\n";
        foreach ($logs as $log) {
            $user = $log->user ? $log->user->email : 'System';
            $action = $log->action ?? 'N/A';
            $description = $log->description ?? 'N/A';
            $timestamp = $log->created_at ?? 'N/A';
            $csvData .= "{$log->id},{$user},{$action},{$description},{$timestamp}\n";
        }

        return response($csvData, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=activity-logs-' . now()->format('Y-m-d') . '.csv',
        ]);
    }
}
