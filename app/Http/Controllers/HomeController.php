<?php

namespace App\Http\Controllers;

use App\Services\CollectionService;
use App\Services\PlantService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected PlantService $plantService;
    protected CollectionService $collectionService;

    public function __construct(
        PlantService $plantService,
        CollectionService $collectionService
    ) {
        $this->plantService = $plantService;
        $this->collectionService = $collectionService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'sort']);

        $hasSearch = $request->filled('search');
        $hasCategories = $request->filled('category_id');

        $plants = $this->plantService->getFilteredPlants(
            $filters,
            $hasSearch,
            $hasCategories
        );

        $hasBigCard = $this->plantService->shouldShowBigCard(
            $hasSearch,
            $hasCategories,
            $plants->currentPage()
        );

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.catalog-list', [
                    'plants' => $plants,
                    'hasBigCard' => $hasBigCard,
                ])->render(),
                'pagination' => view('partials.pagination', [
                    'plants' => $plants,
                ])->render(),
            ]);
        }

        return view('home', [
            'plants' => $plants,
            'categories' => $this->plantService->getAllCategories(),
            'hasBigCard' => $hasBigCard,
        ]);
    }

    public function showPlant($plant_id)
    {
        $isInCollection = $this->collectionService->isInCollection($plant_id);

        $plantData = $this->plantService->getPlantDetails(
            $plant_id,
            $isInCollection
        );

        return response()->json($plantData);
    }

    public function addToCollection($plant_id)
    {
        $this->collectionService->add($plant_id);

        return response()->json([
            'success' => true,
            'is_in_collection' => true,
        ]);
    }

    public function removeFromCollection($plant_id)
    {
        $this->collectionService->remove($plant_id);

        return response()->json([
            'success' => true,
            'is_in_collection' => false,
        ]);
    }
}
