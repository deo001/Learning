<?php

namespace Tests\Unit\Models;

use App\Models\Note;
use PHPUnit\Framework\TestCase;

class NoteTest extends TestCase
{
    public function test_it_uses_the_notes_table(): void
    {
        $this->assertSame('notes', (new Note)->getTable());
    }

    public function test_only_title_and_content_are_fillable(): void
    {
        $this->assertSame(['title', 'content'], (new Note)->getFillable());
    }

    public function test_mass_assignment_ignores_attributes_outside_the_fillable_list(): void
    {
        $note = (new Note)->fill([
            'title' => 'A title',
            'content' => 'Some content',
            'id' => 42,
        ]);

        $this->assertSame('A title', $note->title);
        $this->assertSame('Some content', $note->content);
        $this->assertNull($note->id);
    }

    public function test_it_uses_timestamps(): void
    {
        $this->assertTrue((new Note)->usesTimestamps());
    }
}
