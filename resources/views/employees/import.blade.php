@extends('layouts.app')

@section('title', 'Import & Export - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">CSV / Excel Import &amp; Export</h1>
            <p class="page-subtitle">Bulk import employees using a CSV file, or export existing records to open in Excel.</p>
        </div>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to Employees</a>
    </div>

    <div class="grid-2">
        <div class="card">
            <h2 class="card-title">Import Employees from CSV</h2>
            <p class="text-muted" style="margin-top:0;">
                Download the sample CSV, fill in your employee rows (keep the first header row), and upload it below.
                New departments and designations mentioned in the CSV will be created automatically.
            </p>

            <div style="margin-bottom:14px;">
                <a href="{{ route('employees.import.sample') }}" class="btn btn-secondary btn-sm">Download Sample CSV</a>
            </div>

            <form method="POST" action="{{ route('employees.import.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="csv_file">Choose CSV File <span class="required">*</span></label>
                    <input type="file" id="csv_file" name="csv_file" accept=".csv,text/csv" class="@error('csv_file') is-invalid @enderror">
                    @error('csv_file') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Upload &amp; Import</button>
            </form>

            @if ($summary = session('import_summary'))
                <div class="alert alert-info" style="margin-top:16px; margin-bottom:0;">
                    <strong>Import Result:</strong> {{ $summary['imported'] }} row(s) imported, {{ count($summary['skipped']) }} row(s) skipped.
                    @if (! empty($summary['skipped']))
                        <ul style="margin:6px 0 0; padding-left:18px;">
                            @foreach ($summary['skipped'] as $issue)
                                <li>{{ $issue }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </div>

        <div class="card">
            <h2 class="card-title">Export Employees to CSV (Excel)</h2>
            <p class="text-muted" style="margin-top:0;">
                Exports all employees into an Excel-compatible UTF-8 <span class="code">.csv</span> file.
                You can also export filtered results directly from the Employees page.
            </p>
            <a href="{{ route('employees.export') }}" class="btn btn-success">Download All Employees CSV</a>

            <hr style="border:none; border-top:1px solid #e5e7eb; margin:20px 0;">

            <h3 style="margin:0 0 8px; font-size:14px;">Expected CSV Columns</h3>
            <p style="margin:0; font-size:12px; color:#4b5563;">
                <span class="code">employee_code</span>,
                <span class="code">name</span>,
                <span class="code">email</span>,
                <span class="code">phone</span>,
                <span class="code">department</span>,
                <span class="code">designation</span>,
                <span class="code">role</span> (admin/manager/user),
                <span class="code">status</span> (active/on_leave/inactive),
                <span class="code">salary</span>,
                <span class="code">join_date</span> (YYYY-MM-DD),
                <span class="code">address</span>
            </p>
        </div>
    </div>
@endsection
