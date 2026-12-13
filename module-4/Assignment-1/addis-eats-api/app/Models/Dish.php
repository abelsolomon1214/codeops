<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Dish extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable=[
        'restaurant_id','name','price','is_fasting','area','cost_price','supplier_note',
    ];
    protected function casts(): array
    {
        return [
            'price'=> 'integer',
            'cost_price'=>'integer',
            'is_fasting'=>'boolean',
        ];
    }
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    public function scopeInArea(Builder $query, string $area): Builder
    {
        return $query->where('area', $area);
    }
    public function scopeMaxPrice(Builder $query, int $santim): Builder
    {
        return $query->where('price', '<=',$santim);
    }
     public function scopeFastingOnly(Builder $query): Builder
    {
        return $query->where('is_fasting','true');
    }
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(! empty($filters['area']), fn (Builder $q) => $q->inArea($filters['area']))
            ->when(isset($filters['max_price']), fn (Builder $q) => $q->maxPrice((int) $filters['max_price']))
            ->when(array_key_exists('fasting', $filters) && $filters['fasting'] !== null, function (Builder $q) use ($filters) {
                return $filters['fasting']
                    ? $q->fastingOnly()
                    : $q->where('is_fasting', false);
            });
    }
}