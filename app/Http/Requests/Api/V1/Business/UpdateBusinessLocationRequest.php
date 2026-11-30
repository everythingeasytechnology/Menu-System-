<?php

namespace App\Http\Requests\Api\V1\Business;

use App\Http\Requests\Api\V1\ApiFormRequest;

class UpdateBusinessLocationRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}
