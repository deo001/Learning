<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display all users.
     */
    public function index(): View
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Register a new user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profile_image' => $request->file('profile_image')?->store('profile-images', 'public'),
        ]);

        // Automatically log in the newly registered user
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Account created successfully!');
    }

    /**
     * Display a specific user.
     */
    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the edit form.
     */
    public function edit(User $user): View
    {
        abort_unless(Auth::id() === $user->id, 403);

        return view('users.edit', compact('user'));
    }

    /**
     * Update a user.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {
        abort_unless(Auth::id() === $user->id, 403);

        $validated = $request->validated();

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->boolean('remove_profile_image') || $request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $user->profile_image = null;
        }

        if ($request->hasFile('profile_image')) {
            $user->profile_image = $request->file('profile_image')
                ->store('profile-images', 'public');
        }

        $user->save();

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'User updated successfully!');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): RedirectResponse
    {
        abort_unless(Auth::id() === $user->id, 403);

        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }

        Auth::logout();

        $user->delete();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Your profile has been deleted successfully.');
    }
}
