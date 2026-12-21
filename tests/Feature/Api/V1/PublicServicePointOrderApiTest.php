<?php

namespace Tests\Feature\Api\V1;

use App\Models\Business;
use App\Models\Order;
use App\Models\ServicePoint;

class PublicServicePointOrderApiTest extends ApiTestCase
{
    public function test_active_orders_can_be_fetched_using_service_point_code(): void
    {
        $business = Business::create(['name' => 'Order Cafe', 'type' => 'restaurant', 'status' => 'active']);
        $point = ServicePoint::create([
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
        $active = Order::create([
            'business_id' => $business->id,
            'service_point_id' => $point->id,
            'order_number' => 'ORD-SP-101',
            'order_type' => 'dine_in',
            'subtotal' => 500,
            'tax' => 25,
            'discount' => 0,
            'total' => 525,
            'payment_status' => 'unpaid',
            'order_status' => 'preparing',
            'customer_name' => 'Guest Customer',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '+919876543210',
        ]);
        Order::create([
            'business_id' => $business->id,
            'service_point_id' => $point->id,
            'order_number' => 'ORD-SP-100',
            'order_type' => 'dine_in',
            'subtotal' => 200,
            'tax' => 0,
            'discount' => 0,
            'total' => 200,
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ]);

        $this->getJson('/api/v1/service-points/code/SP-EBWIKAIG/active-orders')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $active->id)
            ->assertJsonPath('data.0.order_number', 'ORD-SP-101')
            ->assertJsonPath('data.0.customer_name', 'Guest Customer')
            ->assertJsonPath('data.0.customer_email', 'guest@example.com')
            ->assertJsonPath('data.0.customer_phone', '+919876543210')
            ->assertJsonMissing(['order_number' => 'ORD-SP-100']);

        $this->getJson('/api/v1/service-points/code/sp_j1lx9eefpax2tpl4kkzyrhp79p7i1rdx/active-orders')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $active->id)
            ->assertJsonMissing(['order_number' => 'ORD-SP-100']);
    }

    public function test_unknown_service_point_code_returns_not_found_for_active_orders(): void
    {
        $this->getJson('/api/v1/service-points/code/SP-UNKNOWN/active-orders')
            ->assertNotFound();
    }
}
