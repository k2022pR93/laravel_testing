<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmployeeChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $action,
        public string $description,
        public ?int $employeeId = null,
        public string $source = 'event',
    ) {
    }
}
