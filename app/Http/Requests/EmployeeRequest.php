<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');
        $employeeId = $employee instanceof Employee ? $employee->id : $employee;
        $departmentId = $this->input('department_id');

        return [
            'employee_code' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('employees', 'employee_code')->ignore($employeeId),
            ],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('employees', 'email')->ignore($employeeId),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => [
                'nullable',
                Rule::exists('designations', 'id')->where(function ($query) use ($departmentId) {
                    if ($departmentId) {
                        $query->where('department_id', $departmentId);
                    }
                }),
            ],
            'role' => ['required', Rule::in(array_keys(Employee::ROLES))],
            'status' => ['required', Rule::in(array_keys(Employee::STATUSES))],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'join_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

    /**
     * Custom beginner-friendly validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'employee_code.unique' => 'This employee code is already used by another employee.',
            'name.required' => 'Please enter the employee full name.',
            'name.min' => 'Employee name must be at least 2 characters.',
            'email.required' => 'Please enter an email address.',
            'email.email' => 'Please enter a valid email address (example: name@company.com).',
            'email.unique' => 'This email address is already registered.',
            'department_id.required' => 'Please select a department.',
            'department_id.exists' => 'The selected department does not exist.',
            'designation_id.exists' => 'The selected designation does not belong to the chosen department.',
            'role.required' => 'Please select a role (Admin, Manager, or User).',
            'role.in' => 'Invalid role selected.',
            'status.required' => 'Please select an employee status.',
            'status.in' => 'Invalid status selected.',
            'salary.numeric' => 'Salary must be a valid number.',
            'salary.min' => 'Salary cannot be negative.',
            'join_date.date' => 'Please enter a valid join date.',
            'photo.image' => 'Profile photo must be an image file.',
            'photo.mimes' => 'Profile photo must be a JPG, JPEG, PNG, or WEBP file.',
            'photo.max' => 'Profile photo size must not exceed 2 MB.',
            'resume.file' => 'Resume must be a valid file upload.',
            'resume.mimes' => 'Resume must be a PDF, DOC, or DOCX file.',
            'resume.max' => 'Resume file size must not exceed 5 MB.',
        ];
    }
}
