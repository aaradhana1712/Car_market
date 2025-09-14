<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\Car;
use Illuminate\Http\Request;

class CarTypeController extends Controller
{
    public function index()
    {
        $carTypes = CarType::withCount('cars')->get();
        return view('car-types.index', compact('carTypes'));
    }

    public function show($id)
    {
        $carType = CarType::findOrFail($id);
        $cars = Car::with(['user', 'images', 'carType'])
            ->where('car_type_id', $id)
            ->approved()
            ->paginate(12);
        
        return view('car-types.show', compact('carType', 'cars'));
    }
}