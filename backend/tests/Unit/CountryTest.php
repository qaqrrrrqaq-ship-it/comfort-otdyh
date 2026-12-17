<?php

namespace Tests\Unit;

use App\Models\Country;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class CountryTest extends TestCase
{
    public function test_country_has_correct_fillable_attributes(): void
    {
        $country = new Country();

        $this->assertSame(['name'], $country->getFillable());
    }

    public function test_country_can_be_created_with_name(): void
    {
        $country = new Country([
            'name' => 'Finland',
        ]);

        $this->assertSame('Finland', $country->name);
    }

    public function test_country_has_many_tours(): void
    {
        $country = new Country();

        $relation = $country->tours();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Tour::class, $relation->getRelated());
    }
}