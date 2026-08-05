@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    @if ($user->profile_image)
                        <img src="{{ Storage::url($user->profile_image) }}" alt="{{ $user->name }}"
                            class="rounded-circle object-fit-cover mb-3" width="160" height="160">
                    @else
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 160px; height: 160px; font-size: 3.5rem">
                            {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <h1 class="h2">{{ $user->name }}</h1>
                    <p class="text-muted mb-4">{{ $user->email }}</p>

                    @if (auth()->id() === $user->id)
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">Edit Profile</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Delete your profile permanently? This cannot be undone.')">
                                Delete Profile
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
