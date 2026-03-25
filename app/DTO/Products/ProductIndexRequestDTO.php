<?php

namespace App\DTO\Products;

class ProductIndexRequestDTO
{
    public ?int $category_id = null;
    public ?bool $in_stock = null;
    public ?int $per_page = null;

    public function __construct(array $data)
    {
        $this->category_id = isset($data['category_id']) ? (int)$data['category_id'] : null;
        $this->in_stock = isset($data['in_stock']) ? (bool)$data['in_stock'] : null;
        $this->per_page = isset($data['per_page']) ? (int)$data['per_page'] : null;
    }

    public static function fromRequest($request): self
    {
        return new self([
            'category_id' => $request->input('category_id'),
            'in_stock' => $request->has('in_stock') ? (bool)$request->input('in_stock') : null,
            'per_page' => $request->input('per_page'),
        ]);
    }
}

