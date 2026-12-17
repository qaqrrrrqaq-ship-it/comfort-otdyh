<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Country;
use App\Models\Tour;

class ClientApiTest extends ApiTestCase
{
    private function createTour(): Tour
    {
        $country = Country::create([
            'name' => 'Italy',
        ]);

        return Tour::create([
            'name' => 'Rome Tour',
            'number' => 'TOUR-001',
            'country_id' => $country->id,
        ]);
    }

    public function test_user_can_get_clients(): void
    {
        Client::create([
            'full_name' => 'Ivan Ivanov',
            'phone' => '+79870000001',
            'number' => 'CLIENT-001',
        ]);

        $this->authenticated()
            ->getJson('/api/clients')
            ->assertOk()
            ->assertJsonFragment([
                'full_name' => 'Ivan Ivanov',
            ]);
    }

    public function test_user_can_create_client_and_assign_tour(): void
    {
        $tour = $this->createTour();

        $this->authenticated()
            ->postJson('/api/clients', [
                'full_name' => 'Ivan Ivanov',
                'phone' => '+79870000001',
                'number' => 'CLIENT-001',
                'tour_id' => $tour->id,
            ])
            ->assertCreated()
            ->assertJsonPath('client.full_name', 'Ivan Ivanov')
            ->assertJsonPath('client.tour.name', 'Rome Tour');

        $this->assertDatabaseHas('clients', [
            'number' => 'CLIENT-001',
            'tour_id' => $tour->id,
        ]);
    }

    public function test_client_can_be_created_without_tour(): void
    {
        $this->authenticated()
            ->postJson('/api/clients', [
                'full_name' => 'Maria Petrova',
                'phone' => '+79870000002',
                'number' => 'CLIENT-002',
                'tour_id' => null,
            ])
            ->assertCreated()
            ->assertJsonPath('client.full_name', 'Maria Petrova')
            ->assertJsonPath('client.tour', null);

        $this->assertDatabaseHas('clients', [
            'number' => 'CLIENT-002',
            'tour_id' => null,
        ]);
    }

    public function test_client_requires_valid_data(): void
    {
        $this->authenticated()
            ->postJson('/api/clients', [
                'full_name' => '',
                'phone' => '',
                'number' => '',
                'tour_id' => 999,
            ])
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_user_can_view_and_update_client(): void
    {
        $tour = $this->createTour();

        $client = Client::create([
            'full_name' => 'Ivan Ivanov',
            'phone' => '+79870000001',
            'number' => 'CLIENT-001',
            'tour_id' => null,
        ]);

        $this->authenticated()
            ->getJson("/api/clients/{$client->id}")
            ->assertOk()
            ->assertJsonPath('client.full_name', 'Ivan Ivanov');

        $this->authenticated()
            ->putJson("/api/clients/{$client->id}", [
                'full_name' => 'Ivan Petrov',
                'phone' => '+79870000003',
                'number' => 'CLIENT-001',
                'tour_id' => $tour->id,
            ])
            ->assertOk()
            ->assertJsonPath('client.full_name', 'Ivan Petrov')
            ->assertJsonPath('client.tour.name', 'Rome Tour');

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'full_name' => 'Ivan Petrov',
            'tour_id' => $tour->id,
        ]);
    }

    public function test_user_can_delete_client(): void
    {
        $client = Client::create([
            'full_name' => 'Ivan Ivanov',
            'phone' => '+79870000001',
            'number' => 'CLIENT-001',
        ]);

        $this->authenticated()
            ->deleteJson("/api/clients/{$client->id}")
            ->assertOk();

        $this->assertDatabaseMissing('clients', [
            'id' => $client->id,
        ]);
    }

    public function test_unauthorized_user_cannot_get_clients(): void
    {
        $this->getJson('/api/clients')
            ->assertUnauthorized();
    }
}