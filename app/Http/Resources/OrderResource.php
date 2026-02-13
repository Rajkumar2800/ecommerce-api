<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
            'payment_details' => [
                'payment_method' => $this->payment_method,
                'bank_name' => $this->bank_name,
                'account_holder_name' => $this->account_holder_name,
                'account_number' => $this->account_number,
                'ifsc_code' => $this->ifsc_code,
                'transaction_reference' => $this->transaction_reference,
                'payment_date' => $this->payment_date?->toDateTimeString(),
            ],
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'items_count' => $this->items->count(),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}