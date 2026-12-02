<?php

namespace App\Services;

use App\Models\Plant;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CollectionService
{
    public function getUserCollection(User $user, int $perPage = 6): LengthAwarePaginator
    {
        return $user->plants()->paginate($perPage);
    }

    public function isInCollection(int $plantId): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return auth()->user()->plants()
            ->where('plants.plant_id', $plantId)
            ->exists();
    }

    public function add(int $plantId): void
    {
        $plant = Plant::findOrFail($plantId);
        $user = auth()->user();

        if (!$this->isInCollection($plantId)) {
            $user->plants()->attach($plant->plant_id);
        }
    }

    public function remove(int $plantId): void
    {
        $plant = Plant::findOrFail($plantId);
        auth()->user()->plants()->detach($plant->plant_id);
    }
}
