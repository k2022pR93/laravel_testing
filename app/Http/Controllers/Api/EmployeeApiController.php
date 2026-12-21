<?php

namespace App\Http\Controllers\Api;

use App\Events\EmployeeChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use App\Jobs\SendEmployeeWelcomeJob;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Employee::with(['department:id,name', 'designation:id,department_id,name']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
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

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

        return response()->json($query->latest()->paginate($perPage));
    }

    public function store(EmployeeRequest $request): JsonResponse
    {
        $data = $request->safe()->except(['photo', 'resume']);

        if (empty($data['employee_code'])) {
            $data['employee_code'] = Employee::generateCode();
        }

        $employee = Employee::create($data)->load(['department:id,name', 'designation:id,department_id,name']);

        EmployeeChanged::dispatch(
            'created',
            "Added employee {$employee->name} ({$employee->employee_code}) via REST API.",
            $employee->id,
            'api',
        );

        SendEmployeeWelcomeJob::dispatch(
            $employee->id,
            $employee->name,
            $employee->email,
            $employee->employee_code,
        );

        return response()->json([
            'message' => 'Employee created successfully.',
            'data' => $employee,
        ], 201);
    }

    public function show(Employee $employee): JsonResponse
    {
        $employee->load(['department:id,name', 'designation:id,department_id,name']);

        return response()->json([
            'data' => $employee,
        ]);
    }

    public function update(EmployeeRequest $request, Employee $employee): JsonResponse
    {
        $data = $request->safe()->except(['photo', 'resume']);

        if (empty($data['employee_code'])) {
            $data['employee_code'] = $employee->employee_code;
        }

        $employee->update($data);
        $employee->load(['department:id,name', 'designation:id,department_id,name']);

        EmployeeChanged::dispatch(
            'updated',
            "Updated employee {$employee->name} ({$employee->employee_code}) via REST API.",
            $employee->id,
            'api',
        );

        return response()->json([
            'message' => 'Employee updated successfully.',
            'data' => $employee,
        ]);
    }

    public function destroy(Employee $employee): JsonResponse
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
            "Deleted employee {$name} ({$code}) via REST API.",
            null,
            'api',
        );

        return response()->json([
            'message' => "Employee {$name} deleted successfully.",
        ]);
    }

    public function departments(): JsonResponse
    {
        $departments = Department::with([
            'designations' => fn ($q) => $q->select('id', 'department_id', 'name')->orderBy('name'),
        ])
            ->orderBy('name')
            ->get(['id', 'name', 'description']);

        return response()->json([
            'data' => $departments,
        ]);
    }

    public function designationsByDepartment(Department $department): JsonResponse
    {
        $designations = $department->designations()
            ->orderBy('name')
            ->get(['id', 'department_id', 'name']);

        return response()->json([
            'data' => $designations,
        ]);
    }
}
