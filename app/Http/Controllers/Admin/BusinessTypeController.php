<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessTypeController extends Controller
{
    public function index(): View
    {
        return view('admin.business-types.index', [
            'businessTypes' => BusinessType::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        BusinessType::create($this->validated($request));

        return back()->with('success', 'Business type created.');
    }

    public function update(Request $request, BusinessType $businessType): RedirectResponse
    {
        $data = $this->validated($request, $businessType);
        $oldSlug = $businessType->slug;

        DB::transaction(function () use ($businessType, $data, $oldSlug) {
            $businessType->update($data);

            if ($oldSlug !== $businessType->slug) {
                Business::where('type', $oldSlug)->update(['type' => $businessType->slug]);
            }
        });

        return back()->with('success', 'Business type updated.');
    }

    public function destroy(BusinessType $businessType): RedirectResponse
    {
        if (Business::where('type', $businessType->slug)->exists()) {
            return back()->with('error', 'This business type is in use. Deactivate it instead of deleting it.');
        }

        $businessType->delete();

        return back()->with('success', 'Business type deleted.');
    }

    private function validated(Request $request, ?BusinessType $businessType = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'alpha_dash:ascii',
                Rule::unique('business_types', 'slug')->ignore($businessType),
            ],
            'icon' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
