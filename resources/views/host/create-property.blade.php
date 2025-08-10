<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Your Property - BOKET</title>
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

        /* Ensure logo image matches homepage sizing */
        .logo img {
            height: 40px;
            width: auto;
            filter: brightness(0) invert(1);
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

        .nav-buttons { display: flex; gap: 20px; }
        .btn-secondary { background: transparent; color: white; border: 1px solid rgba(255,255,255,0.3); padding: 10px 20px; text-decoration: none; font-size: 14px; transition: all .3s; }
        .btn-primary { background: white; color: #333; padding: 10px 20px; text-decoration: none; font-size: 14px; border-radius: 0%; font-weight: 500; transition: all .3s; }
        .btn-secondary:hover, .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,.2); }

        .container {
            max-width: 800px;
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
        }

        .form-container {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 12px 15px;
            color: white;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }

        .form-group select option {
            background: #1a1a1a;
            color: white;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #fbbf24;
        }

        .checkbox-item label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            cursor: pointer;
        }

        .file-upload {
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: #fbbf24;
            background: rgba(251, 191, 36, 0.05);
        }

        .file-upload input[type="file"] {
            display: none;
        }

        .file-upload-text {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
        }

        .file-upload-button {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .submit-section {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .submit-btn {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 20px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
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
                flex-direction: column;
                gap: 20px;
            }

            .container {
                padding: 20px 16px;
            }

            .page-title {
                font-size: 2rem;
            }

            .form-container {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .checkbox-group {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation (match homepage) -->
    <nav class="navbar">
        <div class="logo">
            <img src="/images/logo.png?v=<?php echo time() . rand(1000,9999); ?>" alt="BOKET">
            <h1 style="margin-left: 10px;">BOKET</h1>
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

    <div class="container" style="padding-top: 100px;">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">List Your Property</h1>
            <p class="page-subtitle">Share your space with travelers around the world</p>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Container -->
        <div class="form-container">
            <form method="POST" action="{{ route('host.properties.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Basic Information -->
                <div class="form-section">
                    <h3 class="section-title">Basic Information</h3>
                    
                    <div class="form-group">
                        <label for="title">Property Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="type">Property Type *</label>
                            <select id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="home" {{ old('type') === 'home' ? 'selected' : '' }}>Home</option>
                                <option value="apartment" {{ old('type') === 'apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="cabin" {{ old('type') === 'cabin' ? 'selected' : '' }}>Cabin</option>
                                <option value="unique" {{ old('type') === 'unique' ? 'selected' : '' }}>Unique Stay</option>
                                <option value="treehouse" {{ old('type') === 'treehouse' ? 'selected' : '' }}>Treehouse</option>
                                <option value="castle" {{ old('type') === 'castle' ? 'selected' : '' }}>Castle</option>
                                <option value="boat" {{ old('type') === 'boat' ? 'selected' : '' }}>Boat</option>
                            </select>
                            @error('type')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="price">Price per Night ($) *</label>
                            <input type="number" id="price" name="price" min="1" step="0.01" value="{{ old('price') }}" required>
                            @error('price')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bedrooms">Bedrooms *</label>
                            <input type="number" id="bedrooms" name="bedrooms" min="1" max="20" value="{{ old('bedrooms', 1) }}" required>
                            @error('bedrooms')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bathrooms">Bathrooms *</label>
                            <input type="number" id="bathrooms" name="bathrooms" min="1" max="20" value="{{ old('bathrooms', 1) }}" required>
                            @error('bathrooms')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="max_guests">Maximum Guests *</label>
                            <input type="number" id="max_guests" name="max_guests" min="1" max="50" value="{{ old('max_guests', 2) }}" required>
                            @error('max_guests')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="form-section">
                    <h3 class="section-title">Location</h3>

                    <div class="form-group">
                        <label for="location">Location Summary *</label>
                        <input type="text" id="location" name="location" placeholder="e.g., Downtown Miami, FL" value="{{ old('location') }}" required>
                        @error('location')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Street Address *</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" required>
                        @error('address')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}" required>
                            @error('city')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="state">State/Province *</label>
                            <input type="text" id="state" name="state" value="{{ old('state') }}" required>
                            @error('state')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="country">Country *</label>
                            <input type="text" id="country" name="country" value="{{ old('country', 'USA') }}" required>
                            @error('country')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="zip_code">ZIP/Postal Code *</label>
                            <input type="text" id="zip_code" name="zip_code" value="{{ old('zip_code') }}" required>
                            @error('zip_code')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div class="form-section">
                    <h3 class="section-title">Photos</h3>

                    <div class="form-group">
                        <label for="main_image">Main Photo *</label>
                        <div class="file-upload" onclick="document.getElementById('main_image').click()">
                            <input type="file" id="main_image" name="main_image" accept="image/*" required>
                            <div class="file-upload-text">Click to upload your main property photo</div>
                            <button type="button" class="file-upload-button">Choose Photo</button>
                        </div>
                        @error('main_image')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="images">Additional Photos (Optional)</label>
                        <div class="file-upload" onclick="document.getElementById('images').click()">
                            <input type="file" id="images" name="images[]" accept="image/*" multiple>
                            <div class="file-upload-text">Upload additional photos to showcase your space</div>
                            <button type="button" class="file-upload-button">Choose Photos</button>
                        </div>
                        @error('images.*')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Amenities -->
                <div class="form-section">
                    <h3 class="section-title">Amenities</h3>
                    <p style="color: rgba(255, 255, 255, 0.7); margin-bottom: 20px;">Select all amenities available at your property</p>

                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="wifi" name="amenities[]" value="WiFi">
                            <label for="wifi">WiFi</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="kitchen" name="amenities[]" value="Kitchen">
                            <label for="kitchen">Kitchen</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="parking" name="amenities[]" value="Parking">
                            <label for="parking">Free Parking</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="pool" name="amenities[]" value="Pool">
                            <label for="pool">Swimming Pool</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="hot_tub" name="amenities[]" value="Hot Tub">
                            <label for="hot_tub">Hot Tub</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="gym" name="amenities[]" value="Gym">
                            <label for="gym">Gym/Fitness Center</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="ac" name="amenities[]" value="Air Conditioning">
                            <label for="ac">Air Conditioning</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="heating" name="amenities[]" value="Heating">
                            <label for="heating">Heating</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="fireplace" name="amenities[]" value="Fireplace">
                            <label for="fireplace">Fireplace</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="tv" name="amenities[]" value="TV">
                            <label for="tv">TV</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="washer" name="amenities[]" value="Washer">
                            <label for="washer">Washer</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="dryer" name="amenities[]" value="Dryer">
                            <label for="dryer">Dryer</label>
                        </div>
                    </div>
                </div>

                <!-- House Rules -->
                <div class="form-section">
                    <h3 class="section-title">House Rules</h3>
                    <p style="color: rgba(255, 255, 255, 0.7); margin-bottom: 20px;">Set clear expectations for your guests</p>

                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="no_smoking" name="rules[]" value="No smoking">
                            <label for="no_smoking">No smoking</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="no_pets" name="rules[]" value="No pets">
                            <label for="no_pets">No pets</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="no_parties" name="rules[]" value="No parties or events">
                            <label for="no_parties">No parties or events</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="quiet_hours" name="rules[]" value="Quiet hours after 10 PM">
                            <label for="quiet_hours">Quiet hours after 10 PM</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="no_shoes" name="rules[]" value="No shoes inside">
                            <label for="no_shoes">No shoes inside</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="check_in_person" name="rules[]" value="Check-in in person required">
                            <label for="check_in_person">Check-in in person required</label>
                        </div>
                    </div>
                </div>

                <!-- Booking Settings -->
                <div class="form-section">
                    <h3 class="section-title">Booking Settings</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="check_in_time">Check-in Time *</label>
                            <input type="time" id="check_in_time" name="check_in_time" value="{{ old('check_in_time', '15:00') }}" required>
                            @error('check_in_time')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="check_out_time">Check-out Time *</label>
                            <input type="time" id="check_out_time" name="check_out_time" value="{{ old('check_out_time', '11:00') }}" required>
                            @error('check_out_time')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="minimum_stay">Minimum Stay (nights) *</label>
                            <input type="number" id="minimum_stay" name="minimum_stay" min="1" max="365" value="{{ old('minimum_stay', 1) }}" required>
                            @error('minimum_stay')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="maximum_stay">Maximum Stay (nights)</label>
                            <input type="number" id="maximum_stay" name="maximum_stay" min="1" max="365" value="{{ old('maximum_stay') }}">
                            @error('maximum_stay')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="cancellation_policy">Cancellation Policy *</label>
                            <select id="cancellation_policy" name="cancellation_policy" required>
                                <option value="flexible" {{ old('cancellation_policy') === 'flexible' ? 'selected' : '' }}>Flexible</option>
                                <option value="moderate" {{ old('cancellation_policy', 'moderate') === 'moderate' ? 'selected' : '' }}>Moderate</option>
                                <option value="strict" {{ old('cancellation_policy') === 'strict' ? 'selected' : '' }}>Strict</option>
                            </select>
                            @error('cancellation_policy')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="instant_book" name="instant_book" value="1" {{ old('instant_book') ? 'checked' : '' }}>
                            <label for="instant_book">Enable instant booking (guests can book immediately without approval)</label>
                        </div>
                    </div>
                </div>

                <!-- Submit Section -->
                <div class="submit-section">
                    <a href="{{ route('host.dashboard') }}" class="back-btn">Cancel</a>
                    <button type="submit" class="submit-btn">Submit for Review</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // File upload preview functionality
        document.getElementById('main_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const uploadText = this.parentElement.querySelector('.file-upload-text');
                uploadText.textContent = `Selected: ${file.name}`;
                uploadText.style.color = '#22c55e';
            }
        });

        document.getElementById('images').addEventListener('change', function(e) {
            const files = e.target.files;
            if (files.length > 0) {
                const uploadText = this.parentElement.querySelector('.file-upload-text');
                uploadText.textContent = `Selected: ${files.length} photo${files.length > 1 ? 's' : ''}`;
                uploadText.style.color = '#22c55e';
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ef4444';
                } else {
                    field.style.borderColor = 'rgba(255, 255, 255, 0.2)';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // Auto-generate location summary
        function updateLocationSummary() {
            const city = document.getElementById('city').value;
            const state = document.getElementById('state').value;
            const country = document.getElementById('country').value;

            if (city && state) {
                const locationSummary = `${city}, ${state}${country && country !== 'USA' ? ', ' + country : ''}`;
                document.getElementById('location').value = locationSummary;
            }
        }

        document.getElementById('city').addEventListener('blur', updateLocationSummary);
        document.getElementById('state').addEventListener('blur', updateLocationSummary);
        document.getElementById('country').addEventListener('blur', updateLocationSummary);
    </script>
</body>
</html>
