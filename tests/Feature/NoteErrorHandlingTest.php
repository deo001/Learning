<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Tests\TestCase;

class NoteErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_note_can_be_updated_without_changing_its_title(): void
    {
        $note = Note::create([
            'title' => 'Existing title',
            'content' => 'Some content that is long enough.',
        ]);

        $response = $this->put(route('notes.update', $note), [
            'title' => 'Existing title',
            'content' => 'Updated content that is long enough.',
        ]);

        $response->assertRedirect(route('notes.index'));
        $response->assertSessionHasNoErrors();
        $this->assertSame('Updated content that is long enough.', $note->fresh()->content);
    }

    public function test_a_note_cannot_reuse_the_title_of_another_note(): void
    {
        Note::create(['title' => 'Taken title', 'content' => 'Some content that is long enough.']);
        $note = Note::create(['title' => 'Own title', 'content' => 'Some content that is long enough.']);

        $response = $this->put(route('notes.update', $note), [
            'title' => 'Taken title',
            'content' => 'Some content that is long enough.',
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_a_storage_failure_is_logged_and_reported_to_the_user(): void
    {
        Log::shouldReceive('error')
            ->once()
            ->withSomeOfArgs('Failed to create note.');

        Note::creating(function (): never {
            throw new RuntimeException('database is gone');
        });

        $response = $this->from(route('notes.create'))->post(route('notes.store'), [
            'title' => 'A new note',
            'content' => 'Some content that is long enough.',
        ]);

        $response->assertRedirect(route('notes.create'));
        $response->assertSessionHas('error');
    }
}
