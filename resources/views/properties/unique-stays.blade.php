<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Unique Stays - BOKET</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.7)),
                        url('/images/low-angle-shot-creative-modern-building-with-outstanding-architectural-twists.jpg?v=<?php echo time(); ?>') center/cover fixed;
            color: #ffffff;
            line-height: 1.6;
            min-height: 100vh;
        }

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
            margin: 0 auto;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 24px;
            text-align: center;
        }

        .coming-soon {
            background: white;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .coming-soon h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1e293b;
        }

        .coming-soon p {
            font-size: 18px;
            color: #64748b;
            margin-bottom: 40px;
        }

        .back-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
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

            .coming-soon {
                padding: 40px 24px;
            }

            .coming-soon h2 {
                font-size: 28px;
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

            <!-- Mobile Navigation Toggle -->
            @include('components.mobile-nav')
        </div>
    </nav>

    <div class="hero-section">
        <h1>Unique Stays</h1>
        <p>Extraordinary accommodations that make your trip unforgettable</p>
    </div>

    <div class="container">
        <div class="coming-soon">
            <h2>Coming Soon!</h2>
            <p>We're working hard to bring you amazing unique stay listings. Check back soon for extraordinary accommodations in incredible locations.</p>
            <a href="{{ route('explore') }}" class="back-btn">Back to Explore</a>
        </div>
    </div>

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => 'US',
        'ownerName' => 'Unique Stays Expert',
        'ownerRole' => 'Specialty Properties',
        'welcomeMessage' => "Hi there! I specialize in unique and extraordinary accommodations. While we're curating our amazing unique stay listings, I can help you with information about special properties, what makes them unique, or answer any questions!"
    ])

    <!-- Chat Widget Script -->
    @include('components.chat-script')
</body>
</html>