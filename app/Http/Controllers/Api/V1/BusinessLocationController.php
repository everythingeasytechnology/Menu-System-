<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Business;
use Illuminate\Http\JsonResponse;

class BusinessLocationController extends ApiController
{
    public function show(Business $business): JsonResponse
    {
        return $this->success([
            'latitude' => $business->latitude,
            'longitude' => $business->longitude,
        ], 'Business location');
    }
}
