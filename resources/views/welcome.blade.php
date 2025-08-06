
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0"> 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Boket</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
          font-family: Georgia, 'Times New Roman', Times, serif 
            overflow-x: hidden;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                        url('/images/low-angle-shot-creative-modern-building-with-outstanding-architectural-twists.jpg?v=<?php echo time() . rand(1000,9999); ?>') center/cover fixed;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        .hero-section {
            @auth
                min-height: 150vh;
            @else
                height: 100vh;
            @endauth
            background: transparent;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Navigation */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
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
            filter: brightness(0) invert(1); /* Makes the logo white */
            transition: all 0.3s ease;
        }

        .logo:hover img {
            filter: brightness(0) invert(1) drop-shadow(0 0 10px rgba(255,255,255,0.5));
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
            transition: all 0.3s;
        }

        .btn-primary {
            background: white;
            color: #333;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 0%;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-secondary:hover,
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Hero Content */
        .hero-content {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 0 50px;
            
        }

        .hero-text {
            flex: 1;
            color: white;
        }

        .hero-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 300;
            line-height: 1.1;
            margin-bottom: 30px;
            letter-spacing: -1px;
        }

        .hero-description {
            max-width: 400px;
            margin-left: auto;
            margin-bottom: 40px;
            border-left: white 4px solid;
        }

        .hero-description p {
            font-size: 16px;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.85);
            margin: 0;
            font-weight: 300;
        }

        .hero-description .line {
            display: block;
            margin-bottom: 4px;
        }

        .hero-description .line:last-child {
            margin-bottom: 0;
        }
        .over{
            top: 50px;
            left: 50px;
            background-color: rgba(0, 0, 0, 0.45); /* semi-transparent dark overlay */
            color: white;
            padding: 20px 25px;
            font-size: 16px;
            line-height: 1.6;
            border-left: white ,20px ,solid;
            max-width: 360px;
            backdrop-filter: blur(4px); /* optional: glass effect */
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            font-size: 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .cta-button:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .cta-button::after {
            content: "→";
            margin-left: 15px;
            font-size: 18px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                padding: 20px 20px;
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                gap: 20px;
            }

            .hero-content {
                padding: 0 20px;
                text-align: center;
            }

            .hero-description {
                margin-left: 0;
                max-width: 100%;
            }

            .hero-title {
                font-size: 3rem;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                display: none;
            }

            .hero-title {
                font-size: 2.5rem;
            }
        }

        /* Date Selection Section */
        .date-selection-section {
            padding: 100px 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(25px);
            position: relative;
        }

        .date-selection-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            pointer-events: none;
        }

        .date-picker-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%);
            border-radius: 24px;
            padding: 40px;
            max-width: 420px;
            margin: 0 auto;
            box-shadow:
                0 25px 80px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            color: #1a1a1a;
            position: relative;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .date-picker-header {
            text-align: center;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .date-picker-header h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a1a1a;
            font-family: 'Playfair Display', serif;
            letter-spacing: -0.5px;
        }

        .date-picker-header p {
            color: #4a5568;
            font-size: 16px;
            font-weight: 500;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            padding: 0 4px;
        }

        .calendar-header h4 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.3px;
        }

        .nav-btn {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border: 1px solid rgba(0, 0, 0, 0.08);
            font-size: 18px;
            cursor: pointer;
            padding: 12px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #4a5568;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .nav-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .nav-btn:active {
            transform: translateY(0);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            grid-template-rows: auto repeat(6, 1fr);
            gap: 3px;
            margin-bottom: 32px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.02);
            border-radius: 16px;
        }

        .day-header {
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            padding: 12px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #2d3748;
            position: relative;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid transparent;
            min-height: 40px;
        }

        .calendar-day:hover:not(.disabled) {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-color: rgba(102, 126, 234, 0.2);
        }

        .calendar-day.selected {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            font-weight: 700;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
            border: 2px solid #f59e0b;
        }

        .calendar-day.selected::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 12px;
            padding: 2px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: xor;
            -webkit-mask-composite: xor;
        }

        .calendar-day.in-range {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            font-weight: 600;
            border-color: rgba(251, 191, 36, 0.3);
            transform: scale(1.02);
        }

        .calendar-day.disabled {
            color: #cbd5e0;
            cursor: not-allowed;
            background: rgba(255, 255, 255, 0.3);
            opacity: 0.5;
        }

        .calendar-day.disabled:hover {
            transform: none;
            box-shadow: none;
            background: rgba(255, 255, 255, 0.3);
        }

        /* Calendar container for better alignment */
        .calendar-container {
            width: 100%;
            max-width: 340px;
            margin: 0 auto;
        }

        /* Booking Search Section */
        .booking-search-section {
            padding: 60px 0;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .booking-search-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 8px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 3px solid #fbbf24;
        }

        .booking-form {
            display: grid;
            grid-template-columns: 2fr 2fr 1.5fr 1fr;
            gap: 2px;
            align-items: stretch;
        }

        .form-field {
            padding: 20px 24px;
            border: none;
            background: white;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 70px;
        }

        .form-field:not(:last-child) {
            border-right: 1px solid #e5e7eb;
        }

        .form-field:hover {
            background: #f9fafb;
        }

        .form-field label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-field input,
        .form-field select {
            border: none;
            background: transparent;
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            outline: none;
            width: 100%;
        }

        .form-field input::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        .search-btn {
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .search-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .booking-form {
                grid-template-columns: 1fr;
                gap: 1px;
            }

            .form-field:not(:last-child) {
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }

            .booking-search-container {
                margin: 0 20px;
            }
        }

        @media (max-width: 480px) {
            .date-picker-card {
                max-width: 350px;
                padding: 30px 20px;
            }

            .calendar-day {
                min-height: 36px;
                font-size: 13px;
            }

            .calendar-grid {
                gap: 2px;
                padding: 8px;
            }
        }

        .continue-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 24px;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .continue-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .continue-btn:hover::before {
            left: 100%;
        }

        .continue-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .continue-btn:active {
            transform: translateY(-1px);
        }

        .continue-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .calendar-footer {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
        }

        .date-range-display {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 24px;
            padding: 16px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .check-in, .check-out {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .check-in .label, .check-out .label {
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .check-in span:last-child, .check-out span:last-child {
            font-size: 16px;
            font-weight: 700;
            color: #2d3748;
        }

        .date-separator {
            font-size: 18px;
            color: #667eea;
            font-weight: 600;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 100px 0;
            /* background: rgba(0, 0, 0, 0.7); */
            backdrop-filter: blur(1px);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 300;
            color: white;
            margin-bottom: 60px;
            font-family: 'Playfair Display', serif;
        }

        .testimonials-container {
            position: relative;
            max-width: 400px;
            margin: 0 auto;
            overflow: hidden;
        }

        .testimonials-slider {
            display: flex;
            transition: transform 0.5s ease;
            width: calc(100% * 3); /* 3 testimonials */
        }

        .testimonial-card {
           background-color: rgba(0, 0, 0, 0.45);
            border-radius: 12px;
            padding: 24px;
            width: calc(100% / 3);
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .testimonial-text {
            color: #e2e8f0;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            font-weight: 400;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
        }

        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            color: white;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .author-info span {
            color: #a0aec0;
            font-size: 12px;
        }

        .stars {
            display: flex;
            gap: 2px;
            margin-top: 8px;
        }

        .star {
            color:  gold;
            font-size: 14px;
        }

        .testimonial-nav {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 40px;
        }

        .nav-arrow {
            width: 44px;
            height: 44px;
            border-radius: 50%;
           background-color: rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
        }

        .nav-arrow:hover {
            background: rgba(79, 209, 197, 0.2);
            border-color: #4fd1c7;
          
        }

        .nav-arrow svg {
            width: 16px;
            height: 16px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
    </style>
</head>
<body>
    @if(session('success'))
        <div style="position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 16px 24px; border-radius: 12px; z-index: 1000; font-weight: 500; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3); animation: slideIn 0.5s ease-out;">
            {{ session('success') }}
        </div>
        <style>
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        </style>
    @endif

    <div class="hero-section">
        <!-- Navigation -->
        <nav class="navbar">
            <div class="logo">
                
                <img src="/images/logo.png?v=<?php echo time() . rand(1000,9999); ?>" alt="BOKET" style="height: 55 px; width: auto;">
                <h1>BOKET</h1>
            </div>

            <ul class="nav-links">
                <li><a href="{{ route('cabins') }}">Cabins & Cottages</a></li>
                <li><a href="{{ route('homes') }}">Entire Homes</a></li>
                <li><a href="{{ route('unique.stays') }}">Unique Stays</a></li>
            </ul>

            <div class="nav-buttons">
                <a href="{{ route('become.host') }}" class="btn-secondary">Become a Host</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary hover:bg-gray-100 transition-all duration-300 rounded-lg">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary hover:bg-gray-100 transition-all duration-300 rounded-lg">Sign In</a>
                @endauth
            </div>
        </nav>

        <!-- Hero Content -->
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    Awe-inspiring<br>
                    <span class="bold" style="opacity: 0.5;">Locations</span><br>
                    to Lodge
                </h1>

                <div class="hero-description">
                    <p class="over">
                        <span class="line">Create memorable travel moments by</span>
                        <span class="line">choosing a designer house with a warm</span>
                        <span class="line">ambiance as your accommodation.</span>
                    </p>
                </div>

                <a href="{{ route('listings') }}" class="cta-button">Book Now</a>
            </div>
        </div>
    </div>

    <!-- Booking Search Section -->
    <section class="booking-search-section">
        <div class="container">
            <div class="booking-search-container">
                <form class="booking-form">
                    <div class="form-field">
                        <label for="destination">Où allez-vous ?</label>
                        <input type="text" id="destination" placeholder="Destination, ville, région..." />
                    </div>

                    <div class="form-field">
                        <label for="dates">Date d'arrivée — Date de départ</label>
                        <input type="text" id="dates" placeholder="Ajouter des dates" readonly />
                    </div>

                    <div class="form-field">
                        <label for="guests">Voyageurs</label>
                        <select id="guests">
                            <option value="2-adults-0-children-1-room">2 adultes · 0 enfant · 1 chambre</option>
                            <option value="1-adult-0-children-1-room">1 adulte · 0 enfant · 1 chambre</option>
                            <option value="2-adults-1-children-1-room">2 adultes · 1 enfant · 1 chambre</option>
                            <option value="2-adults-2-children-1-room">2 adultes · 2 enfants · 1 chambre</option>
                            <option value="2-adults-0-children-2-rooms">2 adultes · 0 enfant · 2 chambres</option>
                        </select>
                    </div>

                    <button type="submit" class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Rechercher
                    </button>
                </form>
            </div>
        </div>
    </section>

    @auth
    <!-- Date Selection Section -->
    {{-- <div class="date-selection-section">
        <div class="container">
            <div class="date-picker-card">
                <div class="date-picker-header">
                    <h3>Choose Your Dates</h3>
                    <p id="selected-dates">18 - 24 April 2025</p>
                </div>
                <div class="calendar-container">
                    <div class="calendar-header">
                        <button id="prev-month" class="nav-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="15,18 9,12 15,6"></polyline>
                            </svg>
                        </button>
                        <h4 id="current-month">April 2025</h4>
                        <button id="next-month" class="nav-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9,18 15,12 9,6"></polyline>
                            </svg>
                        </button>
                    </div>
                    <div class="calendar-grid">
                        <div class="day-header">Mon</div>
                        <div class="day-header">Tue</div>
                        <div class="day-header">Wed</div>
                        <div class="day-header">Thu</div>
                        <div class="day-header">Fri</div>
                        <div class="day-header">Sat</div>
                        <div class="day-header">Sun</div>
                        <div id="calendar-days"></div>
                    </div>
                    <div class="calendar-footer">
                        <div class="date-info">
                            <div class="date-range-display">
                                <div class="check-in">
                                    <span class="label">Check-in</span>
                                    <span id="checkin-date">Apr 18</span>
                                </div>
                                <div class="date-separator">→</div>
                                <div class="check-out">
                                    <span class="label">Check-out</span>
                                    <span id="checkout-date">Apr 24</span>
                                </div>
                            </div>
                        </div>
                        <button class="continue-btn" id="continue-booking">Continue</button>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Testimonials Section -->
    <div class="testimonials-section">
        <div class="container">
            <div class="testimonials-container">
                <div class="testimonials-slider" id="testimonialsSlider">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face" alt="Mickael Grants">
                            </div>
                            <div class="author-info">
                                <h4>Mickael Grants</h4>
                                <span>CEO of Apple & Co Oranges</span>
                            </div>
                        </div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <p class="testimonial-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" alt="Mickael Grants">
                            </div>
                            <div class="author-info">
                                <h4>Mickael Grants</h4>
                                <span>Co-founder of Guillaume</span>
                            </div>
                        </div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <p class="testimonial-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop&crop=face" alt="Mickael Grants">
                            </div>
                            <div class="author-info">
                                <h4>Mickael Grants</h4>
                                <span>CEO of Apple & Co Oranges</span>
                            </div>
                        </div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-nav">
                    <button class="nav-arrow" id="prevBtn">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <button class="nav-arrow" id="nextBtn">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <script>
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

        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(0, 0, 0, 0.9)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'transparent';
                navbar.style.backdropFilter = 'none';
            }
        });

        // Fixed background - no parallax effect needed since background is fixed

        // Testimonials slider functionality
        let currentSlide = 0;
        const slider = document.getElementById('testimonialsSlider');
        const totalSlides = document.querySelectorAll('.testimonial-card').length;

        function updateSlider() {
            const translateX = -currentSlide * (100 / totalSlides);
            slider.style.transform = `translateX(${translateX}%)`;
        }

        document.getElementById('nextBtn').addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        });

        document.getElementById('prevBtn').addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        });

        // Auto-slide every 4 seconds
        setInterval(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }, 4000);

        // Booking form functionality
        document.getElementById('dates').addEventListener('click', function() {
            // You can integrate with a date picker library here
            alert('Date picker would open here');
        });

        document.querySelector('.booking-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const destination = document.getElementById('destination').value;
            const dates = document.getElementById('dates').value;
            const guests = document.getElementById('guests').value;

            if (!destination) {
                alert('Veuillez saisir une destination');
                return;
            }

            // Here you would typically redirect to search results
            alert(`Recherche: ${destination}, ${dates || 'Dates non sélectionnées'}, ${guests}`);
        });

        @auth
        // Calendar functionality
        document.addEventListener('DOMContentLoaded', function() {
            initializeCalendar();
        });

        function initializeCalendar() {
            const currentDate = new Date();
            let currentMonth = 3; // April (0-indexed)
            let currentYear = 2025;
            let selectedStartDate = new Date(2025, 3, 18);
            let selectedEndDate = new Date(2025, 3, 24);

            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            const monthNamesShort = [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
            ];

            function renderCalendar() {
                const firstDay = new Date(currentYear, currentMonth, 1);
                const startDate = new Date(firstDay);
                // Adjust for Monday start (0 = Sunday, 1 = Monday)
                const dayOfWeek = (firstDay.getDay() + 6) % 7;
                startDate.setDate(firstDay.getDate() - dayOfWeek);

                document.getElementById('current-month').textContent = `${monthNames[currentMonth]} ${currentYear}`;

                const calendarDays = document.getElementById('calendar-days');
                calendarDays.innerHTML = '';

                for (let i = 0; i < 42; i++) {
                    const date = new Date(startDate);
                    date.setDate(startDate.getDate() + i);

                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = date.getDate();

                    // Add data attribute for easier selection
                    dayElement.setAttribute('data-date', date.toISOString().split('T')[0]);

                    if (date.getMonth() !== currentMonth) {
                        dayElement.classList.add('disabled');
                    } else if (date < new Date()) {
                        dayElement.classList.add('disabled');
                    } else {
                        dayElement.addEventListener('click', () => selectDate(date));
                        dayElement.style.cursor = 'pointer';
                    }

                    // Check if date is selected or in range
                    if (selectedStartDate && isSameDay(date, selectedStartDate)) {
                        dayElement.classList.add('selected');
                        dayElement.setAttribute('title', 'Check-in date');
                    } else if (selectedEndDate && isSameDay(date, selectedEndDate)) {
                        dayElement.classList.add('selected');
                        dayElement.setAttribute('title', 'Check-out date');
                    } else if (selectedStartDate && selectedEndDate &&
                               date > selectedStartDate && date < selectedEndDate) {
                        dayElement.classList.add('in-range');
                        dayElement.setAttribute('title', 'Selected range');
                    }

                    calendarDays.appendChild(dayElement);
                }
            }

            function isSameDay(date1, date2) {
                return date1.getFullYear() === date2.getFullYear() &&
                       date1.getMonth() === date2.getMonth() &&
                       date1.getDate() === date2.getDate();
            }

            function selectDate(date) {
                if (!selectedStartDate || (selectedStartDate && selectedEndDate)) {
                    // Start new selection
                    selectedStartDate = new Date(date);
                    selectedEndDate = null;
                } else if (date > selectedStartDate) {
                    // Set end date
                    selectedEndDate = new Date(date);
                } else {
                    // Reset if clicking earlier date
                    selectedStartDate = new Date(date);
                    selectedEndDate = null;
                }

                updateSelectedDates();
                renderCalendar();
                updateContinueButton();
            }

            function updateSelectedDates() {
                const selectedDatesElement = document.getElementById('selected-dates');
                const checkinElement = document.getElementById('checkin-date');
                const checkoutElement = document.getElementById('checkout-date');

                if (selectedStartDate && selectedEndDate) {
                    const startStr = selectedStartDate.getDate() + ' ' + monthNames[selectedStartDate.getMonth()];
                    const endStr = selectedEndDate.getDate() + ' ' + monthNames[selectedEndDate.getMonth()] + ' ' + selectedEndDate.getFullYear();
                    selectedDatesElement.textContent = `${startStr} - ${endStr}`;

                    checkinElement.textContent = `${monthNamesShort[selectedStartDate.getMonth()]} ${selectedStartDate.getDate()}`;
                    checkoutElement.textContent = `${monthNamesShort[selectedEndDate.getMonth()]} ${selectedEndDate.getDate()}`;
                } else if (selectedStartDate) {
                    const startStr = selectedStartDate.getDate() + ' ' + monthNames[selectedStartDate.getMonth()] + ' ' + selectedStartDate.getFullYear();
                    selectedDatesElement.textContent = startStr + ' - Select checkout';

                    checkinElement.textContent = `${monthNamesShort[selectedStartDate.getMonth()]} ${selectedStartDate.getDate()}`;
                    checkoutElement.textContent = 'Select date';
                } else {
                    selectedDatesElement.textContent = 'Select your dates';
                    checkinElement.textContent = 'Select date';
                    checkoutElement.textContent = 'Select date';
                }
            }

            function updateContinueButton() {
                const continueBtn = document.getElementById('continue-booking');
                if (selectedStartDate && selectedEndDate) {
                    continueBtn.disabled = false;
                    continueBtn.textContent = 'Continue';
                } else {
                    continueBtn.disabled = true;
                    continueBtn.textContent = 'Select dates to continue';
                }
            }

            document.getElementById('prev-month').addEventListener('click', () => {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                renderCalendar();
            });

            document.getElementById('next-month').addEventListener('click', () => {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                renderCalendar();
            });

            document.getElementById('continue-booking').addEventListener('click', () => {
                if (selectedStartDate && selectedEndDate) {
                    const nights = Math.ceil((selectedEndDate - selectedStartDate) / (1000 * 60 * 60 * 24));
                    const message = `Perfect! You've selected ${nights} night${nights > 1 ? 's' : ''} from ${selectedStartDate.toLocaleDateString()} to ${selectedEndDate.toLocaleDateString()}. Let's find your perfect stay!`;

                    // Create a nice notification
                    const notification = document.createElement('div');
                    notification.style.cssText = `
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                        color: white;
                        padding: 20px 24px;
                        border-radius: 16px;
                        z-index: 1000;
                        font-weight: 600;
                        box-shadow: 0 10px 40px rgba(16, 185, 129, 0.3);
                        animation: slideInRight 0.5s ease-out;
                        max-width: 350px;
                        font-size: 14px;
                        line-height: 1.4;
                    `;
                    notification.textContent = message;
                    document.body.appendChild(notification);

                    setTimeout(() => {
                        notification.remove();
                        window.location.href = '{{ route("listings") }}';
                    }, 2000);
                } else {
                    // Shake animation for incomplete selection
                    const card = document.querySelector('.date-picker-card');
                    card.style.animation = 'shake 0.5s ease-in-out';
                    setTimeout(() => {
                        card.style.animation = '';
                    }, 500);
                }
            });

            // Initialize calendar
            renderCalendar();
            updateSelectedDates();
            updateContinueButton();
        }

        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
            @keyframes slideInRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
        @endauth
    </script>
</body>
</html>
