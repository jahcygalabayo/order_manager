<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // What kind of object this is
            'type' => 'product',
            'id' => (string) $this->id,
            // The product's own fields, renamed to camelCase for the client
            'attributes' => [
                'product' => $this->product,
                'description' => $this->description,
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            // Related objects: for now only the id of the author
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => (string) $this->user_id,
                    ],
                ],
            ],
            // Link to this product
            'links' => [
                'self' => route('products.show', ['product' => $this->id]),
            ],
        ];
    }
}
