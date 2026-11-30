<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\Business\UpdateBusinessLocationRequest;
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

    public function update(UpdateBusinessLocationRequest $request): JsonResponse
    {
        if (! in_array($request->user()?->role, ['owner', 'admin'], true)) {
            return $this->error('Only business owners can update the business location.', 403);
        }

        $business = $this->business($request);

        if (! $business) {
            return $this->error('Business not found.', 404);
        }

        $data = $request->validated();
        $business->update([
            'latitude' => (string) $data['latitude'],
            'longitude' => (string) $data['longitude'],
        ]);

        return $this->success([
            'latitude' => $business->latitude,
            'longitude' => $business->longitude,
        ], 'Business location updated');
    }
}
