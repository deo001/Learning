<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_authenticated_user_can_create_and_assign_a_task(): void
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();

        $response = $this->actingAs($creator)->post(route('notes.store'), [
            'title' => 'Prepare weekly report',
            'content' => 'Collect and summarize all weekly project updates.',
            'assigned_to' => $assignee->id,
            'status' => 'pending',
            'progress' => 0,
            'priority' => 'high',
            'due_date' => now()->addWeek()->format('Y-m-d'),
        ]);

        $task = Note::firstOrFail();

        $response->assertRedirect(route('notes.show', $task));
        $this->assertSame($creator->id, $task->created_by);
        $this->assertSame($assignee->id, $task->assigned_to);
        $this->assertSame('pending', $task->status);
    }

    public function test_progress_automatically_synchronizes_task_status(): void
    {
        $user = User::factory()->create();
        $task = $this->task(['created_by' => $user->id]);

        $this->actingAs($user)->patch(route('notes.progress', $task), [
            'status' => 'pending',
            'progress' => 45,
        ])->assertRedirect();

        $this->assertSame('in_progress', $task->fresh()->status);
        $this->assertSame(45, $task->fresh()->progress);

        $this->actingAs($user)->patch(route('notes.progress', $task), [
            'status' => 'done',
            'progress' => 45,
        ])->assertRedirect();

        $task->refresh();
        $this->assertSame('done', $task->status);
        $this->assertSame(100, $task->progress);
        $this->assertNotNull($task->completed_at);

        $this->actingAs($user)->patch(route('notes.progress', $task), [
            'status' => 'in_progress',
            'progress' => 60,
        ])->assertRedirect();

        $task->refresh();
        $this->assertSame('in_progress', $task->status);
        $this->assertNull($task->completed_at);
    }

    public function test_an_assignee_can_update_progress_but_not_task_details(): void
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $task = $this->task([
            'created_by' => $creator->id,
            'assigned_to' => $assignee->id,
        ]);

        $this->actingAs($assignee)->patch(route('notes.progress', $task), [
            'status' => 'in_progress',
            'progress' => 25,
        ])->assertRedirect();

        $this->actingAs($assignee)->put(route('notes.update', $task), [
            'title' => 'Changed title',
            'content' => 'This change should not be authorized.',
            'status' => 'pending',
            'progress' => 0,
            'priority' => 'low',
        ])->assertForbidden();
    }

    public function test_an_unrelated_user_cannot_change_or_delete_a_task(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = $this->task(['created_by' => $creator->id]);

        $this->actingAs($otherUser)->patch(route('notes.progress', $task), [
            'status' => 'done',
            'progress' => 100,
        ])->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('notes.destroy', $task))
            ->assertForbidden();
    }

    public function test_tasks_can_be_filtered_and_dashboard_shows_counts(): void
    {
        $user = User::factory()->create();
        $this->task(['created_by' => $user->id, 'title' => 'Pending alpha']);
        $this->task([
            'created_by' => $user->id,
            'title' => 'Completed beta',
            'status' => 'done',
            'progress' => 100,
        ]);

        $this->actingAs($user)
            ->get(route('notes.index', ['status' => 'done']))
            ->assertOk()
            ->assertSee('Completed beta')
            ->assertDontSee('Pending alpha');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Task Dashboard')
            ->assertSee('50%');
    }

    private function task(array $attributes = []): Note
    {
        return Note::create(array_merge([
            'title' => 'Task '.fake()->unique()->word(),
            'content' => 'A sufficiently detailed description for this task.',
            'status' => 'pending',
            'progress' => 0,
            'priority' => 'medium',
        ], $attributes));
    }
}
