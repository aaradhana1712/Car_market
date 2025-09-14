<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\Car;
use Illuminate\Http\Request;

class CarTypeController extends Controller
{
    public function index()
    {
        $carTypes = CarType::withCount('cars')->get(['id', 'type', 'key', 'image']);
        return response()->json([
            'success' => true,
            'data' => $carTypes
        ]);
    }

    public function show($id)
    {
        $carType = CarType::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $carType
        ]);
    }

    public function cars($id)
    {
        $carType = CarType::findOrFail($id);
        $cars = Car::with(['user:id,name,user_type', 'images', 'carType'])
            ->where('car_type_id', $id)
            ->approved()
            ->paginate(12);
        
        return response()->json([
            'success' => true,
            'data' => $cars,
            'car_type' => $carType
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'key' => 'required|string|max:255|unique:car_types,key',
            'image' => 'nullable|string|max:255',
        ]);
        
        $carType = CarType::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Car type created successfully!',
            'data' => $carType
        ], 201);
    }
}