<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Review - BOKET Admin</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 30px;
            display: inline-block;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .property-header {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .property-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: 10px;
            color: white;
        }

        .property-location {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            display: inline-block;
        }

        .status-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .status-approved {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-rejected {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .property-content {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        .main-content {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .property-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .property-description {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .property-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .detail-value {
            color: white;
            font-size: 16px;
            font-weight: 500;
        }

        .sidebar {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: fit-content;
        }

        .seller-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .seller-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 24px;
            margin: 0 auto 15px;
        }

        .seller-name {
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .seller-email {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            border: none;
        }

        .btn-success {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .rejection-form {
            margin-top: 15px;
            display: none;
        }

        .rejection-form.show {
            display: block;
        }

        .rejection-form textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 12px;
            color: white;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
            margin-bottom: 15px;
        }

        .rejection-form textarea:focus {
            outline: none;
            border-color: #ef4444;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 16px 20px;
            }

            .container {
                padding: 20px 16px;
            }

            .property-title {
                font-size: 2rem;
            }

            .property-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .property-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <img src="/images/logo.png" alt="BOKET">
            BOKET Admin
        </div>
    </nav>

    <div class="container">
        <a href="{{ route('admin.properties.index') }}" class="back-btn">← Back to Properties</a>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- Property Header -->
        <div class="property-header">
            <h1 class="property-title">{{ $property->title }}</h1>
            <p class="property-location">{{ $property->location }}</p>
            <span class="status-badge status-{{ $property->approval_status }}">
                {{ ucfirst($property->approval_status) }}
            </span>
        </div>

        <!-- Property Content -->
        <div class="property-content">
            <!-- Main Content -->
            <div class="main-content">
                <img src="{{ $property->main_image ?: 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&h=300&fit=crop' }}" 
                     alt="{{ $property->title }}" class="property-image">

                <h3 class="section-title">Description</h3>
                <p class="property-description">{{ $property->description }}</p>

                <h3 class="section-title">Property Details</h3>
                <div class="property-details">
                    <div class="detail-item">
                        <div class="detail-label">Type</div>
                        <div class="detail-value">{{ ucfirst($property->type) }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Price per Night</div>
                        <div class="detail-value">${{ number_format($property->price, 0) }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Bedrooms</div>
                        <div class="detail-value">{{ $property->bedrooms }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Bathrooms</div>
                        <div class="detail-value">{{ $property->bathrooms }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Max Guests</div>
                        <div class="detail-value">{{ $property->max_guests }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Address</div>
                        <div class="detail-value">{{ $property->address }}, {{ $property->city }}, {{ $property->state }}</div>
                    </div>
                </div>

                @if($property->amenities && count($property->amenities) > 0)
                    <h3 class="section-title">Amenities</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px;">
                        @foreach($property->amenities as $amenity)
                            <span style="background: rgba(255, 255, 255, 0.1); padding: 5px 12px; border-radius: 20px; font-size: 12px;">
                                {{ $amenity }}
                            </span>
                        @endforeach
                    </div>
                @endif

                @if($property->rejection_reason)
                    <h3 class="section-title">Rejection Reason</h3>
                    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; padding: 15px; color: #ef4444;">
                        {{ $property->rejection_reason }}
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <h3 class="section-title">Seller Information</h3>
                <div class="seller-info">
                    <div class="seller-avatar">
                        {{ strtoupper(substr($property->seller->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $property->seller->name)[1] ?? '', 0, 1)) }}
                    </div>
                    <div class="seller-name">{{ $property->seller->name }}</div>
                    <div class="seller-email">{{ $property->seller->email }}</div>
                </div>

                @if($property->approval_status === 'pending')
                    <div class="action-buttons">
                        <form method="POST" action="{{ route('admin.properties.approve', $property->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success">✓ Approve Property</button>
                        </form>

                        <button type="button" class="btn btn-danger" onclick="toggleRejectForm()">✗ Reject Property</button>

                        <div id="rejection-form" class="rejection-form">
                            <form method="POST" action="{{ route('admin.properties.reject', $property->id) }}">
                                @csrf
                                <textarea name="rejection_reason" placeholder="Please provide a reason for rejection..." required></textarea>
                                <button type="submit" class="btn btn-danger">Submit Rejection</button>
                            </form>
                        </div>
                    </div>
                @elseif($property->approval_status === 'approved')
                    <div style="text-align: center; color: #22c55e; font-weight: 600;">
                        ✓ Property Approved
                        @if($property->approved_at)
                            <div style="font-size: 12px; color: rgba(255, 255, 255, 0.6); margin-top: 5px;">
                                {{ $property->approved_at->format('M j, Y') }}
                            </div>
                        @endif
                    </div>
                @elseif($property->approval_status === 'rejected')
                    <div style="text-align: center; color: #ef4444; font-weight: 600;">
                        ✗ Property Rejected
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function toggleRejectForm() {
            const form = document.getElementById('rejection-form');
            form.classList.toggle('show');
        }
    </script>
</body>
</html>
