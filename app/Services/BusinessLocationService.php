<?php

namespace App\Services;

use DateTimeZone;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use NumberFormatter;
use Throwable;

class BusinessLocationService
{
    public function resolve(string $latitude, string $longitude): array
    {
        $endpoint = config('services.geocoding.reverse_url');
        $cacheKey = 'business-location:'.sha1($endpoint.':'.(float) $latitude.':'.(float) $longitude);

        try {
            $result = Cache::lock('business-location:reverse-geocode', 15)->block(8, function () use ($cacheKey, $endpoint, $latitude, $longitude) {
                return Cache::remember($cacheKey, now()->addDays(7), function () use ($endpoint, $latitude, $longitude) {
                    try {
                        return Http::acceptJson()
                            ->withUserAgent('EverythingEasy SmartMenu ('.config('app.url').')')
                            ->connectTimeout(3)
                            ->timeout(5)
                            ->get($endpoint, [
                                'format' => 'jsonv2',
                                'lat' => $latitude,
                                'lon' => $longitude,
                                'addressdetails' => 1,
                                'accept-language' => 'en',
                            ])->throw()->json();
                    } finally {
                        // Space requests to the public geocoding service at least one second apart.
                        usleep(1000000);
                    }
                });
            });
        } catch (Throwable $exception) {
            report($exception);

            return [];
        }

        if (! is_array($result) || ! is_array($result['address'] ?? null)) {
            return [];
        }

        $address = $result['address'];
        $location = [
            'address' => $result['display_name'] ?? null,
            'shop_no' => $address['unit'] ?? null,
            'city' => $address['city'] ?? $address['town'] ?? $address['village'] ?? $address['municipality'] ?? null,
            'district' => $address['state_district'] ?? $address['county'] ?? $address['district'] ?? null,
            'state' => $address['state'] ?? $address['region'] ?? null,
            'country' => $address['country'] ?? null,
            'pincode' => $address['postcode'] ?? null,
        ];

        $countryCode = strtoupper((string) ($address['country_code'] ?? ''));
        if (preg_match('/^[A-Z]{2}$/', $countryCode)) {
            $timezones = DateTimeZone::listIdentifiers(DateTimeZone::PER_COUNTRY, $countryCode);
            if (count($timezones) === 1) {
                $location['timezone'] = $timezones[0];
            }

            if (class_exists(NumberFormatter::class)) {
                $formatter = new NumberFormatter('en_'.$countryCode, NumberFormatter::CURRENCY);
                $currency = $formatter->getTextAttribute(NumberFormatter::CURRENCY_CODE);
                $symbol = $formatter->getSymbol(NumberFormatter::CURRENCY_SYMBOL);
                if (preg_match('/^[A-Z]{3}$/', (string) $currency) && $currency !== 'XXX') {
                    $location['currency'] = $currency;
                    $location['currency_symbol'] = $symbol ?: $currency;
                }
            }
        }

        $location = array_filter($location, fn ($value) => is_string($value) && trim($value) !== '');
        foreach ($location as $key => $value) {
            $location[$key] = Str::limit(trim($value), match ($key) {
                'address' => 65535,
                'currency_symbol' => 10,
                default => 255,
            }, '');
        }

        return $location;
    }
}
