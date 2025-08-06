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
    <title>Explore - BOKET</title>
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
<body class="font-inter text-white min-h-screen bg-cover bg-center bg-fixed" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8)), url('/images/low-angle-shot-creative-modern-building-with-outstanding-architectural-twists.jpg?v=<?php echo time() . rand(1000,9999); ?>')"

        .navbar {
            background: rgba(0, 0, 0, 0.8);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
        }

        .logo img {
            height: 32px;
            width: auto;
            margin-right: 12px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 32px;
            align-items: center;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .auth-buttons {
            display: flex;
            gap: 12px;
        }

        .btn-secondary {
            background: transparent;
            color: #667eea;
            border: 1px solid #667eea;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover,
        .btn-primary:hover {
            transform: translateY(-1px);
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 24px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 20px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 40px;
        }

        .search-box {
            background: white;
            border-radius: 12px;
            padding: 8px;
            max-width: 500px;
            margin: 0 auto;
            display: flex;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 12px 16px;
            font-size: 16px;
            outline: none;
        }

        .search-box button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-box button:hover {
            background: #5a67d8;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        .section-title {
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 50px;
            color: #1e293b;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .category-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .category-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }

        .category-content {
            padding: 24px;
        }

        .category-content h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .category-content p {
            color: #64748b;
            margin-bottom: 16px;
        }

        .category-stats {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: #64748b;
        }

        .featured-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }

        .featured-item {
            text-align: center;
            padding: 24px;
            border-radius: 12px;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .featured-item:hover {
            background: #e2e8f0;
            transform: translateY(-4px);
        }

        .featured-item h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
        }

        .featured-item p {
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 12px 16px;
                flex-direction: column;
                gap: 16px;
            }

            .nav-links {
                gap: 20px;
            }

            .hero-section {
                padding: 60px 20px;
            }

            .hero-section h1 {
                font-size: 32px;
            }

            .hero-section p {
                font-size: 16px;
            }

            .container {
                padding: 40px 20px;
            }

            .categories-grid {
                grid-template-columns: 1fr;
            }

            .featured-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="/images/logo.png" alt="BOKET">
            BOKET
        </div>

        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="{{ route('explore') }}">Explore</a></li>
            <li><a href="{{ route('cabins') }}">Cabins</a></li>
            <li><a href="{{ route('homes') }}">Homes</a></li>
            <li><a href="{{ route('unique.stays') }}">Unique Stays</a></li>
        </ul>

        <div class="user-menu">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
            @else
                <div class="auth-buttons">
                    <a href="{{ route('login') }}" class="btn-secondary">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-primary">Sign Up</a>
                </div>
            @endauth
        </div>
    </nav>

    <div class="hero-section">
        <h1>Discover Amazing Places</h1>
        <p>Find unique accommodations and experiences around the world</p>
        <div class="search-box">
            <input type="text" placeholder="Where do you want to go?">
            <button>Search</button>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title">Explore by Category</h2>
        
        <div class="categories-grid">
            <a href="{{ route('cabins') }}" class="category-card">
                <div class="category-image">🏡</div>
                <div class="category-content">
                    <h3>Cabins & Cottages</h3>
                    <p>Cozy retreats in nature with rustic charm and modern comforts.</p>
                    <div class="category-stats">
                        <span>500+ listings</span>
                        <span>From $50/night</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('homes') }}" class="category-card">
                <div class="category-image">🏠</div>
                <div class="category-content">
                    <h3>Entire Homes</h3>
                    <p>Complete homes and apartments for your perfect getaway.</p>
                    <div class="category-stats">
                        <span>1000+ listings</span>
                        <span>From $80/night</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('unique.stays') }}" class="category-card">
                <div class="category-image">🌟</div>
                <div class="category-content">
                    <h3>Unique Stays</h3>
                    <p>Extraordinary accommodations that make your trip unforgettable.</p>
                    <div class="category-stats">
                        <span>200+ listings</span>
                        <span>From $120/night</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="featured-section">
            <h2 class="section-title">Featured Destinations</h2>
            <div class="featured-grid">
                <div class="featured-item">
                    <h4>Mountain Retreats</h4>
                    <p>Escape to the mountains for breathtaking views and fresh air</p>
                </div>
                <div class="featured-item">
                    <h4>Beachfront Paradise</h4>
                    <p>Wake up to the sound of waves and stunning ocean views</p>
                </div>
                <div class="featured-item">
                    <h4>City Breaks</h4>
                    <p>Experience urban culture and vibrant city life</p>
                </div>
                <div class="featured-item">
                    <h4>Countryside Charm</h4>
                    <p>Peaceful rural settings with authentic local experiences</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 