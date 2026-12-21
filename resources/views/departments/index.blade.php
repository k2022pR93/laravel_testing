@extends('layouts.app')

@section('title', 'Departments & Designations - Employee Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Departments &amp; Designations</h1>
            <p class="page-subtitle">Simple Category (Department) &amp; Subcategory (Designation) management.</p>
        </div>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid-2">
        <div class="card">
            <h2 class="card-title">Add Department (Category)</h2>
            <form method="POST" action="{{ route('departments.store') }}">
                @csrf
                <div class="form-group">
                    <label for="dept_name">Department Name <span class="required">*</span></label>
                    <input type="text" id="dept_name" name="name" value="{{ old('name') }}" placeholder="e.g. Engineering">
                </div>
                <div class="form-group">
                    <label for="dept_desc">Description (optional)</label>
                    <input type="text" id="dept_desc" name="description" value="{{ old('description') }}" placeholder="Short description">
                </div>
                <button type="submit" class="btn btn-primary">Add Department</button>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title">Add Designation (Subcategory)</h2>
            <form method="POST" action="{{ route('designations.store') }}">
                @csrf
                <div class="form-group">
                    <label for="desig_dept">Department <span class="required">*</span></label>
                    <select id="desig_dept" name="department_id">
                        <option value="">-- Select Department --</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="desig_name">Designation Name <span class="required">*</span></label>
                    <input type="text" id="desig_name" name="name" value="{{ old('name') }}" placeholder="e.g. Backend Developer">
                </div>
                <button type="submit" class="btn btn-primary" {{ $departments->isEmpty() ? 'disabled' : '' }}>Add Designation</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">All Departments &amp; Their Designations</h2>
        @if ($departments->isEmpty())
            <div class="empty">No departments added yet. Use the form above to add one.</div>
        @else
            @foreach ($departments as $department)
                <div style="border:1px solid #e5e7eb; border-radius:8px; padding:14px 16px; margin-bottom:14px;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                        <div>
                            <strong style="font-size:15px;">{{ $department->name }}</strong>
                            <span class="badge badge-gray" style="margin-left:6px;">{{ $department->employees_count }} employee(s)</span>
                            <span class="badge badge-blue" style="margin-left:4px;">{{ $department->designations_count }} designation(s)</span>
                            @if ($department->description)
                                <div class="text-muted" style="font-size:12px; margin-top:2px;">{{ $department->description }}</div>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('Delete department {{ addslashes($department->name) }} and its designations?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete Dept</button>
                        </form>
                    </div>

                    <details style="margin-top:8px;">
                        <summary style="cursor:pointer; font-size:12px; color:#2563eb;">Edit department</summary>
                        <form method="POST" action="{{ route('departments.update', $department) }}" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $department->name }}" style="max-width:220px;" required>
                            <input type="text" name="description" value="{{ $department->description }}" placeholder="Description" style="max-width:260px;">
                            <button type="submit" class="btn btn-secondary btn-sm">Save</button>
                        </form>
                    </details>

                    <div style="margin-top:12px; padding-top:10px; border-top:1px dashed #e5e7eb;">
                        @if ($department->designations->isEmpty())
                            <span class="text-muted" style="font-size:12px;">No designations yet for this department.</span>
                        @else
                            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                                @foreach ($department->designations as $designation)
                                    <div style="display:inline-flex; align-items:center; gap:6px; background:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:4px 8px; font-size:12px;">
                                        <span>{{ $designation->name }} ({{ $designation->employees_count }})</span>
                                        <form method="POST" action="{{ route('designations.destroy', $designation) }}" onsubmit="return confirm('Delete designation {{ addslashes($designation->name) }}?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="border:none; background:none; color:#dc2626; cursor:pointer; padding:0; font-weight:700;" title="Delete">&times;</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
