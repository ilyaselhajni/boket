<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard - BOKET</title>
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

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .welcome-section {
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            text-align: center;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .welcome-section h1 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .welcome-section p {
            font-size: 18px;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(0, 0, 0, 0.6);
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(15px);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4);
        }

        .stat-card h3 {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card .value {
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .stat-card .description {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .action-card {
            background: rgba(0, 0, 0, 0.6);
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(15px);
        }

        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4);
        }

        .action-card h3 {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .action-card p {
            color: #64748b;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .action-btn {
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

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .success-message {
            background: #10b981;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 500;
        }

        /* Enhanced Mobile Responsive Design */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 20px;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .container {
                padding: 20px 16px;
            }

            .welcome-section {
                padding: 24px 20px;
                border-radius: 16px;
            }

            .welcome-section h1 {
                font-size: 28px;
                line-height: 1.2;
                margin-bottom: 8px;
            }

            .welcome-section p {
                font-size: 16px;
                line-height: 1.5;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-card h3 {
                font-size: 24px;
            }

            .stat-card p {
                font-size: 14px;
            }

            .actions-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .action-card {
                padding: 20px;
            }

            .action-card h3 {
                font-size: 18px;
            }

            .action-card p {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 12px 16px;
            }

            .logo {
                font-size: 20px;
            }

            .logo img {
                height: 28px;
            }

            .container {
                padding: 16px 12px;
            }

            .welcome-section {
                padding: 20px 16px;
            }

            .welcome-section h1 {
                font-size: 24px;
            }

            .welcome-section p {
                font-size: 15px;
            }

            .stat-card {
                padding: 16px;
            }

            .action-card {
                padding: 16px;
            }

            .action-card h3 {
                font-size: 16px;
            }
        }

        @media (max-width: 360px) {
            .welcome-section h1 {
                font-size: 22px;
            }

            .container {
                padding: 12px 8px;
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
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('listings') }}">Properties</a></li>
            <li><a href="{{ route('cabins') }}">Cabins</a></li>
            <li><a href="{{ route('homes') }}">Homes</a></li>
            <li><a href="{{ route('unique.stays') }}">Unique Stays</a></li>
        </ul>

        <div class="user-menu">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>

            <!-- Mobile Navigation Toggle -->
            @include('components.mobile-nav')
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); padding: 15px 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                {{ session('error') }}
            </div>
        @endif

        @if(!Auth::user()->is_verified)
            <div style="background: rgba(251, 191, 36, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); padding: 20px; border-radius: 12px; margin-bottom: 30px; text-align: center;">
                <h3 style="margin-bottom: 10px; color: #fbbf24;">Account Pending Approval</h3>
                <p style="margin-bottom: 0; color: rgba(251, 191, 36, 0.9);">Your account is currently under review by our admin team. You'll be able to access all features once approved.</p>
            </div>
        @endif

        <div class="welcome-section">
            <h1>Welcome back, {{ Auth::user()->name }}!</h1>
            <p>Ready to discover amazing places to stay?</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="value">0</div>
                <div class="description">Your upcoming trips</div>
            </div>
            <div class="stat-card">
                <h3>Saved Places</h3>
                <div class="value">0</div>
                <div class="description">Wishlist items</div>
            </div>
            <div class="stat-card">
                <h3>Reviews</h3>
                <div class="value">0</div>
                <div class="description">Your feedback</div>
            </div>
            <div class="stat-card">
                <h3>Rewards</h3>
                <div class="value">0</div>
                <div class="description">Points earned</div>
            </div>
        </div>

        <div class="actions-grid">
            <div class="action-card">
                <h3>Browse Properties</h3>
                <p>Discover unique accommodations and amazing experiences around the world.</p>
                <a href="{{ route('listings') }}" class="action-btn">Browse Now</a>
            </div>
            <div class="action-card">
                <h3>Become a Host</h3>
                <p>Share your space with travelers and earn money by hosting on BOKET.</p>
                @if(Auth::user()->is_verified)
                    <a href="{{ route('host.create-property') }}" class="action-btn">Start Hosting</a>
                @else
                    <button class="action-btn" style="opacity: 0.5; cursor: not-allowed;" disabled>
                        Account Approval Required
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => 'CS',
        'ownerName' => 'Customer Support',
        'ownerRole' => 'Support Team',
        'welcomeMessage' => "Hi! I'm here to help you with your BOKET experience. Whether you need help with bookings, account settings, or have any questions, I'm here to assist you!"
    ])

    <!-- Chat Widget Script -->
    @include('components.chat-script')
</body>
</html>