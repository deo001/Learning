@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h1 class="h2 mb-1">Create Task</h1><p class="text-muted mb-0">Assign and track a new task.</p></div>
                <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">Back</a>
            </div>
            <div class="card border-0 shadow-sm"><div class="card-body p-4">
                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    @include('notes.partials.form', ['note' => null])
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </form>
            </div></div>
        </div>
    </div>
@endsection
