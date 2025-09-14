<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarType;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Car::with(['user', 'images', 'carType'])->approved();
        
        // Filter by car type if specified
        if ($request->car_type) {
            $query->where('car_type_id', $request->car_type);
        }
        
        // Filter by brand if specified
        if ($request->brand) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }
        
        // Filter by price range if specified
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Filter by year range if specified
        if ($request->min_year) {
            $query->where('year', '>=', $request->min_year);
        }
        
        if ($request->max_year) {
            $query->where('year', '<=', $request->max_year);
        }
        
        $cars = $query->paginate(12);
        $carTypes = CarType::all();
        
        return view('cars.index', compact('cars', 'carTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display cars by type (by car type key/name).
     */
    public function byType($type)
    {
        // First try to find by car type key
        $carType = CarType::where('key', $type)->first();
        
        if (!$carType) {
            // If not found by key, try to find by type name (case insensitive)
            $carType = CarType::where('type', 'like', '%' . $type . '%')->first();
        }
        
        if (!$carType) {
            abort(404, 'Car type not found');
        }
        
        $cars = Car::with(['user', 'images', 'carType'])
            ->where('car_type_id', $carType->id)
            ->approved()
            ->paginate(12);
        
        return view('car-types.show', compact('carType', 'cars'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $car = Car::with(['user', 'images', 'carType'])->findOrFail($id);
        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
