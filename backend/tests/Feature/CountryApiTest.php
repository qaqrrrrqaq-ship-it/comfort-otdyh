<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Tour;

class CountryApiTest extends ApiTestCase
{
    public function test_user_can_get_countries(): void
    {
        Country::create(['name' => 'Italy']);
        Country::create(['name' => 'France']);

        $this->authenticated()
            ->getJson('/api/countries')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Italy'])
            ->assertJsonFragment(['name' => 'France']);
    }

    public function test_user_can_create_country(): void
    {
        $this->authenticated()
            ->postJson('/api/countries', [
                'name' => 'Spain',
            ])
            ->assertCreated()
            ->assertJsonPath('country.name', 'Spain');

        $this->assertDatabaseHas('countries', [
            'name' => 'Spain',
        ]);
    }

    public function test_country_name_is_required_and_unique(): void
    {
        Country::create(['name' => 'Italy']);

        $this->authenticated()
            ->postJson('/api/countries', [
                'name' => 'Italy',
            ])
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);

        $this->authenticated()
            ->postJson('/api/countries', [
                'name' => '',
            ])
            ->assertUnprocessable();
    }

    public function test_user_can_view_and_update_country(): void
    {
        $country = Country::create(['name' => 'Italy']);

        $this->authenticated()
            ->getJson("/api/countries/{$country->id}")
            ->assertOk()
            ->assertJsonPath('country.name', 'Italy');

        $this->authenticated()
            ->putJson("/api/countries/{$country->id}", [
                'name' => 'Updated Italy',
            ])
            ->assertOk()
            ->assertJsonPath('country.name', 'Updated Italy');

        $this->assertDatabaseHas('countries', [
            'id' => $country->id,
            'name' => 'Updated Italy',
        ]);
    }

    public function test_user_can_delete_country_without_tours(): void
    {
        $country = Country::create(['name' => 'Germany']);

        $this->authenticated()
            ->deleteJson("/api/countries/{$country->id}")
            ->assertOk();

        $this->assertDatabaseMissing('countries', [
            'id' => $country->id,
        ]);
    }

    public function test_country_with_tours_cannot_be_deleted(): void
    {
        $country = Country::create(['name' => 'Italy']);

        Tour::create([
            'name' => 'Rome Tour',
            'number' => 'TOUR-001',
            'country_id' => $country->id,
        ]);

        $this->authenticated()
            ->deleteJson("/api/countries/{$country->id}")
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors']);

        $this->assertDatabaseHas('countries', [
            'id' => $country->id,
        ]);
    }

    public function test_unauthorized_user_cannot_get_countries(): void
    {
        $this->getJson('/api/countries')
            ->assertUnauthorized();
    }
}