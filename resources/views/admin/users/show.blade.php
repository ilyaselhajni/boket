<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - BOKET Admin</title>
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

        .user-header {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 32px;
        }

        .user-info h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: 10px;
            color: white;
        }

        .user-info p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .user-badges {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .badge-role {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .badge-admin {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-verified {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .badge-unverified {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .section-card {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 5px;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .item-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .item-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .item-title {
            color: white;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .item-details {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .sidebar {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: fit-content;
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

        .user-details {
            margin-bottom: 30px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        .detail-value {
            color: white;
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

            .user-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .user-info h1 {
                font-size: 2rem;
            }

            .content-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .stats-grid {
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
        <a href="{{ route('admin.users.index') }}" class="back-btn">← Back to Users</a>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- User Header -->
        <div class="user-header">
            <div class="user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1)) }}
            </div>
            <div class="user-info">
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->email }}</p>
                <div class="user-badges">
                    <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-role' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="badge {{ $user->is_verified ? 'badge-verified' : 'badge-unverified' }}">
                        {{ $user->is_verified ? 'Verified' : 'Unverified' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Main Content -->
            <div class="main-content">
                <!-- Statistics -->
                <div class="section-card">
                    <h3 class="section-title">User Statistics</h3>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number">{{ $user->properties->count() }}</div>
                            <div class="stat-label">Properties</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $user->bookings->count() }}</div>
                            <div class="stat-label">Bookings</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $user->reviews->count() }}</div>
                            <div class="stat-label">Reviews</div>
                        </div>
                    </div>
                </div>

                <!-- Properties -->
                @if($user->properties->count() > 0)
                    <div class="section-card">
                        <h3 class="section-title">Properties ({{ $user->properties->count() }})</h3>
                        <div class="item-list">
                            @foreach($user->properties->take(5) as $property)
                                <div class="item-card">
                                    <div class="item-title">{{ $property->title }}</div>
                                    <div class="item-details">
                                        {{ $property->location }} • ${{ number_format($property->price, 0) }}/night • 
                                        <span style="color: {{ $property->approval_status === 'approved' ? '#22c55e' : ($property->approval_status === 'rejected' ? '#ef4444' : '#fbbf24') }}">
                                            {{ ucfirst($property->approval_status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Recent Bookings -->
                @if($user->bookings->count() > 0)
                    <div class="section-card">
                        <h3 class="section-title">Recent Bookings ({{ $user->bookings->count() }})</h3>
                        <div class="item-list">
                            @foreach($user->bookings->take(5) as $booking)
                                <div class="item-card">
                                    <div class="item-title">{{ $booking->property->title ?? 'Property Deleted' }}</div>
                                    <div class="item-details">
                                        {{ $booking->check_in->format('M j') }} - {{ $booking->check_out->format('M j, Y') }} • 
                                        ${{ number_format($booking->total_price, 0) }} • 
                                        <span style="color: {{ $booking->status === 'confirmed' ? '#22c55e' : ($booking->status === 'cancelled' ? '#ef4444' : '#fbbf24') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <h3 class="section-title">User Details</h3>
                <div class="user-details">
                    <div class="detail-row">
                        <span class="detail-label">Member Since</span>
                        <span class="detail-value">{{ $user->created_at->format('M j, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Last Login</span>
                        <span class="detail-value">{{ $user->updated_at->format('M j, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email Verified</span>
                        <span class="detail-value">{{ $user->email_verified_at ? 'Yes' : 'No' }}</span>
                    </div>
                    @if($user->verified_at)
                        <div class="detail-row">
                            <span class="detail-label">Account Verified</span>
                            <span class="detail-value">{{ $user->verified_at->format('M j, Y') }}</span>
                        </div>
                    @endif
                </div>

                @if($user->role !== 'admin' || Auth::user()->id !== $user->id)
                    <div class="action-buttons">
                        @if(!$user->is_verified)
                            <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success">✓ Approve User</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.reject', $user->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-danger">✗ Reject User</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
