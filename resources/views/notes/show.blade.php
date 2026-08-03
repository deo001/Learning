@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="text-dark-emphasis m-0 mb-1">Note Details</h2>
                        <p class="text-muted">Viewing the details of a note</p>
                    </div>
                </div>

                <div class="container"> <a href="{{ route('notes.index', $note) }}"
                        class="btn  btn-warning justify-content-end">Back Home</a>
                </div>
                <div class="card py-4 px-3">
                    <h3>{{ $note->title }}</h3>
                    <p>{{ $note->content }}</p>
                </div>

            </div>
        </div>
    </div>
@endsection
