@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h1 class="h2 mb-1">Edit Task</h1><p class="text-muted mb-0">Update assignment and task details.</p></div>
                <a href="{{ route('notes.show', $note) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
            <div class="card border-0 shadow-sm"><div class="card-body p-4">
                <form action="{{ route('notes.update', $note) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('notes.partials.form')
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div></div>
        </div>
    </div>
@endsection
