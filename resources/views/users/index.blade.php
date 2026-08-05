@extends('layouts.app')

@section('title', 'Profiles')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Profiles</h1>
            <p class="text-muted mb-0">People registered in the application.</p>
        </div>
        <a href="{{ route('users.show', auth()->user()) }}" class="btn btn-primary">My Profile</a>
    </div>

    <div class="row g-4">
        @forelse ($users as $user)
            <div class="col-sm-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        @if ($user->profile_image)
                            <img src="{{ Storage::url($user->profile_image) }}" alt="{{ $user->name }}"
                                class="rounded-circle object-fit-cover mb-3" width="96" height="96">
                        @else
                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 96px; height: 96px; font-size: 2rem">
                                {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <h2 class="h5">{{ $user->name }}</h2>
                        <p class="text-muted">{{ $user->email }}</p>
                        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-primary">View Profile</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No profiles found.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
