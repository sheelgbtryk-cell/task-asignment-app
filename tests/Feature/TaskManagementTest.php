<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $user;

    private User $otherUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->user = User::factory()->create();
        $this->otherUser = User::factory()->create();
    }

    private function makeTask(array $overrides = []): Task
    {
        return Task::create(array_merge([
            'title' => 'Sample Task',
            'description' => 'Sample description',
            'assigned_to' => $this->user->id,
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(3)->toDateString(),
        ], $overrides));
    }

    public function test_registration_never_creates_admin_even_if_role_is_sent(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky User',
            'email' => 'sneaky@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'gender' => 'male',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'sneaky@example.com',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_create_task(): void
    {
        $this->actingAs($this->admin)
            ->post('/tasks', [
                'title' => 'New Task',
                'description' => 'Do the thing',
                'assigned_to' => $this->user->id,
                'status' => 'pending',
                'priority' => 'high',
                'due_date' => now()->addDays(2)->toDateString(),
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
            'assigned_to' => $this->user->id,
            'priority' => 'high',
        ]);
    }

    public function test_regular_user_cannot_create_task(): void
    {
        $this->actingAs($this->user)
            ->post('/tasks', [
                'title' => 'Forbidden Task',
                'description' => 'Should not be created',
                'assigned_to' => $this->user->id,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('tasks', ['title' => 'Forbidden Task']);
    }

    public function test_regular_user_cannot_open_create_page(): void
    {
        $this->actingAs($this->user)
            ->get('/tasks/create')
            ->assertForbidden();
    }

    public function test_user_sees_only_own_tasks_admin_sees_all(): void
    {
        $ownTask = $this->makeTask(['title' => 'My Own Task']);
        $otherTask = $this->makeTask([
            'title' => 'Someone Elses Task',
            'assigned_to' => $this->otherUser->id,
        ]);

        $this->actingAs($this->user)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('My Own Task')
            ->assertDontSee('Someone Elses Task');

        $this->actingAs($this->admin)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('My Own Task')
            ->assertSee('Someone Elses Task');

        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('My Own Task')
            ->assertSee('Someone Elses Task');
    }

    public function test_assignee_can_update_status(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->user)
            ->post("/tasks/{$task->id}/status", ['status' => 'completed'])
            ->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);
    }

    public function test_other_user_cannot_update_someone_elses_task_status(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->otherUser)
            ->post("/tasks/{$task->id}/status", ['status' => 'completed'])
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_edit_any_task_but_user_cannot_reassign(): void
    {
        $task = $this->makeTask();

        // Admin edits someone else's task — must succeed (old bug: 403)
        $this->actingAs($this->admin)
            ->put("/tasks/{$task->id}", [
                'title' => 'Edited By Admin',
                'description' => 'Updated description',
                'assigned_to' => $this->otherUser->id,
                'status' => 'in_progress',
                'priority' => 'low',
                'due_date' => now()->addDays(1)->toDateString(),
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Edited By Admin',
            'assigned_to' => $this->otherUser->id,
        ]);

        // Regular user tries to reassign their own task — reassignment is ignored
        $task2 = $this->makeTask(['title' => 'User Owned Task']);
        $this->actingAs($this->user)
            ->put("/tasks/{$task2->id}", [
                'title' => 'Renamed By User',
                'description' => 'User description',
                'assigned_to' => $this->otherUser->id,
                'status' => 'in_progress',
                'priority' => 'medium',
                'due_date' => now()->addDays(4)->toDateString(),
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task2->id,
            'title' => 'Renamed By User',
            'assigned_to' => $this->user->id, // unchanged
        ]);
    }

    public function test_other_user_cannot_edit_someone_elses_task(): void
    {
        $task = $this->makeTask();

        $this->actingAs($this->otherUser)
            ->get("/tasks/{$task->id}/edit")
            ->assertForbidden();

        $this->actingAs($this->otherUser)
            ->put("/tasks/{$task->id}", [
                'title' => 'Hacked',
                'description' => 'Nope',
                'status' => 'completed',
            ])
            ->assertForbidden();
    }

    public function test_only_admin_can_delete_task(): void
    {
        $task = $this->makeTask();

        // Assignee cannot delete
        $this->actingAs($this->user)
            ->delete("/tasks/{$task->id}")
            ->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        // Admin can delete
        $this->actingAs($this->admin)
            ->delete("/tasks/{$task->id}")
            ->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_show_page_works_and_is_protected(): void
    {
        $task = $this->makeTask(['title' => 'Detail Page Task']);

        $this->actingAs($this->user)
            ->get("/tasks/{$task->id}")
            ->assertOk()
            ->assertSee('Detail Page Task');

        $this->actingAs($this->otherUser)
            ->get("/tasks/{$task->id}")
            ->assertForbidden();
    }

    public function test_search_and_status_filter_work(): void
    {
        $this->makeTask(['title' => 'Alpha Report', 'status' => 'pending']);
        $this->makeTask(['title' => 'Beta Report', 'status' => 'completed']);

        $this->actingAs($this->user)
            ->get('/tasks?search=Alpha')
            ->assertOk()
            ->assertSee('Alpha Report')
            ->assertDontSee('Beta Report');

        $this->actingAs($this->user)
            ->get('/tasks?status=completed')
            ->assertOk()
            ->assertSee('Beta Report')
            ->assertDontSee('Alpha Report');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/tasks')->assertRedirect('/login');
    }

    public function test_login_redirects_to_dashboard(): void
    {
        $this->post('/login', [
            'email' => $this->user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');
    }

    public function test_overdue_task_is_flagged_on_dashboard(): void
    {
        $this->makeTask([
            'title' => 'Overdue Thing',
            'due_date' => now()->subDays(2)->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Overdue Thing')
            ->assertSee('Overdue');
    }
}
