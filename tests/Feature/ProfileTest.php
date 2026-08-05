<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register_with_a_profile_image(): void
    {
        Storage::fake('public');

        $response = $this->post('/register', [
            'name' => 'Profile User',
            'email' => 'profile@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'profile_image' => UploadedFile::fake()->image('profile.jpg'),
        ]);

        $user = User::where('email', 'profile@example.com')->firstOrFail();

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->profile_image);
        Storage::disk('public')->assertExists($user->profile_image);
    }

    public function test_a_user_can_view_and_update_their_profile_and_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('users.show', $user))
            ->assertOk()
            ->assertSee($user->name);

        $this->actingAs($user)->put(route('users.update', $user), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'profile_image' => UploadedFile::fake()->image('updated.png'),
        ])->assertRedirect(route('users.show', $user));

        $user->refresh();

        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.com', $user->email);
        Storage::disk('public')->assertExists($user->profile_image);
    }

    public function test_replacing_an_image_deletes_the_previous_file(): void
    {
        Storage::fake('public');
        $oldImage = UploadedFile::fake()->image('old.jpg')->store('profile-images', 'public');
        $user = User::factory()->create(['profile_image' => $oldImage]);

        $this->actingAs($user)->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'profile_image' => UploadedFile::fake()->image('new.jpg'),
        ])->assertRedirect(route('users.show', $user));

        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($user->fresh()->profile_image);
    }

    public function test_a_user_cannot_edit_another_users_profile(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)
            ->get(route('users.edit', $otherUser))
            ->assertForbidden();

        $this->actingAs($user)->put(route('users.update', $otherUser), [
            'name' => 'Unauthorized Change',
            'email' => $otherUser->email,
        ])->assertForbidden();
    }

    public function test_a_user_can_delete_their_profile_and_image(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('profile.jpg')->store('profile-images', 'public');
        $user = User::factory()->create(['profile_image' => $image]);

        $this->actingAs($user)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        Storage::disk('public')->assertMissing($image);
    }
}
