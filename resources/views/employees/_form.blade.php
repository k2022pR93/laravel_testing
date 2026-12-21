@if ($errors->any())
    <div class="alert alert-error">
        <strong>Please fix the following errors:</strong>
        <ul style="margin:6px 0 0; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $selectedDepartmentId = old('department_id', $employee->department_id);
    $selectedDesignationId = old('designation_id', $employee->designation_id);
    $designationsByDepartment = $departments->mapWithKeys(fn ($d) => [
        $d->id => $d->designations->map(fn ($sub) => ['id' => $sub->id, 'name' => $sub->name])->values(),
    ]);
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="employee_code">Employee Code</label>
        <input type="text" id="employee_code" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" placeholder="Auto-generated if empty" class="@error('employee_code') is-invalid @enderror">
        @error('employee_code') <div class="error-text">{{ $message }}</div> @enderror
        <div class="help-text">Example: EMP-001 (leave blank to auto-generate)</div>
    </div>

    <div class="form-group">
        <label for="name">Full Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" placeholder="e.g. Rahul Sharma" class="@error('name') is-invalid @enderror">
        @error('name') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="email">Email Address <span class="required">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" placeholder="name@company.com" class="@error('email') is-invalid @enderror">
        @error('email') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" placeholder="9876543210" class="@error('phone') is-invalid @enderror">
        @error('phone') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="department_id">Department (Category) <span class="required">*</span></label>
        <select id="department_id" name="department_id" class="@error('department_id') is-invalid @enderror">
            <option value="">-- Select Department --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" {{ (string) $selectedDepartmentId === (string) $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="error-text">{{ $message }}</div> @enderror
        @if ($departments->isEmpty())
            <div class="help-text">No departments yet. <a href="{{ route('departments.index') }}">Add a department first</a>.</div>
        @endif
    </div>

    <div class="form-group">
        <label for="designation_id">Designation (Subcategory)</label>
        <select id="designation_id" name="designation_id" class="@error('designation_id') is-invalid @enderror">
            <option value="">-- Select Designation --</option>
        </select>
        @error('designation_id') <div class="error-text">{{ $message }}</div> @enderror
        <div class="help-text">Updates automatically based on selected department.</div>
    </div>

    <div class="form-group">
        <label for="role">Role <span class="required">*</span></label>
        <select id="role" name="role" class="@error('role') is-invalid @enderror">
            @foreach ($roles as $key => $label)
                <option value="{{ $key }}" {{ old('role', $employee->role) === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('role') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="status">Status <span class="required">*</span></label>
        <select id="status" name="status" class="@error('status') is-invalid @enderror">
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" {{ old('status', $employee->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="salary">Monthly Salary (₹)</label>
        <input type="number" step="0.01" min="0" id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" placeholder="50000" class="@error('salary') is-invalid @enderror">
        @error('salary') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="join_date">Join Date</label>
        <input type="date" id="join_date" name="join_date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}" class="@error('join_date') is-invalid @enderror">
        @error('join_date') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group full">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="2" placeholder="City, State" class="@error('address') is-invalid @enderror">{{ old('address', $employee->address) }}</textarea>
        @error('address') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="photo">Profile Photo (JPG, PNG, WEBP &mdash; max 2 MB)</label>
        <input type="file" id="photo" name="photo" accept="image/*" class="@error('photo') is-invalid @enderror">
        @error('photo') <div class="error-text">{{ $message }}</div> @enderror
        @if ($employee->photo_url)
            <div style="display:flex; align-items:center; gap:10px; margin-top:8px;">
                <img src="{{ $employee->photo_url }}" alt="Current photo" class="avatar">
                <label style="display:inline-flex; align-items:center; gap:6px; margin:0; font-weight:400;">
                    <input type="checkbox" name="remove_photo" value="1"> Remove current photo
                </label>
            </div>
        @endif
    </div>

    <div class="form-group">
        <label for="resume">Resume / Document (PDF, DOC, DOCX &mdash; max 5 MB)</label>
        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="@error('resume') is-invalid @enderror">
        @error('resume') <div class="error-text">{{ $message }}</div> @enderror
        @if ($employee->resume_url)
            <div style="display:flex; align-items:center; gap:12px; margin-top:8px; font-size:13px;">
                <a href="{{ route('employees.resume', $employee) }}">Download current resume</a>
                <label style="display:inline-flex; align-items:center; gap:6px; margin:0; font-weight:400;">
                    <input type="checkbox" name="remove_resume" value="1"> Remove
                </label>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const designationsMap = @json($designationsByDepartment);
        const deptSelect = document.getElementById('department_id');
        const desigSelect = document.getElementById('designation_id');
        const initialDesignation = @json((string) $selectedDesignationId);

        function renderDesignations(selectedValue) {
            const deptId = deptSelect.value;
            const list = designationsMap[deptId] || [];

            desigSelect.innerHTML = '<option value="">-- Select Designation --</option>';
            list.forEach(function (item) {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.name;
                if (String(item.id) === String(selectedValue)) {
                    opt.selected = true;
                }
                desigSelect.appendChild(opt);
            });
        }

        renderDesignations(initialDesignation);
        deptSelect.addEventListener('change', function () {
            renderDesignations('');
        });
    })();
</script>
@endpush
