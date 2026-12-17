<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Tour;
use App\Models\Client;

class TourApiTest extends ApiTestCase
{
    private function createCountry(): Country
    {
        return Country::create([
            'name' => 'Italy',
        ]);
    }

    public function test_user_can_get_tours(): void
    {
        $country = $this->createCountry();

        Tour::create([
            'name' => 'Rome Tour',
            'number' => 'TOUR-001',
            'country_id' => $country->id,
        ]);

        $this->authenticated()
            ->getJson('/api/tours')
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Rome Tour',
            ]);
    }

    public function test_user_can_create_tour(): void
    {
        $country = $this->createCountry();

        $this->authenticated()
            ->postJson('/api/tours', [
                'name' => 'Rome Tour',
                'number' => 'TOUR-001',
                'country_id' => $country->id,
            ])
            ->assertCreated()
            ->assertJsonPath('tour.name', 'Rome Tour')
            ->assertJsonPath('tour.country.name', 'Italy');

        $this->assertDatabaseHas('tours', [
            'number' => 'TOUR-001',
            'country_id' => $country->id,
        ]);
    }

    public function test_tour_requires_valid_country_and_unique_number(): void
    {
        $this->authenticated()
            ->postJson('/api/tours', [
                'name' => 'Invalid Tour',
                'number' => 'TOUR-001',
                'country_id' => 999,
            ])
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);

        $country = $this->createCountry();

        Tour::create([
            'name' => 'Existing Tour',
            'number' => 'TOUR-002',
            'country_id' => $country->id,
        ]);

        $this->authenticated()
            ->postJson('/api/tours', [
                'name' => 'Another Tour',
                'number' => 'TOUR-002',
                'country_id' => $country->id,
            ])
            ->assertUnprocessable();
    }

    public function test_user_can_view_and_update_tour(): void
    {
        $country = $this->createCountry();

        $tour = Tour::create([
            'name' => 'Rome Tour',
            'number' => 'TOUR-001',
            'country_id' => $country->id,
        ]);

        $this->authenticated()
            ->getJson("/api/tours/{$tour->id}")
            ->assertOk()
            ->assertJsonPath('tour.name', 'Rome Tour');

        $this->authenticated()
            ->putJson("/api/tours/{$tour->id}", [
                'name' => 'Venice Tour',
                'number' => 'TOUR-001',
                'country_id' => $country->id,
            ])
            ->assertOk()
            ->assertJsonPath('tour.name', 'Venice Tour');

        $this->assertDatabaseHas('tours', [
            'id' => $tour->id,
            'name' => 'Venice Tour',
        ]);
    }

    public function test_user_can_delete_tour_and_client_assignment_is_cleared(): void
    {
        $country = $this->createCountry();

        $tour = Tour::create([
            'name' => 'Rome Tour',
            'number' => 'TOUR-001',
            'country_id' => $country->id,
        ]);

        $client = Client::create([
            'full_name' => 'Test Client',
            'phone' => '+79870000001',
            'number' => 'CLIENT-001',
            'tour_id' => $tour->id,
        ]);

        $this->authenticated()
            ->deleteJson("/api/tours/{$tour->id}")
            ->assertOk();

        $this->assertDatabaseMissing('tours', [
            'id' => $tour->id,
        ]);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'tour_id' => null,
        ]);
    }

    public function test_unauthorized_user_cannot_get_tours(): void
    {
        $this->getJson('/api/tours')
            ->assertUnauthorized();
    }
}