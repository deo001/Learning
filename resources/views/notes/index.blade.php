@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            @include('paertials.success-mesage')

            <x-page-header title="Notes" subtitle="List of all notes" class="pb-3 border-bottom">
                <a href="{{ route('notes.create') }}" class="btn btn-primary">Create Note</a>
            </x-page-header>

            <table class="table table-striped ">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Content</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notes as $note)
                        <tr>
                            <th scope="row">{{ $note->id }}</th>
                            <td>{{ $note->title }}</td>
                            <td>{{ Str::limit($note->content, 30) }}</td>
                            <td class="d-flex">
                                <a href="{{ route('notes.show', $note) }}" class="btn btn-info me-2">View</a>
                                <a href="{{ route('notes.edit', $note) }}" class="btn btn-primary me-2">Edit</a>
                                <form action="{{ route('notes.destroy', $note) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this note?')"
                                        class="btn btn-danger me-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No notes found.</td>
                        </tr>
                    @endforelse
                </tbody>

        </div>
        </table>
        <div class="d-flex justify-content-end mt-4">
            {{ $notes->links() }}
        </div>
    </div>
    </div>
@endsection
