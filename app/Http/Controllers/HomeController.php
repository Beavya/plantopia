<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $plants = Plant::orderBy('plant_id')->paginate(9);

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('partials.catalog-list', ['plants' => $plants])->render(),
                'pagination' => view('partials.pagination', ['plants' => $plants])->render(),
            ]);
        }

        return view('home', [
            'plants' => $plants,
        ]);
    }

    public function showPlant($plant_id)
    {
        $plant = Plant::find($plant_id);

        if ($plant === null) {
            return response()->json(['error' => 'Not found'], 404);
        }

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
