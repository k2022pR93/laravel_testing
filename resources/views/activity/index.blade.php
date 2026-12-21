@extends('layouts.app')

@section('title', 'Activity Logs, Jobs & API - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Activity Logs, Queue Jobs &amp; REST API</h1>
            <p class="page-subtitle">See Laravel Events, Listeners, background Queue Jobs, and API endpoints in action.</p>
        </div>
        <div class="btn-group">
            <form method="POST" action="{{ route('activity.run-jobs') }}">
                @csrf
                <button type="submit" class="btn btn-success">Process Pending Jobs ({{ $pendingJobs }})</button>
            </form>
            @if ($logs->total() > 0)
                <form method="POST" action="{{ route('activity.clear') }}" onsubmit="return confirm('Clear all activity logs?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Clear Logs</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid-4" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <div class="stat-card">
            <div class="stat-label">Total Logs</div>
            <div class="stat-value">{{ $logs->total() }}</div>
            <div class="stat-note">Recorded by Event Listener &amp; Jobs</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pending Queue Jobs</div>
            <div class="stat-value">{{ $pendingJobs }}</div>
            <div class="stat-note">Or run: <span class="code">php artisan queue:work</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Failed Jobs</div>
            <div class="stat-value">{{ $failedJobs }}</div>
            <div class="stat-note">Table: <span class="code">failed_jobs</span></div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Activity Logs</h2>
        @if ($logs->isEmpty())
            <div class="empty">No logs yet. Create, update, delete, or import an employee to see Events &amp; Jobs here.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Source</th>
                            <th>Description</th>
                            <th>Employee</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span></td>
                                <td><span class="code">{{ $log->source }}</span></td>
                                <td>{{ $log->description }}</td>
                                <td>
                                    @if ($log->employee)
                                        <a href="{{ route('employees.show', $log->employee) }}">{{ $log->employee->name }}</a>
                                    @else
                                        <span class="text-muted">&mdash;</span>
                                    @endif
                                </td>
                                <td class="text-muted" style="white-space:nowrap;">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="pagination">
                    <div class="text-muted" style="font-size:13px;">
                        Showing {{ $logs->firstItem() }}&ndash;{{ $logs->lastItem() }} of {{ $logs->total() }} logs
                    </div>
                    <ul class="pagination-links">
                        @if ($logs->onFirstPage())
                            <li class="disabled"><span>&laquo; Prev</span></li>
                        @else
                            <li><a href="{{ $logs->previousPageUrl() }}">&laquo; Prev</a></li>
                        @endif

                        @if ($logs->hasMorePages())
                            <li><a href="{{ $logs->nextPageUrl() }}">Next &raquo;</a></li>
                        @else
                            <li class="disabled"><span>Next &raquo;</span></li>
                        @endif
                    </ul>
                </div>
            @endif
        @endif
    </div>

    <div class="card">
        <h2 class="card-title">REST API Endpoints (For Postman / Browser Testing)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><span class="badge badge-active">GET</span></td><td><a href="/api/employees" target="_blank"><span class="code">/api/employees</span></a></td><td>List employees (supports <span class="code">?search=</span>, <span class="code">department_id</span>, <span class="code">role</span>, <span class="code">status</span>)</td></tr>
                    <tr><td><span class="badge badge-blue">POST</span></td><td><span class="code">/api/employees</span></td><td>Create a new employee (JSON body)</td></tr>
                    <tr><td><span class="badge badge-active">GET</span></td><td><span class="code">/api/employees/{id}</span></td><td>Get single employee details</td></tr>
                    <tr><td><span class="badge badge-manager">PUT</span></td><td><span class="code">/api/employees/{id}</span></td><td>Update employee details</td></tr>
                    <tr><td><span class="badge badge-admin">DELETE</span></td><td><span class="code">/api/employees/{id}</span></td><td>Delete an employee</td></tr>
                    <tr><td><span class="badge badge-active">GET</span></td><td><a href="/api/departments" target="_blank"><span class="code">/api/departments</span></a></td><td>List departments with their designations</td></tr>
                    <tr><td><span class="badge badge-active">GET</span></td><td><span class="code">/api/departments/{id}/designations</span></td><td>Get designations for one department</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
