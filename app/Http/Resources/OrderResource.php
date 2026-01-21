<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'customer' => [
                'name' => $this->customer_name,
                'email' => $this->customer_email,
            ],
            'summary' => [
                'items_count' => $this->whenLoaded('orderItems')
                    ? $this->orderItems->sum('qty')
                    : 0,

                'total_price' => number_format($this->total_price, 2, '.', ''),
            ],
            'items' => OrderItemResource::collection(
                $this->whenLoaded('orderItems')
            ),
            'created_at' => $this->created_at,
        ];
    }
}
