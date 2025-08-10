<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0"> 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Top-rated Cottages - BOKET</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'playfair': ['Playfair Display', 'Georgia', 'serif'],
                        'inter': ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-inter text-white min-h-screen bg-cover bg-center bg-fixed" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8)), url('/images/low-angle-shot-creative-modern-building-with-outstanding-architectural-twists.jpg?v=<?php echo time() . rand(1000,9999); ?>')">
    <!-- Navigation -->
    <nav class="flex justify-between items-center px-4 sm:px-8 lg:px-12 py-4 sm:py-6 border-b border-white/10 bg-black/20 backdrop-blur-sm">
        <div class="flex items-center text-white font-playfair text-2xl font-normal tracking-wide">
            <img src="/images/logo.png?v=<?php echo time() . rand(1000,9999); ?>" alt="BOKET" class="h-10 w-auto mr-3 brightness-0 invert transition-all duration-300 hover:drop-shadow-lg">
            BOKET
        </div>

        <ul class="flex list-none gap-10 md:gap-5 sm:hidden">
            <li><a href="{{ route('cabins') }}" class="text-gray-300 hover:text-white no-underline text-sm uppercase tracking-wide transition-all duration-300 border-b-2 border-white">Cabins & Cottages</a></li>
            <li><a href="{{ route('homes') }}" class="text-gray-300 hover:text-white no-underline text-sm uppercase tracking-wide transition-all duration-300">Entire Homes</a></li>
            <li><a href="{{ route('unique.stays') }}" class="text-gray-300 hover:text-white no-underline text-sm uppercase tracking-wide transition-all duration-300">Unique Stays</a></li>
        </ul>

        <div class="flex gap-5 items-center">
            <a href="{{ route('become.host') }}" class="bg-transparent text-white border border-white/30 px-5 py-2.5 no-underline text-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hidden sm:block">Become a Host</a>
            @auth
                <a href="{{ route('dashboard') }}" class="bg-white text-gray-800 border-none px-5 py-2.5 no-underline text-sm font-medium transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hidden sm:block">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="bg-white text-gray-800 border-none px-5 py-2.5 no-underline text-sm font-medium transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hidden sm:block">Sign In</a>
            @endauth

            <!-- Mobile Navigation Toggle -->
            @include('components.mobile-nav')
        </div>
    </nav>

    <!-- Main Content -->
    <main class="px-4 sm:px-8 lg:px-12 py-8 sm:py-12 max-w-7xl mx-auto bg-black/30 backdrop-blur-sm rounded-2xl sm:rounded-3xl mt-4 sm:mt-8 mb-4 sm:mb-8">
        <!-- Page Header -->
        <div class="mb-8 sm:mb-12">
            <h1 class="font-playfair text-3xl sm:text-4xl lg:text-5xl font-light mb-3 sm:mb-4 tracking-tight">Top-rated Cottages</h1>
            <p class="text-gray-400 text-base sm:text-lg">Discover our most beloved properties, rated by guests worldwide</p>
        </div>

        <!-- Property Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
            @foreach($properties as $property)
            <div class="group cursor-pointer">
                <!-- Property Image -->
                <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-gray-800">
                    <img src="{{ $property['image'] }}"
                         alt="{{ $property['name'] }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                         onerror="this.src='https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800&h=600&fit=crop&crop=center'"
                         loading="lazy">
                    
                    <!-- Overlay on hover -->
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Rating Badge -->
                    <div class="absolute top-4 right-4 bg-black/70 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium">
                        ⭐ {{ $property['rating'] }}
                    </div>
                    
                    <!-- Arrow Icon -->
                    <div class="absolute bottom-4 right-4 w-10 h-10 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </div>
                </div>

                <!-- Property Info -->
                <div class="space-y-2">
                    <h3 class="font-playfair text-xl font-medium text-white group-hover:text-gray-300 transition-colors duration-300">
                        {{ $property['name'] }}
                    </h3>
                    <p class="text-gray-400 text-sm">{{ $property['location'] }}</p>
                    <div class="flex items-center justify-between">
                        <p class="text-white font-semibold text-lg">
                            ${{ number_format($property['price']) }}
                            <span class="text-gray-400 font-normal text-sm">/ night</span>
                        </p>
                        <span class="text-xs text-gray-500 uppercase tracking-wide">{{ $property['type'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-16">
            <button class="bg-white/10 hover:bg-white/20 text-white border border-white/30 px-8 py-4 rounded-lg font-medium transition-all duration-300 backdrop-blur-sm hover:scale-105">
                Load More Properties
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 mt-20 py-12 px-12 bg-black/40 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center text-white font-playfair text-xl font-normal tracking-wide mb-4">
                        BOKET
                    </div>
                    <p class="text-gray-400 text-sm">Discover unique places to stay around the world.</p>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Explore</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Cabins & Cottages</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Entire Homes</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Unique Stays</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Host</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Become a Host</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Host Resources</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Community</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Support</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Safety</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2024 BOKET. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Add smooth hover animations
        document.querySelectorAll('.group').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-4px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => 'SM',
        'ownerName' => 'Sarah Miller',
        'ownerRole' => 'Property Manager',
        'welcomeMessage' => "Hello! I'm Sarah, your property manager. I can help you find the perfect cottage or answer any questions about our listings. What are you looking for today?"
    ])

    <!-- Chat Widget Script -->
    @include('components.chat-script')
</body>
</html>
