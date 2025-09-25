<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockX Staff Dashboard</title>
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
            --grey: #9ca3af;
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

        /* Header Styles */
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

        .btn-danger {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
            box-shadow: 0 4px 15px rgba(26, 54, 93, 0.3);
        }
        .btn-secondary:hover {
            background: var(--secondary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 54, 93, 0.4);
        }

        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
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
            background: rgba(16, 185, 129, 0.2) !important;
            color: #10b981 !important;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2) !important;
            color: #f59e0b !important;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #ef4444 !important;
        }

        .badge-grey {
            background: rgba(107, 114, 128, 0.2) !important;
            color: #9ca3af !important;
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

        /* Animation */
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
              <i class="fas fa-shield-alt text-white text-lg sm:text-xl"></i>
                    </div>
                    <div class="logo-text">StockX</div>
                </div>
                <nav>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>
        </div>
    </header>

    <main class="container my-6">
        <div class="text-center mb-8 fade-in">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Welcome, {{ $staff->full_name ?? 'StockX Team Member' }}</h1>
            <p class="text-lg text-gray-300">Here's your attendance and salary details</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="card fade-in">
                    <div class="card-header">
                        <h2 class="text-xl font-bold flex items-center gap-2">
                            <i class="fas fa-wallet"></i> Salary Summary
                        </h2>
                    </div>
                    <div class="card-body">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-3 border-b border-gray-700">
                                <span class="font-medium">Base Salary</span>
                                <span class="font-bold">Rs {{ number_format($baseSalary, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-gray-700 text-red-400">
                                <span class="font-medium">Total Deduction</span>
                                <span class="font-bold">- Rs {{ number_format($totalDeduction, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-green-400">
                                <span class="font-medium">Final Salary</span>
                                <span class="font-bold">Rs {{ number_format($finalSalary, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="card fade-in">
                    <div class="card-header">
                        <h2 class="text-xl font-bold flex items-center gap-2">
                            <i class="fas fa-search"></i> Quick Search
                        </h2>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('staff.dashboard') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="form-label">Staff ID</label>
                                <input type="text" name="staff_id" value="{{ old('staff_id', $selectedStaffId ?? '') }}" class="form-control" placeholder="e.g. STF-001" />
                            </div>
                            <div>
                                <label class="form-label">From Date</label>
                                <input type="date" name="from_date" value="{{ $fromDate ?? '' }}" class="form-control" />
                            </div>
                            <div>
                                <label class="form-label">To Date</label>
                                <input type="date" name="to_date" value="{{ $toDate ?? '' }}" class="form-control" />
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="btn btn-primary w-full">
                                    <i class="fas fa-search"></i>
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-6 fade-in">
            <div class="card-header">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <h2 class="text-xl font-bold flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i> Attendance Records
                    </h2>
                </div>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Working Hours</th>
                                <th>Deduction</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M, Y') }}</td>
                                    <td>
                                        @if($attendance->status === 'present')
                                            <span class="badge badge-success">Present</span>
                                        @elseif($attendance->status === 'absent')
                                            <span class="badge badge-danger">Absent</span>
                                        @elseif($attendance->status === 'off' || $attendance->status === 'off day')
                                            <span class="badge badge-grey">Off Day</span>
                                        @else
                                            <span class="badge badge-warning">{{ ucfirst($attendance->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->time_in ?? '-' }}</td>
                                    <td>{{ $attendance->time_out ?? '-' }}</td>
                                    <td>{{ $attendance->formatted_working_hours ?? '0h 00m' }}</td>
                                    <td class="text-red-400">Rs {{ number_format($attendance->final_deduction ?? 0, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-gray-400 py-8">
                                        <i class="fas fa-info-circle mr-2"></i> No attendance records found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex justify-center">
                    <nav class="flex items-center space-x-1">
                        <a href="#" class="px-3 py-1 rounded-md bg-gray-800 text-gray-400 hover:bg-gray-700">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#" class="px-3 py-1 rounded-md bg-primary text-white">1</a>
                        <a href="#" class="px-3 py-1 rounded-md bg-gray-800 text-gray-400 hover:bg-gray-700">2</a>
                        <a href="#" class="px-3 py-1 rounded-md bg-gray-800 text-gray-400 hover:bg-gray-700">3</a>
                        <a href="#" class="px-3 py-1 rounded-md bg-gray-800 text-gray-400 hover:bg-gray-700">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
                    }
                });
            });
        });
    </script>
</body>
</html>
