<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+79870000000',
            'password' => 'Password123!',
        ]);

        $this->token = $this->user
            ->createToken('test-token')
            ->plainTextToken;
    }

    protected function authenticated(): static
    {
        return $this->withToken($this->token);
    }
}