<?php

namespace Tests\Feature;

use App\Models\BusinessType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BusinessOwnerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_loads_and_is_linked_from_login(): void
    {
        BusinessType::create([
            'name' => 'Food Truck',
            'slug' => 'food-truck',
            'icon' => '🚚',
            'sort_order' => 5,
        ]);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Create admin account')
            ->assertSee('Step')
            ->assertSee('Food Truck')
            ->assertSee('food-truck');
        $this->get('/login')->assertOk()->assertSee('Create admin account');
    }

    public function test_inactive_business_type_is_not_shown_or_accepted(): void
    {
        BusinessType::where('slug', 'bakery')->update(['is_active' => false]);

        $this->get('/register')->assertOk()->assertDontSee('Bakery');

        $this->post('/register', ['business_type' => 'bakery'])
            ->assertSessionHasErrors('business_type');
    }

    public function test_guest_can_create_owner_account_with_valid_otp(): void
    {
        Mail::fake();
        Http::fake(['https://nominatim.openstreetmap.org/reverse*' => Http::response([
            'display_name' => 'Connaught Place, New Delhi, Delhi, India',
            'address' => [
                'city' => 'New Delhi', 'state_district' => 'New Delhi', 'state' => 'Delhi',
                'country' => 'India', 'country_code' => 'in', 'postcode' => '110001',
            ],
        ])]);
        $email = 'new-owner@example.com';
        Cache::put('auth:email-otp:'.sha1($email), ['email' => $email, 'otp_hash' => Hash::make('1234')], 300);

        $response = $this->post('/register', [
            'business_type' => 'restaurant', 'business_name' => 'New Restaurant', 'latitude' => '28.6139000', 'longitude' => '77.2090000', 'country_code' => '+91', 'phone' => '9876543210', 'email' => $email,
            'password' => 'password123', 'password_confirmation' => 'password123', 'otp' => '1234',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => $email, 'phone' => '+919876543210', 'role' => 'owner', 'status' => 'active']);
        $this->assertDatabaseHas('businesses', [
            'name' => 'New Restaurant', 'type' => 'restaurant', 'latitude' => '28.6139000', 'longitude' => '77.2090000',
            'address' => 'Connaught Place, New Delhi, Delhi, India', 'city' => 'New Delhi', 'district' => 'New Delhi',
            'state' => 'Delhi', 'country' => 'India', 'pincode' => '110001', 'timezone' => 'Asia/Kolkata',
            'currency' => 'INR', 'currency_symbol' => '₹', 'business_email' => $email,
        ]);
        $this->assertNull(Cache::get('auth:email-otp:'.sha1($email)));
    }

    public function test_registration_rejects_invalid_otp(): void
    {
        $this->post('/register', [
            'business_type' => 'cafe', 'business_name' => 'New Cafe', 'latitude' => '28.6139000', 'longitude' => '77.2090000', 'country_code' => '+91', 'phone' => '9876543210', 'email' => 'owner@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123', 'otp' => '9999',
        ])->assertSessionHasErrors('otp');

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('businesses', 0);
    }
}
