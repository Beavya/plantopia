<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Plant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PlantService
{
    public function getFilteredPlants(
        array $filters,
        bool $hasSearch,
        bool $hasCategories
    ): LengthAwarePaginator {
        $query = Plant::query();

        if ($hasSearch) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if ($hasCategories && is_array($filters['category_id'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->whereIn('categories.category_id', $filters['category_id']);
            });
        }

        $sort = $filters['sort'] ?? 'default';

        switch ($sort) {
            case 'care':
                $query->orderBy('care_level', 'asc');
                break;
            case 'light':
                $query->orderBy('light_level', 'asc');
                break;
            case 'size':
                $query->orderBy('size', 'asc');
                break;
            case 'moisture':
                $query->orderBy('water_level', 'asc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('plant_id', 'asc');
                break;
        }

        return $query->paginate(9);
    }

    public function shouldShowBigCard(
        bool $hasSearch,
        bool $hasCategories,
        int $currentPage
    ): bool {
        return !$hasSearch
            && !$hasCategories
            && $currentPage === 1;
    }

    public function getAllCategories()
    {
        return Category::all();
    }

    public function getPlantDetails(int $plantId, bool $isInCollection): array
    {
        $plant = Plant::with('categories')->findOrFail($plantId);

        return [
            'name' => $plant->name,
            'description' => $plant->description,
            'image' => asset('assets/img/plants/' . $plant->image),
            'categories' => $plant->categories->pluck('name')->toArray(),
            'care_light' => $plant->care_light,
            'care_water' => $plant->care_water,
            'care_humidity' => $plant->care_humidity,
            'care_fertilizer' => $plant->care_fertilizer,
            'pet_safe' => $plant->pet_safe,
            'child_safe' => $plant->child_safe,
            'is_in_collection' => $isInCollection,
        ];
    }
}
