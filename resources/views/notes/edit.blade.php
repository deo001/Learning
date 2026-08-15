@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <x-page-header title="Edit Note" subtitle="Update the details of your note" />

                <div class="card py-4 px-3">
                    <x-note-form :action="route('notes.update', $note)" method="PUT" :note="$note"
                        submit-label="Update Note" />
                </div>

            </div>
        </div>
    </div>
@endsection
