<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\UpdateNoteRequest;
use PHPUnit\Framework\TestCase;

class UpdateNoteRequestTest extends TestCase
{
    public function test_it_authorizes_every_request(): void
    {
        $this->assertTrue((new UpdateNoteRequest)->authorize());
    }

    public function test_it_requires_a_unique_title_and_a_minimum_length_content(): void
    {
        $rules = (new UpdateNoteRequest)->rules();

        $this->assertSame([
            'title' => 'required|string|max:255|unique:notes,title',
            'content' => 'required|min:10|string',
        ], $rules);
    }
}
