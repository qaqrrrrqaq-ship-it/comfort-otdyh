<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\Country;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class TourTest extends TestCase
{
    public function test_tour_has_correct_fillable_attributes(): void
    {
        $tour = new Tour();

        $this->assertSame(
            ['name', 'number', 'country_id'],
            $tour->getFillable()
        );
    }

    public function test_tour_can_be_created_with_attributes(): void
    {
        $tour = new Tour([
            'name' => 'Summer vacation',
            'number' => 'TOUR-001',
            'country_id' => 1,
        ]);

        $this->assertSame('Summer vacation', $tour->name);
        $this->assertSame('TOUR-001', $tour->number);
        $this->assertSame(1, $tour->country_id);
    }

    public function test_tour_belongs_to_country(): void
    {
        $tour = new Tour();

        $relation = $tour->country();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Country::class, $relation->getRelated());
    }

    public function test_tour_has_many_clients(): void
    {
        $tour = new Tour();

        $relation = $tour->clients();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Client::class, $relation->getRelated());
    }
}