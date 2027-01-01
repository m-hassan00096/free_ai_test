<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UsersTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_users_with_camel_case_pagination(): void
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/users');

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'items' => [['id', 'name', 'email']],
                    'pagination' => ['total', 'perPage', 'currentPage', 'lastPage', 'from', 'to'],
                ],
            ])
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.pagination.total', 3)
            ->assertJsonPath('data.pagination.perPage', 15)
            ->assertJsonPath('data.pagination.currentPage', 1);
    }

    #[Test]
    public function it_creates_a_user(): void
    {
        $response = $this->postJson('/api/v1/users', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true, 'message' => 'user has been created!', 'data' => null]);

        $user = User::where('email', 'test@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('secret-password', $user->password));
    }

    #[Test]
    public function it_rejects_creating_a_user_with_a_duplicate_email(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $response = $this->postJson('/api/v1/users', [
            'name' => 'Another User',
            'email' => 'test@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    #[Test]
    public function it_shows_a_single_user(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/v1/users/{$user->id}");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', $user->name)
            ->assertJsonPath('data.email', $user->email);
    }

    #[Test]
    public function it_returns_not_found_for_a_missing_user(): void
    {
        $this->getJson('/api/v1/users/999999')->assertNotFound();
    }

    #[Test]
    public function it_updates_a_user(): void
    {
        $user = User::factory()->create();

        $response = $this->putJson("/api/v1/users/{$user->id}", [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);

        $response->assertOk()
            ->assertJson(['success' => true, 'message' => 'user has been updated!', 'data' => null]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    #[Test]
    public function it_updates_a_user_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $this->putJson("/api/v1/users/{$user->id}", [
            'password' => 'new-password',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    #[Test]
    public function it_allows_keeping_the_same_email_on_update(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $this->putJson("/api/v1/users/{$user->id}", [
            'email' => 'test@example.com',
        ])->assertOk();
    }

    #[Test]
    public function it_deletes_a_user(): void
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/v1/users/{$user->id}");

        $response->assertOk()
            ->assertJson(['success' => true, 'message' => 'user has been deleted!', 'data' => null]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
