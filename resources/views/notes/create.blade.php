@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <x-page-header title="Create Note" subtitle="Add a new note to your collection" />

                <div class="card py-4 px-3">
                    <x-note-form :action="route('notes.store')" submit-label="Create Note" />
                </div>

            </div>
        </div>
    </div>
@endsection
