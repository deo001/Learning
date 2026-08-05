@extends('layouts.app')

@section('title', $note->title)

@section('content')
    @php
        $statusClass = ['pending'=>'secondary','in_progress'=>'primary','done'=>'success'][$note->status];
        $priorityClass = ['low'=>'info','medium'=>'warning','high'=>'danger'][$note->priority];
    @endphp
    <div class="row justify-content-center"><div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div><a href="{{ route('notes.index') }}" class="text-decoration-none">← All Tasks</a><h1 class="h2 mt-2">{{ $note->title }}</h1></div>
            @can('update', $note)<div class="d-flex gap-2"><a href="{{ route('notes.edit', $note) }}" class="btn btn-primary">Edit</a><form method="POST" action="{{ route('notes.destroy', $note) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger" onclick="return confirm('Delete this task?')">Delete</button></form></div>@endcan
        </div>
        <div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
            <div class="d-flex gap-2 mb-3"><span class="badge text-bg-{{ $statusClass }}">{{ Str::headline($note->status) }}</span><span class="badge text-bg-{{ $priorityClass }}">{{ Str::headline($note->priority) }} priority</span>@if($note->is_overdue)<span class="badge text-bg-danger">Overdue</span>@endif</div>
            <p class="mb-4" style="white-space:pre-line">{{ $note->content }}</p>
            <div class="row g-3 border-top pt-3">
                <div class="col-sm-4"><small class="text-muted d-block">Assigned to</small><strong>{{ $note->assignee?->name ?? 'Unassigned' }}</strong></div>
                <div class="col-sm-4"><small class="text-muted d-block">Created by</small><strong>{{ $note->creator?->name ?? 'Legacy task' }}</strong></div>
                <div class="col-sm-4"><small class="text-muted d-block">Due date</small><strong>{{ $note->due_date?->format('M j, Y') ?? 'No deadline' }}</strong></div>
            </div>
        </div></div>

        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <div class="d-flex justify-content-between"><h2 class="h5">Progress</h2><strong>{{ $note->progress }}%</strong></div>
            <div class="progress mb-4" style="height:12px"><div class="progress-bar bg-{{ $statusClass }}" style="width:{{ $note->progress }}%"></div></div>
            @can('updateProgress', $note)
                <form method="POST" action="{{ route('notes.progress', $note) }}" class="row g-2 align-items-end">@csrf @method('PATCH')
                    <div class="col-md-5"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status">@foreach(['pending'=>'Pending','in_progress'=>'In Progress','done'=>'Done'] as $v=>$l)<option value="{{ $v }}" @selected($note->status===$v)>{{ $l }}</option>@endforeach</select></div>
                    <div class="col-md-5"><label class="form-label" for="progress">Progress (%)</label><input class="form-control" id="progress" type="number" name="progress" min="0" max="100" value="{{ $note->progress }}"></div>
                    <div class="col-md-2"><button class="btn btn-dark w-100">Update</button></div>
                </form>
            @endcan
        </div></div>
    </div></div>
@endsection
