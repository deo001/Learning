@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h2 mb-1">Tasks</h1><p class="text-muted mb-0">Search, filter, and track team work.</p></div>
        <a href="{{ route('notes.create') }}" class="btn btn-primary">Create Task</a>
    </div>

    <form method="GET" class="card border-0 shadow-sm mb-4"><div class="card-body row g-2">
        <div class="col-lg-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search tasks..."></div>
        <div class="col-sm-4 col-lg-2"><select name="status" class="form-select"><option value="">All statuses</option>@foreach (['pending'=>'Pending','in_progress'=>'In Progress','done'=>'Done'] as $v=>$l)<option value="{{ $v }}" @selected(request('status')===$v)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-sm-4 col-lg-2"><select name="priority" class="form-select"><option value="">All priorities</option>@foreach (['low'=>'Low','medium'=>'Medium','high'=>'High'] as $v=>$l)<option value="{{ $v }}" @selected(request('priority')===$v)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-sm-4 col-lg-2"><select name="assigned_to" class="form-select"><option value="">All assignees</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected((string) request('assigned_to')===(string) $user->id)>{{ $user->name }}</option>@endforeach</select></div>
        <div class="col-lg-2 d-flex gap-2"><button class="btn btn-dark flex-grow-1">Filter</button><a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">Clear</a></div>
    </div></form>

    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Task</th><th>Assignee</th><th>Status</th><th>Priority</th><th>Progress</th><th>Due</th><th></th></tr></thead>
            <tbody>
            @forelse ($notes as $note)
                @php
                    $statusClass = ['pending'=>'secondary','in_progress'=>'primary','done'=>'success'][$note->status];
                    $priorityClass = ['low'=>'info','medium'=>'warning','high'=>'danger'][$note->priority];
                @endphp
                <tr>
                    <td><a class="fw-semibold text-decoration-none" href="{{ route('notes.show', $note) }}">{{ $note->title }}</a><div class="small text-muted">{{ Str::limit($note->content, 45) }}</div></td>
                    <td>{{ $note->assignee?->name ?? 'Unassigned' }}</td>
                    <td><span class="badge text-bg-{{ $statusClass }}">{{ Str::headline($note->status) }}</span></td>
                    <td><span class="badge text-bg-{{ $priorityClass }}">{{ Str::headline($note->priority) }}</span></td>
                    <td style="min-width:130px"><div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ $note->progress }}%"></div></div><small>{{ $note->progress }}%</small></td>
                    <td class="{{ $note->is_overdue ? 'text-danger fw-semibold' : '' }}">{{ $note->due_date?->format('M j, Y') ?? '—' }}</td>
                    <td><a href="{{ route('notes.show', $note) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">No tasks match your filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-4">{{ $notes->links() }}</div>
@endsection
