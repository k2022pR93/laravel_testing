@extends('layouts.app')

@section('title', 'Edit ' . $employee->name . ' - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Employee</h1>
            <p class="page-subtitle">{{ $employee->name }} ({{ $employee->employee_code }})</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">View Profile</a>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to List</a>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('employees._form')

            <div class="btn-group" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary">Update Employee</button>
                <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
