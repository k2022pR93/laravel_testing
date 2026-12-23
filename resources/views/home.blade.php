@extends('layouts.app')

@section('title', 'Dashboard Page - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard pages </h1>
            <p class="page-subtitle">Simple overview of employees, departments, and background activity.</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">Manage Departments</a>
        </div>
    </div>

    <div class="grid-4">
        <div class="stat-card">
            <div class="stat-label">Total Employees</div>
            <div class="stat-value">{{ $stats['total_employees'] }}</div>
            <div class="stat-note"><a href="{{ route('employees.index') }}">View all employees &rarr;</a></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active Employees</div>
            <div class="stat-value">{{ $stats['active_employees'] }}</div>
            <div class="stat-note"><a href="{{ route('employees.index', ['status' => 'active']) }}">Filter active &rarr;</a></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Departments</div>
            <div class="stat-value">{{ $stats['departments'] }}</div>
            <div class="stat-note">{{ $stats['designations'] }} designation(s)</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pending Queue Jobs</div>
            <div class="stat-value">{{ $stats['pending_jobs'] }}</div>
            <div class="stat-note"><a href="{{ route('activity.index') }}">View jobs &amp; logs &rarr;</a></div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h2 class="card-title" style="margin:0;">Recent Employees</h2>
                <a href="{{ route('employees.index') }}" style="font-size:12px;">View all</a>
            </div>
            @if ($recentEmployees->isEmpty())
                <div class="empty">No employees yet. <a href="{{ route('employees.create') }}">Add your first employee</a>.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentEmployees as $employee)
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            @if ($employee->photo_url)
                                                <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}" class="avatar">
                                            @else
                                                <span class="avatar">{{ $employee->initials }}</span>
                                            @endif
                                            <div>
                                                <a href="{{ route('employees.show', $employee) }}" style="font-weight:600;">{{ $employee->name }}</a>
                                                <div class="text-muted" style="font-size:12px;">{{ $employee->employee_code }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $employee->department?->name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:12px;">{{ $employee->designation?->name ?? '—' }}</div>
                                    </td>
                                    <td><span class="badge badge-{{ $employee->role }}">{{ $employee->role_label }}</span></td>
                                    <td><span class="badge badge-{{ $employee->status }}">{{ $employee->status_label }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h2 class="card-title" style="margin:0;">Recent Activity (Events &amp; Jobs)</h2>
                <a href="{{ route('activity.index') }}" style="font-size:12px;">View all</a>
            </div>
            @if ($recentLogs->isEmpty())
                <div class="empty">No activity logged yet. Add or update an employee to trigger Laravel Events.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Description</th>
                                <th>When</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentLogs as $log)
                                <tr>
                                    <td><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span></td>
                                    <td>{{ $log->description }}</td>
                                    <td class="text-muted" style="white-space:nowrap;">{{ $log->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Practice Topics Included in This Simple App</h2>
        <div class="grid-2" style="gap:10px; font-size:13px;">
            <div>
                <ul style="margin:0; padding-left:18px; color:#374151;">
                    <li><strong>CRUD Application</strong> &mdash; Add, View, Edit, Delete employees</li>
                    <li><strong>Category &amp; Subcategory</strong> &mdash; Departments &amp; Designations (dependent dropdown)</li>
                    <li><strong>Image &amp; File Upload</strong> &mdash; Profile photo &amp; resume upload/download</li>
                    <li><strong>Custom Form Validation</strong> &mdash; <span class="code">EmployeeRequest</span> with custom messages</li>
                    <li><strong>Search, Filter &amp; Pagination</strong> &mdash; Keyword, department, role &amp; status filters</li>
                </ul>
            </div>
            <div>
                <ul style="margin:0; padding-left:18px; color:#374151;">
                    <li><strong>Profile Page &amp; Roles</strong> &mdash; Admin, Manager, User badges (no login wall)</li>
                    <li><strong>REST API CRUD</strong> &mdash; <span class="code">/api/employees</span> &amp; <span class="code">/api/departments</span></li>
                    <li><strong>CSV Import &amp; Export</strong> &mdash; Excel-friendly download, sample &amp; bulk import</li>
                    <li><strong>Events &amp; Listeners</strong> &mdash; Auto logs every employee change</li>
                    <li><strong>Queue &amp; Jobs</strong> &mdash; Welcome job queued on employee create</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
