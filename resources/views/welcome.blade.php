@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h1 class="mb-3">
            Dashboard
        </h1>

        @auth
            <p class="lead">
                Welcome, {{ auth()->user()->name }}.
            </p>

            <div class="alert alert-info mb-4">
                You are logged in using
                <strong>{{ auth()->user()->email }}</strong>.
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger">Logout</button>
            </form>
        @else
            <p class="lead">Sign in or create an account to continue.</p>

            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
        @endauth

    </div>
</div>

@endsection
