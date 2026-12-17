<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class ClientTest extends TestCase
{
    public function test_client_has_correct_fillable_attributes(): void
    {
        $client = new Client();

        $this->assertSame(
            ['full_name', 'phone', 'number', 'tour_id'],
            $client->getFillable()
        );
    }

    public function test_client_can_be_created_with_attributes(): void
    {
        $client = new Client([
            'full_name' => 'Ivan Ivanov',
            'phone' => '+358401234567',
            'number' => 'CLIENT-001',
            'tour_id' => 1,
        ]);

        $this->assertSame('Ivan Ivanov', $client->full_name);
        $this->assertSame('+358401234567', $client->phone);
        $this->assertSame('CLIENT-001', $client->number);
        $this->assertSame(1, $client->tour_id);
    }

    public function test_client_belongs_to_tour(): void
    {
        $client = new Client();

        $relation = $client->tour();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Tour::class, $relation->getRelated());
    }
}