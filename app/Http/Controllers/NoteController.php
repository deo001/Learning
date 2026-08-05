<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Note::class);

        $notes = Note::query()
            ->with(['creator', 'assignee'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->priority))
            ->when($request->filled('assigned_to'), fn ($query) => $query->where('assigned_to', $request->assigned_to))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name']);

        return view('notes.index', compact('notes', 'users'));
    }

    public function create(): View
    {
        Gate::authorize('create', Note::class);
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('notes.create', compact('users'));
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        Gate::authorize('create', Note::class);

        $note = Note::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Task created successfully.');
    }

    public function show(Note $note): View
    {
        Gate::authorize('view', $note);
        $note->load(['creator', 'assignee']);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note): View
    {
        Gate::authorize('update', $note);
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('notes.edit', compact('note', 'users'));
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);
        $note->update($request->validated());

        return redirect()->route('notes.show', $note)
            ->with('success', 'Task updated successfully.');
    }

    public function updateProgress(Request $request, Note $note): RedirectResponse
    {
        Gate::authorize('updateProgress', $note);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'in_progress', 'done'])],
            'progress' => ['required', 'integer', 'between:0,100'],
        ]);

        $note->update($validated);

        return back()->with('success', 'Task progress updated.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        Gate::authorize('delete', $note);
        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Task deleted successfully.');
    }
}
