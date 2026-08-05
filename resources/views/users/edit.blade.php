@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h2 mb-4">Edit Profile</h1>

                    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @if ($user->profile_image)
                            <div class="mb-3">
                                <img src="{{ Storage::url($user->profile_image) }}" alt="Current profile image"
                                    class="rounded-circle object-fit-cover" width="100" height="100">
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="profile_image" class="form-label">New Profile Image</label>
                            <input type="file" id="profile_image" name="profile_image"
                                accept="image/jpeg,image/png,image/webp"
                                class="form-control @error('profile_image') is-invalid @enderror">
                            <div class="form-text">Leave empty to keep the current image. Maximum 2 MB.</div>
                            @error('profile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if ($user->profile_image)
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="remove_profile_image"
                                    name="remove_profile_image" value="1">
                                <label class="form-check-label" for="remove_profile_image">Remove current image</label>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror">
                            <div class="form-text">Leave empty to keep your current password.</div>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="{{ route('users.show', $user) }}" class="btn btn-link">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
