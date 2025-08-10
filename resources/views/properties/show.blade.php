<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $property->title ?? 'Property Details' }} - BOKET</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
    <link rel="stylesheet" href="/css/calendar.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>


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

        .back-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .property-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .property-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .property-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 16px;
            color: white;
        }

        .property-location {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 20px;
        }

        .property-rating {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .stars {
            display: flex;
            gap: 2px;
        }

        .star {
            color: #fbbf24;
            font-size: 18px;
        }

        .rating-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .property-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .property-main {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .property-gallery {
            margin-bottom: 30px;
        }

        .main-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 15px;
        }

        .thumbnail-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .thumbnail {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .thumbnail:hover,
        .thumbnail.active {
            border-color: #fbbf24;
            transform: scale(1.05);
        }

        .property-description {
            margin-bottom: 30px;
        }

        .property-description h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: white;
        }

        .property-description p {
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 15px;
        }

        .property-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-icon {
            width: 24px;
            height: 24px;
            color: #fbbf24;
        }

        .property-sidebar {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .price-section {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .property-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 5px;
        }

        .price-period {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .booking-form {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 500;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 14px;
        }

        .form-input:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2);
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
        }

        .btn-secondary {
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .contact-seller {
            text-align: center;
            margin-bottom: 20px;
        }

        .seller-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
        }

        .seller-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }

        .seller-details h4 {
            color: white;
            margin-bottom: 5px;
        }

        .seller-details p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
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

            .property-container {
                padding: 20px 16px;
            }

            .property-title {
                font-size: 2rem;
            }

            .property-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .property-sidebar {
                position: static;
            }

            .thumbnail-grid {
                grid-template-columns: repeat(3, 1fr);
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

        <a href="{{ route('listings') }}" class="back-btn">← Back to Properties</a>
    </nav>

    <div class="property-container">
        <!-- Property Header -->
        <div class="property-header">
            <h1 class="property-title">{{ $property->title ?? 'Luxury Mountain Cabin' }}</h1>
            <p class="property-location">{{ $property->location ?? 'Aspen, Colorado, USA' }}</p>
            <div class="property-rating">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star">★</span>
                    @endfor
                </div>
                <span class="rating-text">({{ $property->reviews_count ?? 24 }} reviews)</span>
            </div>
        </div>

        <!-- Property Content -->
        <div class="property-content">
            <!-- Main Content -->
            <div class="property-main">
                <!-- Image Gallery -->
                <div class="property-gallery">
                    <img src="{{ $property->main_image ?? 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=400&fit=crop' }}"
                         alt="Property" class="main-image" id="mainImage">

                    <div class="thumbnail-grid">
                        @php
                            $images = $property->images ?? [
                                'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=200&h=80&fit=crop',
                                'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=200&h=80&fit=crop',
                                'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=200&h=80&fit=crop',
                                'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=200&h=80&fit=crop'
                            ];
                        @endphp

                        @foreach($images as $index => $image)
                            <img src="{{ $image }}" alt="Property {{ $index + 1 }}"
                                 class="thumbnail {{ $index === 0 ? 'active' : '' }}"
                                 onclick="changeMainImage('{{ $image }}', this)">
                        @endforeach
                    </div>
                </div>

                <!-- Property Description -->
                <div class="property-description">
                    <h3>About this property</h3>
                    <p>{{ $property->description ?? 'Experience the perfect blend of luxury and nature in this stunning mountain cabin. Nestled in the heart of Aspen, this property offers breathtaking views, modern amenities, and unparalleled comfort for your mountain getaway.' }}</p>
                    <p>{{ $property->additional_info ?? 'The cabin features floor-to-ceiling windows, a stone fireplace, gourmet kitchen, and private hot tub with panoramic mountain views. Perfect for couples seeking a romantic retreat or families looking for adventure.' }}</p>
                </div>

                <!-- Property Features -->
                <div class="property-features">
                    <div class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2V7z"></path>
                        </svg>
                        <span>{{ $property->bedrooms ?? 3 }} Bedrooms</span>
                    </div>
                    <div class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10v11M20 10v11"></path>
                        </svg>
                        <span>{{ $property->bathrooms ?? 2 }} Bathrooms</span>
                    </div>
                    <div class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Up to {{ $property->max_guests ?? 6 }} Guests</span>
                    </div>
                    <div class="feature-item">
                        <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>

                        <span>Free WiFi</span>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="property-sidebar">
                <!-- Price Section -->
                <div class="price-section">
                    <div class="property-price">${{ $property->price ?? 299 }}</div>
                    <div class="price-period">per night</div>
                </div>

                <!-- Seller Info -->
                <div class="seller-info">
                    <div class="seller-avatar">
                        {{ strtoupper(substr($property->seller->name ?? 'John Doe', 0, 1)) }}{{ strtoupper(substr(explode(' ', $property->seller->name ?? 'John Doe')[1] ?? 'D', 0, 1)) }}
                    </div>
                <!-- Availability Calendar (separate section under features) -->
                <div class="calendar-card" style="margin-top:30px;">
                    <div class="calendar-header">
                        <div class="calendar-title">Availability</div>
                        <div style="font-size:12px;color:#cbd5e1;opacity:.9">Orange = booked, Blue = your selection</div>
                    </div>
                    <div id="availabilityCalendar"></div>
                </div>

                    <div class="seller-details">
                        <h4>{{ $property->seller->name ?? 'John Doe' }}</h4>
                        <p>Property Owner • Joined {{ $property->seller->created_at->format('Y') ?? '2020' }}</p>
                    </div>
                </div>

                <!-- Contact Seller -->
                <div class="contact-seller">
                    @auth
                        <a href="#" class="btn-secondary" onclick="return openChat(event)">💬 Message Seller</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">💬 Message Seller</a>
                    @endauth
                </div>

                <!-- Booking Form -->
                <form class="booking-form" id="bookingForm">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id ?? 1 }}">

                    <div class="form-group">
                        <label class="form-label">Check-in Date</label>
                        <input type="date" name="check_in" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Check-out Date</label>
                        <input type="date" name="check_out" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Guests</label>
                        <select name="guests" class="form-input" required>
                            <option value="1">1 Guest</option>
                            <option value="2">2 Guests</option>
                            <option value="3">3 Guests</option>
                            <option value="4">4 Guests</option>
                            <option value="5">5 Guests</option>
                            <option value="6">6 Guests</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">Book Now with Stripe</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => strtoupper(substr(($property->seller->name ?? 'JD'), 0, 1)) . strtoupper(substr(explode(' ', ($property->seller->name ?? 'John Doe'))[1] ?? 'D', 0, 1)),
        'ownerName' => $property->seller->name ?? 'John Doe',
        'ownerRole' => 'Property Owner',
        'welcomeMessage' => "Hi! I'm " . ($property->seller->name ?? 'the owner') . ". I'd be happy to answer any questions about this listing."
    ])

    <!-- Chat Widget Script -->
    @include('components.chat-script')

    <script>
        function changeMainImage(src, thumbnail) {
            document.getElementById('mainImage').src = src;

            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        // Availability Calendar setup
        document.addEventListener('DOMContentLoaded', async function() {
            const calendarEl = document.getElementById('availabilityCalendar');
            if (!calendarEl) return;

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 'auto',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                selectable: true,
                selectMirror: true,
                displayEventEnd: true,
                selectOverlap: false,
                dayMaxEvents: true,
                events: async (info, success, failure) => {
                    try {
                        const url = `/properties/{{ $property->id }}/availability?start=${info.startStr}&end=${info.endStr}`;
                        const res = await fetch(url);
                        const data = await res.json();
                        const events = (data.booked_dates || []).map(r => ({
                            title: 'Booked',
                            start: r.check_in,
                            end: r.check_out,
                            allDay: true,
                            className: 'booked'
                        }));
                        success(events);
                    } catch (e) {
                        console.error(e);
                        failure(e);
                    }
                },
                select: function(arg) {
                    // Apply to booking form
                    const checkIn = document.querySelector('input[name="check_in"]');
                    const checkOut = document.querySelector('input[name="check_out"]');
                    if (checkIn && checkOut) {
                        checkIn.value = arg.startStr;
                        // FullCalendar's select end is exclusive for allDay
                        const endDate = new Date(arg.end);
                        const endStr = endDate.toISOString().slice(0,10);
                        checkOut.value = endStr;
                    }
                }
            });

            calendar.render();
        });

            if (e) e.preventDefault();
            const chatWindow = document.getElementById('chatWindow');
            const chatTrigger = document.getElementById('chatTrigger');
            if (chatWindow) {
                chatWindow.classList.add('active');
                const chatInput = document.getElementById('chatInput');
                if (chatInput) chatInput.focus();
                return false;
            } else if (chatTrigger) {
                chatTrigger.click();
                return false;
            }
            return false;
        }

        // Booking form submission with Stripe
        document.getElementById('bookingForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Trigger native required validation
            if (!this.reportValidity()) return;

            const formData = new FormData(this);
            const checkInVal = formData.get('check_in');
            const checkOutVal = formData.get('check_out');
            const checkIn = new Date(checkInVal);
            const checkOut = new Date(checkOutVal);
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            if (!nights || nights <= 0) {
                alert('Please select valid check-in and check-out dates.');
                return;
            }

            const bookingData = {
                property_id: formData.get('property_id'),
                check_in: checkInVal,
                check_out: checkOutVal,
                guests: formData.get('guests'),
                total_price: calculateTotalPrice()
            };

            await initiateStripePayment(bookingData);
        });

        function calculateTotalPrice() {
            const checkIn = new Date(document.querySelector('input[name="check_in"]').value);
            const checkOut = new Date(document.querySelector('input[name="check_out"]').value);
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const pricePerNight = {{ $property->price ?? 299 }};

            return nights * pricePerNight;
        }

        async function initiateStripePayment(bookingData) {
            try {
                const res = await fetch('/stripe/create-checkout-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify(bookingData)
                });

                // If not JSON, show debug info
                const contentType = res.headers.get('content-type') || '';
                if (!contentType.includes('application/json')) {
                    const text = await res.text();
                    console.error('Unexpected response:', text);
                    alert('Booking failed. Please sign in and try again.');
                    return;
                }

                const data = await res.json();
                if (data.checkout_url) {
                    window.location.href = data.checkout_url;
                } else if (data.error) {
                    alert(data.error);
                } else {
                    alert('Unable to start checkout. Please try again.');
                }
            } catch (err) {
                console.error(err);
                alert('Network error. Please try again.');
            }
        }
    </script>
</body>
</html>
