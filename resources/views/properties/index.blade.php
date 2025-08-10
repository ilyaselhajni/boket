<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Properties' }} - BOKET</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.7)),
                        url('/images/low-angle-shot-creative-modern-building-with-outstanding-architectural-twists.jpg') center/cover;
            min-height: 100vh;
            color: white;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            color: white;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 24px;
            font-weight: 400;
            letter-spacing: 1px;
        }

        .logo img {
            height: 40px;
            width: auto;
            filter: brightness(0) invert(1);
            margin-right: 10px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 40px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .nav-buttons {
            display: flex;
            gap: 20px;
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: white;
            color: #333;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-secondary:hover,
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 16px;
            color: white;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 30px;
        }

        .search-filters {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 1fr auto;
            gap: 20px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .filter-input {
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 14px;
        }

        .filter-input:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2);
        }

        .search-btn {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
        }

        .properties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .property-card {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
            cursor: pointer;
        }

        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .property-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .property-card:hover .property-image {
            transform: scale(1.05);
        }

        .property-content {
            padding: 25px;
        }

        .property-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
            margin-bottom: 8px;
        }

        .property-location {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .property-features {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
        }

        .property-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }

        .stars {
            display: flex;
            gap: 2px;
        }

        .star {
            color: #fbbf24;
            font-size: 14px;
        }

        .rating-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
        }

        .property-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fbbf24;
        }

        .price-period {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .view-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .view-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .pagination a,
        .pagination span {
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .pagination .current {
            background: #fbbf24;
            color: white;
        }

        .no-properties {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255, 255, 255, 0.7);
        }

        .no-properties h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: white;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 16px 20px;
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                gap: 20px;
            }

            .container {
                padding: 20px 16px;
            }

            .page-title {
                font-size: 2rem;
            }

            .filter-form {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .properties-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .property-card {
                margin: 0 auto;
                max-width: 400px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <img src="/images/logo.png" alt="BOKET">
            BOKET
        </div>

        <ul class="nav-links">
            <li><a href="{{ route('cabins') }}">Cabins & Cottages</a></li>
            <li><a href="{{ route('homes') }}">Entire Homes</a></li>
            <li><a href="{{ route('unique.stays') }}">Unique Stays</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="{{ route('become.host') }}" class="btn-secondary">Become a Host</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Sign In</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">{{ $title ?? 'Discover Amazing Properties' }}</h1>
            <p class="page-subtitle">Find your perfect getaway from our curated collection of unique accommodations</p>
        </div>

        <!-- Search Filters -->
        <div class="search-filters">
            <form class="filter-form" method="GET" action="{{ route('properties.search') }}">
                <div class="filter-group">
                    <label class="filter-label">Location</label>
                    <input type="text" name="location" class="filter-input" placeholder="Where are you going?" value="{{ request('location') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-label">Check-in — Check-out</label>
                    <input type="text" name="dates" class="filter-input" placeholder="Add dates" readonly>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Guests</label>
                    <select name="guests" class="filter-input">
                        <option value="">Any</option>
                        <option value="1" {{ request('guests') == '1' ? 'selected' : '' }}>1 Guest</option>
                        <option value="2" {{ request('guests') == '2' ? 'selected' : '' }}>2 Guests</option>
                        <option value="3" {{ request('guests') == '3' ? 'selected' : '' }}>3 Guests</option>
                        <option value="4" {{ request('guests') == '4' ? 'selected' : '' }}>4 Guests</option>
                        <option value="5" {{ request('guests') == '5' ? 'selected' : '' }}>5 Guests</option>
                        <option value="6" {{ request('guests') == '6' ? 'selected' : '' }}>6+ Guests</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Max Price</label>
                    <input type="number" name="max_price" class="filter-input" placeholder="$500" value="{{ request('max_price') }}">
                </div>

                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>

        <!-- Properties Grid -->
        @if($properties->count() > 0)
            <div class="properties-grid">
                @foreach($properties as $property)
                    <div class="property-card" onclick="window.location.href='{{ route('properties.show', $property->id ?? 1) }}'">
                        <img src="{{ $property->main_image ?? 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=400&h=250&fit=crop' }}" 
                             alt="{{ $property->title ?? 'Property' }}" class="property-image">
                        
                        <div class="property-content">
                            <h3 class="property-title">{{ $property->title ?? 'Luxury Mountain Cabin' }}</h3>
                            <p class="property-location">{{ $property->location ?? 'Aspen, Colorado' }}</p>
                            
                            <div class="property-features">
                                <span>{{ $property->bedrooms ?? 3 }} beds</span>
                                <span>{{ $property->bathrooms ?? 2 }} baths</span>
                                <span>{{ $property->max_guests ?? 6 }} guests</span>
                            </div>

                            <div class="property-rating">
                                <div class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star">★</span>
                                    @endfor
                                </div>
                                <span class="rating-text">({{ $property->reviews_count ?? 24 }} reviews)</span>
                            </div>

                            <div class="property-price">
                                <div>
                                    <span class="price">${{ $property->price ?? 299 }}</span>
                                    <span class="price-period">/ night</span>
                                </div>
                                <a href="{{ route('properties.show', $property->id ?? 1) }}" class="view-btn">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($properties->hasPages())
                <div class="pagination">
                    {{ $properties->links() }}
                </div>
            @endif
        @else
            <div class="no-properties">
                <h3>No properties found</h3>
                <p>Try adjusting your search criteria or browse all available properties.</p>
                <a href="{{ route('listings') }}" class="btn-primary" style="display: inline-block; margin-top: 20px;">View All Properties</a>
            </div>
        @endif
    </div>

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => 'CS',
        'ownerName' => 'Customer Support',
        'ownerRole' => 'Support Team',
        'welcomeMessage' => "Hi! I'm here to help you find the perfect property for your stay. Whether you have questions about amenities, locations, or booking process, feel free to ask!"
    ])

    <!-- Chat Widget Script -->
    @include('components.chat-script')

    <script>
        // Property card click handling
        document.querySelectorAll('.property-card').forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't navigate if clicking on the view button
                if (e.target.classList.contains('view-btn')) {
                    e.stopPropagation();
                    return;
                }
                
                const url = this.getAttribute('onclick').match(/'([^']+)'/)[1];
                window.location.href = url;
            });
        });

        // Date picker functionality (simplified)
        document.querySelector('input[name="dates"]').addEventListener('click', function() {
            // This would integrate with a date picker library
            alert('Date picker would open here. For now, use the individual property pages to select dates.');
        });
    </script>
</body>
</html>
