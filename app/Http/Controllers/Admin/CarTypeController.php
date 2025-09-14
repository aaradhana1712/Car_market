<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarTypeController extends Controller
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
        
        $query = CarType::withCount('cars');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('type', 'like', "%{$search}%")
                  ->orWhere('key', 'like', "%{$search}%");
            });
        }

        $carTypes = $query->orderBy('type')->paginate(15);

        return view('admin.car-types.index', compact('carTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->checkAdminPermission();
        
        return view('admin.car-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->checkAdminPermission();
        
        $validated = $request->validate([
            'type' => 'required|string|max:255|unique:car_types,type',
            'key' => 'required|string|max:255|unique:car_types,key',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('car-types', 'public');
            $validated['image'] = $path;
        }

        CarType::create($validated);

        return redirect()->route('admin.car-types.index')
            ->with('success', 'Car type created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CarType $carType)
    {
        $this->checkAdminPermission();
        
        $carType->loadCount('cars');
        $cars = $carType->cars()->with(['user', 'images'])->paginate(12);
        
        return view('admin.car-types.show', compact('carType', 'cars'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CarType $carType)
    {
        $this->checkAdminPermission();
        
        return view('admin.car-types.edit', compact('carType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CarType $carType)
    {
        $this->checkAdminPermission();
        
        $validated = $request->validate([
            'type' => 'required|string|max:255|unique:car_types,type,' . $carType->id,
            'key' => 'required|string|max:255|unique:car_types,key,' . $carType->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($carType->image) {
                Storage::disk('public')->delete($carType->image);
            }
            
            $path = $request->file('image')->store('car-types', 'public');
            $validated['image'] = $path;
        }

        $carType->update($validated);

        return redirect()->route('admin.car-types.index')
            ->with('success', 'Car type updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarType $carType)
    {
        $this->checkAdminPermission();
        
        // Check if car type has cars
        if ($carType->cars()->count() > 0) {
            return redirect()->route('admin.car-types.index')
                ->with('error', 'Cannot delete car type that has associated cars. Please delete all cars first.');
        }

        // Delete image if exists
        if ($carType->image) {
            Storage::disk('public')->delete($carType->image);
        }

        $carType->delete();

        return redirect()->route('admin.car-types.index')
            ->with('success', 'Car type deleted successfully!');
    }
}
