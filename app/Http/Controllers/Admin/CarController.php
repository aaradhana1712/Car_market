<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /**
     * Check if user has permission to access admin functions
     */
    private function checkAdminPermission()
    {
        // Skip auth check for now
        return true;
        
        // Uncomment below when auth is needed
        // $user = Auth::user();
        // if (!in_array($user->seller_type, ['dealership', 'broker', 'import_export', 'agent']) && !$user->is_admin) {
        //     abort(403, 'Access denied. Only dealers and brokers can access this page.');
        // }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->checkAdminPermission();
        
        $query = Car::with(['user', 'carType', 'images']);

        // Filter by current user if not admin (skip for now since no auth)
        // if (!Auth::user()->is_admin) {
        //     $query->where('user_id', Auth::id());
        // }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by car type
        if ($request->filled('car_type_id')) {
            $query->where('car_type_id', $request->car_type_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cars = $query->orderBy('created_at', 'desc')->paginate(15);
        $carTypes = CarType::all();

        return view('admin.cars.index', compact('cars', 'carTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->checkAdminPermission();
        
        $carTypes = CarType::all();
        return view('admin.cars.create', compact('carTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->checkAdminPermission();
        
        $validated = $request->validate([
            'car_type_id' => 'required|exists:car_types,id',
            'category' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:' . date('Y'),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'fuel_type' => 'required|string|in:petrol,diesel,cng,electric,hybrid',
            'transmission_type' => 'required|string|in:manual,automatic',
            'condition' => 'required|string|in:new,used',
            'status' => 'required|string|in:pending,approved,rejected',
            'description' => 'required|string',
            'is_featured' => 'boolean',
            'is_urgent' => 'boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['user_id'] = 1; // Default user ID for now
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_urgent'] = $request->has('is_urgent');

        $car = Car::create($validated);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('car-images', 'public');
                $car->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        $this->checkAdminPermission();
        
        $car->load(['user', 'carType', 'images']);
        return view('admin.cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        $this->checkAdminPermission();
        
        // Check if user can edit this car (skip for now since no auth)
        // if (!Auth::user()->is_admin && $car->user_id !== Auth::id()) {
        //     abort(403, 'You can only edit your own cars.');
        // }

        $carTypes = CarType::all();
        $car->load('images');
        return view('admin.cars.edit', compact('car', 'carTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $this->checkAdminPermission();
        
        // Check if user can update this car (skip for now since no auth)
        // if (!Auth::user()->is_admin && $car->user_id !== Auth::id()) {
        //     abort(403, 'You can only update your own cars.');
        // }

        $validated = $request->validate([
            'car_type_id' => 'required|exists:car_types,id',
            'category' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:' . date('Y'),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'fuel_type' => 'required|string|in:petrol,diesel,cng,electric,hybrid',
            'transmission_type' => 'required|string|in:manual,automatic',
            'condition' => 'required|string|in:new,used',
            'status' => 'required|string|in:pending,approved,rejected',
            'description' => 'required|string',
            'is_featured' => 'boolean',
            'is_urgent' => 'boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_urgent'] = $request->has('is_urgent');

        $car->update($validated);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('car-images', 'public');
                $car->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $this->checkAdminPermission();
        
        // Check if user can delete this car (skip for now since no auth)
        // if (!Auth::user()->is_admin && $car->user_id !== Auth::id()) {
        //     abort(403, 'You can only delete your own cars.');
        // }

        // Delete associated images
        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $car->delete();

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car deleted successfully!');
    }

    /**
     * Delete a specific car image
     */
    public function deleteImage(Car $car, $imageId)
    {
        $this->checkAdminPermission();
        
        $image = $car->images()->findOrFail($imageId);
        
        // Check if user can delete this image (skip for now since no auth)
        // if (!Auth::user()->is_admin && $car->user_id !== Auth::id()) {
        //     abort(403, 'You can only delete images from your own cars.');
        // }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image deleted successfully!');
    }
}
