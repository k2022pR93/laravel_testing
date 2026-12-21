@extends('layouts.app')

@section('title', 'Employees - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Employees</h1>
            <p class="page-subtitle">Search, filter, manage, and export employee records.</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('employees.export', request()->query()) }}" class="btn btn-secondary">Export CSV</a>
            <a href="{{ route('employees.import') }}" class="btn btn-secondary">Import CSV</a>
            <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('employees.index') }}" class="filter-bar">
            <div>
                <label for="search">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name, email, phone, or code...">
            </div>
            <div>
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="">All Roles</option>
                    @foreach ($roles as $key => $label)
                        <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="card">
        @if ($employees->isEmpty())
            <div class="empty">
                No employees found.
                @if (request()->hasAny(['search', 'department_id', 'role', 'status']))
                    <a href="{{ route('employees.index') }}">Clear filters</a>
                @else
                    <a href="{{ route('employees.create') }}">Add your first employee</a>.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Contact</th>
                            <th>Department / Designation</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Salary</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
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
                                    <div>{{ $employee->email }}</div>
                                    <div class="text-muted" style="font-size:12px;">{{ $employee->phone ?? '—' }}</div>
                                </td>
                                <td>
                                    <div>{{ $employee->department?->name ?? '—' }}</div>
                                    <div class="text-muted" style="font-size:12px;">{{ $employee->designation?->name ?? '—' }}</div>
                                </td>
                                <td><span class="badge badge-{{ $employee->role }}">{{ $employee->role_label }}</span></td>
                                <td><span class="badge badge-{{ $employee->status }}">{{ $employee->status_label }}</span></td>
                                <td>{{ $employee->salary !== null ? '₹' . number_format((float) $employee->salary, 2) : '—' }}</td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <div class="btn-group" style="justify-content:flex-end;">
                                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary btn-sm">View</a>
                                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete {{ addslashes($employee->name) }}?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="pagination">
                    <div class="text-muted" style="font-size:13px;">
                        Showing {{ $employees->firstItem() }}&ndash;{{ $employees->lastItem() }} of {{ $employees->total() }} employees
                    </div>
                    <ul class="pagination-links">
                        @if ($employees->onFirstPage())
                            <li class="disabled"><span>&laquo; Prev</span></li>
                        @else
                            <li><a href="{{ $employees->previousPageUrl() }}">&laquo; Prev</a></li>
                        @endif

                        @for ($page = 1; $page <= $employees->lastPage(); $page++)
                            @if ($page == $employees->currentPage())
                                <li class="active"><span>{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $employees->url($page) }}">{{ $page }}</a></li>
                            @endif
                        @endfor

                        @if ($employees->hasMorePages())
                            <li><a href="{{ $employees->nextPageUrl() }}">Next &raquo;</a></li>
                        @else
                            <li class="disabled"><span>Next &raquo;</span></li>
                        @endif
                    </ul>
                </div>
            @endif
        @endif
    </div>
@endsection
