<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Http\Resources\DishResource;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use App\Http\Requests\IndexDishRequest;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexDishRequest $request): AnonymousResourceCollection
    {
        $filters   = $request->filters();
        $sort      = $filters['sort'];
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column    = ltrim($sort, '-');

        $dishes = Dish::query()
            ->filter($filters)
            ->orderBy($column, $direction)
            ->paginate($filters['per_page'])
            ->withQueryString();

        return DishResource::collection($dishes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDishRequest $request): JsonResponse
    {
        $dish = Dish::create($request->validated());
        return (new DishResource($dish))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('v1.dishes.show', $dish));
    }

    /**
     * Display the specified resource.
     */
    public function show(Dish $dish): DishResource
    {
        return new DishResource($dish);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDishRequest $request, Dish $dish): DishResource
    {
        $dish->update($request->validated());
        return new DishResource($dish);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dish $dish): Response
    {
        $dish->delete();
        return response()->noContent();
    }
}
