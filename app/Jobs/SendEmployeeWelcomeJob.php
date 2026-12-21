<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use App\Models\Employee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendEmployeeWelcomeJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $employeeId,
        public string $employeeName,
        public string $employeeEmail,
        public string $employeeCode,
    ) {
    }

    public function handle(): void
    {
        $message = "Welcome job processed for {$this->employeeName} ({$this->employeeCode}) <{$this->employeeEmail}>.";

        Log::info('[EmployeeWelcomeJob] ' . $message);

        $exists = Employee::whereKey($this->employeeId)->exists();

        ActivityLog::create([
            'employee_id' => $exists ? $this->employeeId : null,
            'action' => 'job_completed',
            'description' => $message,
            'source' => 'queue_job',
        ]);
    }
}
