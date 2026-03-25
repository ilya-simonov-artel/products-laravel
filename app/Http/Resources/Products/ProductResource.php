<?php

namespace App\Http\Resources\Products;

use App\Http\Resources\Categories\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'content' => $this->content,
            'price' => $this->price,
            'in_stock' => $this->in_stock,
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
