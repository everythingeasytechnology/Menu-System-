<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\OrderItemResource;
use App\Models\ServicePoint;
use Illuminate\Http\JsonResponse;

class PublicServicePointController extends ApiController
{
    public function currencySymbol(string $code): JsonResponse
    {
        $servicePoint = ServicePoint::query()
            ->with('business:id,currency,currency_symbol')
            ->where('code', $code)
            ->first();

        if (! $servicePoint || ! $servicePoint->business) {
            return $this->error('Service point not found.', 404);
        }

        return $this->success([
            'currency_symbol' => $servicePoint->business->currencySymbol(),
        ], 'Business currency symbol');
    }

    public function activeOrders(string $code): JsonResponse
    {
        $servicePoint = ServicePoint::query()
            ->where('code', $code)
            ->first();

        if (! $servicePoint) {
            return $this->error('Service point not found.', 404);
        }

        $orders = $servicePoint->orders()
            ->live()
            ->with(['items.menuItem.presetImage'])
            ->latest()
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'display_order_id' => $order->compactNumber(),
                'order_type' => $order->order_type,
                'order_status' => $order->order_status,
                'payment_status' => $order->payment_status,
                'subtotal' => (float) $order->subtotal,
                'tax' => (float) $order->tax,
                'discount' => (float) $order->discount,
                'total' => (float) $order->total,
                'notes' => $order->notes,
                'created_at' => $order->created_at?->toISOString(),
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
                'items' => OrderItemResource::collection($order->items)->resolve(request()),
            ])
            ->values();

        return $this->success($orders, 'Active service point orders');
    }
}
