<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->get('user_id');
        $action = $request->get('action');
        $date   = $request->get('date');

        $logs = ActivityLog::with('user')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($action, fn($q) => $q->where('action', $action))
            ->when($date, fn($q) => $q->whereDate('created_at', $date))
            ->orderByDesc('id')
            ->get();

        $users = User::orderBy('name')->get();

        $actions = ActivityLog::query()
            ->select('action')
            ->whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('system.activity-logs.index', compact(
            'logs',
            'users',
            'actions',
            'userId',
            'action',
            'date'
        ));
    }
}
