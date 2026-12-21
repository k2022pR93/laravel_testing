@extends('layouts.app')

@section('title', 'Add Employee - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Add New Employee</h1>
            <p class="page-subtitle">Fill in the form below. Validation uses custom messages from <span class="code">EmployeeRequest</span>.</p>
        </div>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to List</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('employees._form')

            <div class="btn-group" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary">Save Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
