<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search in description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $logs = $query->paginate(50);

        // Get distinct actions for filter
        $actions = ActivityLog::distinct()->pluck('action');

        return view('superadmin.activity-logs.index', compact('logs', 'actions'));
    }

    public function show(ActivityLog $log)
    {
        $log->load('user');
        return view('superadmin.activity-logs.show', compact('log'));
    }

    public function destroy(ActivityLog $log)
    {
        $log->delete();
        return redirect()->route('superadmin.activity-logs.index')
            ->with('success', 'Activity log deleted successfully');
    }

    public function clear(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1',
        ]);

        $date = now()->subDays($request->days);
        ActivityLog::where('created_at', '<', $date)->delete();

        ActivityLog::log('clear_logs', "Cleared activity logs older than {$request->days} days");

        return redirect()->route('superadmin.activity-logs.index')
            ->with('success', "Activity logs older than {$request->days} days have been cleared");
    }
}
