<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\BusinessType;
use Illuminate\Http\JsonResponse;

class BusinessTypeController extends ApiController
{
    public function index(): JsonResponse
    {
        $businessTypes = BusinessType::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);

        return $this->success($businessTypes, 'Business types');
    }
}
