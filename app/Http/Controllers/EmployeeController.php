<?php

namespace App\Http\Controllers;

use App\Events\EmployeeChanged;
use App\Http\Requests\EmployeeRequest;
use App\Jobs\SendEmployeeWelcomeJob;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Employee::with(['department', 'designation']);
//hhh
        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($departmentId = $request->query('department_id')) {
            $query->where('department_id', $departmentId);
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $employees = $query->latest()->paginate(8)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => $departments,
            'roles' => Employee::ROLES,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function create(): View
    {
        $departments = Department::with(['designations' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('employees.create', [
            'employee' => new Employee([
                'employee_code' => Employee::generateCode(),
                'role' => 'user',
                'status' => 'active',
                'join_date' => now()->toDateString(),
            ]),
            'departments' => $departments,
            'roles' => Employee::ROLES,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'resume']);

        if (empty($data['employee_code'])) {
            $data['employee_code'] = Employee::generateCode();
        }

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('employees/photos', 'public');
        }

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('employees/resumes', 'public');
        }

        $employee = Employee::create($data);

        EmployeeChanged::dispatch(
            'created',
            "Added employee {$employee->name} ({$employee->employee_code}).",
            $employee->id,
        );

        SendEmployeeWelcomeJob::dispatch(
            $employee->id,
            $employee->name,
            $employee->email,
            $employee->employee_code,
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', "Employee {$employee->name} added successfully! A welcome job has been queued.");
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department', 'designation', 'activityLogs' => fn ($q) => $q->take(10)]);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $departments = Department::with(['designations' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('employees.edit', [
            'employee' => $employee,
            'departments' => $departments,
            'roles' => Employee::ROLES,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'resume']);

        if (empty($data['employee_code'])) {
            $data['employee_code'] = $employee->employee_code;
        }

        if ($request->boolean('remove_photo') && $employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
            $data['photo_path'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('employees/photos', 'public');
        }

        if ($request->boolean('remove_resume') && $employee->resume_path) {
            Storage::disk('public')->delete($employee->resume_path);
            $data['resume_path'] = null;
        }

        if ($request->hasFile('resume')) {
            if ($employee->resume_path) {
                Storage::disk('public')->delete($employee->resume_path);
            }
            $data['resume_path'] = $request->file('resume')->store('employees/resumes', 'public');
        }

        $employee->update($data);

        EmployeeChanged::dispatch(
            'updated',
            "Updated employee {$employee->name} ({$employee->employee_code}).",
            $employee->id,
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', "Employee {$employee->name} updated successfully.");
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $name = $employee->name;
        $code = $employee->employee_code;

        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }

        if ($employee->resume_path) {
            Storage::disk('public')->delete($employee->resume_path);
        }

        $employee->delete();

        EmployeeChanged::dispatch(
            'deleted',
            "Deleted employee {$name} ({$code}).",
            null,
        );

        return redirect()
            ->route('employees.index')
            ->with('success', "Employee {$name} deleted successfully.");
    }

    public function showPhoto(Employee $employee)
    {
        if (! $employee->photo_path || ! Storage::disk('public')->exists($employee->photo_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($employee->photo_path);
    }

    public function downloadResume(Employee $employee): StreamedResponse|RedirectResponse
    {
        if (! $employee->resume_path || ! Storage::disk('public')->exists($employee->resume_path)) {
            return back()->with('error', 'No resume file found for this employee.');
        }

        $ext = pathinfo($employee->resume_path, PATHINFO_EXTENSION);
        $downloadName = Str::slug($employee->name . '-resume') . ($ext ? ".{$ext}" : '');

        return Storage::disk('public')->download($employee->resume_path, $downloadName);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Employee::with(['department', 'designation']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($departmentId = $request->query('department_id')) {
            $query->where('department_id', $departmentId);
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $employees = $query->orderBy('employee_code')->get();
        $filename = 'employees-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($employees) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel reads Unicode characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'employee_code',
                'name',
                'email',
                'phone',
                'department',
                'designation',
                'role',
                'status',
                'salary',
                'join_date',
                'address',
            ]);

            foreach ($employees as $employee) {
                fputcsv($handle, [
                    $employee->employee_code,
                    $employee->name,
                    $employee->email,
                    $employee->phone,
                    $employee->department?->name,
                    $employee->designation?->name,
                    $employee->role,
                    $employee->status,
                    $employee->salary,
                    $employee->join_date?->format('Y-m-d'),
                    $employee->address,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importForm(): View
    {
        return view('employees.import');
    }

    public function sampleCsv(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'employee_code',
                'name',
                'email',
                'phone',
                'department',
                'designation',
                'role',
                'status',
                'salary',
                'join_date',
                'address',
            ]);
            fputcsv($handle, [
                '',
                'Neha Patel',
                'neha.patel@example.com',
                '9876543210',
                'Engineering',
                'Backend Developer',
                'user',
                'active',
                '55000',
                '2026-01-15',
                'Ahmedabad, Gujarat',
            ]);
            fputcsv($handle, [
                '',
                'Karan Mehta',
                'karan.mehta@example.com',
                '9812345678',
                'Human Resources',
                'HR Manager',
                'manager',
                'active',
                '68000',
                '2025-11-01',
                'Mumbai, Maharashtra',
            ]);
            fclose($handle);
        }, 'sample-employees.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'csv_file.required' => 'Please choose a CSV file to upload.',
            'csv_file.mimes' => 'Only CSV files (.csv) are allowed.',
            'csv_file.max' => 'CSV file size must not exceed 2 MB.',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if (! $handle) {
            return back()->with('error', 'Could not read the uploaded CSV file.');
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            return back()->with('error', 'The uploaded CSV file is empty.');
        }

        // Remove UTF-8 BOM from first header column if present
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $columns = array_map(fn ($col) => Str::snake(strtolower(trim((string) $col))), $header);

        $imported = 0;
        $skipped = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $mapped = [];
            foreach ($columns as $idx => $col) {
                $mapped[$col] = isset($row[$idx]) ? trim((string) $row[$idx]) : null;
            }

            $role = strtolower($mapped['role'] ?: 'user');
            $status = strtolower($mapped['status'] ?: 'active');

            $validator = Validator::make([
                'employee_code' => $mapped['employee_code'] ?: null,
                'name' => $mapped['name'] ?? null,
                'email' => $mapped['email'] ?? null,
                'phone' => $mapped['phone'] ?: null,
                'department' => $mapped['department'] ?? null,
                'role' => $role,
                'status' => $status,
                'salary' => ($mapped['salary'] ?? '') !== '' ? $mapped['salary'] : null,
                'join_date' => ($mapped['join_date'] ?? '') !== '' ? $mapped['join_date'] : null,
            ], [
                'employee_code' => ['nullable', 'string', 'max:30', 'unique:employees,employee_code'],
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'unique:employees,email'],
                'department' => ['required', 'string', 'max:100'],
                'role' => ['required', Rule::in(array_keys(Employee::ROLES))],
                'status' => ['required', Rule::in(array_keys(Employee::STATUSES))],
                'salary' => ['nullable', 'numeric', 'min:0'],
                'join_date' => ['nullable', 'date'],
            ]);

            if ($validator->fails()) {
                $skipped[] = "Row {$rowNumber}: " . implode(' ', $validator->errors()->all());
                continue;
            }

            $department = Department::firstOrCreate([
                'name' => $mapped['department'],
            ]);

            $designation = null;
            if (! empty($mapped['designation'])) {
                $designation = Designation::firstOrCreate([
                    'department_id' => $department->id,
                    'name' => $mapped['designation'],
                ]);
            }

            Employee::create([
                'employee_code' => $mapped['employee_code'] ?: Employee::generateCode(),
                'name' => $mapped['name'],
                'email' => $mapped['email'],
                'phone' => $mapped['phone'] ?: null,
                'department_id' => $department->id,
                'designation_id' => $designation?->id,
                'role' => $role,
                'status' => $status,
                'salary' => ($mapped['salary'] ?? '') !== '' ? $mapped['salary'] : null,
                'join_date' => ($mapped['join_date'] ?? '') !== '' ? $mapped['join_date'] : null,
                'address' => $mapped['address'] ?: null,
            ]);

            $imported++;
        }

        fclose($handle);

        if ($imported > 0) {
            EmployeeChanged::dispatch(
                'imported',
                "Imported {$imported} employee(s) from CSV file.",
                null,
                'import',
            );
        }

        return redirect()
            ->route('employees.import')
            ->with('import_summary', [
                'imported' => $imported,
                'skipped' => $skipped,
            ])
            ->with('success', "CSV import completed: {$imported} imported, " . count($skipped) . ' skipped.');
    }
}
