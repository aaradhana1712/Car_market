<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarType;
use App\Models\User;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run()
    {
        // Get the admin user
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Get all car types
        $carTypes = CarType::all();
        
        if ($carTypes->isEmpty()) {
            $this->command->info('No car types found. Please run CarTypeSeeder first.');
            return;
        }

        $cars = [
            // SUV Cars
            [
                'car_type_id' => $carTypes->where('key', 'suv')->first()->id ?? $carTypes->first()->id,
                'category' => 'SUV',
                'brand' => 'Toyota',
                'model' => 'RAV4',
                'year' => 2022,
                'price' => 2500000,
                'mileage' => 15000,
                'location' => 'Mumbai, Maharashtra',
                'fuel_type' => 'petrol',
                'transmission_type' => 'automatic',
                'condition' => 'used',
                'description' => 'Well maintained Toyota RAV4 with low mileage. Single owner, no accidents. Perfect for family trips.',
                'is_featured' => true,
                'is_urgent' => false,
            ],
            [
                'car_type_id' => $carTypes->where('key', 'suv')->first()->id ?? $carTypes->first()->id,
                'category' => 'SUV',
                'brand' => 'Honda',
                'model' => 'CR-V',
                'year' => 2023,
                'price' => 2800000,
                'mileage' => 8000,
                'location' => 'Delhi, NCR',
                'fuel_type' => 'diesel',
                'transmission_type' => 'automatic',
                'condition' => 'used',
                'description' => 'Premium Honda CR-V with all features. Excellent condition, regularly serviced.',
                'is_featured' => false,
                'is_urgent' => true,
            ],

            // Sedan Cars
            [
                'car_type_id' => $carTypes->where('key', 'sedan')->first()->id ?? $carTypes->first()->id,
                'category' => 'Sedan',
                'brand' => 'Honda',
                'model' => 'City',
                'year' => 2022,
                'price' => 1200000,
                'mileage' => 25000,
                'location' => 'Bangalore, Karnataka',
                'fuel_type' => 'petrol',
                'transmission_type' => 'manual',
                'condition' => 'used',
                'description' => 'Well maintained Honda City with excellent fuel efficiency. Perfect for city driving.',
                'is_featured' => false,
                'is_urgent' => false,
            ],
            [
                'car_type_id' => $carTypes->where('key', 'sedan')->first()->id ?? $carTypes->first()->id,
                'category' => 'Sedan',
                'brand' => 'Toyota',
                'model' => 'Camry',
                'year' => 2023,
                'price' => 3500000,
                'mileage' => 5000,
                'location' => 'Pune, Maharashtra',
                'fuel_type' => 'hybrid',
                'transmission_type' => 'automatic',
                'condition' => 'new',
                'description' => 'Brand new Toyota Camry Hybrid. Latest features, excellent fuel economy.',
                'is_featured' => true,
                'is_urgent' => false,
            ],

            // Hatchback Cars
            [
                'car_type_id' => $carTypes->where('key', 'compact')->first()->id ?? $carTypes->first()->id,
                'category' => 'Hatchback',
                'brand' => 'Maruti',
                'model' => 'Swift',
                'year' => 2021,
                'price' => 650000,
                'mileage' => 30000,
                'location' => 'Chennai, Tamil Nadu',
                'fuel_type' => 'petrol',
                'transmission_type' => 'manual',
                'condition' => 'used',
                'description' => 'Perfect city car with low maintenance cost. Great fuel efficiency.',
                'is_featured' => false,
                'is_urgent' => false,
            ],
            [
                'car_type_id' => $carTypes->where('key', 'compact')->first()->id ?? $carTypes->first()->id,
                'category' => 'Hatchback',
                'brand' => 'Hyundai',
                'model' => 'i20',
                'year' => 2022,
                'price' => 850000,
                'mileage' => 20000,
                'location' => 'Kolkata, West Bengal',
                'fuel_type' => 'petrol',
                'transmission_type' => 'automatic',
                'condition' => 'used',
                'description' => 'Stylish Hyundai i20 with modern features. Well maintained, single owner.',
                'is_featured' => false,
                'is_urgent' => false,
            ],

            // Pickup Cars
            [
                'car_type_id' => $carTypes->where('key', 'pickup')->first()->id ?? $carTypes->first()->id,
                'category' => 'Pickup',
                'brand' => 'Ford',
                'model' => 'Ranger',
                'year' => 2021,
                'price' => 1800000,
                'mileage' => 35000,
                'location' => 'Jaipur, Rajasthan',
                'fuel_type' => 'diesel',
                'transmission_type' => 'manual',
                'condition' => 'used',
                'description' => 'Powerful Ford Ranger pickup truck. Perfect for commercial use and off-road adventures.',
                'is_featured' => false,
                'is_urgent' => false,
            ],

            // Minibus Cars
            [
                'car_type_id' => $carTypes->where('key', 'minibus')->first()->id ?? $carTypes->first()->id,
                'category' => 'Minibus',
                'brand' => 'Tata',
                'model' => 'Winger',
                'year' => 2020,
                'price' => 1200000,
                'mileage' => 45000,
                'location' => 'Ahmedabad, Gujarat',
                'fuel_type' => 'diesel',
                'transmission_type' => 'manual',
                'condition' => 'used',
                'description' => 'Spacious Tata Winger minibus. Perfect for group travel and commercial use.',
                'is_featured' => false,
                'is_urgent' => false,
            ],

            // Truck Cars
            [
                'car_type_id' => $carTypes->where('key', 'truck')->first()->id ?? $carTypes->first()->id,
                'category' => 'Truck',
                'brand' => 'Ashok Leyland',
                'model' => 'Dost',
                'year' => 2019,
                'price' => 800000,
                'mileage' => 60000,
                'location' => 'Indore, Madhya Pradesh',
                'fuel_type' => 'diesel',
                'transmission_type' => 'manual',
                'condition' => 'used',
                'description' => 'Reliable Ashok Leyland Dost truck. Perfect for cargo transportation.',
                'is_featured' => false,
                'is_urgent' => false,
            ],

            // Additional SUV
            [
                'car_type_id' => $carTypes->where('key', 'suv')->first()->id ?? $carTypes->first()->id,
                'category' => 'SUV',
                'brand' => 'Mahindra',
                'model' => 'XUV700',
                'year' => 2023,
                'price' => 2200000,
                'mileage' => 12000,
                'location' => 'Hyderabad, Telangana',
                'fuel_type' => 'diesel',
                'transmission_type' => 'automatic',
                'condition' => 'used',
                'description' => 'Feature-rich Mahindra XUV700 with premium interiors and advanced safety features.',
                'is_featured' => true,
                'is_urgent' => false,
            ],

            // Additional Sedan
            [
                'car_type_id' => $carTypes->where('key', 'sedan')->first()->id ?? $carTypes->first()->id,
                'category' => 'Sedan',
                'brand' => 'Hyundai',
                'model' => 'Elantra',
                'year' => 2021,
                'price' => 1500000,
                'mileage' => 28000,
                'location' => 'Kochi, Kerala',
                'fuel_type' => 'petrol',
                'transmission_type' => 'automatic',
                'condition' => 'used',
                'description' => 'Elegant Hyundai Elantra with premium features. Well maintained, excellent condition.',
                'is_featured' => false,
                'is_urgent' => false,
            ],
        ];

        foreach ($cars as $carData) {
            $carData['user_id'] = $user->id;
            $carData['status'] = 'approved'; // Set as approved for immediate visibility
            
            Car::create($carData);
        }

        $this->command->info('Created ' . count($cars) . ' test cars successfully!');
    }
}