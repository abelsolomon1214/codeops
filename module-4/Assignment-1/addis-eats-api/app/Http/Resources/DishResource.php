<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DishResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'name'=> $this->name,
            'price_etb'=>number_format($this->price/100,2,'.',''),
            'price_santim'=> $this->price,
            'fasting'=> (bool) $this->is_fasting,
            'area'=> $this->area,
        ];
    }
}
