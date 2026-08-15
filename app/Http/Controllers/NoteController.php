<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use Illuminate\Support\Facades\Log;
use Throwable;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes = Note::paginate(5);

        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request)
    {
        try {
            Note::create($request->validated());
        } catch (Throwable $e) {
            Log::error('Failed to create note.', ['exception' => $e]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'The note could not be created. Please try again.');
        }

        return redirect()->route('notes.index')->with('success', 'Note created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, Note $note)
    {
        try {
            $note->update($request->validated());
        } catch (Throwable $e) {
            Log::error('Failed to update note.', ['note_id' => $note->id, 'exception' => $e]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'The note could not be updated. Please try again.');
        }

        return redirect()->route('notes.index')->with('success', 'Note updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        try {
            $note->delete();
        } catch (Throwable $e) {
            Log::error('Failed to delete note.', ['note_id' => $note->id, 'exception' => $e]);

            return redirect()->route('notes.index')
                ->with('error', 'The note could not be deleted. Please try again.');
        }

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully!');
    }
}
