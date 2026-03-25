<?php

namespace App\Http\Resources\Products;

use App\Http\Resources\BaseCollection;

class ProductCollection extends BaseCollection
{
    protected array $aggregates = [];

    public function withAggregates(array $aggregates): static
    {
        $this->aggregates = $aggregates;
        return $this;
    }

    public function toArray($request): array
    {
        $base = parent::toArray($request);
        if ($this->aggregates) {
            $base['aggregates'] = $this->aggregates;
        }
        return $base;
    }
}

