@extends('layouts.app')

@section('title', 'Task Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h2 mb-1">Task Dashboard</h1><p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}.</p></div>
        <a href="{{ route('notes.create') }}" class="btn btn-primary">Create Task</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['Total', $totalTasks, 'dark'], ['Pending', $pendingTasks, 'secondary'],
            ['In Progress', $inProgressTasks, 'primary'], ['Done', $completedTasks, 'success'],
            ['Overdue', $overdueTasks, 'danger'],
        ] as [$label, $count, $color])
            <div class="col-6 col-lg"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6 fw-semibold text-{{ $color }}">{{ $count }}</div></div></div></div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
        <div class="d-flex justify-content-between mb-2"><div><h2 class="h5 mb-1">Overall Completion</h2><span class="text-muted">{{ $completedTasks }} of {{ $totalTasks }} tasks completed</span></div><strong class="fs-4">{{ $completionPercentage }}%</strong></div>
        <div class="progress" style="height:14px"><div class="progress-bar bg-success" style="width:{{ $completionPercentage }}%"></div></div>
    </div></div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm"><div class="card-body p-0">
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom"><h2 class="h5 mb-0">Priority Tasks</h2><a href="{{ route('notes.index') }}">View all</a></div>
                <div class="table-responsive"><table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Task</th><th>Assignee</th><th>Progress</th><th>Due</th></tr></thead>
                    <tbody>@forelse($recentTasks as $task)
                        <tr><td><a href="{{ route('notes.show', $task) }}" class="fw-semibold text-decoration-none">{{ $task->title }}</a><div><span class="badge text-bg-{{ ['pending'=>'secondary','in_progress'=>'primary','done'=>'success'][$task->status] }}">{{ Str::headline($task->status) }}</span></div></td><td>{{ $task->assignee?->name ?? 'Unassigned' }}</td><td style="min-width:120px"><div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ $task->progress }}%"></div></div><small>{{ $task->progress }}%</small></td><td class="{{ $task->is_overdue ? 'text-danger fw-semibold' : '' }}">{{ $task->due_date?->format('M j') ?? '—' }}</td></tr>
                    @empty<tr><td colspan="4" class="text-center text-muted py-5">No tasks yet. Create your first task.</td></tr>@endforelse</tbody>
                </table></div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5 mb-3">Team Workload</h2>
                @forelse($userWorkloads as $user)
                    @php $percent = $user->assigned_tasks_count ? (int) round($user->completed_tasks_count / $user->assigned_tasks_count * 100) : 0; @endphp
                    <div class="mb-4"><div class="d-flex justify-content-between"><a href="{{ route('users.show', $user) }}" class="fw-semibold text-decoration-none">{{ $user->name }}</a><small>{{ $user->completed_tasks_count }}/{{ $user->assigned_tasks_count }} done</small></div><div class="progress mt-2" style="height:7px"><div class="progress-bar bg-success" style="width:{{ $percent }}%"></div></div></div>
                @empty<p class="text-muted mb-0">No tasks have been assigned.</p>@endforelse
            </div></div>
        </div>
    </div>
@endsection
