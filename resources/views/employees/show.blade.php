@extends('layouts.app')

@section('title', $employee->name . ' - Employee Profile')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Employee Profile</h1>
            <p class="page-subtitle">View details, uploaded documents, and activity history.</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to List</a>
            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">Edit Employee</a>
            <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete {{ addslashes($employee->name) }}?');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div style="display:flex; gap:20px; align-items:center; flex-wrap:wrap;">
            @if ($employee->photo_url)
                <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" class="avatar avatar-lg">
            @else
                <span class="avatar avatar-lg">{{ $employee->initials }}</span>
            @endif
            <div>
                <h2 style="margin:0; font-size:22px;">{{ $employee->name }}</h2>
                <div class="text-muted" style="margin:4px 0 8px;">
                    <span class="code">{{ $employee->employee_code }}</span>
                    &bull; {{ $employee->designation?->name ?? 'No designation' }}
                    @if ($employee->department)
                        ({{ $employee->department->name }})
                    @endif
                </div>
                <div class="btn-group">
                    <span class="badge badge-{{ $employee->role }}">Role: {{ $employee->role_label }}</span>
                    <span class="badge badge-{{ $employee->status }}">{{ $employee->status_label }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h2 class="card-title">Employee Details</h2>
            <table>
                <tbody>
                    <tr>
                        <th style="width:38%; background:#fff;">Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Phone</th>
                        <td>{{ $employee->phone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Department</th>
                        <td>{{ $employee->department?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Designation</th>
                        <td>{{ $employee->designation?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Monthly Salary</th>
                        <td>{{ $employee->salary !== null ? '₹' . number_format((float) $employee->salary, 2) : '—' }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Join Date</th>
                        <td>{{ $employee->join_date?->format('d M Y') ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Address</th>
                        <td>{{ $employee->address ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th style="background:#fff;">Resume / Document</th>
                        <td>
                            @if ($employee->resume_url)
                                <a href="{{ route('employees.resume', $employee) }}" class="btn btn-secondary btn-sm">Download Resume</a>
                            @else
                                <span class="text-muted">No file uploaded</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2 class="card-title">Activity History</h2>
            @if ($employee->activityLogs->isEmpty())
                <div class="empty">No activity logs recorded for this employee yet.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employee->activityLogs as $log)
                            <tr>
                                <td><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span></td>
                                <td>{{ $log->description }}</td>
                                <td class="text-muted" style="white-space:nowrap;">{{ $log->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
