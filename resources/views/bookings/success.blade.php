<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - BOKET</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .success-container {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: checkmark 0.6s ease-in-out;
        }

        @keyframes checkmark {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .success-icon svg {
            width: 40px;
            height: 40px;
            color: white;
        }

        .success-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: 16px;
            color: white;
        }

        .success-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 40px;
        }

        .booking-details {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: left;
        }

        .booking-details h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: white;
            text-align: center;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .detail-value {
            color: white;
            font-weight: 500;
        }

        .total-price {
            font-size: 1.2rem;
            color: #fbbf24;
            font-weight: 700;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .next-steps {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .next-steps h4 {
            color: white;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .next-steps ul {
            list-style: none;
            padding: 0;
        }

        .next-steps li {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
            font-size: 14px;
            line-height: 1.5;
        }

        .next-steps li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #10b981;
            font-weight: bold;
        }

        .contact-info {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .contact-info h4 {
            color: white;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .seller-contact {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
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

        .seller-details h5 {
            color: white;
            margin-bottom: 5px;
        }

        .seller-details p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .chat-btn {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .chat-btn:hover {
            background: rgba(34, 197, 94, 0.3);
        }

        .review-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
        }

        .review-section h4 {
            color: white;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .review-section p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            font-size: 14px;
        }

        .rating-stars {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-bottom: 20px;
        }

        .star {
            font-size: 24px;
            color: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: color 0.3s;
        }

        .star:hover,
        .star.active {
            color: #fbbf24;
        }

        .review-textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
            margin-bottom: 15px;
        }

        .review-textarea::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .review-textarea:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .success-container {
                padding: 30px 20px;
                margin: 20px 10px;
            }

            .success-title {
                font-size: 2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <!-- Success Icon -->
        <div class="success-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <!-- Success Message -->
        <h1 class="success-title">Booking Confirmed!</h1>
        <p class="success-subtitle">Your reservation has been successfully processed</p>

        <!-- Booking Details -->
        <div class="booking-details">
            <h3>Booking Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">Property</span>
                <span class="detail-value">{{ $booking->property->title ?? 'Luxury Mountain Cabin' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Location</span>
                <span class="detail-value">{{ $booking->property->location ?? 'Aspen, Colorado' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Check-in</span>
                <span class="detail-value">{{ $booking->formatted_check_in ?? 'Apr 18, 2024' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Check-out</span>
                <span class="detail-value">{{ $booking->formatted_check_out ?? 'Apr 24, 2024' }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Guests</span>
                <span class="detail-value">{{ $booking->guests ?? 2 }} {{ Str::plural('guest', $booking->guests ?? 2) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Nights</span>
                <span class="detail-value">{{ $booking->nights ?? 6 }} {{ Str::plural('night', $booking->nights ?? 6) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Total Paid</span>
                <span class="detail-value total-price">${{ number_format($booking->total_price ?? 1794, 2) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Booking ID</span>
                <span class="detail-value">#{{ $booking->id ?? 'BK001234' }}</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('dashboard') }}" class="btn-primary">View My Bookings</a>
            <a href="{{ route('listings') }}" class="btn-secondary">Browse More Properties</a>
        </div>

        <!-- Next Steps -->
        <div class="next-steps">
            <h4>What's Next?</h4>
            <ul>
                <li>You'll receive a confirmation email with all booking details</li>
                <li>The property owner will contact you 24-48 hours before check-in</li>
                <li>Check-in instructions will be provided closer to your arrival date</li>
                <li>You can message the owner anytime through our platform</li>
            </ul>
        </div>

        <!-- Contact Property Owner -->
        <div class="contact-info">
            <h4>Contact Property Owner</h4>
            <div class="seller-contact">
                <div class="seller-avatar">
                    {{ strtoupper(substr($booking->property->seller->name ?? 'John Doe', 0, 1)) }}{{ strtoupper(substr(explode(' ', $booking->property->seller->name ?? 'John Doe')[1] ?? 'D', 0, 1)) }}
                </div>
                <div class="seller-details">
                    <h5>{{ $booking->property->seller->name ?? 'John Doe' }}</h5>
                    <p>Property Owner • Typically responds within 2 hours</p>
                </div>
            </div>
            @auth
            <a href="javascript:void(0)" class="chat-btn" onclick="openChat()">💬 Message Owner</a>
            @else
            <a href="{{ route('login') }}" class="chat-btn">💬 Message Owner</a>
            @endauth
        </div>

        <!-- Review Section (Only show if booking is completed) -->
        @if($booking->status === 'completed' && $booking->canBeReviewed())
        <div class="review-section">
            <h4>How was your stay?</h4>
            <p>Share your experience to help other travelers</p>
            
            <form id="reviewForm" action="{{ route('properties.review', $booking->property->id) }}" method="POST">
                @csrf
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star" data-rating="{{ $i }}">★</span>
                    @endfor
                </div>
                
                <input type="hidden" name="rating" id="rating" value="">
                
                <textarea name="comment" class="review-textarea" placeholder="Tell us about your experience..." required></textarea>
                
                <button type="submit" class="btn-primary">Submit Review</button>
            </form>
        </div>
        @endif
    </div>

    <!-- Chat Widget -->
    @include('components.chat-widget', [
        'owner' => strtoupper(substr(($booking->property->seller->name ?? 'JD'), 0, 1)) . strtoupper(substr(explode(' ', ($booking->property->seller->name ?? 'John Doe'))[1] ?? 'D', 0, 1)),
        'ownerName' => $booking->property->seller->name ?? 'John Doe',
        'ownerRole' => 'Property Owner',
        'welcomeMessage' => "Hi! I'm " . ($booking->property->seller->name ?? 'the owner') . ". Thanks for your booking! How can I help?"
    ])

    <!-- Chat Widget Script -->
    @include('components.chat-script')

    <script>
        function openChat() {
            const chatWindow = document.getElementById('chatWindow');
            const chatTrigger = document.getElementById('chatTrigger');
            if (chatWindow) {
                chatWindow.classList.add('active');
                const chatInput = document.getElementById('chatInput');
                if (chatInput) chatInput.focus();
            } else if (chatTrigger) {
                chatTrigger.click();
            }
        }

        // Rating stars functionality
        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                document.getElementById('rating').value = rating;
                
                // Update star display
                document.querySelectorAll('.star').forEach((s, index) => {
                    if (index < rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });
            
            star.addEventListener('mouseover', function() {
                const rating = this.getAttribute('data-rating');
                
                document.querySelectorAll('.star').forEach((s, index) => {
                    if (index < rating) {
                        s.style.color = '#fbbf24';
                    } else {
                        s.style.color = 'rgba(255, 255, 255, 0.3)';
                    }
                });
            });
        });

        // Reset stars on mouse leave
        document.querySelector('.rating-stars').addEventListener('mouseleave', function() {
            const currentRating = document.getElementById('rating').value;
            
            document.querySelectorAll('.star').forEach((s, index) => {
                if (index < currentRating) {
                    s.style.color = '#fbbf24';
                } else {
                    s.style.color = 'rgba(255, 255, 255, 0.3)';
                }
            });
        });

        // Auto-redirect to dashboard after 30 seconds
        setTimeout(function() {
            if (confirm('Would you like to view your bookings dashboard?')) {
                window.location.href = '{{ route('dashboard') }}';
            }
        }, 30000);
    </script>
</body>
</html>
