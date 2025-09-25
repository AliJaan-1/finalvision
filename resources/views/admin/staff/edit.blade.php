<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Staff | StockX Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0066cc;
            --primary-dark: #0052a3;
            --primary-soft: rgba(0, 102, 204, 0.22);
            --accent: #f5f5f5;
            --glass-bg: rgba(26, 26, 26, 0.95);
            --glass-stroke: rgba(0, 102, 204, 0.15);
            --input-bg: rgba(30, 58, 138, 0.25);
            --input-border: rgba(0, 102, 204, 0.3);
            --input-border-focus: rgba(0, 102, 204, 0.7);
            --bg-overlay: linear-gradient(135deg, rgba(15, 23, 42, 0.85), rgba(2, 6, 23, 0.95));
        }

        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden; /* Prevent scrolling on the entire page */
        }

        body {
            background: radial-gradient(ellipse at bottom, #0a0a0a 0%, #000000 100%);
            color: var(--accent);
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            opacity: 0.04;
            z-index: 0;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            z-index: 0;
            animation: float 15s infinite ease-in-out;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: rgba(0, 102, 204, 0.15);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: rgba(0, 82, 163, 0.25);
            bottom: 15%;
            right: 8%;
            animation-delay: 3s;
        }

        .shape-3 {
            width: 250px;
            height: 250px;
            background: rgba(0, 102, 204, 0.2);
            top: 50%;
            right: 30%;
            animation-delay: 6s;
        }

        .auth-wrapper {
            position: relative;
            z-index: 1;
            height: 100vh; /* Fixed height to viewport */
            width: 100vw; /* Fixed width to viewport */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden; /* Prevent scrolling */
            padding: 1rem 0; /* Added vertical padding */
        }

        .auth-grid {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            flex: 1; /* Allow to grow and fill available space */
            max-height: calc(100vh - 2rem); /* Account for padding */
        }
        
        @media (max-width: 1023px) {
            .auth-grid {
                max-width: 100%;
            }

            .hero-panel {
                display: none;
            }
        }
        
        @media (min-width: 1024px) {
            .auth-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                align-items: stretch;
            }

            .hero-card,
            .auth-panel {
                height: 100%;
                overflow: hidden; /* Prevent overflow at card level */
            }
        }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-stroke);
            border-radius: 24px;
            box-shadow: 0 30px 70px rgba(5, 8, 15, 0.55);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .hero-card {
            position: relative;
            isolation: isolate;
            border-radius: inherit;
            display: flex;
            flex-direction: column;
        }

        .hero-image-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            min-height: 250px; /* Reduced min-height */
            max-height: 50vh; /* Added max-height */
        }

        .hero-image-container img,
        .hero-image-container .image-placeholder {
            width: 100%;
            height: 100%;
            max-width: 400px;
            max-height: 400px;
            object-fit: cover;
            border-radius: 1.5rem;
            border: 3px solid var(--glass-stroke);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            transition: all 0.5s ease;
        }

        .hero-image-container img:hover,
        .hero-image-container .image-placeholder:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .hero-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--bg-overlay);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            padding: 2rem;
            flex-shrink: 0; /* Prevent shrinking */
        }

        .hero-chip {
            align-self: flex-start;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            background: rgba(0, 102, 204, 0.2);
            border: 1px solid rgba(0, 102, 204, 0.45);
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            font-weight: 600;
        }

        .hero-title {
            font-size: 2rem;
            line-height: 1.15;
            font-weight: 700;
        }

        .hero-subtitle {
            font-size: 1rem;
            color: rgba(245, 245, 245, 0.8);
            max-width: 28rem;
        }

        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .hero-stat {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.85rem 1rem;
            border-radius: 16px;
            background: rgba(30, 58, 138, 0.3);
            border: 1px solid rgba(0, 102, 204, 0.2);
        }

        .hero-icon {
            width: 2.6rem;
            height: 2.6rem;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: rgba(0, 102, 204, 0.3);
            color: #ffffff;
            font-size: 1.1rem;
        }

        .stat-heading {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .stat-copy {
            font-size: 0.85rem;
            color: rgba(245, 245, 245, 0.72);
        }

        .auth-panel {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            overflow-y: auto; /* Only this area scrolls */
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE and Edge */
            flex: 1;
        }

        .auth-panel::-webkit-scrollbar {
            display: none; /* Chrome, Safari and Opera */
        }

        select:focus,
        textarea:focus {
            background-color: #363333ff !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.3) !important;
            outline: none !important;
        }

        select,
        textarea {
            color: var(--text-primary) !important;
            background-color: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 1.5rem;
            flex-shrink: 0;
        }

        .logo-badge {
            width: 3.5rem;
            height: 3.5rem;
            display: grid;
            place-items: center;
            border-radius: 1rem;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, rgba(0, 102, 204, 0.95), rgba(0, 82, 163, 0.92));
            box-shadow: 0 18px 40px rgba(0, 102, 204, 0.35);
        }

        .logo-badge i {
            font-size: 1.5rem;
            color: #ffffff;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .form-subtitle {
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: rgba(245, 245, 245, 0.7);
        }

        .session-status {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 1rem;
            border-radius: 16px;
            border: 1px solid rgba(16, 185, 129, 0.35);
            background: rgba(16, 185, 129, 0.18);
            color: rgba(209, 250, 229, 0.95);
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .session-status i {
            color: #34d399;
        }

        .form-field {
            margin-bottom: 1.2rem;
        }

        .form-field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: rgba(245, 245, 245, 0.86);
            margin-bottom: 0.5rem;
        }

        .input-group {
            position: relative;
        }

        .input-control {
            width: 100%;
            border-radius: 16px;
            padding: 0.85rem 2.8rem 0.85rem 2.8rem;
            border: 1px solid var(--input-border);
            background: var(--input-bg);
            color: #ffffff;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
            font-size: 0.95rem;
        }

        .input-control::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }

        .input-control:focus {
            outline: none;
            border-color: var(--input-border-focus);
            box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.25);
            background: rgba(30, 58, 138, 0.35);
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.65);
            transition: color 0.25s ease;
            pointer-events: none;
            font-size: 1.1rem;
        }

        .input-control:focus + .input-icon {
            color: #0066cc;
        }

        .error-text {
            margin-top: 0.35rem;
            font-size: 0.8rem;
            color: #fda4af;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .error-text i {
            color: #f87171;
        }

        .btn-primary {
            width: 100%;
            border-radius: 16px;
            padding: 0.9rem 1.25rem;
            font-size: 0.95rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            box-shadow: 0 18px 35px rgba(0, 102, 204, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            margin-top: 1rem;
            height: 3rem;
            flex-shrink: 0;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 40px rgba(0, 102, 204, 0.45);
        }

        .btn-primary:focus-visible {
            outline: 2px solid rgba(0, 102, 204, 0.55);
            outline-offset: 3px;
        }

        .btn-secondary {
            width: 100%;
            border-radius: 16px;
            padding: 0.9rem 1.25rem;
            font-size: 0.95rem;
            font-weight: 600;
            background: rgba(30, 58, 138, 0.25);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            border: 1px solid rgba(0, 102, 204, 0.3);
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
            height: 3rem;
            flex-shrink: 0;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            border-color: rgba(0, 102, 204, 0.6);
            background: rgba(0, 102, 204, 0.3);
        }

        .form-section {
            margin-bottom: 1.5rem;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .section-title i {
            font-size: 1.1rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.2rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
        }

        .image-placeholder i {
            font-size: 7rem;
            color: rgba(255, 255, 255, 0.3);
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-shrink: 0;
            margin-bottom: 1rem; /* Added bottom margin */
        }

        .button-group .btn-primary,
        .button-group .btn-secondary {
            flex: 1;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .hero-image-container {
                padding: 1rem;
            }
            
            .hero-image-container img,
            .hero-image-container .image-placeholder {
                max-width: 280px;
                max-height: 280px;
            }
            
            .auth-panel {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .glass-panel {
                border-radius: 18px;
            }

            .hero-card {
                min-height: 280px;
            }

            .form-field {
                margin-bottom: 1rem;
            }

            .input-control {
                padding: 0.75rem 2.5rem 0.75rem 2.5rem;
            }

            .btn-primary,
            .btn-secondary {
                height: 2.8rem;
            }
            
            .auth-panel {
                padding: 1rem;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-20px) scale(1.05);
            }
        }

        .notification {
            position: fixed;
            top: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 1000;
            transform: translateX(400px);
            transition: all 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .notification.success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .notification i {
            font-size: 1.25rem;
        }
    </style>
</head>
<body class="relative">
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <main class="auth-wrapper">
        <div class="auth-grid">
            <section class="hero-panel">
                <div class="glass-panel hero-card">
                    <div class="hero-image-container">
                        @if($staff->image)
                            <img src="{{ asset('storage/'.$staff->image) }}" alt="Staff Image">
                        @else
                            <div class="image-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                    </div>
                    <div class="hero-content">
                        <span class="hero-chip">Staff Profile</span>
                        <h2 class="hero-title">{{ $staff->full_name }}</h2>
                        <p class="hero-subtitle">{{ $staff->designation }} • ID: {{ $staff->staff_id }}</p>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </span>
                                <div>
                                    <p class="stat-heading">Joined</p>
                                    <p class="stat-copy">{{ $staff->joining_date }}</p>
                                </div>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-icon">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <div>
                                    <p class="stat-heading">Shift</p>
                                    <p class="stat-copy">{{ $staff->shift }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="auth-panel glass-panel">
                <div class="auth-header">
                    <div class="logo-badge">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h1 class="form-title">Edit Staff</h1>
                    <p class="form-subtitle">Update staff information below</p>
                </div>

                @if(session('success'))
                    <div class="session-status">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('staff.update', $staff->staff_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-user-circle"></i>
                            Personal Information
                        </h3>
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label class="form-label">Full Name</label>
                                <div class="input-group">
                                    <input type="text" name="full_name" value="{{ $staff->full_name }}" class="input-control" required>
                                    <div class="input-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <div class="input-group">
                                    <input type="text" name="phone" value="{{ $staff->phone }}" class="input-control" required>
                                    <div class="input-icon">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">CNIC</label>
                                <div class="input-group">
                                    <input type="text" name="cnic" value="{{ $staff->cnic }}" class="input-control" required>
                                    <div class="input-icon">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender</label>
                                <div class="input-group">
                                    <select name="gender" class="input-control" required>
                                        <option value="male" {{ $staff->gender == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ $staff->gender == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ $staff->gender == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <div class="input-icon">
                                        <i class="fas fa-venus-mars"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-briefcase"></i>
                            Employment Details
                        </h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Joining Date</label>
                                <div class="input-group">
                                    <input type="date" name="joining_date" value="{{ $staff->joining_date }}" class="input-control" required>
                                    <div class="input-icon">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">End Date</label>
                                <div class="input-group">
                                    <input type="date" name="end_date" value="{{ $staff->end_date }}" class="input-control">
                                    <div class="input-icon">
                                        <i class="fas fa-calendar-times"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Shift</label>
                                <div class="input-group">
                                    <select name="shift" class="input-control" required>
                                        <option value="">Select Shift</option>
                                        <option value="day_08_20" {{ $staff->shift == 'day_08_20' ? 'selected' : '' }}>Day 08:00 - 20:00</option>
                                        <option value="night_20_08" {{ $staff->shift == 'night_20_08' ? 'selected' : '' }}>Night 20:00 - 08:00</option>
                                        <option value="day_09_18" {{ $staff->shift == 'day_09_18' ? 'selected' : '' }}>Day 09:00 - 18:00</option>
                                        <option value="day_10_19" {{ $staff->shift == 'day_10_19' ? 'selected' : '' }}>Day 10:00 - 19:00</option>
                                    </select>
                                    <div class="input-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Salary</label>
                                <div class="input-group">
                                    <input type="number" name="salary" value="{{ $staff->salary }}" class="input-control" required>
                                    <div class="input-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label class="form-label">Designation</label>
                                <div class="input-group">
                                    <input type="text" name="designation" value="{{ $staff->designation }}" placeholder="Designation" class="input-control" required>
                                    <div class="input-icon">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-image"></i>
                            Update Profile Image
                        </h3>
                        <div class="input-group">
                            <input type="file" name="image" class="input-control">
                            <div class="input-icon">
                                <i class="fas fa-upload"></i>
                            </div>
                        </div>
                        <p class="text-sm text-gray-400 mt-2">Leave empty to keep current image</p>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i>
                            Update Staff
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn-secondary mt-3">
                            <i class="fas fa-times"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = 'var(--danger)';
                    isValid = false;
                } else {
                    field.style.borderColor = 'var(--input-border)';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields', 'error');
            }
        });

        @if(session('error'))
        showNotification("{{ session('error') }}", 'error');
        @endif

        function showNotification(message, type) {
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }

            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 4000);
        }
    </script>
</body>
</html>