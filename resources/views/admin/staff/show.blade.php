    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Staff Attendance Details | StockX Management System</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary: #0066cc;
                --primary-dark: #0052a3;
                --secondary: #1a365d;
                --secondary-dark: #0f2749;
                --accent: #f5f5f5;
                --dark: #0d1117;
                --darker: #020617;
                --card-bg: rgba(26, 26, 26, 0.95);
                --border-color: rgba(255, 255, 255, 0.1);
                --table-bg: #1e1e2f;
                --table-header: #293146ff;
                --text-primary: #ffffff;
                --text-secondary: #cccccc;
                --text-muted: #8b92a9;
                --success: #10b981;
                --warning: #f59e0b;
                --danger: #ef4444;
                --info: #3b82f6;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: radial-gradient(ellipse at bottom, #0a0a0a 0%, #000000 100%);
                color: var(--text-secondary);
                overflow-x: hidden;
                min-height: 100vh;
            }

            body::before {
                content: "";
                position: fixed;
                inset: 0;
                background: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
                opacity: 0.04;
                z-index: -1;
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1rem;
            }

            .header {
                background: var(--card-bg);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-bottom: 1px solid var(--border-color);
                position: sticky;
                top: 0;
                z-index: 50;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            }

            .header-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 1rem 0;
            }

            .logo {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }

            .logo-icon {
                width: 2.5rem;
                height: 2.5rem;
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                border-radius: 0.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 10px 25px rgba(0, 102, 204, 0.3);
            }

            .logo-icon i {
                color: white;
                font-size: 1.25rem;
            }

            .logo-text {
                font-weight: 700;
                font-size: 1.25rem;
                background: linear-gradient(90deg, #ffffff, var(--primary));
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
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

            .nav-link {
                color: var(--text-secondary);
                text-decoration: none;
                font-weight: 500;
                padding: 0.5rem 1rem;
                border-radius: 0.5rem;
                transition: all 0.2s ease;
            }

            .nav-link:hover {
                color: white;
                background: rgba(0, 102, 204, 0.1);
            }

            .card {
                background: var(--card-bg);
                border: 1px solid var(--border-color);
                border-radius: 1rem;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                margin-bottom: 1.5rem;
            }

            .card-header {
                background: linear-gradient(90deg, var(--primary), var(--primary-dark));
                color: white;
                padding: 1.5rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .card-section {
                padding: 1.5rem;
                border-bottom: 1px solid var(--border-color);
            }

            .card-section:last-child {
                border-bottom: none;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-label {
                display: block;
                font-size: 0.875rem;
                font-weight: 500;
                color: var(--text-primary);
                margin-bottom: 0.5rem;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid var(--border-color);
                color: var(--text-primary);
                border-radius: 0.5rem;
                padding: 0.625rem 0.875rem;
                width: 100%;
                transition: all 0.2s ease;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.08);
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.2);
                outline: none;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                font-weight: 600;
                border-radius: 0.5rem;
                padding: 0.75rem 1.25rem;
                border: 1px solid transparent;
                transition: all 0.2s ease;
                text-decoration: none;
                cursor: pointer;
            }

            .btn-primary {
                background: var(--primary);
                color: white;
                box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
            }

            .btn-primary:hover {
                background: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 102, 204, 0.4);
            }

            .btn-secondary {
                background: var(--secondary);
                color: white;
            }

            .btn-secondary:hover {
                background: var(--secondary-dark);
                transform: translateY(-2px);
            }

            .btn-success {
                background: var(--success);
                color: white;
            }

            .btn-success:hover {
                background: #059669;
            }

            .btn-danger {
                background: var(--danger);
                color: white;
            }

            .btn-danger:hover {
                background: #dc2626;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
            }

            .stat-card {
                background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-dark) 100%);
                border: 1px solid var(--border-color);
                border-radius: 0.75rem;
                padding: 1.25rem;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .stat-card::before {
                content: '';
                position: absolute;
                top: 0;
                right: 0;
                width: 80px;
                height: 80px;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 50%;
                transform: translate(20px, -20px);
            }

            .stat-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            }

            .stat-card h3 {
                font-size: 0.875rem;
                font-weight: 600;
                color: var(--text-muted);
                margin-bottom: 0.5rem;
            }

            .stat-card p {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--text-primary);
            }

            .table-container {
                overflow-x: auto;
                border-radius: 0.75rem;
                border: 1px solid var(--border-color);
            }

            .data-table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                background: var(--card-bg);
                color: var(--text-secondary);
            }

            .data-table thead th {
                background: var(--table-header);
                color: white;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.75rem;
                padding: 0.75rem 1rem;
                text-align: left;
                border-bottom: 1px solid var(--border-color);
            }

            .data-table tbody tr:nth-child(odd) {
                background: rgba(255, 255, 255, 0.02);
            }

            .data-table tbody tr:hover {
                background: rgba(0, 102, 204, 0.06);
            }

            .data-table td {
                padding: 0.75rem 1rem;
                border-bottom: 1px solid var(--border-color);
                font-size: 0.875rem;
            }

            .badge {
                display: inline-flex;
                align-items: center;
                padding: 0.25rem 0.5rem;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .badge-success {
                background: rgba(16, 185, 129, 0.2);
                color: #10b981;
            }

            .badge-warning {
                background: rgba(245, 158, 11, 0.2);
                color: #f59e0b;
            }

            .badge-danger {
                background: rgba(239, 68, 68, 0.2);
                color: #ef4444;
            }

            .badge-info {
                background: rgba(59, 130, 246, 0.2);
                color: #3b82f6;
            }

            .verification-section {
                background: linear-gradient(135deg, rgba(0, 102, 204, 0.1), rgba(79, 70, 229, 0.1));
                border-radius: 0.75rem;
                padding: 1.5rem;
                margin-bottom: 1.5rem;
                border: 1px solid rgba(0, 102, 204, 0.2);
            }

            .verification-card {
                background: var(--card-bg);
                border-radius: 0.75rem;
                padding: 1.25rem;
                margin-bottom: 1rem;
                border: 1px solid var(--border-color);
            }

            @media (max-width: 768px) {
                .header-content {
                    flex-direction: column;
                    gap: 1rem;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                }

                .card-body {
                    padding: 1rem;
                }

                .card-section {
                    padding: 1rem;
                }

                .stat-card p {
                    font-size: 1.25rem;
                }
            }

            @media (max-width: 640px) {
                .container {
                    padding: 0 0.5rem;
                }

                .card {
                    border-radius: 0.5rem;
                }

                .card-header {
                    padding: 1rem;
                }

                .btn {
                    padding: 0.5rem 0.75rem;
                    font-size: 0.875rem;
                }

                .data-table td {
                    padding: 0.5rem 0.75rem;
                    font-size: 0.75rem;
                }
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .fade-in {
                animation: fadeIn 0.5s ease-in;
            }
        </style>
    </head>
    <body>
        <header class="header">
            <div class="container">
                <div class="header-content">
                    <div class="logo">
                        <div class="logo-icon">
                                      <i class="fas fa-shield-alt text-white text-lg"></i>

                        </div>
                        <div class="logo-text">StockX</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="container my-6">
            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="text-2xl md:text-3xl font-bold mb-1">Staff Attendance Details</h2>
                </div>

                <div class="card-body">
                    <div class="card-section">
                        <form method="GET" action="{{ route('staff.show', $staff->staff_id) }}" class="flex flex-col md:flex-row gap-4 items-end">
                            <div class="flex-1 min-w-[200px]">
                                <label class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control" value="{{ $fromDate ?? '' }}" />
                            </div>
                            <div class="flex-1 min-w-[200px]">
                                <label class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control" value="{{ $toDate ?? '' }}" />
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                    Filter Attendance
                                </button>
                                <a href="{{ route('staff.show', $staff->staff_id) }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </form>
                    </div>

                    <div class="card-section">
                        <h3 class="text-lg font-semibold mb-4 text-white flex items-center gap-2">
                            <i class="fas fa-user text-blue-400"></i>
                            Staff Information
                        </h3>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3>Staff ID</h3>
                                <p>{{ $staff->staff_id }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Name</h3>
                                <p>{{ $staff->full_name }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Shift</h3>
                                <p>
                                    @switch($staff->shift)
                                        @case('day_08_20') Day 08:00 - 20:00 @break
                                        @case('night_20_08') Night 20:00 - 08:00 @break
                                        @case('day_09_18') Day 09:00 - 18:00 @break
                                        @case('day_10_19') Day 10:00 - 19:00 @break
                                        @default {{ ucfirst(str_replace('_',' ', $staff->shift)) }}
                                    @endswitch
                                </p>
                            </div>
                            <div class="stat-card">
                                <h3>Salary</h3>
                                <p>Rs. {{ number_format($staff->salary, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-section">
                        <h3 class="text-lg font-semibold mb-4 text-white flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-blue-400"></i>
                            Monthly Summary ({{ \Carbon\Carbon::parse($selectedDate)->format('F Y') }})
                        </h3>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3>Total Days</h3>
                                <p>{{ $daysInPeriod }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Present</h3>
                                <p>{{ $presentDays }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Absent</h3>
                                <p>{{ $absentDays }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Off Days</h3>
                                <p>{{ $offDays }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Leave</h3>
                                <p>{{ $leaveDays }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Total Hours</h3>
                                @php
                                    $mins = (int) round(($totalWorkingHours ?? 0) * 60);
                                    $h = intdiv($mins, 60);
                                    $m = $mins % 60;
                                @endphp
                                <p>{{ $h }}h {{ sprintf('%02d', $m) }}m</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-section">
                        <button onclick="toggleVerification()" class="btn btn-primary w-full md:w-auto">
                            <i class="fas fa-check-circle"></i>
                            Attendance Verification & Salary Summary
                        </button>
                    </div>

                    <div id="verificationResults" class="verification-section hidden">
                        <h3 class="text-xl font-bold mb-6 text-purple-300 flex items-center gap-2">
                            <i class="fas fa-clipboard-check"></i>
                            Attendance Verification Report
                        </h3>

                        <div class="verification-card">
                            <h4 class="font-semibold mb-4 text-white flex items-center gap-2">
                                <i class="fas fa-id-card text-purple-400"></i>
                                Staff Details
                            </h4>
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <h3>Staff ID</h3>
                                    <p>{{ $staff->staff_id }}</p>
                                </div>
                                <div class="stat-card">
                                    <h3>Name</h3>
                                    <p>{{ $staff->full_name }}</p>
                                </div>
                                <div class="stat-card">
                                    <h3>Shift</h3>
                                    <p>
                                        @switch($staff->shift)
                                            @case('day_08_20') Day 08:00 - 20:00 @break
                                            @case('night_20_08') Night 20:00 - 08:00 @break
                                            @case('day_09_18') Day 09:00 - 18:00 @break
                                            @case('day_10_19') Day 10:00 - 19:00 @break
                                            @default {{ ucfirst(str_replace('_',' ', $staff->shift)) }}
                                        @endswitch
                                    </p>
                                </div>
                                <div class="stat-card">
                                    <h3>Period</h3>
                                    <p>{{ \Carbon\Carbon::parse($selectedDate)->format('F Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="verification-card">
                            <h4 class="font-semibold mb-4 text-white flex items-center gap-2">
                                <i class="fas fa-calendar-check text-purple-400"></i>
                                Attendance Summary
                            </h4>
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <h3 class="text-green-400 flex items-center gap-1">
                                        <i class="fas fa-check-circle text-sm"></i>
                                        Total Present
                                    </h3>
                                    <p>{{ $presentDays }} days</p>
                                </div>
                                <div class="stat-card">
                                    <h3 class="text-red-400 flex items-center gap-1">
                                        <i class="fas fa-times-circle text-sm"></i>
                                        Total Absent
                                    </h3>
                                    <p>{{ $absentDays }} days</p>
                                </div>
                                <div class="stat-card">
                                    <h3 class="text-blue-400 flex items-center gap-1">
                                        <i class="fas fa-file-alt text-sm"></i>
                                        Total Leave
                                    </h3>
                                    <p>{{ $leaveDays }} days</p>
                                </div>
                                <div class="stat-card">
                                    <h3 class="text-gray-400 flex items-center gap-1">
                                        <i class="fas fa-eye text-sm"></i>
                                        Total Days
                                    </h3>
                                    <p>{{ $daysInPeriod }} days</p>
                                </div>
                            </div>
                        </div>

                        <div class="verification-card">
                            <h4 class="font-semibold mb-4 text-white flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-purple-400"></i>
                                Salary Summary
                            </h4>
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <h3>Monthly Salary</h3>
                                    <p>Rs. {{ number_format($staff->salary, 2) }}</p>
                                </div>
                                <div class="stat-card">
                                    <h3>Daily Rate</h3>
                                    <p>Rs. {{ number_format($dailySalary, 2) }}</p>
                                </div>
                                <div class="stat-card">
                                    <h3 class="text-red-400">Deductions</h3>
                                    <p>Rs. {{ number_format($salaryDeductions, 2) }}</p>
                                </div>
                                <div class="stat-card">
                                    <h3 class="text-green-400">Net Salary</h3>
                                    <p>Rs. {{ number_format($netSalary, 2) }}</p>
                                </div>
                                <div class="stat-card">
                                    <h3>Working Hours</h3>
                                    @php $mins2 = (int) round(($totalWorkingHours ?? 0) * 60); $h2 = intdiv($mins2, 60); $m2 = $mins2 % 60; @endphp
                                    <p>{{ $h2 }} hours {{ $m2 }} minutes</p>
                                </div>
                            </div>
                        </div>

                        <div class="verification-card">
                            <h4 class="font-semibold mb-4 text-white flex items-center gap-2">
                                <i class="fas fa-chart-bar text-purple-400"></i>
                                Detailed Breakdown
                            </h4>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between items-center p-3 bg-gray-800 rounded-lg">
                                    <span class="font-medium">Present Days:</span>
                                    <span>{{ $presentDays }} × Rs. {{ number_format($dailySalary, 2) }} = Rs. {{ number_format($presentDays * $dailySalary, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center p-3 bg-red-900/30 rounded-lg">
                                    <span class="font-medium text-red-300">Absent Deductions:</span>
                                    <span class="text-red-300">{{ $absentDays }} × Rs. {{ number_format($dailySalary, 2) }} = Rs. {{ number_format($absentDays * $dailySalary, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center p-3 bg-gray-800 rounded-lg">
                                    <span class="font-medium">Off Days:</span>
                                    <span>{{ $offDays }} days</span>
                                </div>
                                <div class="flex justify-between items-center p-3 bg-blue-900/30 rounded-lg">
                                    <span class="font-medium text-blue-300">Leave Days:</span>
                                    <span class="text-blue-300">{{ $leaveDays }} days</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-section">
                        <h3 class="text-lg font-semibold mb-4 text-green-400 flex items-center gap-2">
                            <i class="fas fa-calculator"></i>
                            Salary Calculation
                        </h3>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3>Monthly Salary</h3>
                                <p>Rs. {{ number_format($staff->salary, 2) }}</p>
                            </div>
                            <div class="stat-card">
                                <h3>Daily Salary</h3>
                                <p>Rs. {{ number_format($dailySalary, 2) }}</p>
                            </div>
                            <div class="stat-card">
                                <h3 class="text-red-400">Deductions</h3>
                                <p>Rs. {{ number_format($salaryDeductions, 2) }}</p>
                            </div>
                            <div class="stat-card">
                                <h3 class="text-green-400">Net Salary</h3>
                                <p>Rs. {{ number_format($netSalary, 2) }}</p>
                            </div>
                        </div>

                        <div class="mt-6 bg-red-900/20 rounded-lg border border-red-800/30 p-5">
                            <h4 class="font-medium text-red-300 mb-3 flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle"></i>
                                Deduction Details
                            </h4>
                            <div class="text-red-300">
                                <p><strong>{{ $absentDays }}</strong> absent days × Rs. {{ number_format($dailySalary, 2) }} = Rs. {{ number_format($absentDays * $dailySalary, 2) }}</p>
                                <p class="mt-2 text-sm"><em>Note: Only "Absent" days with salary_deduct=true are deducted from salary</em></p>
                            </div>
                        </div>
                    </div>

                    <div class="card-section">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
                            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                <i class="fas fa-calendar-day text-blue-400"></i>
                                Daily Attendance
                            </h3>
                            <div class="text-sm text-gray-400">
                                Page {{ method_exists($attendances, 'currentPage') ? $attendances->currentPage() : 1 }} of {{ method_exists($attendances, 'lastPage') ? $attendances->lastPage() : 1 }}
                            </div>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Time In</th>
                                        <th>Time Out</th>
                                        <th>Working Hours</th>
                                        <th>Off Day</th>
                                        <th>Salary Deduct</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendances as $attendance)
                                        @php
                                            $status = strtolower((string)$attendance->status);
                                            $isOff = in_array($status, ['off', 'off day']);
                                            $mins = (int) round(abs((float) ($attendance->working_hours ?? 0)) * 60);
                                            $hh = intdiv($mins, 60);
                                            $mm = $mins % 60;
                                            $formatted = sprintf('%dh %02dm', $hh, $mm);
                                            $deduct = (bool) ($attendance->salary_deduct ?? false);
                                        @endphp
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') }}</td>
                                            <td>
                                                @if($status === 'present')
                                                    <span class="badge badge-success">Present</span>
                                                @elseif($status === 'absent')
                                                    <span class="badge badge-danger">Absent</span>
                                                @elseif($isOff)
                                                    <span class="badge badge-info">Off Day</span>
                                                @elseif($status === 'leave')
                                                    <span class="badge badge-warning">Leave</span>
                                                @else
                                                    <span class="badge badge-info">{{ ucfirst($attendance->status) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $attendance->time_in ?? '-' }}</td>
                                            <td>{{ $attendance->time_out ?? '-' }}</td>
                                            <td>{{ $formatted }}</td>
                                            <td><span class="badge {{ $isOff ? 'badge-success' : 'badge-info' }}">{{ $isOff ? 'Yes' : 'No' }}</span></td>
                                            <td><span class="badge {{ $deduct ? 'badge-danger' : 'badge-info' }}">{{ $deduct ? 'Yes' : 'No' }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-gray-400 py-8">
                                                <i class="fas fa-info-circle mr-2"></i> No attendance records found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if(method_exists($attendances, 'links'))
                        <div class="mt-6 flex justify-center">
                            {{ $attendances->appends(['from_date' => $fromDate, 'to_date' => $toDate])->links() }}
                        </div>
                        @endif

                        <div class="mt-6">
                            <a href="{{ route('admin.dashboard', ['active_section' => 'staff-details']) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </main>

        <script>
        function toggleVerification() {
            const results = document.getElementById('verificationResults');
            const button = event.currentTarget;

            if (results.classList.contains('hidden')) {
                results.classList.remove('hidden');
                button.innerHTML = `
                    <i class="fas fa-times"></i>
                    Hide Verification Report
                `;
                button.classList.remove('btn-primary');
                button.classList.add('btn-danger');
            } else {
                results.classList.add('hidden');
                button.innerHTML = `
                    <i class="fas fa-check-circle"></i>
                    Attendance Verification & Salary Summary
                `;
                button.classList.remove('btn-danger');
                button.classList.add('btn-primary');
            }
        }
        </script>
    </body>
    </html>
