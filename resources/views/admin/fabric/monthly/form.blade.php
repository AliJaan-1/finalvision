<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockX - Income Statement</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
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
            border-radius: 0.75rem;
            padding: 0.875rem 1.5rem;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            text-decoration: none;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            transform: translateY(-2px);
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

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: var(--primary);
        }

        .profit-row {
            background: rgba(16, 185, 129, 0.1);
        }

        .expense-row {
            background: rgba(239, 68, 68, 0.05);
        }

        .profit-value {
            color: #10b981;
            font-weight: 600;
        }

        .expense-value {
            color: #ef4444;
            font-weight: 600;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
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
            
            .btn {
                padding: 1rem 1.25rem;
                font-size: 1.1rem;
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
                padding: 0.875rem 1.125rem;
                font-size: 1rem;
                width: 100%;
                justify-content: center;
            }

            .data-table td {
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
            }
            
            .button-container {
                margin-top: 1rem;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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
                 <div class="flex flex-wrap gap-2">
          <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
          </a>
        </div>  
            </div>
        </div>
    </header>

    <main class="container my-6">
        <div class="mb-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 fade-in">Income Statement Dashboard</h1>
            <p class="text-gray-400 fade-in">Manage and track your financial performance across categories</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-chart-line"></i>
                        Overall Income Statement
                    </h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.expenses.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="category" value="overall">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @foreach(['rent', 'miscellaneous', 'salaries', 'thread', 'electricity', 'calendar'] as $f)
                                <div>
                                    <label class="form-label">{{ ucwords($f) }} Expense</label>
                                    <input type="number" name="{{ $f }}_expense"
                                        value="{{ data_get($overall, $f . '_expense', 0) }}" class="form-control">
                                </div>
                            @endforeach
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Save Overall
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-coins"></i>
                        Overall Summary
                    </h2>
                </div>
                <div class="card-body">
                    <div class="stats-grid mb-4">
                        <div class="stat-card">
                            <h3>Total Working</h3>
                            <p>Rs. {{ number_format($grandTotal) }}</p>
                        </div>
                    </div>

                    <div class="table-container">
                        <table class="data-table">
                            <tr>
                                <td>Rent Expense</td>
                                <td class="text-right expense-value">({{ number_format($overall->rent_expense ?? 0) }})
                                </td>
                            </tr>
                            <tr>
                                <td>Miscellaneous Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($overall->miscellaneous_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Salaries Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($overall->salaries_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Thread Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($overall->thread_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Electricity Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($overall->electricity_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Calendar Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($overall->calendar_expense ?? 0) }})</td>
                            </tr>
                            <tr class="expense-row">
                                <td>Total Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($overall->total_expenses ?? 0) }})</td>
                            </tr>
                            <tr class="profit-row">
                                <td>Total Profit</td>
                                <td class="text-right profit-value">{{ number_format($overallProfit) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-ring"></i>
                        FN Bridal
                    </h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.expenses.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="category" value="fnbridal">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @foreach(['rent', 'miscellaneous', 'salaries', 'thread', 'electricity', 'calendar'] as $f)
                                <div>
                                    <label class="form-label">{{ ucwords($f) }} Expense</label>
                                    <input type="number" name="{{ $f }}_expense"
                                        value="{{ data_get($fnBridal, $f . '_expense', 0) }}" class="form-control">
                                </div>
                            @endforeach
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Save FN Bridal
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-chart-pie"></i>
                        FN Bridal Summary
                    </h2>
                </div>
                <div class="card-body">
                    <div class="stats-grid mb-4">
                        <div class="stat-card">
                            <h3>Total Working</h3>
                            <p>Rs. {{ number_format($fnBridalTotal) }}</p>
                        </div>
                        <div class="stat-card">
                            <h3>Percentage</h3>
                            <p>{{ number_format($fnBridalPct, 2) }}%</p>
                        </div>
                    </div>

                    <div class="table-container">
                        <table class="data-table">
                            <tr>
                                <td>Rent Expense</td>
                                <td class="text-right expense-value">({{ number_format($fnBridal->rent_expense ?? 0) }})
                                </td>
                            </tr>
                            <tr>
                                <td>Miscellaneous Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnBridal->miscellaneous_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Salaries Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnBridal->salaries_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Thread Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnBridal->thread_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Electricity Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnBridal->electricity_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Calendar Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnBridal->calendar_expense ?? 0) }})</td>
                            </tr>
                            <tr class="expense-row">
                                <td>Total Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnBridal->total_expenses ?? 0) }})</td>
                            </tr>
                            <tr class="profit-row">
                                <td>Total Profit</td>
                                <td class="text-right profit-value">{{ number_format($fnBridalProfit) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-tshirt"></i>
                        FN Pret
                    </h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.expenses.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="category" value="fnpret">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @foreach(['rent', 'miscellaneous', 'salaries', 'thread', 'electricity', 'calendar'] as $f)
                                <div>
                                    <label class="form-label">{{ ucwords($f) }} Expense</label>
                                    <input type="number" name="{{ $f }}_expense"
                                        value="{{ data_get($fnPret, $f . '_expense', 0) }}" class="form-control">
                                </div>
                            @endforeach
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Save FN Pret
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-chart-pie"></i>
                        FN Pret Summary
                    </h2>
                </div>
                <div class="card-body">
                    <div class="stats-grid mb-4">
                        <div class="stat-card">
                            <h3>Total Working</h3>
                            <p>Rs. {{ number_format($fnTotal) }}</p>
                        </div>
                        <div class="stat-card">
                            <h3>Percentage</h3>
                            <p>{{ number_format($fnPct, 2) }}%</p>
                        </div>
                    </div>

                    <div class="table-container">
                        <table class="data-table">
                            <tr>
                                <td>Rent Expense</td>
                                <td class="text-right expense-value">({{ number_format($fnPret->rent_expense ?? 0) }})
                                </td>
                            </tr>
                            <tr>
                                <td>Miscellaneous Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnPret->miscellaneous_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Salaries Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnPret->salaries_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Thread Expense</td>
                                <td class="text-right expense-value">({{ number_format($fnPret->thread_expense ?? 0) }})
                                </td>
                            </tr>
                            <tr>
                                <td>Electricity Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnPret->electricity_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Calendar Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($fnPret->calendar_expense ?? 0) }})</td>
                            </tr>
                            <tr class="expense-row">
                                <td>Total Expense</td>
                                <td class="text-right expense-value">({{ number_format($fnPret->total_expenses ?? 0) }})
                                </td>
                            </tr>
                            <tr class="profit-row">
                                <td>Total Profit</td>
                                <td class="text-right profit-value">{{ number_format($fnProfit) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-user-tie"></i>
                        HN Pret
                    </h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.expenses.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="category" value="hnpret">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @foreach(['rent', 'miscellaneous', 'salaries', 'thread', 'electricity', 'calendar'] as $f)
                                <div>
                                    <label class="form-label">{{ ucwords($f) }} Expense</label>
                                    <input type="number" name="{{ $f }}_expense"
                                        value="{{ data_get($hnPret, $f . '_expense', 0) }}" class="form-control">
                                </div>
                            @endforeach
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Save HN Pret
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card fade-in">
                <div class="card-header">
                    <h2 class="section-title text-white">
                        <i class="fas fa-chart-pie"></i>
                        HN Pret Summary
                    </h2>
                </div>
                <div class="card-body">
                    <div class="stats-grid mb-4">
                        <div class="stat-card">
                            <h3>Total Working</h3>
                            <p>Rs. {{ number_format($hnTotal) }}</p>
                        </div>
                        <div class="stat-card">
                            <h3>Percentage</h3>
                            <p>{{ number_format($hnPct, 2) }}%</p>
                        </div>
                    </div>

                    <div class="table-container">
                        <table class="data-table">
                            <tr>
                                <td>Rent Expense</td>
                                <td class="text-right expense-value">({{ number_format($hnPret->rent_expense ?? 0) }})
                                </td>
                            </tr>
                            <tr>
                                <td>Miscellaneous Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($hnPret->miscellaneous_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Salaries Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($hnPret->salaries_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Thread Expense</td>
                                <td class="text-right expense-value">({{ number_format($hnPret->thread_expense ?? 0) }})
                                </td>
                            </tr>
                            <tr>
                                <td>Electricity Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($hnPret->electricity_expense ?? 0) }})</td>
                            </tr>
                            <tr>
                                <td>Calendar Expense</td>
                                <td class="text-right expense-value">
                                    ({{ number_format($hnPret->calendar_expense ?? 0) }})</td>
                            </tr>
                            <tr class="expense-row">
                                <td>Total Expense</td>
                                <td class="text-right expense-value">({{ number_format($hnPret->total_expenses ?? 0) }})
                                </td>
                            </tr>
                            <tr class="profit-row">
                                <td>Total Profit</td>
                                <td class="text-right profit-value">{{ number_format($hnProfit) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            cards.forEach(card => {
                card.style.opacity = 0;
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });

            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function () {
                    const button = this.querySelector('button[type="submit"]');
                    const originalText = button.innerHTML;

                    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Saving...';
                    button.disabled = true;

                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-check mr-2"></i> Saved!';
                        button.classList.remove('btn-primary');
                        button.classList.add('btn-success');

                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.disabled = false;
                            button.classList.remove('btn-success');
                            button.classList.add('btn-primary');
                        }, 2000);
                    }, 1500);
                });
            });
        });
    </script>
</body>

</html>