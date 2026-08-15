@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                @include('paertials.error-mesage')

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="text-dark-emphasis m-0 mb-1">Edit Note</h2>
                        <p class="text-muted">Update the details of your note</p>
                    </div>
                </div>

                <div class="card py-4 px-3">
                    <form action="{{ route('notes.update', $note) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="title">Title</label>
                            <input type="text" name="title" placeholder="Enter the note title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $note->title) }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="content">Content</label>
                            <textarea name="content" placeholder="Enter the note content" id="content" class="form-control @error('content') is-invalid @enderror">{{ old('content', $note->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Update Note</button>
                    </form>

                </div>

            </div>
        </div>
    </div>
@endsection