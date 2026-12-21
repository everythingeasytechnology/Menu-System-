<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ServicePoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicePointTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Business $business;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = $this->signInBusinessOwner('service-point-owner@example.com');
        $this->business = Business::create([
            'owner_user_id' => $this->owner->id,
            'name' => 'Service Point Cafe',
            'type' => 'restaurant',
            'status' => 'active',
        ]);
        $this->owner->update(['business_id' => $this->business->id]);
    }

    /**
     * Test index lists points and categories.
     */
    public function test_service_points_index_loads_correctly(): void
    {
        ServicePoint::create([
            'code' => 'SP-9999',
            'name' => 'Premium Cabin',
            'seats' => 4,
            'category' => 'VVIP Lounges',
            'status' => 'available',
        ]);

        $response = $this->get('/service-points');

        $response->assertStatus(200);
        $response->assertSee('Premium Cabin');
        $response->assertSee('SP-9999');
        $response->assertSee('VVIP Lounges');
    }

    /**
     * Test storing service point auto-generates code.
     */
    public function test_can_create_service_point_with_auto_generated_code(): void
    {
        $data = [
            'name' => 'Special Table A',
            'seats' => 6,
            'category' => 'Terrace Garden',
        ];

        $response = $this->post('/service-points', $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('service_points', [
            'name' => 'Special Table A',
            'code' => 'SP-0001',
            'business_id' => $this->business->id,
            'seats' => 6,
            'category' => 'Terrace Garden',
        ]);
    }

    /**
     * Test updating state.
     */
    public function test_can_update_service_point_state(): void
    {
        $point = ServicePoint::create([
            'code' => 'SP-0001',
            'name' => 'Table 1',
            'seats' => 4,
            'category' => 'Dining Hall',
            'status' => 'available',
        ]);

        $updateData = [
            'status' => 'occupied',
            'items' => ['1x Cheeseburger', '1x Coke'],
            'amount' => 250.00,
        ];

        $response = $this->put("/service-points/{$point->id}", $updateData);

        $response->assertStatus(200);
        $response->assertJsonPath('point.status', 'occupied');
        $response->assertJsonPath('point.amount', 250);

        $point->refresh();
        $this->assertEquals('occupied', $point->status);
        $this->assertCount(2, $point->items);
        $this->assertEquals(250.00, $point->amount);
    }

    public function test_available_point_does_not_show_or_reuse_previous_bill(): void
    {
        $point = ServicePoint::create([
            'business_id' => $this->business->id,
            'code' => 'SP-STALE', 'name' => 'Vacant Table', 'seats' => 4, 'category' => 'Dining Hall',
            'status' => 'available', 'is_active' => true,
            'order_number' => 'ORD-PREVIOUS', 'amount' => 99, 'items' => [['label' => '1x Pizza (Small)']],
        ]);
        $previousOrder = Order::create([
            'business_id' => $this->business->id, 'service_point_id' => $point->id,
            'order_number' => 'ORD-PREVIOUS', 'order_type' => 'dine_in', 'subtotal' => 99, 'total' => 99,
            'payment_status' => 'paid', 'order_status' => 'completed',
        ]);

        $this->get('/service-points')
            ->assertOk()
            ->assertViewHas('points', function ($points) use ($point) {
                $payload = $points->firstWhere('id', $point->id);

                return $payload['status'] === 'available' && $payload['amount'] === 0.0
                    && $payload['items'] === [] && $payload['order_number'] === null;
            });

        $this->putJson("/service-points/{$point->id}", ['status' => 'occupied'])
            ->assertOk()
            ->assertJsonPath('point.amount', 0)
            ->assertJsonPath('point.items', []);

        $this->putJson("/service-points/{$point->id}", [
            'status' => 'available', 'amount' => 99, 'items' => [['label' => '1x Pizza (Small)']],
        ])->assertOk()
            ->assertJsonPath('point.status', 'available')
            ->assertJsonPath('point.amount', 0)
            ->assertJsonPath('point.items', [])
            ->assertJsonPath('point.order_number', null);

        $this->assertDatabaseHas('service_points', ['id' => $point->id, 'amount' => 0, 'items' => null, 'order_number' => null]);
        $this->assertDatabaseHas('orders', ['id' => $previousOrder->id, 'total' => 99, 'order_status' => 'completed']);

        $order = $this->createOrderForPoint($point, ['order_status' => 'ready', 'total' => 150]);
        $this->get('/service-points')->assertViewHas('points', function ($points) use ($point, $order) {
            $payload = $points->firstWhere('id', $point->id);

            return $payload['status'] === 'occupied' && $payload['amount'] === 150.0
                && $payload['active_orders'][0]['id'] === $order->id;
        });
        $this->putJson("/service-points/{$point->id}", ['status' => 'available'])->assertStatus(422);
    }

    public function test_service_point_scanner_renders_branded_qr_png(): void
    {
        config(['app.customer_menu_url' => 'https://menu.example.com/{qr}']);
        $point = ServicePoint::create([
            'business_id' => $this->business->id,
            'code' => 'SP-SCAN-1',
            'qr_identifier' => 'sp_scan_test',
            'name' => 'Scanner Table',
            'seats' => 4,
            'category' => 'Dining Hall',
            'point_type' => 'table',
            'status' => 'available',
            'is_active' => true,
        ]);

        $scanUrl = 'https://menu.example.com/'.$point->code;
        $this->get('/service-points')
            ->assertOk()
            ->assertViewHas('points', fn ($points) => $points->firstWhere('id', $point->id)['scan_url'] === $scanUrl);

        $response = $this->get("/service-points/{$point->id}/scanner");

        $response->assertOk();
        $this->assertStringContainsString('image/png', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('inline', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith("\x89PNG\r\n\x1A\n", $response->getContent());

        $download = $this->get("/service-points/{$point->id}/scanner?download=1");

        $download->assertOk();
        $this->assertStringContainsString('attachment', $download->headers->get('Content-Disposition'));
        $this->assertSame([1100, 1560], array_slice(getimagesizefromstring($download->getContent()), 0, 2));
        $this->assertSame(app(\App\Services\QrCodeService::class)->scannerCardPng($scanUrl, $this->business->name, $point->name), $download->getContent());
        $this->assertSame($response->getContent(), $download->getContent());
    }

    public function test_scanner_print_sheets_are_paginated_and_scoped_to_active_business_points(): void
    {
        config(['app.customer_menu_url' => 'https://menu.example.com/{qr}']);
        $points = collect(range(1, 7))->map(fn ($number) => ServicePoint::create([
            'business_id' => $this->business->id,
            'code' => 'SP-PRINT-'.$number,
            'name' => 'Print Table '.$number,
            'seats' => 4,
            'category' => 'Dining Hall',
            'status' => 'available',
            'is_active' => true,
        ]));
        $otherBusiness = Business::create(['name' => 'Other Cafe', 'type' => 'restaurant']);
        $otherPoint = ServicePoint::create([
            'business_id' => $otherBusiness->id, 'code' => 'SP-OTHER', 'name' => 'Other Table', 'seats' => 4,
            'category' => 'Dining Hall', 'status' => 'available', 'is_active' => true,
        ]);
        ServicePoint::create([
            'business_id' => $this->business->id, 'code' => 'SP-INACTIVE', 'name' => 'Inactive Table', 'seats' => 4,
            'category' => 'Dining Hall', 'status' => 'available', 'is_active' => false,
        ]);

        $this->get('/service-points/scanners/print')
            ->assertOk()
            ->assertViewHas('sheets', fn ($sheets) => $sheets->map->count()->values()->all() === [6, 1])
            ->assertViewHas('cutGuides', true)
            ->assertSeeText('Scan to Order')
            ->assertSeeText('Smart Menu')
            ->assertDontSee('SP-PRINT-1')
            ->assertDontSee('SP-OTHER')
            ->assertDontSee('SP-INACTIVE');

        $this->get('/service-points/scanners/print?per_page=4&cut_guides=0')
            ->assertOk()
            ->assertViewHas('cutGuides', false)
            ->assertViewHas('sheets', fn ($sheets) => $sheets->map->count()->values()->all() === [4, 3]);

        $point = $points->first();
        $this->get('/service-points/scanners/print?point='.$point->id)
            ->assertOk()
            ->assertViewHas('cards', fn ($cards) => $cards->count() === 1 && $cards->first()['name'] === $point->name)
            ->assertSeeText('Print Table 1')
            ->assertDontSee('SP-PRINT-1');

        $this->get('/service-points/scanners/print?point='.$otherPoint->id)->assertNotFound();
    }

    public function test_checkout_settle_completes_paid_orders_and_frees_service_point(): void
    {
        $point = ServicePoint::create([
            'business_id' => $this->business->id,
            'code' => 'SP-SETTLE-1',
            'qr_identifier' => 'sp_settle_test',
            'name' => 'Table 7',
            'seats' => 4,
            'category' => 'Dining Hall',
            'point_type' => 'table',
            'status' => 'occupied',
            'is_active' => true,
            'order_number' => '2 active orders',
            'amount' => 500,
            'items' => [['label' => 'Legacy Item']],
        ]);
        $firstOrder = $this->createOrderForPoint($point, [
            'order_number' => 'ORD-SP-SETTLE-1',
            'total' => 252,
            'order_status' => 'served',
            'payment_status' => 'unpaid',
        ]);
        $secondOrder = $this->createOrderForPoint($point, [
            'order_number' => 'ORD-SP-SETTLE-2',
            'total' => 189,
            'order_status' => 'ready',
            'payment_status' => 'pending',
        ]);

        $response = $this->postJson("/service-points/{$point->id}/settle");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('settled_order_count', 2)
            ->assertJsonPath('point.status', 'available')
            ->assertJsonPath('point.amount', 0)
            ->assertJsonPath('point.active_order_count', 0);

        foreach ([$firstOrder, $secondOrder] as $order) {
            $this->assertDatabaseHas('orders', [
                'id' => $order->id,
                'order_status' => 'completed',
                'payment_status' => 'paid',
            ]);

            $this->assertDatabaseHas('payments', [
                'order_id' => $order->id,
                'business_id' => $this->business->id,
                'payment_method' => 'cash',
                'status' => 'paid',
            ]);
        }

        $this->assertDatabaseHas('service_points', [
            'id' => $point->id,
            'status' => 'available',
            'order_number' => null,
            'amount' => 0,
            'items' => null,
        ]);
    }

    /**
     * Test deleting service point.
     */
    public function test_can_delete_service_point(): void
    {
        $point = ServicePoint::create([
            'code' => 'SP-0001',
            'name' => 'Table 1',
            'seats' => 4,
            'category' => 'Dining Hall',
            'status' => 'available',
        ]);

        $response = $this->delete("/service-points/{$point->id}");

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseMissing('service_points', ['id' => $point->id]);
    }

    private function createOrderForPoint(ServicePoint $point, array $overrides = []): Order
    {
        $order = Order::create(array_merge([
            'business_id' => $this->business->id,
            'service_point_id' => $point->id,
            'user_id' => $this->owner->id,
            'order_number' => 'ORD-SP-'.uniqid(),
            'order_type' => 'dine_in',
            'customer_name' => 'Walk-in Customer',
            'customer_phone' => '9876543210',
            'subtotal' => 240,
            'tax' => 12,
            'discount' => 0,
            'total' => 252,
            'payment_status' => 'unpaid',
            'order_status' => 'preparing',
            'notes' => null,
        ], $overrides));

        $order->items()->create([
            'item_name' => 'Veg Burger',
            'variant_label' => null,
            'price' => $order->total,
            'quantity' => 1,
            'status' => $order->order_status,
            'tax' => 0,
            'discount' => 0,
            'total' => $order->total,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'business_id' => $this->business->id,
            'payment_method' => 'cash',
            'amount' => $order->total,
            'status' => 'pending',
        ]);

        return $order;
    }
}
