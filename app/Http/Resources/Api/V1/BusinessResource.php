<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'gst_number' => $this->gst_number,
            'phone' => $this->phone,
            'email' => $this->email,
            'business_email' => $this->business_email,
            'address' => $this->address,
            'shop_no' => $this->shop_no,
            'city' => $this->city,
            'state' => $this->state,
            'district' => $this->district,
            'country' => $this->country,
            'pincode' => $this->pincode,
            'currency' => $this->currency ?: 'INR',
            'currency_symbol' => $this->currencySymbol(),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'logo_path' => $this->logo_path,
            'logo_url' => $this->logo_path ? asset('storage/'.$this->logo_path) : null,
            'opening_time' => $this->opening_time,
            'closing_time' => $this->closing_time,
            'timezone' => $this->timezone,
            'status' => $this->status,
        ];
    }
}
