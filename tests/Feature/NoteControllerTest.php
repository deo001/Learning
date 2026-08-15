<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NoteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function createNote(array $attributes = []): Note
    {
        return Note::create(array_merge([
            'title' => 'Note title',
            'content' => 'Some note content that is long enough.',
        ], $attributes));
    }

    public function test_index_lists_notes_paginated_by_five(): void
    {
        foreach (range(1, 6) as $i) {
            $this->createNote(['title' => "Note {$i}"]);
        }

        $response = $this->get(route('notes.index'));

        $response->assertOk();
        $response->assertViewIs('notes.index');
        $this->assertCount(5, $response->viewData('notes'));
        $this->assertSame(6, $response->viewData('notes')->total());
    }

    public function test_index_renders_without_notes(): void
    {
        $response = $this->get(route('notes.index'));

        $response->assertOk();
        $response->assertSee('No notes found.');
    }

    public function test_create_shows_the_form(): void
    {
        $response = $this->get(route('notes.create'));

        $response->assertOk();
        $response->assertViewIs('notes.create');
    }

    public function test_store_persists_a_note_and_redirects_with_success_message(): void
    {
        $response = $this->post(route('notes.store'), [
            'title' => 'My first note',
            'content' => 'Content long enough to pass validation.',
        ]);

        $response->assertRedirect(route('notes.index'));
        $response->assertSessionHas('success', 'Note created successfully!');
        $this->assertDatabaseHas('notes', [
            'title' => 'My first note',
            'content' => 'Content long enough to pass validation.',
        ]);
    }

    public function test_store_ignores_attributes_that_are_not_fillable(): void
    {
        $this->post(route('notes.store'), [
            'title' => 'Guarded attributes',
            'content' => 'Content long enough to pass validation.',
            'id' => 999,
        ]);

        $this->assertDatabaseMissing('notes', ['id' => 999]);
        $this->assertDatabaseHas('notes', ['title' => 'Guarded attributes']);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidNotePayloads(): array
    {
        return [
            'missing title' => [['content' => 'Content long enough to pass.'], 'title'],
            'title too long' => [['title' => str_repeat('a', 256), 'content' => 'Content long enough to pass.'], 'title'],
            'missing content' => [['title' => 'A title'], 'content'],
            'content too short' => [['title' => 'A title', 'content' => 'short'], 'content'],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[DataProvider('invalidNotePayloads')]
    public function test_store_rejects_invalid_payloads(array $payload, string $invalidField): void
    {
        $response = $this->post(route('notes.store'), $payload);

        $response->assertSessionHasErrors($invalidField);
        $this->assertDatabaseCount('notes', 0);
    }

    public function test_store_rejects_a_duplicate_title(): void
    {
        $this->createNote(['title' => 'Taken title']);

        $response = $this->post(route('notes.store'), [
            'title' => 'Taken title',
            'content' => 'Content long enough to pass validation.',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('notes', 1);
    }

    public function test_show_displays_the_note(): void
    {
        $note = $this->createNote(['title' => 'Shown note']);

        $response = $this->get(route('notes.show', $note));

        $response->assertOk();
        $response->assertViewIs('notes.show');
        $response->assertViewHas('note', fn (Note $viewNote) => $viewNote->is($note));
        $response->assertSee('Shown note');
    }

    public function test_show_returns_not_found_for_a_missing_note(): void
    {
        $this->get(route('notes.show', 404))->assertNotFound();
    }

    public function test_edit_shows_the_form_for_the_note(): void
    {
        $note = $this->createNote();

        $response = $this->get(route('notes.edit', $note));

        $response->assertOk();
        $response->assertViewIs('notes.edit');
        $response->assertViewHas('note', fn (Note $viewNote) => $viewNote->is($note));
    }

    public function test_update_changes_the_note_and_redirects_with_success_message(): void
    {
        $note = $this->createNote(['title' => 'Old title']);

        $response = $this->put(route('notes.update', $note), [
            'title' => 'New title',
            'content' => 'Updated content that is long enough.',
        ]);

        $response->assertRedirect(route('notes.index'));
        $response->assertSessionHas('success', 'Note updated successfully!');
        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'New title',
            'content' => 'Updated content that is long enough.',
        ]);
    }

    public function test_update_rejects_a_title_used_by_another_note(): void
    {
        $this->createNote(['title' => 'Existing title']);
        $note = $this->createNote(['title' => 'Editable title']);

        $response = $this->put(route('notes.update', $note), [
            'title' => 'Existing title',
            'content' => 'Updated content that is long enough.',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => 'Editable title']);
    }

    public function test_update_rejects_invalid_content(): void
    {
        $note = $this->createNote();

        $response = $this->put(route('notes.update', $note), [
            'title' => 'Another title',
            'content' => 'short',
        ]);

        $response->assertSessionHasErrors('content');
        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => 'Note title']);
    }

    public function test_destroy_deletes_the_note_and_redirects_with_success_message(): void
    {
        $note = $this->createNote();

        $response = $this->delete(route('notes.destroy', $note));

        $response->assertRedirect(route('notes.index'));
        $response->assertSessionHas('success', 'Note deleted successfully!');
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }
}
