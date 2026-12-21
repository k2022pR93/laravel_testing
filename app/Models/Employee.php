<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Employee extends Model
{
    use HasFactory;

    public const ROLES = [
        'admin' => 'Admin',
        'manager' => 'Manager',
        'user' => 'User',
    ];

    public const STATUSES = [
        'active' => 'Active',
        'on_leave' => 'On Leave',
        'inactive' => 'Inactive',
    ];

    protected $fillable = [
        'employee_code',
        'name',
        'email',
        'phone',
        'department_id',
        'designation_id',
        'role',
        'status',
        'salary',
        'join_date',
        'address',
        'photo_path',
        'resume_path',
    ];

    protected function casts(): array
    {
        return [
            'salary' => 'decimal:2',
            'join_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo_path && Storage::disk('public')->exists($this->photo_path)) {
            return route('employees.photo', $this);
        }

        return null;
    }

    public function getResumeUrlAttribute(): ?string
    {
        if ($this->resume_path && Storage::disk('public')->exists($this->resume_path)) {
            return Storage::url($this->resume_path);
        }

        return null;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'EM';
    }

    public static function generateCode(): string
    {
        $maxId = (int) static::max('id');
        $number = $maxId + 1;

        do {
            $code = 'EMP-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
            $number++;
        } while (static::where('employee_code', $code)->exists());

        return $code;
    }
}
