<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample user to be the property owner if none exists
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
        }

        $properties = [
            [
                'title' => 'Luxury Mountain Cabin',
                'description' => 'Experience the perfect blend of luxury and nature in this stunning mountain cabin. Nestled in the heart of Aspen, this property offers breathtaking views, modern amenities, and unparalleled comfort for your mountain getaway.',
                'location' => 'Aspen, Colorado, USA',
                'price' => 299.00,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'max_guests' => 6,
                'type' => 'cabin',
                'main_image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop'
                ],
                'amenities' => ['WiFi', 'Kitchen', 'Parking', 'Hot Tub', 'Fireplace', 'Mountain View'],
                'rules' => ['No smoking', 'No pets', 'No parties'],
                'seller_id' => $user->id,
                'city' => 'Aspen',
                'state' => 'Colorado',
                'country' => 'USA',
                'address' => '123 Mountain View Drive',
                'zip_code' => '81611',
                'latitude' => 39.1911,
                'longitude' => -106.8175,
                'featured' => true,
            ],
            [
                'title' => 'Modern Downtown Loft',
                'description' => 'Stylish loft in the heart of downtown with floor-to-ceiling windows, exposed brick walls, and modern amenities. Perfect for business travelers or couples seeking urban luxury.',
                'location' => 'New York, NY, USA',
                'price' => 189.00,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'max_guests' => 2,
                'type' => 'apartment',
                'main_image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop'
                ],
                'amenities' => ['WiFi', 'Kitchen', 'Gym', 'Concierge', 'City View'],
                'rules' => ['No smoking', 'No pets'],
                'seller_id' => $user->id,
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'address' => '456 Broadway',
                'zip_code' => '10013',
                'latitude' => 40.7128,
                'longitude' => -74.0060,
            ],
            [
                'title' => 'Beachfront Villa',
                'description' => 'Wake up to ocean views in this stunning beachfront villa. Features private beach access, infinity pool, and spacious outdoor entertaining areas perfect for groups and families.',
                'location' => 'Malibu, CA, USA',
                'price' => 450.00,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'max_guests' => 8,
                'type' => 'home',
                'main_image' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=600&fit=crop'
                ],
                'amenities' => ['WiFi', 'Kitchen', 'Pool', 'Beach Access', 'BBQ', 'Ocean View'],
                'rules' => ['No smoking', 'No parties after 10pm'],
                'seller_id' => $user->id,
                'city' => 'Malibu',
                'state' => 'CA',
                'country' => 'USA',
                'address' => '789 Pacific Coast Highway',
                'zip_code' => '90265',
                'latitude' => 34.0259,
                'longitude' => -118.7798,
                'featured' => true,
            ],
            [
                'title' => 'Cozy Forest Cottage',
                'description' => 'Escape to this charming cottage surrounded by towering pines and peaceful nature. Perfect for a romantic getaway or solo retreat with hiking trails right outside your door.',
                'location' => 'Lake Tahoe, CA, USA',
                'price' => 159.00,
                'bedrooms' => 2,
                'bathrooms' => 1,
                'max_guests' => 4,
                'type' => 'cabin',
                'main_image' => 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop'
                ],
                'amenities' => ['WiFi', 'Kitchen', 'Fireplace', 'Hiking Trails', 'Lake View'],
                'rules' => ['No smoking', 'No pets', 'Quiet hours after 9pm'],
                'seller_id' => $user->id,
                'city' => 'Lake Tahoe',
                'state' => 'CA',
                'country' => 'USA',
                'address' => '321 Pine Forest Road',
                'zip_code' => '96150',
                'latitude' => 39.0968,
                'longitude' => -120.0324,
            ],
            [
                'title' => 'Historic Brownstone',
                'description' => 'Step into history with this beautifully restored Victorian brownstone. Original hardwood floors, ornate moldings, and modern updates create the perfect blend of old and new.',
                'location' => 'Boston, MA, USA',
                'price' => 225.00,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'max_guests' => 6,
                'type' => 'home',
                'main_image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop'
                ],
                'amenities' => ['WiFi', 'Kitchen', 'Parking', 'Historic District', 'Garden'],
                'rules' => ['No smoking', 'No pets', 'Respect historic property'],
                'seller_id' => $user->id,
                'city' => 'Boston',
                'state' => 'MA',
                'country' => 'USA',
                'address' => '567 Beacon Street',
                'zip_code' => '02215',
                'latitude' => 42.3601,
                'longitude' => -71.0589,
            ],
            [
                'title' => 'Desert Oasis Retreat',
                'description' => 'Modern desert architecture meets luxury amenities in this stunning retreat. Infinity pool, outdoor kitchen, and panoramic desert views create an unforgettable experience.',
                'location' => 'Scottsdale, AZ, USA',
                'price' => 320.00,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'max_guests' => 6,
                'type' => 'home',
                'main_image' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop'
                ],
                'amenities' => ['WiFi', 'Kitchen', 'Pool', 'Hot Tub', 'Desert View', 'BBQ'],
                'rules' => ['No smoking', 'Pool safety required'],
                'seller_id' => $user->id,
                'city' => 'Scottsdale',
                'state' => 'AZ',
                'country' => 'USA',
                'address' => '890 Desert Vista Drive',
                'zip_code' => '85251',
                'latitude' => 33.4942,
                'longitude' => -111.9261,
                'featured' => true,
            ]
        ];

        foreach ($properties as $propertyData) {
            Property::create($propertyData);
        }
    }
}
