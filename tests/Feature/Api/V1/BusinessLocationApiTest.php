<?php

namespace Tests\Feature\Api\V1;

use App\Models\Business;
use App\Models\ServicePoint;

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

    public function test_business_location_can_be_fetched_using_service_point_code(): void
    {
        $business = Business::create([
            'name' => 'QR Cafe',
            'type' => 'restaurant',
            'latitude' => '28.4143580',
            'longitude' => '76.9801300',
            'status' => 'active',
        ]);
        ServicePoint::create([
            'business_id' => $business->id,
            'code' => 'SP-EBWIKAIG',
            'qr_identifier' => 'sp_j1lx9eefpax2tpl4kkzyrhp79p7i1rdx',
            'name' => 'Table 1',
            'seats' => 4,
            'category' => 'Main Hall',
            'point_type' => 'table',
            'status' => 'available',
            'is_active' => true,
        ]);

        $this->getJson('/api/v1/service-points/code/SP-EBWIKAIG/business-location')
            ->assertOk()
            ->assertJsonPath('data.latitude', '28.4143580')
            ->assertJsonPath('data.longitude', '76.9801300')
            ->assertJsonMissing(['code' => 'SP-EBWIKAIG']);

        $this->getJson('/api/v1/service-points/code/sp_j1lx9eefpax2tpl4kkzyrhp79p7i1rdx/business-location')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.latitude', '28.4143580')
            ->assertJsonPath('data.longitude', '76.9801300');
    }

    public function test_unknown_service_point_code_returns_not_found(): void
    {
        $this->getJson('/api/v1/service-points/code/SP-UNKNOWN/business-location')
            ->assertNotFound();
    }

    public function test_owner_can_update_own_business_location_using_token(): void
    {
        [$business, $owner] = $this->createBusinessUser('location-owner@example.com');

        $this->withHeaders($this->authHeaders($owner))
            ->patchJson('/api/v1/business/location', [
                'latitude' => 28.7041000,
                'longitude' => 77.1025000,
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Business location updated')
            ->assertJsonPath('data.latitude', '28.7041')
            ->assertJsonPath('data.longitude', '77.1025');

        $this->assertDatabaseHas('businesses', [
            'id' => $business->id,
            'latitude' => '28.7041',
            'longitude' => '77.1025',
        ]);
    }

    public function test_business_location_update_requires_token_and_valid_coordinates(): void
    {
        $this->patchJson('/api/v1/business/location', [
            'latitude' => 28.7041,
            'longitude' => 77.1025,
        ])->assertUnauthorized();

        [, $owner] = $this->createBusinessUser('invalid-location-owner@example.com');

        $this->withHeaders($this->authHeaders($owner))
            ->patchJson('/api/v1/business/location', [
                'latitude' => 100,
                'longitude' => 200,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude', 'longitude']);
    }
}
