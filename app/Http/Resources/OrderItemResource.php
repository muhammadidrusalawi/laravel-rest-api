<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product' => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'price' => number_format($this->price, 2, '.', ''),
            ],
            'qty' => $this->qty,
            'subtotal' => number_format($this->subtotal, 2, '.', ''),
        ];
    }
}
