<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        return view('dashboard');
    }

    public function becomeHost()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to become a host.');
        }
        
        return view('host.become-host');
    }

    public function explore()
    {
        return view('explore');
    }

    public function listings()
    {
        // Sample property data - in a real app, this would come from a database
        $properties = [
            [
                'id' => 1,
                'name' => 'The Homewood',
                'location' => 'Daylesford, Victoria',
                'price' => 5500,
                'rating' => 4.9,
                'image' => '/images/properties/f8f735_a5dcc8473d284f49b72e8d4c66978e0c~mv2.avif',
                'type' => 'Modern Villa'
            ],
            [
                'id' => 2,
                'name' => 'Luxury home in Campomor',
                'location' => 'Alicante, Spain',
                'price' => 2740,
                'rating' => 4.8,
                'image' => '/images/properties/Best-Villas-Hotels-in-Langkawi-with-Private-Pool.webp',
                'type' => 'Luxury Villa'
            ],
            [
                'id' => 3,
                'name' => 'Parkdale house balwyn',
                'location' => 'Melbourne, Australia',
                'price' => 6432,
                'rating' => 4.9,
                'image' => '/images/properties/Kiri-Villas-Phuket.webp',
                'type' => 'Contemporary Home'
            ],
            [
                'id' => 4,
                'name' => 'Modern House in Medellín',
                'location' => 'Medellín, Colombia',
                'price' => 3200,
                'rating' => 4.7,
                'image' => '/images/properties/925f2a25c0262b0f9cf7817c5e.jpg',
                'type' => 'Modern Architecture'
            ],
            [
                'id' => 5,
                'name' => 'Ocean Villa',
                'location' => 'Ibiza Ocean Blvd, Newport Beach, United States',
                'price' => 8500,
                'rating' => 4.9,
                'image' => '/images/properties/agl-luxury-villas-52645.jpg',
                'type' => 'Oceanfront Villa'
            ],
            [
                'id' => 6,
                'name' => 'Dream House in Jávea',
                'location' => 'Jávea, Spain',
                'price' => 4800,
                'rating' => 4.8,
                'image' => '/images/properties/prism-and-palette-ee08e2.jpg',
                'type' => 'Mediterranean Villa'
            ]
        ];

        return view('listings', compact('properties'));
    }

    public function cabins()
    {
        return view('properties.cabins');
    }

    public function homes()
    {
        return view('properties.homes');
    }

    public function uniqueStays()
    {
        return view('properties.unique-stays');
    }
} 