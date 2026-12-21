<?php

namespace App\Listeners;

use App\Events\EmployeeChanged;
use App\Models\ActivityLog;

class LogEmployeeActivity
{
    public function handle(EmployeeChanged $event): void
    {
        ActivityLog::create([
            'employee_id' => $event->employeeId,
            'action' => $event->action,
            'description' => $event->description,
            'source' => $event->source,
        ]);
    }
}
