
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

        .page-wrapper {
            width: 100%;
            max-width: 100vw;
            overflow-x: hidden;
            position: relative;
        }

        /* Prevent any element from causing horizontal scroll */
        * {
            max-width: 100%;
        }

        /* Ensure all containers stay within bounds */
        .container,
        .hero-content,
        .navbar,
        .testimonials-container,
        .date-picker-container {
            max-width: 100%;
            box-sizing: border-box;
        }

        html, body {
            font-family: Georgia, 'Times New Roman', Times, serif;
            overflow-x: hidden;
            max-width: 100%;
            width: 100%;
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

        /* Enhanced Mobile Responsive Design */
        @media (max-width: 1024px) {
            .hero-title {
                font-size: 3.5rem;
            }

            .hero-description {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 20px;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .hero-content {
                padding: 40px 20px;
                text-align: center;
                min-height: calc(100vh - 80px);
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .hero-description {
                margin-left: 0;
                max-width: 100%;
                margin-bottom: 40px;
            }

            .hero-title {
                font-size: 2.8rem;
                line-height: 1.1;
                margin-bottom: 20px;
            }

            .hero-subtitle {
                font-size: 1rem;
                margin-bottom: 30px;
            }

            /* Testimonials mobile optimization */
            .testimonials-section {
                padding: 60px 0;
            }

            .testimonials-container {
                padding: 0 20px;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .testimonial-card {
                padding: 24px;
            }

            /* Date picker mobile optimization */
            .date-selection-section {
                padding: 60px 0;
            }

            .date-picker-container {
                padding: 0 20px;
            }

            .date-picker-card {
                max-width: 100%;
                margin: 0 auto;
                padding: 30px 20px;
            }

            .calendar-grid {
                gap: 4px;
                padding: 10px;
            }

            .calendar-day {
                min-height: 40px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.2rem;
                line-height: 1.2;
            }

            .hero-subtitle {
                font-size: 0.9rem;
            }

            .hero-content {
                padding: 30px 16px;
            }

            .navbar {
                padding: 12px 16px;
            }

            .logo {
                font-size: 20px;
            }

            .logo img {
                height: 28px;
            }

            /* Testimonials extra small screens */
            .testimonial-card {
                padding: 20px;
            }

            .testimonial-text {
                font-size: 14px;
                line-height: 1.5;
            }

            .testimonial-author h4 {
                font-size: 16px;
            }

            .testimonial-author p {
                font-size: 12px;
            }

            /* Date picker extra small screens */
            .date-picker-card {
                padding: 20px 16px;
            }

            .calendar-day {
                min-height: 36px;
                font-size: 12px;
            }

            .calendar-grid {
                gap: 2px;
                padding: 8px;
            }
        }

        @media (max-width: 360px) {
            .hero-title {
                font-size: 1.8rem;
            }

            .hero-content {
                padding: 20px 12px;
            }

            .navbar {
                padding: 10px 12px;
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
            padding: 80px 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(15px);
        }

        .booking-search-container {
            max-width: 1100px;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%);
            border-radius: 24px;
            padding: 12px;
            box-shadow:
                0 25px 80px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .booking-form {
            display: grid;
            grid-template-columns: 2fr 2fr 1.5fr 1fr;
            gap: 3px;
            align-items: stretch;
        }

        .form-field {
            padding: 24px 28px;
            border: none;
            background: rgba(0, 0, 0, 0.3);
            position: relative;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 80px;
            border-radius: 20px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-field:hover {
            background: rgba(0, 0, 0, 0.45);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .form-field label {
            font-size: 12px;
            color: #e2e8f0;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.8;
        }

        .form-field input,
        .form-field select {
            border: none;
            background: transparent;
            font-size: 16px;
            font-weight: 500;
            color: white;
            outline: none;
            width: 100%;
        }

        .form-field input::placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 400;
        }

        .form-field select {
            color: white;
            background: transparent;
        }

        .form-field select option {
            background: #2d3748;
            color: white;
        }

        .search-btn {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-btn:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(251, 191, 36, 0.4);
        }

        /* Date Picker Modal */
        .date-picker-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .date-picker-modal.active {
            display: flex;
        }

        .date-picker-content {
            background: rgba(0, 0, 0, 0.45);
            border-radius: 24px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            box-shadow:
                0 25px 80px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .date-picker-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .date-picker-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }

        .date-picker-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .date-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .date-input-group {
            display: flex;
            flex-direction: column;
        }

        .date-input-group label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .date-input-group input {
            padding: 12px 16px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            font-size: 16px;
            font-weight: 500;
            color: white;
            background: rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .date-input-group input:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2);
            background: rgba(0, 0, 0, 0.4);
        }

        .date-picker-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn-cancel, .btn-apply {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .btn-apply {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
        }

        .btn-apply:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
        }

        /* Chat Widget */
        .chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .chat-trigger {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .chat-trigger:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(251, 191, 36, 0.5);
        }

        .chat-trigger svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .chat-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: white;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .chat-window {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 350px;
            height: 500px;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-window.active {
            display: flex;
        }

        .chat-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .chat-user-info h4 {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin: 0;
        }

        .chat-user-info p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            margin: 2px 0 0 0;
        }

        .chat-close {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .chat-close:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .chat-message {
            display: flex;
            flex-direction: column;
            max-width: 80%;
        }

        .chat-message.owner {
            align-self: flex-start;
        }

        .chat-message.user {
            align-self: flex-end;
        }

        .message-bubble {
            padding: 12px 16px;
            border-radius: 18px;
            font-size: 14px;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .chat-message.owner .message-bubble {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-bottom-left-radius: 6px;
        }

        .chat-message.user .message-bubble {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border-bottom-right-radius: 6px;
        }

        .message-time {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 4px;
            padding: 0 4px;
        }

        .chat-message.owner .message-time {
            align-self: flex-start;
        }

        .chat-message.user .message-time {
            align-self: flex-end;
        }

        .chat-input-area {
            padding: 20px;
            background: rgba(0, 0, 0, 0.3);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .chat-input-container {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .chat-input {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 12px 16px;
            color: white;
            font-size: 14px;
            resize: none;
            outline: none;
            transition: all 0.3s ease;
            max-height: 100px;
            min-height: 40px;
        }

        .chat-input:focus {
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2);
        }

        .chat-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .chat-send-btn {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .chat-send-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
        }

        .chat-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .chat-send-btn svg {
            width: 18px;
            height: 18px;
            color: white;
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            border-bottom-left-radius: 6px;
            max-width: 80px;
            align-self: flex-start;
        }

        .typing-dots {
            display: flex;
            gap: 3px;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
            30% { transform: translateY(-10px); opacity: 1; }
        }

        .chat-quick-actions {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .quick-action-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 12px;
            border-radius: 16px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-action-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: #fbbf24;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .chat-window {
                width: calc(100% - 40px);
                max-width: calc(100vw - 40px);
                height: calc(100vh - 140px);
                bottom: 80px;
                right: 20px;
                left: 20px;
            }

            .chat-trigger {
                width: 55px;
                height: 55px;
            }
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

        /* Become a Host Section */
        .host-section {
            padding: 120px 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.95), rgba(0, 0, 0, 0.85)),
                        url('/images/low-angle-shot-creative-modern-building-with-outstanding-architectural-twists.jpg') center/cover;
            position: relative;
        }

        .host-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .host-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.2), rgba(245, 158, 11, 0.2));
            border: 1px solid rgba(251, 191, 36, 0.3);
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 500;
            color: #fbbf24;
            margin-bottom: 30px;
        }

        .host-badge span:first-child {
            font-size: 16px;
        }

        .host-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 3.5rem;
            font-weight: 300;
            line-height: 1.1;
            color: white;
            margin-bottom: 30px;
        }

        .host-title .line {
            display: block;
        }

        .host-description {
            font-size: 1.2rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 50px;
        }

        .host-benefits {
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin-bottom: 50px;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }

        .benefit-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.2), rgba(245, 158, 11, 0.2));
            border: 1px solid rgba(251, 191, 36, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fbbf24;
            flex-shrink: 0;
        }

        .benefit-text h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 8px;
        }

        .benefit-text p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
        }

        .host-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 50px;
            padding: 30px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.4;
        }

        .host-cta-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 18px 36px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.3);
        }

        .host-cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(251, 191, 36, 0.4);
        }

        .host-pending {
            display: flex;
            align-items: center;
            gap: 20px;
            background: rgba(251, 191, 36, 0.1);
            border: 1px solid rgba(251, 191, 36, 0.3);
            border-radius: 16px;
            padding: 20px;
        }

        .pending-icon {
            font-size: 2rem;
            flex-shrink: 0;
        }

        .pending-text h4 {
            color: #fbbf24;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .pending-text p {
            color: rgba(251, 191, 36, 0.8);
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .host-visual {
            position: relative;
        }

        .host-image-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
        }

        .host-main-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 20px;
        }

        .earnings-card {
            position: absolute;
            top: 30px;
            right: 30px;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px;
            color: white;
            min-width: 200px;
        }

        .earnings-header {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
        }

        .earnings-icon {
            font-size: 1.2rem;
        }

        .earnings-amount {
            font-size: 2rem;
            font-weight: 700;
            color: #22c55e;
            margin-bottom: 5px;
        }

        .earnings-growth {
            font-size: 0.85rem;
            color: #22c55e;
        }

        .rating-card {
            position: absolute;
            bottom: 30px;
            left: 30px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 12px;
            padding: 15px 20px;
            color: #1a1a1a;
        }

        .rating-stars {
            display: flex;
            gap: 2px;
            margin-bottom: 5px;
        }

        .rating-stars .star {
            color: #fbbf24;
            font-size: 16px;
        }

        .rating-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
        }

        /* Mobile Responsive for Host Section */
        @media (max-width: 768px) {
            .host-content {
                grid-template-columns: 1fr;
                gap: 50px;
                text-align: center;
            }

            .host-title {
                font-size: 2.5rem;
            }

            .host-stats {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .host-main-image {
                height: 300px;
            }

            .earnings-card {
                position: static;
                margin: 20px auto 0;
                max-width: 250px;
            }

            .rating-card {
                position: static;
                margin: 20px auto 0;
                max-width: 200px;
            }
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
            /* background: rgba(79, 209, 197, 0.2); */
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
    <div class="page-wrapper">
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

                <!-- Mobile Navigation Toggle -->
                @include('components.mobile-nav')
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
    {{-- <section class="booking-search-section">
        <div class="container">
            <div class="booking-search-container">
                <form class="booking-form">
                    <div class="form-field">
                        <label for="destination">Where are you going?</label>
                        <input type="text" id="destination" placeholder="Search destinations..." />
                    </div>

                    <div class="form-field">
                        <label for="dates">Check-in — Check-out</label>
                        <input type="text" id="dates" placeholder="Add dates" readonly value="" />
                    </div>

                    <div class="form-field">
                        <label for="guests">Guests</label>
                        <select id="guests">
                            <option value="2-adults-0-children">2 adults · 0 children</option>
                            <option value="1-adult-0-children">1 adult · 0 children</option>
                            <option value="2-adults-1-children">2 adults · 1 child</option>
                            <option value="2-adults-2-children">2 adults · 2 children</option>
                            <option value="3-adults-0-children">3 adults · 0 children</option>
                            <option value="4-adults-0-children">4 adults · 0 children</option>
                        </select>
                    </div>

                    <button type="submit" class="search-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Search
                    </button>
                </form>
            </div>
        </div>
    </section> --}}

    <!-- Date Picker Modal -->
    {{-- <div class="date-picker-modal" id="datePickerModal">
        <div class="date-picker-content">
            <div class="date-picker-header">
                <h3>Select Your Dates</h3>
                <p>Choose your check-in and check-out dates</p>
            </div>
            <div class="date-inputs">
                <div class="date-input-group">
                    <label for="checkin-input">Check-in</label>
                    <input type="date" id="checkin-input" />
                </div>
                <div class="date-input-group">
                    <label for="checkout-input">Check-out</label>
                    <input type="date" id="checkout-input" />
                </div>
            </div>
            <div class="date-picker-actions">
                <button class="btn-cancel" id="cancelDates">Cancel</button>
                <button class="btn-apply" id="applyDates">Apply Dates</button>
            </div>
        </div>
    </div> --}}

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => 'JD',
        'ownerName' => 'John Doe',
        'ownerRole' => 'Property Owner',
        'welcomeMessage' => "Hi! I'm John, the owner of this beautiful property. I'd be happy to answer any questions you have about the house or help you schedule a viewing. How can I assist you today?"
    ])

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
    <!-- Become a Host Section -->
    <div class="host-section">
        <div class="container">
            <div class="host-content">
                <div class="host-text">
                    <div class="host-badge">
                        <span>💰</span>
                        <span>Start Earning Today</span>
                    </div>
                    <h2 class="host-title">
                        <span class="line">Turn your space into</span>
                        <span class="line">an income stream</span>
                    </h2>
                    <p class="host-description">
                        Join thousands of hosts who are earning extra income by sharing their unique spaces.
                        From cozy apartments to luxury villas, every space has potential.
                    </p>

                    <div class="host-benefits">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                    <path d="M2 17l10 5 10-5"/>
                                    <path d="M2 12l10 5 10-5"/>
                                </svg>
                            </div>
                            <div class="benefit-text">
                                <h4>Easy Setup</h4>
                                <p>List your space in minutes with our simple process</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 6v6l4 2"/>
                                </svg>
                            </div>
                            <div class="benefit-text">
                                <h4>24/7 Support</h4>
                                <p>Our team is here to help you succeed every step of the way</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="8.5" cy="7" r="4"/>
                                    <path d="M20 8v6"/>
                                    <path d="M23 11h-6"/>
                                </svg>
                            </div>
                            <div class="benefit-text">
                                <h4>Quality Guests</h4>
                                <p>All guests are verified for your peace of mind</p>
                            </div>
                        </div>
                    </div>

                    <div class="host-stats">
                        <div class="stat-item">
                            <div class="stat-number">$2,500</div>
                            <div class="stat-label">Average monthly earnings</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">95%</div>
                            <div class="stat-label">Host satisfaction rate</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Customer support</div>
                        </div>
                    </div>

                    @auth
                        @if(Auth::user()->is_verified)
                            <a href="{{ route('host.create-property') }}" class="host-cta-button">
                                <span>Start Hosting</span>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14"/>
                                    <path d="M12 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <div class="host-pending">
                                <div class="pending-icon">⏳</div>
                                <div class="pending-text">
                                    <h4>Account Pending Approval</h4>
                                    <p>Your account is being reviewed. You'll be able to start hosting once approved.</p>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="host-cta-button">
                            <span>Get Started</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14"/>
                                <path d="M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endauth
                </div>

                <div class="host-visual">
                    <div class="host-image-container">
                        <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&h=400&fit=crop" alt="Beautiful hosting space" class="host-main-image">

                        <div class="earnings-card">
                            <div class="earnings-header">
                                <div class="earnings-icon">💰</div>
                                <span>This month</span>
                            </div>
                            <div class="earnings-amount">$3,247</div>
                            <div class="earnings-growth">+23% from last month</div>
                        </div>

                        <div class="rating-card">
                            <div class="rating-stars">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                            </div>
                            <div class="rating-text">4.9 • 127 reviews</div>
                        </div>
                    </div>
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
        let checkInDate = null;
        let checkOutDate = null;

        // Date picker modal functionality
        const datePickerModal = document.getElementById('datePickerModal');
        const datesInput = document.getElementById('dates');
        const checkinInput = document.getElementById('checkin-input');
        const checkoutInput = document.getElementById('checkout-input');
        const cancelBtn = document.getElementById('cancelDates');
        const applyBtn = document.getElementById('applyDates');

        // Format date for display
        const formatDate = (date) => {
            const options = { month: 'short', day: 'numeric' };
            return date.toLocaleDateString('en-US', options);
        };

        // Format date for input (YYYY-MM-DD)
        const formatDateForInput = (date) => {
            return date.toISOString().split('T')[0];
        };

        // Open date picker modal
        datesInput.addEventListener('click', function() {
            datePickerModal.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Set current values or defaults
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            const nextWeek = new Date(today);
            nextWeek.setDate(nextWeek.getDate() + 7);

            if (!checkInDate) checkInDate = tomorrow;
            if (!checkOutDate) checkOutDate = nextWeek;

            checkinInput.value = formatDateForInput(checkInDate);
            checkoutInput.value = formatDateForInput(checkOutDate);

            // Set minimum dates
            checkinInput.min = formatDateForInput(today);
            checkoutInput.min = formatDateForInput(tomorrow);
        });

        // Close modal
        function closeModal() {
            datePickerModal.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Cancel button
        cancelBtn.addEventListener('click', closeModal);

        // Click outside to close
        datePickerModal.addEventListener('click', function(e) {
            if (e.target === datePickerModal) {
                closeModal();
            }
        });

        // Update checkout minimum when checkin changes
        checkinInput.addEventListener('change', function() {
            const selectedCheckin = new Date(this.value);
            const nextDay = new Date(selectedCheckin);
            nextDay.setDate(nextDay.getDate() + 1);
            checkoutInput.min = formatDateForInput(nextDay);

            // If checkout is before new checkin, update it
            if (new Date(checkoutInput.value) <= selectedCheckin) {
                checkoutInput.value = formatDateForInput(nextDay);
            }
        });

        // Apply dates
        applyBtn.addEventListener('click', function() {
            const checkinValue = checkinInput.value;
            const checkoutValue = checkoutInput.value;

            if (!checkinValue || !checkoutValue) {
                alert('Please select both check-in and check-out dates');
                return;
            }

            checkInDate = new Date(checkinValue);
            checkOutDate = new Date(checkoutValue);

            if (checkOutDate <= checkInDate) {
                alert('Check-out date must be after check-in date');
                return;
            }

            const dateString = `${formatDate(checkInDate)} — ${formatDate(checkOutDate)}`;
            datesInput.value = dateString;
            closeModal();
        });

        // Form submission
        document.querySelector('.booking-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const destination = document.getElementById('destination').value;
            const dates = document.getElementById('dates').value;
            const guests = document.getElementById('guests').value;

            if (!destination.trim()) {
                alert('Please enter a destination');
                return;
            }

            if (!dates) {
                alert('Please select your dates');
                return;
            }

            // Here you would typically redirect to search results
            alert(`Searching: ${destination}, ${dates}, ${guests.replace('-', ' ')}`);
        });

        // Set initial date on page load
        window.addEventListener('load', function() {
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            const nextWeek = new Date(today);
            nextWeek.setDate(nextWeek.getDate() + 7);

            checkInDate = tomorrow;
            checkOutDate = nextWeek;

            const dateString = `${formatDate(tomorrow)} — ${formatDate(nextWeek)}`;
            document.getElementById('dates').value = dateString;
        });

        // Chat Widget Functionality
        const chatTrigger = document.getElementById('chatTrigger');
        const chatWindow = document.getElementById('chatWindow');
        const chatClose = document.getElementById('chatClose');
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        const chatSendBtn = document.getElementById('chatSendBtn');
        const chatNotification = document.getElementById('chatNotification');
        const quickActionBtns = document.querySelectorAll('.quick-action-btn');

        let isTyping = false;

        // Toggle chat window
        chatTrigger.addEventListener('click', function() {
            chatWindow.classList.add('active');
            chatNotification.style.display = 'none';
            chatInput.focus();
        });

        chatClose.addEventListener('click', function() {
            chatWindow.classList.remove('active');
        });

        // Auto-resize textarea
        chatInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        });

        // Send message function
        function sendMessage(message) {
            if (!message.trim()) return;

            // Add user message
            const userMessage = createMessageElement(message, 'user');
            chatMessages.appendChild(userMessage);

            // Clear input
            chatInput.value = '';
            chatInput.style.height = 'auto';

            // Scroll to bottom
            scrollToBottom();

            // Show typing indicator
            showTypingIndicator();

            // Simulate owner response
            setTimeout(() => {
                hideTypingIndicator();
                const responses = [
                    "Thanks for your interest! I'd be happy to help you with that.",
                    "Absolutely! Let me get back to you with more details.",
                    "Great question! The property has many wonderful features.",
                    "I can definitely arrange that for you. When would work best?",
                    "Perfect! I'll send you more information right away."
                ];
                const randomResponse = responses[Math.floor(Math.random() * responses.length)];
                const ownerMessage = createMessageElement(randomResponse, 'owner');
                chatMessages.appendChild(ownerMessage);
                scrollToBottom();
            }, 1500 + Math.random() * 1000);
        }

        // Create message element
        function createMessageElement(message, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${sender}`;

            const now = new Date();
            const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

            messageDiv.innerHTML = `
                <div class="message-bubble">${message}</div>
                <div class="message-time">Just now</div>
            `;

            return messageDiv;
        }

        // Typing indicator
        function showTypingIndicator() {
            if (isTyping) return;
            isTyping = true;

            const typingDiv = document.createElement('div');
            typingDiv.className = 'typing-indicator';
            typingDiv.id = 'typingIndicator';
            typingDiv.innerHTML = `
                <div class="typing-dots">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            `;

            chatMessages.appendChild(typingDiv);
            scrollToBottom();
        }

        function hideTypingIndicator() {
            const typingIndicator = document.getElementById('typingIndicator');
            if (typingIndicator) {
                typingIndicator.remove();
            }
            isTyping = false;
        }

        // Scroll to bottom
        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Send button click
        chatSendBtn.addEventListener('click', function() {
            sendMessage(chatInput.value);
        });

        // Enter key to send
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(chatInput.value);
            }
        });

        // Quick action buttons
        quickActionBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const message = this.getAttribute('data-message');
                sendMessage(message);

                // Hide quick actions after first use
                document.querySelector('.chat-quick-actions').style.display = 'none';
            });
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

    <!-- Chat Widget Script -->
    @include('components.chat-script')
    </div> <!-- End page-wrapper -->
</body>
</html>
