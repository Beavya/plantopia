<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Plant::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->whereIn('categories.category_id', $request->category_id);
            });
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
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
        } else {
            $query->orderBy('plant_id', 'asc');
        }

        $plants = $query->paginate(9);

        $hasBigCard = !$request->has('search') && !$request->has('category_id') && $plants->currentPage() === 1;

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.catalog-list', ['plants' => $plants, 'hasBigCard' => $hasBigCard])->render(),
                'pagination' => view('partials.pagination', ['plants' => $plants])->render(),
            ]);
        }

        return view('home', [
            'plants' => $plants,
            'categories' => Category::all(),
            'hasBigCard' => $hasBigCard,
        ]);
    }

    public function showPlant($plant_id)
    {
        $plant = Plant::find($plant_id);

        return response()->json([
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
        ]);
    }
}
