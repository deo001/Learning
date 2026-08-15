@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <x-page-header title="Note Details" subtitle="Viewing the details of a note" />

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
