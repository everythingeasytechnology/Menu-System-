<?php

namespace Tests\Feature\Api\V1;

use App\Mail\BusinessRegistrationSuccessMail;
use App\Mail\EmailOtpMail;
use App\Models\MailSetting;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

class AuthApiTest extends ApiTestCase
{
    public function test_register_creates_business_user_and_token(): void
    {
        Http::fake(['https://nominatim.openstreetmap.org/reverse*' => Http::response([
            'display_name' => 'Connaught Place, New Delhi, Delhi, India',
            'address' => [
                'city' => 'New Delhi', 'state_district' => 'New Delhi', 'state' => 'Delhi',
                'country' => 'India', 'country_code' => 'in', 'postcode' => '110001',
            ],
        ])]);
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Akhil',
            'email' => 'akhil@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'business_name' => 'Everything Easy Cafe',
            'business_type' => 'restaurant',
            'latitude' => 28.6139000,
            'longitude' => 77.2090000,
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.business.name', 'Everything Easy Cafe')
            ->assertJsonPath('data.business.latitude', '28.6139')
            ->assertJsonPath('data.business.longitude', '77.209')
            ->assertJsonPath('data.business.city', 'New Delhi')
            ->assertJsonPath('data.business.pincode', '110001');

        $this->assertDatabaseHas('businesses', [
            'name' => 'Everything Easy Cafe', 'latitude' => '28.6139', 'longitude' => '77.209',
            'address' => 'Connaught Place, New Delhi, Delhi, India', 'district' => 'New Delhi', 'state' => 'Delhi',
            'country' => 'India', 'pincode' => '110001', 'currency' => 'INR', 'currency_symbol' => '₹',
        ]);
        $this->assertDatabaseHas('users', ['email' => 'akhil@example.com', 'role' => 'owner']);
    }

    public function test_register_sends_success_email_when_smtp_is_enabled(): void
    {
        Mail::fake();
        Http::fake(['https://nominatim.openstreetmap.org/reverse*' => Http::response([], 503)]);
        $this->enableSmtpSettings();

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Mail Owner',
            'email' => 'mail-owner@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'business_name' => 'Mail Cafe',
            'business_type' => 'restaurant',
            'latitude' => 28.6139000,
            'longitude' => 77.2090000,
        ])->assertCreated()
            ->assertJsonPath('data.business.name', 'Mail Cafe');

        Mail::assertSent(BusinessRegistrationSuccessMail::class, function (BusinessRegistrationSuccessMail $mail) {
            return $mail->hasTo('mail-owner@example.com')
                && $mail->business->name === 'Mail Cafe';
        });
    }

    public function test_login_returns_token_and_me_requires_authentication(): void
    {
        [$business, $user] = $this->createBusinessUser('login@example.com');

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $login->assertOk()->assertJsonPath('data.business.id', $business->id);
        $token = $login->json('data.access_token');

        $this->getJson('/api/v1/auth/me')->assertUnauthorized();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.id', $user->id);
    }

    public function test_token_status_returns_only_user_status_from_bearer_token(): void
    {
        [, $user] = $this->createBusinessUser('token-status@example.com');
        $token = $user->createApiToken('status-check');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/token-status')
            ->assertOk()
            ->assertJsonPath('message', 'User status')
            ->assertJsonPath('data.status', 'active')
            ->assertJsonMissing(['email' => $user->email]);
    }

    public function test_token_status_returns_suspended_status_even_after_token_is_revoked(): void
    {
        [, $user] = $this->createBusinessUser('revoked-token-status@example.com');
        $token = $user->createApiToken('status-check');

        $user->update(['status' => 'suspended']);
        $user->accessTokens()->update(['revoked_at' => now()]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/token-status')
            ->assertOk()
            ->assertJsonPath('data.status', 'suspended');
    }

    public function test_can_check_email_availability_for_step_form(): void
    {
        $this->createBusinessUser('taken@example.com');

        $this->postJson('/api/v1/auth/check-email', [
            'email' => 'taken@example.com',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Email already exists')
            ->assertJsonPath('data.field', 'email')
            ->assertJsonPath('data.exists', true)
            ->assertJsonPath('data.available', false);

        $this->postJson('/api/v1/auth/check-email', [
            'email' => 'available@example.com',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Email is available')
            ->assertJsonPath('data.exists', false)
            ->assertJsonPath('data.available', true);
    }

    public function test_can_check_phone_availability_for_step_form(): void
    {
        [, $user] = $this->createBusinessUser('phone-check@example.com');
        $user->update(['phone' => '+919999999999']);

        $this->postJson('/api/v1/auth/check-phone', [
            'phone' => '+919999999999',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Phone number already exists')
            ->assertJsonPath('data.field', 'phone')
            ->assertJsonPath('data.exists', true)
            ->assertJsonPath('data.available', false);

        $this->postJson('/api/v1/auth/check-phone', [
            'phone' => '+918888888888',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Phone number is available')
            ->assertJsonPath('data.exists', false)
            ->assertJsonPath('data.available', true);
    }

    public function test_email_otp_requires_enabled_smtp_settings(): void
    {
        $this->postJson('/api/v1/auth/email-otp', [
            'email' => 'otp@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'SMTP settings are not enabled.');
    }

    public function test_email_otp_sends_mail_when_smtp_is_enabled(): void
    {
        Mail::fake();
        $this->enableSmtpSettings();

        $response = $this->postJson('/api/v1/auth/email-otp', [
            'email' => 'otp-mail@example.com',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Email OTP sent')
            ->assertJsonPath('data.email', 'otp-mail@example.com')
            ->assertJsonPath('data.expires_in_seconds', 300)
            ->assertJsonPath('data.mode', 'smtp')
            ->assertJsonPath('data.mail_sent', true);

        $returnedOtp = $response->json('data.otp');
        $this->assertMatchesRegularExpression('/^\d{4}$/', $returnedOtp);

        Mail::assertSent(EmailOtpMail::class, function (EmailOtpMail $mail) use ($returnedOtp) {
            return $mail->hasTo('otp-mail@example.com')
                && $mail->otp === $returnedOtp;
        });

        $cachedOtp = Cache::get('auth:email-otp:'.sha1('otp-mail@example.com'));

        $this->assertIsArray($cachedOtp);
        $this->assertSame('otp-mail@example.com', $cachedOtp['email']);
        $this->assertTrue(Hash::check($returnedOtp, $cachedOtp['otp_hash']));
    }

    public function test_email_otp_can_be_verified(): void
    {
        Mail::fake();
        $this->enableSmtpSettings();

        $this->postJson('/api/v1/auth/email-otp', [
            'email' => 'verify-otp@example.com',
        ])->assertOk();

        $sentOtp = null;

        Mail::assertSent(EmailOtpMail::class, function (EmailOtpMail $mail) use (&$sentOtp) {
            $sentOtp = $mail->otp;

            return $mail->hasTo('verify-otp@example.com');
        });

        $this->postJson('/api/v1/auth/email-otp/verify', [
            'email' => 'verify-otp@example.com',
            'otp' => '0000',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Invalid or expired OTP.');

        $this->postJson('/api/v1/auth/email-otp/verify', [
            'email' => 'verify-otp@example.com',
            'otp' => $sentOtp,
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Email OTP verified')
            ->assertJsonPath('data.email', 'verify-otp@example.com')
            ->assertJsonPath('data.verified', true);

        $this->assertNull(Cache::get('auth:email-otp:'.sha1('verify-otp@example.com')));
    }

    public function test_forgot_password_api_sends_reset_link_for_active_mobile_user(): void
    {
        Notification::fake();
        $this->enableSmtpSettings();

        $staff = User::create([
            'name' => 'Mobile Staff',
            'email' => 'mobile-reset@example.com',
            'password' => 'password123',
            'role' => 'waiter',
            'status' => 'active',
        ]);

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'mobile-reset@example.com',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Password reset link sent to your email.')
            ->assertJsonPath('data.email', 'mobile-reset@example.com')
            ->assertJsonPath('data.mail_sent', true);

        Notification::assertSentTo($staff, ResetPassword::class);
    }

    public function test_forgot_password_api_rejects_missing_or_inactive_email(): void
    {
        Notification::fake();
        $this->enableSmtpSettings();

        User::create([
            'name' => 'Inactive Staff',
            'email' => 'inactive-mobile-reset@example.com',
            'password' => 'password123',
            'role' => 'waiter',
            'status' => 'inactive',
        ]);

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'missing-mobile-reset@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'We could not find an active account with that email.');

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'inactive-mobile-reset@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'We could not find an active account with that email.');

        Notification::assertNothingSent();
    }

    public function test_reset_password_api_updates_password_from_reset_link_token(): void
    {
        $staff = User::create([
            'name' => 'Reset Staff',
            'email' => 'reset-token-mobile@example.com',
            'password' => 'password123',
            'role' => 'waiter',
            'status' => 'active',
        ]);

        $token = Password::broker()->createToken($staff);

        $this->postJson('/api/v1/auth/reset-password', [
            'email' => 'reset-token-mobile@example.com',
            'token' => $token,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Password reset successfully');

        $this->assertTrue(Hash::check('new-password123', $staff->fresh()->password));
    }

    public function test_auth_login_returns_token_for_active_staff(): void
    {
        [$business] = $this->createBusinessUser('staff-login-owner@example.com');
        $staff = User::create([
            'business_id' => $business->id,
            'name' => 'Rahul Waiter',
            'email' => 'staff-login@example.com',
            'password' => 'password123',
            'role' => 'waiter',
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'staff-login@example.com',
            'password' => 'password123',
            'device_name' => 'Waiter App',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Logged in successfully')
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.id', $staff->id)
            ->assertJsonPath('data.user.role', 'waiter')
            ->assertJsonPath('data.business.id', $business->id)
            ->assertJsonStructure(['data' => ['access_token']]);

        $token = $response->json('data.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.id', $staff->id);
    }

    public function test_auth_login_rejects_inactive_staff(): void
    {
        [$business] = $this->createBusinessUser('inactive-staff-owner@example.com');
        User::create([
            'business_id' => $business->id,
            'name' => 'Inactive Waiter',
            'email' => 'inactive-staff-login@example.com',
            'password' => 'password123',
            'role' => 'waiter',
            'status' => 'inactive',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'inactive-staff-login@example.com',
            'password' => 'password123',
        ])
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Your account has been marked inactive by admin.')
            ->assertJsonPath('errors.account_status.0', 'inactive');
    }

    public function test_auth_login_rejects_suspended_staff_with_status_message(): void
    {
        [$business] = $this->createBusinessUser('suspended-staff-owner@example.com');
        User::create([
            'business_id' => $business->id,
            'name' => 'Suspended Waiter',
            'email' => 'suspended-staff-login@example.com',
            'password' => 'password123',
            'role' => 'waiter',
            'status' => 'suspended',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'suspended-staff-login@example.com',
            'password' => 'password123',
        ])
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Your account has been suspended by admin.')
            ->assertJsonPath('errors.account_status.0', 'suspended');
    }

    private function enableSmtpSettings(): void
    {
        MailSetting::create([
            'enabled' => true,
            'mailer' => 'smtp',
            'host' => 'smtp.example.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'smtp-user',
            'password' => 'smtp-secret',
            'from_address' => 'noreply@example.com',
            'from_name' => 'EverythingEasy',
            'timeout' => 30,
        ]);
    }
}
