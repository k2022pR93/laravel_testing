<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        $logs = ActivityLog::with('employee')->latest()->paginate(15);
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        return view('activity.index', compact('logs', 'pendingJobs', 'failedJobs'));
    }

    public function runJobs(): RedirectResponse
    {
        $pendingBefore = DB::table('jobs')->count();

        if ($pendingBefore === 0) {
            return redirect()
                ->route('activity.index')
                ->with('success', 'No pending jobs in queue.');
        }

        Artisan::call('queue:work', [
            '--stop-when-empty' => true,
            '--tries' => 1,
        ]);

        $remaining = DB::table('jobs')->count();
        $processed = max(0, $pendingBefore - $remaining);

        return redirect()
            ->route('activity.index')
            ->with('success', "Processed {$processed} queued job(s). Remaining: {$remaining}.");
    }

    public function clear(): RedirectResponse
    {
        ActivityLog::truncate();

        return redirect()
            ->route('activity.index')
            ->with('success', 'Activity logs cleared.');
    }
}
