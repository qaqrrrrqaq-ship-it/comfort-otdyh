<?php

namespace Tests\Feature;

class AuthApiTest extends ApiTestCase
{
    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'phone' => '+79991112233',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.name', 'New User')
            ->assertJsonPath('user.email', 'new@example.com')
            ->assertJsonStructure(['token', 'user']);

        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
        ]);
    }

    public function test_registration_requires_valid_data(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'invalid-email',
            'phone' => '',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_user_can_login(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.email', 'test@example.com')
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_login_rejects_wrong_password(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Invalid email or password');
    }

    public function test_authenticated_user_can_get_profile(): void
    {
        $this->authenticated()
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.email', 'test@example.com');
    }

    public function test_unauthenticated_user_cannot_access_profile(): void
    {
        $this->getJson('/api/user')
            ->assertUnauthorized()
            ->assertJsonPath('error.message', 'Unauthorized');
    }

    public function test_user_can_logout(): void
    {
        $tokenId = $this->user->tokens()
            ->where('name', 'test-token')
            ->firstOrFail()
            ->id;

        $this->authenticated()
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout successful');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $tokenId,
        ]);

        $this->app['auth']->forgetGuards();

        $this->withToken($this->token)
            ->getJson('/api/user')
            ->assertUnauthorized();
    }
}