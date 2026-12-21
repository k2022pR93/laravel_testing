<?php

namespace Tests\Feature;

use App\Jobs\SendEmployeeWelcomeJob;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_pages_load_without_login(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Employee Management');
        $this->get('/employees')->assertOk()->assertSee('Aarav Sharma');
        $this->get('/employees/create')->assertOk()->assertSee('Add New Employee');
        $this->get('/departments')->assertOk()->assertSee('Engineering');
        $this->get('/employees/import')->assertOk()->assertSee('CSV / Excel Import');
        $this->get('/activity-logs')->assertOk()->assertSee('Activity Logs');
    }

    public function test_employee_crud_with_uploads_event_and_queued_job(): void
    {
        Storage::fake('public');
        Queue::fake();

        $dept = Department::create(['name' => 'Engineering']);
        $desig = Designation::create(['department_id' => $dept->id, 'name' => 'Backend Developer']);

        $photo = UploadedFile::fake()->image('avatar.png', 100, 100);
        $resume = UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf');

        // Create
        $response = $this->post(route('employees.store'), [
            'name' => 'Test Learner',
            'email' => 'learner@example.com',
            'phone' => '9999999999',
            'department_id' => $dept->id,
            'designation_id' => $desig->id,
            'role' => 'manager',
            'status' => 'active',
            'salary' => 55000,
            'join_date' => '2026-01-10',
            'address' => 'Ahmedabad',
            'photo' => $photo,
            'resume' => $resume,
        ]);

        $employee = Employee::where('email', 'learner@example.com')->firstOrFail();
        $response->assertRedirect(route('employees.show', $employee));

        // Uploads stored
        Storage::disk('public')->assertExists($employee->photo_path);
        Storage::disk('public')->assertExists($employee->resume_path);

        // Event listener logged creation
        $this->assertTrue(ActivityLog::where('action', 'created')->where('employee_id', $employee->id)->exists());

        // Welcome job dispatched
        Queue::assertPushed(SendEmployeeWelcomeJob::class);

        // Profile, photo & resume download routes work
        $this->get(route('employees.show', $employee))->assertOk()->assertSee('Test Learner');
        $this->get(route('employees.photo', $employee))->assertOk();
        $this->get(route('employees.resume', $employee))->assertOk();

        // Update
        $this->put(route('employees.update', $employee), [
            'name' => 'Updated Learner',
            'email' => 'learner@example.com',
            'department_id' => $dept->id,
            'designation_id' => $desig->id,
            'role' => 'admin',
            'status' => 'on_leave',
            'salary' => 65000,
        ])->assertRedirect(route('employees.show', $employee));

        $employee->refresh();
        $this->assertSame('Updated Learner', $employee->name);
        $this->assertSame('admin', $employee->role);
        $this->assertTrue(ActivityLog::where('action', 'updated')->where('employee_id', $employee->id)->exists());

        // Delete cleans up files and logs deletion
        $oldPhoto = $employee->photo_path;
        $oldResume = $employee->resume_path;

        $this->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertMissing($oldResume);
        $this->assertTrue(ActivityLog::where('action', 'deleted')->exists());
    }

    public function test_custom_validation_messages_are_returned(): void
    {
        $response = $this->from(route('employees.create'))->post(route('employees.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'department_id' => '',
            'role' => 'invalid',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('employees.create'));
        $response->assertSessionHasErrors([
            'name' => 'Please enter the employee full name.',
            'email' => 'Please enter a valid email address (example: name@company.com).',
            'department_id' => 'Please select a department.',
            'role' => 'Invalid role selected.',
        ]);
    }

    public function test_search_filter_and_pagination(): void
    {
        $this->seed();

        // Pagination: 12 seeded, 8 per page
        $this->get('/employees')->assertOk()->assertSee('Next');
        $this->get('/employees?page=2')->assertOk();

        // Search
        $this->get('/employees?search=Aarav')->assertOk()->assertSee('Aarav Sharma')->assertDontSee('Priya Verma');

        // Role filter
        $this->get('/employees?role=admin')->assertOk()->assertSee('Aarav Sharma')->assertDontSee('Rohan Patel');

        // Status filter
        $this->get('/employees?status=on_leave')->assertOk()->assertSee('Vikram Singh')->assertDontSee('Aarav Sharma');
    }

    public function test_departments_and_designations_crud(): void
    {
        $this->post(route('departments.store'), [
            'name' => 'Operations',
            'description' => 'Ops team',
        ])->assertRedirect(route('departments.index'));

        $dept = Department::where('name', 'Operations')->firstOrFail();

        $this->post(route('designations.store'), [
            'department_id' => $dept->id,
            'name' => 'Ops Lead',
        ])->assertRedirect(route('departments.index'));

        $this->getJson("/api/departments/{$dept->id}/designations")
            ->assertOk()
            ->assertJsonFragment(['name' => 'Ops Lead']);

        $desig = Designation::where('name', 'Ops Lead')->firstOrFail();

        $this->delete(route('designations.destroy', $desig))->assertRedirect(route('departments.index'));
        $this->delete(route('departments.destroy', $dept))->assertRedirect(route('departments.index'));

        $this->assertDatabaseMissing('departments', ['id' => $dept->id]);
    }

    public function test_csv_export_sample_and_import(): void
    {
        $this->seed();

        $export = $this->get(route('employees.export'));
        $export->assertOk();
        $this->assertStringContainsString('Aarav Sharma', $export->streamedContent());

        $sample = $this->get(route('employees.import.sample'));
        $sample->assertOk();
        $this->assertStringContainsString('employee_code', $sample->streamedContent());

        $csvContent = implode("\n", [
            'employee_code,name,email,phone,department,designation,role,status,salary,join_date,address',
            ',New Import User,import.user@example.com,9898989898,Support,Support Engineer,user,active,40000,2026-02-01,Pune',
            ',Duplicate Email,aarav.sharma@example.com,9898989899,Support,Support Engineer,user,active,40000,2026-02-01,Pune',
        ]);

        $file = UploadedFile::fake()->createWithContent('employees.csv', $csvContent);

        $this->post(route('employees.import.store'), ['csv_file' => $file])
            ->assertRedirect(route('employees.import'))
            ->assertSessionHas('import_summary', function ($summary) {
                return $summary['imported'] === 1 && count($summary['skipped']) === 1;
            });

        $this->assertDatabaseHas('employees', ['email' => 'import.user@example.com']);
        $this->assertDatabaseHas('departments', ['name' => 'Support']);
        $this->assertDatabaseHas('designations', ['name' => 'Support Engineer']);
    }

    public function test_rest_api_crud(): void
    {
        $dept = Department::create(['name' => 'Design']);
        $desig = Designation::create(['department_id' => $dept->id, 'name' => 'UI Designer']);

        // Create via API
        $create = $this->postJson('/api/employees', [
            'name' => 'API Employee',
            'email' => 'api.emp@example.com',
            'department_id' => $dept->id,
            'designation_id' => $desig->id,
            'role' => 'user',
            'status' => 'active',
            'salary' => 52000,
        ]);

        $create->assertCreated()->assertJsonPath('data.name', 'API Employee');
        $id = $create->json('data.id');

        // List & Show
        $this->getJson('/api/employees?search=API')->assertOk()->assertJsonFragment(['email' => 'api.emp@example.com']);
        $this->getJson("/api/employees/{$id}")->assertOk()->assertJsonPath('data.email', 'api.emp@example.com');
        $this->getJson('/api/departments')->assertOk()->assertJsonFragment(['name' => 'Design']);

        // Update via API
        $this->putJson("/api/employees/{$id}", [
            'name' => 'API Employee Updated',
            'email' => 'api.emp@example.com',
            'department_id' => $dept->id,
            'designation_id' => $desig->id,
            'role' => 'manager',
            'status' => 'active',
        ])->assertOk()->assertJsonPath('data.name', 'API Employee Updated');

        // Delete via API
        $this->deleteJson("/api/employees/{$id}")->assertOk();
        $this->assertDatabaseMissing('employees', ['id' => $id]);
    }
}
