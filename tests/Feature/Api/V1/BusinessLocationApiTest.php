<?php

namespace Tests\Feature\Api\V1;

use App\Models\Business;

class BusinessLocationApiTest extends ApiTestCase
{
    public function test_location_can_be_fetched_using_only_business_id(): void
    {
        $business = Business::create([
            'name' => 'Location Cafe',
            'type' => 'restaurant',
            'latitude' => '28.4143580',
            'longitude' => '76.9801300',
            'status' => 'active',
        ]);

        $this->getJson('/api/v1/businesses/'.$business->id.'/location')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.latitude', '28.4143580')
            ->assertJsonPath('data.longitude', '76.9801300')
            ->assertJsonMissing(['name' => 'Location Cafe']);
    }

    public function test_unknown_business_location_returns_not_found(): void
    {
        $this->getJson('/api/v1/businesses/999999/location')->assertNotFound();
    }
}
