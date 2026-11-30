<?php

namespace Tests\Feature\Api\V1;

use App\Models\BusinessType;

class BusinessTypeApiTest extends ApiTestCase
{
    public function test_mobile_app_can_list_active_business_types_without_authentication(): void
    {
        BusinessType::where('slug', 'bakery')->update(['is_active' => false]);
        BusinessType::create([
            'name' => 'Food Truck',
            'slug' => 'food-truck',
            'icon' => '🚚',
            'sort_order' => 5,
        ]);

        $this->getJson('/api/v1/business-types')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Business types')
            ->assertJsonPath('data.0.name', 'Food Truck')
            ->assertJsonPath('data.0.slug', 'food-truck')
            ->assertJsonPath('data.0.icon', '🚚')
            ->assertJsonMissing(['slug' => 'bakery']);
    }
}
