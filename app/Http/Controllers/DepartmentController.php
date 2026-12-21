<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::withCount(['designations', 'employees'])
            ->with(['designations' => fn ($q) => $q->withCount('employees')->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('departments.index', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:departments,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Please enter a department name.',
            'name.unique' => 'This department already exists.',
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department added successfully.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('departments', 'name')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Please enter a department name.',
            'name.unique' => 'This department already exists.',
        ]);

        $department->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $name = $department->name;
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', "Department '{$name}' deleted.");
    }

    public function storeDesignation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('designations', 'name')->where('department_id', $request->input('department_id')),
            ],
        ], [
            'department_id.required' => 'Please choose a department first.',
            'name.required' => 'Please enter a designation name.',
            'name.unique' => 'This designation already exists in the selected department.',
        ]);

        Designation::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Designation added successfully.');
    }

    public function updateDesignation(Request $request, Designation $designation): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('designations', 'name')
                    ->where('department_id', $designation->department_id)
                    ->ignore($designation->id),
            ],
        ], [
            'name.required' => 'Please enter a designation name.',
            'name.unique' => 'This designation already exists in this department.',
        ]);

        $designation->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Designation updated successfully.');
    }

    public function destroyDesignation(Designation $designation): RedirectResponse
    {
        $name = $designation->name;
        $designation->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', "Designation '{$name}' deleted.");
    }
}
