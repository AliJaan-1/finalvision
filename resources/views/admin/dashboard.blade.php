<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SmartMart Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-dark: #1a1a2e;
            --secondary-dark: #16213e;
            --accent-dark: #0f3460;
            --text-light: #1d1e4dff;
            --text-secondary: #cccccc;
            --card-bg: #24243bff;
            --border-color: #2a2a3e;
            --table-bg: #1e1e2f;
            --table-header: #293146ff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
            color: var(--text-secondary);
            overflow-x: hidden;
            overflow-y: auto;
            min-height: 100vh;
        }

        .sidebar {
            background: var(--card-bg);
            border-right: 1px solid var(--border-color);
            transition: all 0.3s ease;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--text-light) var(--card-bg);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 40; /* keep below header toasts */
        }

        .sidebar::-webkit-scrollbar { width: 8px; display: none; }
        .sidebar:hover::-webkit-scrollbar { display: block; }
        .sidebar::-webkit-scrollbar-track { background: var(--card-bg); }
        .sidebar::-webkit-scrollbar-thumb { background: var(--text-light); border-radius: 4px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #d43d51; }
        .sidebar::-webkit-scrollbar-corner { background: var(--card-bg); }

        .main-content { transition: all 0.3s ease; margin-left: 0; min-height: 100vh; }
        @media (min-width: 1025px) { .main-content { margin-left: 280px; } }

        .nav-item { transition: all 0.2s ease; border-radius: 8px; margin: 4px 8px; }
        .nav-item:hover { transform: translateX(5px); background: rgba(233, 69, 96, 0.1); }
        .active-section {
            background: linear-gradient(90deg, var(--text-light), #d43d51);
            color: white; box-shadow: 0 4px 15px rgba(233, 69, 96, 0.3);
            transform: translateX(5px);
        }

        .dashboard-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            border-radius: 12px;
        }
        .dashboard-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4); }

        .stat-card {
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-dark) 100%);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3); }

        .btn-primary { background: var(--text-light); border: none; border-radius: 8px; transition: all 0.3s ease; }
        .btn-primary:hover { background: #d43d51; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(233, 69, 96, 0.3); }
        .btn-secondary { background: var(--accent-dark); border: none; border-radius: 8px; transition: all 0.3s ease; }
        .btn-secondary:hover { background: #0a2a4a; transform: translateY(-2px); }

        .table-container { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
        .table-header { background: var(--table-header); color: white; }
        .table-row:hover { background: rgba(233, 69, 96, 0.05); }
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; table-layout: auto !important; }

        .mobile-menu-btn { display: none; background: var(--text-light); color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; }

        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px);} to { opacity: 1; transform: translateY(0);} }

        /* Section visibility */
        .section { display: none; }
        .section.active { display: block; }
        .section.hidden { display: none !important; }

        /* ---------- Utility bridges for your CSS variables ---------- */
        .bg-card-bg{ background: var(--card-bg); }
        .bg-table-bg{ background: var(--table-bg); }
        .text-text-secondary{ color: var(--text-secondary); }
        .text-text-light{ color: var(--text-light); }
        .bg-text-light{ background-color: var(--text-light); }
        .border-border-color{ border-color: var(--border-color); }
        .from-primary-dark{ --tw-gradient-from: var(--primary-dark) var(--tw-gradient-from-position); --tw-gradient-to: transparent 0%; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
        .to-secondary-dark{ --tw-gradient-to: var(--secondary-dark) var(--tw-gradient-to-position); }
        .from-text-light{ --tw-gradient-from: var(--text-light) var(--tw-gradient-from-position); --tw-gradient-to: transparent 0%; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }

        /* Global cards */
        .card, .dashboard-card{ background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.3); transition: transform .25s ease, box-shadow .25s ease; }
        .card:hover, .dashboard-card:hover{ transform: translateY(-2px); }

        /* Unified buttons */
        .btn, .btn-primary, .btn-secondary, .btn-outline, .btn-danger{
            display:inline-flex; align-items:center; gap:.5rem; font-weight:600; border-radius:.75rem;
            padding:.625rem 1rem; border:1px solid transparent;
            transition:transform .15s ease, box-shadow .15s ease, background-color .2s ease, border-color .2s ease;
        }
        .btn:focus-visible, .btn-primary:focus-visible, .btn-secondary:focus-visible, .btn-outline:focus-visible, .btn-danger:focus-visible{
            outline: 2px solid var(--text-light); outline-offset: 2px;
        }
        .btn:active, .btn-primary:active, .btn-secondary:active, .btn-outline:active, .btn-danger:active{ transform: translateY(1px); }
        .btn-primary{ background: var(--text-light); color:#fff; box-shadow: 0 8px 24px rgba(29,30,77,.25); }
        .btn-primary:hover{ background:#d43d51; }
        .btn-secondary{ background: var(--accent-dark); color:#fff; }
        .btn-secondary:hover{ background:#0a2a4a; }
        .btn-outline{ background: transparent; color:#fff; border-color: var(--text-light); }
        .btn-outline:hover{ background: rgba(212,61,81,.12); }
        .btn-danger{ background:#dc2626; color:#fff; }
        .btn-danger:hover{ background:#b91c1c; }
        a.btn, a.btn-primary, a.btn-secondary, a.btn-outline, a.btn-danger{ text-decoration: none; }

        /* Tables */
        .table-wrap{ overflow-x:auto; -webkit-overflow-scrolling:touch; border:1px solid var(--border-color); border-radius:12px; }
        .table-wrap::-webkit-scrollbar{ height: 10px; }
        .table-wrap::-webkit-scrollbar-track{ background: var(--card-bg); }
        .table-wrap::-webkit-scrollbar-thumb{ background: var(--text-light); border-radius: 6px; }
        table{ width:100%; border-collapse:separate; border-spacing:0; background: var(--card-bg); color: var(--text-secondary); min-width: 900px; }
        thead th{ position: sticky; top: 0; z-index: 5; background: var(--table-header); color:#fff; border-bottom:1px solid var(--border-color); text-transform: uppercase; letter-spacing:.04em; font-size:.72rem; }
        th, td{ padding:.75rem 1rem; border-bottom:1px solid var(--border-color); }
        tbody tr{ transition: background-color .2s ease; }
        tbody tr:nth-child(odd){ background: rgba(255,255,255,0.02); }
        tbody tr:hover{ background: rgba(233,69,96,.06); }
        .table-compact th, .table-compact td{ padding:.5rem .75rem; font-size:.875rem; }
        .badge{ display:inline-flex; align-items:center; padding:.25rem .5rem; border-radius:999px; font-size:.75rem; font-weight:600; }

        /* Responsive tuning */
        @media (max-width: 1024px){
            .sidebar{ transform: translateX(-100%); }
            .sidebar:not(.hidden){ transform: translateX(0); }
            .mobile-menu-btn{ display:block; }
        }
        @media (max-width: 640px){
            .table-wrap{ margin: 0 -1rem; padding: 0 1rem; }
            table{ min-width: 640px; }
            th, td{ padding:.55rem .625rem; font-size:.85rem; }
            .btn, .btn-primary, .btn-secondary, .btn-outline, .btn-danger{ padding:.5rem .875rem; border-radius:.65rem; }
            .stat-card h3{ font-size:.95rem; }
            .stat-card p{ font-size:1.25rem; }
        }

        /* Header polish */
        header{ backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }

        /* Toast animation */
        .flash-in { animation: flashIn .25s ease; }
        @keyframes flashIn { from { opacity:0; transform: translateY(-6px);} to { opacity:1; transform: translateY(0);} }
    </style>
</head>

<body class="min-h-screen">
    {{-- GLOBAL FLASH / TOASTS (always above sidebar/overlay) --}}
    @if (session('success') || session('error') || $errors->any())
      <div id="flash-stack" class="fixed top-4 right-4 z-[120] space-y-3 w-[92vw] max-w-sm">
        @if (session('success'))
          <div role="alert" aria-live="assertive" class="flash-in rounded-xl bg-green-600/95 text-white shadow-2xl ring-1 ring-white/10 p-4">
            <div class="flex items-start gap-3">
              <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">✔</span>
              <div class="flex-1">
                <div class="font-semibold">Success</div>
                <div class="text-sm/5 opacity-90">{{ session('success') }}</div>
              </div>
              <button class="opacity-70 hover:opacity-100" onclick="this.closest('div[role=alert]').remove()">✖</button>
            </div>
          </div>
        @endif

        @if (session('error'))
          <div role="alert" aria-live="assertive" class="flash-in rounded-xl bg-rose-600/95 text-white shadow-2xl ring-1 ring-white/10 p-4">
            <div class="flex items-start gap-3">
              <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">!</span>
              <div class="flex-1">
                <div class="font-semibold">Error</div>
                <div class="text-sm/5 opacity-90">{{ session('error') }}</div>
              </div>
              <button class="opacity-70 hover:opacity-100" onclick="this.closest('div[role=alert]').remove()">✖</button>
            </div>
          </div>
        @endif

        @if ($errors->any())
          <div role="alert" aria-live="assertive" class="flash-in rounded-xl bg-amber-600/95 text-white shadow-2xl ring-1 ring-white/10 p-4">
            <div class="flex items-start gap-3">
              <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">!</span>
              <div class="flex-1">
                <div class="font-semibold">Validation</div>
                <ul class="text-sm/5 opacity-90 list-disc pl-4 mt-1">
                  @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
              <button class="opacity-70 hover:opacity-100" onclick="this.closest('div[role=alert]').remove()">✖</button>
            </div>
          </div>
        @endif
      </div>
      <script> setTimeout(()=>document.getElementById('flash-stack')?.remove(), 5000); </script>
    @endif

    <!-- Header -->
    <header class="relative z-[60] bg-gradient-to-r from-primary-dark to-secondary-dark shadow-2xl border-b border-border-color">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-text-light rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-shopping-cart text-white text-lg sm:text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-xl sm:text-2xl font-bold text-white truncate">SmartMart</h1>
                            <p class="text-xs text-text-secondary hidden sm:block">Admin Dashboard</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="Toggle Menu">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="hidden lg:flex items-center space-x-4">
                        <div class="relative">
                            <button class="text-text-secondary hover:text-white transition-colors p-2 rounded-lg hover:bg-card-bg">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute -top-1 -right-1 bg-text-light text-white text-xs rounded-full w-5 h-5 flex items-center justify-center shadow-lg">3</span>
                            </button>
                        </div>
                        <div class="relative">
                            <button class="text-text-secondary hover:text-white transition-colors p-2 rounded-lg hover:bg-card-bg">
                                <i class="fas fa-user-circle text-xl"></i>
                            </button>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-text-light to-red-500 rounded-full flex items-center justify-center text-white font-semibold shadow-lg border-2 border-white">
                            {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 2)) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="sidebar w-64 min-h-screen fixed z-40">
            <nav class="p-6">
                <div class="mb-8">
                    <h2 class="text-lg font-semibold mb-6 text-white uppercase tracking-wide">Main Menu</h2>
                    <ul class="space-y-1">
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('staff-login')" id="nav-staff-login">
                            <i class="fas fa-users mr-3 text-white"></i>
                            <span class="nav-text text-white">Staff Login</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('staff-details')" id="nav-staff-details">
                            <i class="fas fa-id-card mr-3 text-white"></i>
                            <span class="nav-text text-white">Staff Details</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('staff-register')" id="nav-staff-register">
                            <i class="fas fa-user-plus mr-3 text-white"></i>
                            <span class="nav-text text-white">Staff Register</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('attendance')" id="nav-attendance">
                            <i class="fas fa-calendar-check mr-3 text-white"></i>
                            <span class="nav-text text-white">Attendance Details</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('billing')" id="nav-billing">
                            <i class="fas fa-receipt mr-3 text-white"></i>
                            <span class="nav-text text-white">Billing Details</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer">
                            <a href="{{ route('admin.fabric.index') }}" class="flex items-center text-white w-full">
                                <i class="fas fa-plus-circle mr-3"></i>
                                <span>Profit Statement</span>
                            </a>
                        </li>
                        <li class="nav-item p-3 cursor-pointer">
                            <a href="{{ route('admin.fabric.monthly.form') }}" class="flex items-center text-white w-full">
                                <i class="fas fa-plus-circle mr-3"></i>
                                <span>Monthly Statement</span>
                            </a>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('statement-details')" id="nav-statement-details">
                            <i class="fas fa-chart-line mr-3 text-white"></i>
                            <span class="nav-text text-white">Statement Details</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('scanner')" id="nav-scanner">
                            <i class="fas fa-qrcode mr-3 text-white"></i>
                            <span class="nav-text text-white">Scanner Details</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer" onclick="showSection('reports')" id="nav-reports">
                            <i class="fas fa-download mr-3 text-white"></i>
                            <span class="nav-text text-white">Report Download</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-8">
                    <h2 class="text-lg font-semibold mb-6 text-white uppercase tracking-wide">Quick Actions</h2>
                    <ul class="space-y-1">
                        <li class="nav-item p-3 cursor-pointer btn-primary" onclick="showSection('staff-register')" role="button" tabindex="0">
                            <i class="fas fa-plus mr-3 text-white"></i>
                            <span class="nav-text text-white">Add New Staff</span>
                        </li>
                        <li class="nav-item p-3 cursor-pointer btn-secondary">
                            <i class="fas fa-file-export mr-3 text-white"></i>
                            <span class="nav-text text-white">Export Data</span>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content flex-1 p-4 sm:p-6 overflow-y-auto" style="height: calc(100vh - 80px); position: relative; z-index: 20;">
            @php
                $activeSection = 'staff-login';
                if (session('active_section')) {
                    $activeSection = session('active_section');
                } elseif (request()->has('active_section')) {
                    $activeSection = request('active_section');
                }
            @endphp

            <!-- Staff login Section -->
            <section id="staff-login" class="section {{ $activeSection === 'staff-login' ? 'active' : 'hidden' }}">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Staff login</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                        <div class="stat-card p-4 sm:p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-base sm:text-lg font-semibold">Total Users</h3>
                            <p class="text-2xl sm:text-3xl font-bold">{{ $totalUsers }}</p>
                        </div>
                        <div class="stat-card p-4 sm:p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-base sm:text-lg font-semibold">Total Staff</h3>
                            <p class="text-2xl sm:text-3xl font-bold">{{ $totalStaff }}</p>
                        </div>
                        <div class="stat-card p-4 sm:p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-base sm:text-lg font-semibold">Pending Staff</h3>
                            <p class="text-2xl sm:text-3xl font-bold">{{ $pendingCount }}</p>
                        </div>
                        <div class="stat-card p-4 sm:p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-base sm:text-lg font-semibold">Approved Staff</h3>
                            <p class="text-2xl sm:text-3xl font-bold">{{ $approvedCount }}</p>
                        </div>
                    </div>

                    <div class="bg-card-bg p-6 rounded-lg">
                        <h2 class="text-xl font-semibold text-white mb-4">Staff Management</h2>
                        <div class="table-wrap">
                            <table class="min-w-full table-compact text-white">
                                <thead class="table-header">
                                    <tr>
                                        <th class="px-6 py-3 text-left">Name</th>
                                        <th class="px-6 py-3 text-left">Email</th>
                                        <th class="px-6 py-3 text-left">Status</th>
                                        <th class="px-6 py-3 text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-color">
                                    @forelse($staffList as $staff)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $staff->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $staff->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if($staff->status == 'approved') bg-green-600 text-white
                                                    @elseif($staff->status == 'pending') bg-yellow-500 text-white
                                                    @else bg-gray-600 text-white @endif">
                                                    {{ ucfirst($staff->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                @if($staff->status == 'pending')
                                                    <form method="POST" action="{{ route('admin.approve', ['id' => $staff->id]) }}" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="active_section" value="staff-login" />
                                                        <button type="submit" class="btn-primary px-3 py-1 rounded-md text-xs">Approve</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.reject', ['id' => $staff->id]) }}" class="inline">
                                                        @csrf @method('DELETE')
                                                        <input type="hidden" name="active_section" value="staff-login" />
                                                        <button type="submit" class="btn-secondary px-3 py-1 rounded-md text-xs" onclick="return confirm('Are you sure you want to reject this staff member?')">Reject</button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('admin.reject', ['id' => $staff->id]) }}" class="inline">
                                                        @csrf @method('DELETE')
                                                        <input type="hidden" name="active_section" value="staff-login" />
                                                        <button type="submit" class="btn-secondary px-3 py-1 rounded-md text-xs" onclick="return confirm('Are you sure you want to delete this approved staff member?')">Delete</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-4 text-center text-gray-400">No staff found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Staff Register Section -->
            <section id="staff-register" class="section {{ $activeSection === 'staff-register' ? 'active' : 'hidden' }}">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Staff Registration</h2>

                    <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="active_section" value="staff-register" />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Staff Id</label>
                                <input type="text" name="staff_id" placeholder="Staff ID" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Full Name</label>
                                <input type="text" name="full_name" placeholder="Full Name" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Cnic</label>
                                <input type="text" name="cnic" placeholder="CNIC" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Gender</label>
                                <select name="gender" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Shift</label>
                                <select name="shift" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                                    <option value="">Select Shift</option>
                                    <option value="day_08_20">Day 08:00 - 20:00</option>
                                    <option value="night_20_08">Night 20:00 - 08:00</option>
                                    <option value="day_09_18">Day 09:00 - 18:00</option>
                                    <option value="day_10_19">Day 10:00 - 19:00</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Phone</label>
                                <input type="number" name="phone" placeholder="Phone" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Joining Date</label>
                                <input type="date" name="joining_date" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">End Date</label>
                                <input type="date" name="end_date" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Designation</label>
                                <input type="text" name="designation" placeholder="Designation" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Salary</label>
                                <input type="number" name="salary" placeholder="Salary" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Image</label>
                                <input type="file" name="image" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4 mt-4">
                            <button type="submit" class="btn-primary px-6 py-2 rounded-lg">Submit</button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Staff Details Section -->
            <section id="staff-details" class="section {{ $activeSection === 'staff-details' ? 'active' : 'hidden' }}">
                <div class="dashboard-card p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">Staff Details</h2>
                        <button onclick="showSection('staff-register')" class="btn-primary px-4 py-2 rounded">Add Staff Info</button>
                    </div>

                    <!-- Count Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Total Staff</h3>
                            <p class="text-3xl font-bold">{{ $totalStaff }}</p>
                        </div>
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--accent-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Morning Shift (08–20)</h3>
                            <p class="text-2xl font-bold">{{ $shiftMorning }}</p>
                        </div>
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Night Shift (20–08)</h3>
                            <p class="text-2xl font-bold">{{ $shiftNight }}</p>
                        </div>
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--accent-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Office Shift (09–18)</h3>
                            <p class="text-2xl font-bold">{{ $shiftOffice1 }}</p>
                        </div>
                        <div class="stat-card p-6 text-white md:col-span-1 col-span-2" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Office Shift (10–19)</h3>
                            <p class="text-2xl font-bold">{{ $shiftOffice2 }}</p>
                        </div>
                    </div>

                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-6 p-4 bg-card-bg rounded-lg border border-border-color">
                        <input type="hidden" name="active_section" value="staff-details" />
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Search</label>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, phone, CNIC" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Shift</label>
                                <select name="shift" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                                    <option value="All Shifts">All Shifts</option>
                                    <option value="day_08_20" {{ request('shift') == 'day_08_20' ? 'selected' : '' }}>Day 08:00 - 20:00</option>
                                    <option value="night_20_08" {{ request('shift') == 'night_20_08' ? 'selected' : '' }}>Night 20:00 - 08:00</option>
                                    <option value="day_09_18" {{ request('shift') == 'day_09_18' ? 'selected' : '' }}>Day 09:00 - 18:00</option>
                                    <option value="day_10_19" {{ request('shift') == 'day_10_19' ? 'selected' : '' }}>Day 10:00 - 19:00</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">From Date</label>
                                <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">To Date</label>
                                <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" />
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="btn-primary px-4 py-2 rounded-md">Filter</button>
                                <a href="{{ route('admin.dashboard', ['active_section' => 'staff-details']) }}" class="btn-secondary px-4 py-2 rounded-md">Reset</a>
                            </div>
                        </div>
                    </form>

                    <!-- Staff Table -->
                    <div id="staffTableWrapper" class="relative mt-6 table-wrap">
                        <table class="min-w-full table-compact text-white">
                            <thead class="table-header">
                                <tr>
                                    <th class="py-3 px-3 text-left">ID</th>
                                    <th class="py-3 px-3 text-left">Full Name</th>
                                    <th class="py-3 px-3 text-left">Phone</th>
                                    <th class="py-3 px-3 text-left">CNIC</th>
                                    <th class="py-3 px-3 text-left">Gender</th>
                                    <th class="py-3 px-3 text-left">Image</th>
                                    <th class="py-3 px-3 text-left">Joining Date</th>
                                    <th class="py-3 px-3 text-left">End Date</th>
                                    <th class="py-3 px-3 text-left">Shift</th>
                                    <th class="py-3 px-3 text-left">Designation</th>
                                    <th class="py-3 px-3 text-left">Salary</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-color">
                                @forelse($staffDetails as $staff)
                                    <tr onclick="openOverlay(
                                        '{{ $staff->staff_id }}',
                                        '{{ addslashes($staff->full_name) }}',
                                        '{{ addslashes($staff->designation) }}',
                                        '{{ $staff->image ? asset('storage/'.$staff->image) : '' }}',
                                        '{{ $staff->salary ?? 0 }}'
                                    )" class="cursor-pointer hover:bg-card-bg/50 transition-colors">
                                        <td class="py-3 px-3 text-sm">{{ $staff->staff_id }}</td>
                                        <td class="py-3 px-3 text-sm">{{ $staff->full_name }}</td>
                                        <td class="py-3 px-3 text-sm">{{ $staff->phone }}</td>
                                        <td class="py-3 px-3 text-sm">{{ $staff->cnic }}</td>
                                        <td class="py-3 px-3 text-sm">{{ ucfirst($staff->gender) }}</td>
                                        <td class="py-3 px-3">
                                            @if($staff->image)
                                                <img src="{{ asset('storage/' . $staff->image) }}" alt="{{ $staff->full_name }}" class="w-10 h-10 rounded-full object-cover border border-border-color"/>
                                            @else
                                                <span class="text-gray-400 text-sm">No Image</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 text-sm">{{ $staff->joining_date }}</td>
                                        <td class="py-3 px-3 text-sm">{{ $staff->end_date ?? '-' }}</td>
                                        <td class="py-3 px-3 text-sm">
                                            @switch($staff->shift)
                                                @case('day_08_20') Day 08:00 - 20:00 @break
                                                @case('night_20_08') Night 20:00 - 08:00 @break
                                                @case('day_09_18') Day 09:00 - 18:00 @break
                                                @case('day_10_19') Day 10:00 - 19:00 @break
                                                @default {{ $staff->shift }}
                                            @endswitch
                                        </td>
                                        <td class="py-3 px-3 text-sm">{{ $staff->designation }}</td>
                                        <td class="py-3 px-3 text-sm">{{ number_format($staff->salary) }} PKR</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="py-4 text-center text-gray-400">No staff details found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Overlay Popup -->
                    <div id="staffOverlay"
                         class="fixed inset-0 hidden flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm z-50"
                         onclick="closeOverlay()">
                        <div class="relative w-full max-w-[760px] rounded-2xl border border-border-color bg-card-bg shadow-2xl"
                             onclick="event.stopPropagation()">
                            <button onclick="closeOverlay()" class="absolute right-3 top-3 rounded-full p-2 text-gray-400 hover:bg-white/5 hover:text-white" aria-label="Close">✖</button>
                            <div class="p-6 sm:p-8">
                                <div id="staffOverlayContent" class="grid gap-6 sm:grid-cols-[160px,1fr] items-start">
                                    <!-- JS injects content -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Attendance Section -->
            <section id="attendance" class="section {{ $activeSection === 'attendance' ? 'active' : 'hidden' }}">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">📊 Attendance Management</h2>

                    @if($errors->any())
                        <div class="bg-red-600/20 border border-red-500 text-red-300 p-4 rounded-lg mb-4">
                            <ul class="list-disc pl-6">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="bg-green-600/20 border border-green-500 text-green-300 p-4 rounded-lg mb-4">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-600/20 border border-red-500 text-red-300 p-4 rounded-lg mb-4">{{ session('error') }}</div>
                    @endif

                    <!-- Filters -->
                    <div class="mb-6 p-6 bg-card-bg rounded-lg border border-border-color">
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                            <input type="hidden" name="active_section" value="attendance" />
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">👤 Select Staff</label>
                                <select name="staff_id" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                                    <option value="All Staff">All Staff</option>
                                    @foreach(\App\Models\Staff::all() as $staff)
                                    <option value="{{ $staff->staff_id }}" {{ request('staff_id') == $staff->staff_id ? 'selected' : '' }}>
                                        {{ $staff->full_name }} ({{ $staff->staff_id }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">📆 Quick Select</label>
                                <select name="quick_month" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" onchange="setMonthRange(this.value)">
                                    <option value="">Select Month</option>
                                    @for($i = 0; $i < 12; $i++)
                                    <option value="{{ now()->subMonths($i)->format('Y-m') }}">
                                        {{ now()->subMonths($i)->format('F Y') }}
                                    </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="btn-primary px-4 py-2 rounded-lg">Filter</button>
                                <a href="{{ route('admin.dashboard', ['active_section' => 'attendance']) }}" class="btn-secondary px-4 py-2 rounded-lg">Clear</a>
                            </div>
                        </form>
                    </div>

                    <!-- Summary Cards -->
                    @if(isset($filteredAttendances) && $filteredAttendances->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="stat-card p-4 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <div class="flex items-center">
                                <span class="text-2xl">✅</span>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Present Days</p>
                                    <p class="text-lg font-bold">{{ $filteredAttendances->where('status', 'Present')->count() + $filteredAttendances->where('status', 'present')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card p-4 text-white" style="background: linear-gradient(135deg, var(--accent-dark), var(--secondary-dark));">
                            <div class="flex items-center">
                                <span class="text-2xl">❌</span>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Absent Days</p>
                                    <p class="text-lg font-bold">{{ $filteredAttendances->where('status', 'Absent')->count() + $filteredAttendances->where('status', 'absent')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card p-4 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <div class="flex items-center">
                                <span class="text-2xl">🏖️</span>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Leave Days</p>
                                    <p class="text-lg font-bold">{{ $filteredAttendances->where('status', 'Leave')->count() + $filteredAttendances->where('status', 'leave')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card p-4 text-white" style="background: linear-gradient(135deg, var(--accent-dark), var(--secondary-dark));">
                            <div class="flex items-center">
                                <span class="text-2xl">🏠</span>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Off Days</p>
                                    <p class="text-lg font-bold">{{ $filteredAttendances->where('status', 'Off Day')->count() + $filteredAttendances->where('status', 'off day')->count() + $filteredAttendances->where('status', 'Off')->count() + $filteredAttendances->where('status', 'off')->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                        <h3 class="text-lg font-semibold text-white">Attendance Records</h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <form id="importForm" action="{{ route('attendance.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="active_section" value="attendance" />
                                <input id="fileInput" type="file" name="file" class="px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white text-sm focus:ring-2 focus:ring-text-light focus:border-text-light" required>
                                <button type="submit" class="btn-primary px-4 py-2 rounded-lg">📤 Import Excel</button>
                                <button type="button" id="removeFileBtn" class="btn-secondary px-4 py-2 rounded-md hidden">❌ Remove File</button>
                            </form>
                            <a href="{{ route('attendance.export') }}" class="btn-primary px-4 py-2 rounded-md">📥 Export Excel</a>
                            <form action="{{ route('attendance.clear') }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to clear all attendance records? This action cannot be undone.')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="active_section" value="attendance" />
                                <button type="submit" class="btn-secondary px-4 py-2 rounded-md">🗑️ Clear All</button>
                            </form>
                        </div>
                    </div>

                    <!-- Attendance Table -->
                    <div class="table-wrap">
                        <table class="min-w-full table-compact text-white">
                            <thead class="table-header">
                                <tr>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap">Staff ID</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap">Staff Name</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap">Date</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap hidden sm:table-cell">Day</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap">Status</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap hidden md:table-cell">Time In</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap hidden md:table-cell">Time Out</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap hidden lg:table-cell">Working Hours</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap hidden xl:table-cell">Off Day</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap hidden lg:table-cell">Salary Deduct</th>
                                    <th class="px-2 md:px-4 py-3 text-left whitespace-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-color">
                                @forelse(isset($filteredAttendances) ? $filteredAttendances : $attendances as $a)
                                    <tr class="hover:bg-card-bg/50 transition-colors">
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm">{{ $a->staff_id }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm">{{ $a->full_name }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm">{{ \Carbon\Carbon::parse($a->date)->format('d-m-Y') }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm hidden sm:table-cell">{{ \Carbon\Carbon::parse($a->date)->format('l') }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 rounded text-xs font-medium
                                                @if($a->status == 'Present') bg-green-600 text-white
                                                @elseif($a->status == 'Absent') bg-red-600 text-white
                                                @elseif($a->status == 'Leave') bg-blue-600 text-white
                                                @else bg-gray-600 text-white @endif">
                                                {{ $a->status }}
                                            </span>
                                        </td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm hidden md:table-cell">{{ $a->time_in ?? '-' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm hidden md:table-cell">{{ $a->time_out ?? '-' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm hidden lg:table-cell">{{ $a->formatted_working_hours }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm hidden xl:table-cell">{{ in_array($a->status, ['Off', 'Off Day']) ? 'Yes' : 'No' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm hidden lg:table-cell">{{ $a->salary_deduct ? 'Yes' : 'No' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('attendance.edit', $a->id) }}" class="text-blue-400 hover:text-blue-300 transition-colors">Edit</a>
                                            <a href="{{ route('staff.show', $a->staff_id) }}" class="text-green-400 hover:text-green-300 transition-colors">View</a>
                                            <form action="{{ route('attendance.destroy', $a->staff_id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="active_section" value="attendance" />
                                                <button type="submit" class="text-red-400 hover:text-red-300 transition-colors">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="px-2 md:px-4 py-4 text-center text-gray-400">
                                            <div class="text-4xl mb-2">📭</div>
                                            <div>No attendance records found</div>
                                            @if(request('staff_id') || request('from_date') || request('to_date'))
                                            <div class="text-sm mt-2">Try adjusting your filters or upload attendance data</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        @if(method_exists($attendances, 'links'))
                            {{ $attendances->appends(request()->query())->appends(['active_section' => 'attendance'])->links() }}
                        @endif
                    </div>
                </div>
            </section>

            <!-- Billing Section -->
            <section id="billing" class="section {{ $activeSection === 'billing' ? 'active' : 'hidden' }}">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">💰 Salary Report ({{ $month }})</h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Total Salary</h3>
                            <p class="text-3xl font-bold">Rs {{ number_format($totalSalary) }}</p>
                        </div>
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--accent-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Salary Deduction</h3>
                            <p class="text-2xl font-bold">Rs {{ number_format($salaryDeduction, 0) }}</p>
                        </div>
                        <div class="stat-card p-6 text-white" style="background: linear-gradient(135deg, var(--primary-dark), var(--secondary-dark));">
                            <h3 class="text-lg font-semibold">Net Salary</h3>
                            <p class="text-2xl font-bold">Rs {{ number_format($netSalary, 0) }}</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-6 p-6 bg-card-bg rounded-lg border border-border-color">
                        <input type="hidden" name="active_section" value="billing" />
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                            <div>
                                <label for="month" class="block text-sm font-medium text-white mb-2">Select Month:</label>
                                <input type="month" name="month" value="{{ $month }}" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                            </div>
                            <div><button type="submit" class="btn-primary px-6 py-2 rounded-md w-full">Filter</button></div>
                        </div>
                    </form>

                    <div class="table-wrap">
                        <table class="min-w-full table-compact text-white">
                            <thead class="table-header">
                                <tr>
                                    <th class="px-6 py-3 text-left">Staff ID</th>
                                    <th class="px-6 py-3 text-left">Name</th>
                                    <th class="px-6 py-3 text-left">Designation</th>
                                    <th class="px-6 py-3 text-left">Present Days</th>
                                    <th class="px-6 py-3 text-left">Absent Days</th>
                                    <th class="px-6 py-3 text-left">Leave Days</th>
                                    <th class="px-6 py-3 text-left">Off Days</th>
                                    <th class="px-6 py-3 text-left">Salary</th>
                                    <th class="px-6 py-3 text-left">Net Salary</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-color">
                                @forelse($report as $r)
                                    <tr class="hover:bg-card-bg/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['staff_id'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['name'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['designation'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['present'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['absent'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['leave'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $r['off_days'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">Rs {{ number_format($r['salary'], 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">Rs {{ number_format($r['net_salary'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-4 text-center text-gray-400">No salary report data found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Reports Section -->
            <section id="reports" class="section {{ $activeSection === 'reports' ? 'active' : 'hidden' }}">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Report Download</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-card-bg p-6 rounded-lg border border-border-color hover:bg-card-bg/50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-users text-4xl text-text-light mb-4"></i>
                                <h3 class="text-lg font-semibold text-white mb-2">Staff Report</h3>
                                <p class="text-text-secondary text-sm mb-4">Generate comprehensive staff reports</p>
                                <a href="{{ route('reports.staff') }}" class="btn-primary px-4 py-2 rounded-lg inline-block">Download</a>
                            </div>
                        </div>
                        <div class="bg-card-bg p-6 rounded-lg border border-border-color hover:bg-card-bg/50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-calendar-check text-4xl text-text-light mb-4"></i>
                                <h3 class="text-lg font-semibold text-white mb-2">Attendance Report</h3>
                                <p class="text-text-secondary text-sm mb-4">Monthly attendance summary reports</p>
                                <a href="{{ route('reports.attendance') }}" class="btn-primary px-4 py-2 rounded-lg inline-block">Download</a>
                            </div>
                        </div>
                        <div class="bg-card-bg p-6 rounded-lg border border-border-color hover:bg-card-bg/50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-receipt text-4xl text-text-light mb-4"></i>
                                <h3 class="text-lg font-semibold text-white mb-2">Salary Report</h3>
                                <p class="text-text-secondary text-sm mb-4">Monthly salary and deduction reports</p>
                                <a href="{{ route('reports.salary') }}" class="btn-primary px-4 py-2 rounded-lg inline-block">Download</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <script>
    // Profit-loss lazy load (guard if element missing)
    const plTab = document.querySelector('#profitloss-tab');
    if (plTab) {
        plTab.addEventListener('click', function () {
            fetch('/profit-loss-data')
                .then(r => r.text())
                .then(html => {
                    const target = document.querySelector('#profitloss');
                    if (!target) return;
                    target.innerHTML = html;
                    target.classList.add('show','active');
                })
                .catch(err => console.error(err));
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initializeSidebar();
        showSection('{{ $activeSection }}');
    });

    function initializeSidebar() {
        const sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;
        if (window.innerWidth <= 1024) sidebar.classList.add('hidden');
        else sidebar.classList.remove('hidden');
    }

    function showSection(sectionId) {
        document.querySelectorAll('.section').forEach(s => { s.classList.add('hidden'); s.classList.remove('active'); });
        document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active-section'));
        const navItem = document.getElementById('nav-' + sectionId);
        if (navItem) navItem.classList.add('active-section');
        const sec = document.getElementById(sectionId);
        if (sec) { sec.classList.remove('hidden'); sec.classList.add('active'); }

        if (sectionId === 'profit-loss') {
            document.querySelector('.sidebar')?.classList.add('hidden');
            document.querySelector('.main-content').style.marginLeft = '0';
        } else {
            if (window.innerWidth > 1024) {
                document.querySelector('.sidebar')?.classList.remove('hidden');
                document.querySelector('.main-content').style.marginLeft = '280px';
            }
        }
        if (window.innerWidth <= 1024) {
            document.querySelector('.sidebar')?.classList.add('hidden');
            document.querySelector('.main-content').style.marginLeft = '0';
        }
    }

    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) sidebar.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.sidebar');
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        if (window.innerWidth <= 1024 &&
            sidebar &&
            !sidebar.contains(event.target) &&
            !mobileMenuBtn.contains(event.target) &&
            !sidebar.classList.contains('hidden')) {
            sidebar.classList.add('hidden');
        }
    });

    window.addEventListener('resize', function() {
        const sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;
        if (window.innerWidth > 1024) sidebar.classList.remove('hidden');
        else sidebar.classList.add('hidden');
    });

    // Month quick select -> date range
    function setMonthRange(monthYear) {
        if (!monthYear) return;
        const [year, month] = monthYear.split('-');
        const firstDay = new Date(year, month - 1, 1);
        const lastDay = new Date(year, month, 0);
        const fromDate = firstDay.toISOString().split('T')[0];
        const toDate = lastDay.toISOString().split('T')[0];
        const fromInput = document.querySelector('input[name="from_date"]');
        const toInput = document.querySelector('input[name="to_date"]');
        if (fromInput) fromInput.value = fromDate;
        if (toInput) toInput.value = toDate;
    }
    window.setMonthRange = setMonthRange;

    // Staff modal
    function openOverlay(id, name, designation, image, salary) {
        const overlay = document.getElementById('staffOverlay');
        const slot = document.getElementById('staffOverlayContent');

        const salaryNum = Number(salary || 0);
        const salaryPretty = isNaN(salaryNum) ? (salary || '-') : salaryNum.toLocaleString();
        const imgHTML = image
            ? `<img src="${image}" alt="${name}" class="h-40 w-40 rounded-xl object-cover border border-border-color shadow-md" />`
            : `<div class="h-40 w-40 rounded-xl grid place-items-center bg-white/5 text-gray-400 border border-border-color">No Image</div>`;

        slot.innerHTML = `
            <div class="shrink-0">${imgHTML}</div>
            <div class="flex flex-col">
              <div>
                <h2 id="staffModalTitle" class="text-2xl font-semibold text-white leading-tight">${name}</h2>
                <p class="mt-1 text-sm text-gray-400">ID: ${id}</p>
              </div>
              <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-lg border border-white/10 bg-white/5 p-3">
                  <div class="text-xs uppercase tracking-wide text-gray-400">Designation</div>
                  <div class="mt-1 font-medium text-white">${designation || '-'}</div>
                </div>
                <div class="rounded-lg border border-white/10 bg-white/5 p-3">
                  <div class="text-xs uppercase tracking-wide text-gray-400">Salary</div>
                  <div class="mt-1 font-semibold text-white">Rs ${salaryPretty} PKR</div>
                </div>
              </div>
              <div class="mt-6 flex flex-wrap gap-3">
                <a href="/staff/${id}/edit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-700">
                  <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828L8.828 14H6v-2.828l7.586-7.586z"/></svg>
                  Edit
                </a>
                <form action="/staff/${id}" method="POST" class="inline" onsubmit="return confirm('Delete this staff?')">
                  <input type="hidden" name="_token" value="{{ csrf_token() }}">
                  <input type="hidden" name="_method" value="DELETE">
                  <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2 font-semibold text-white shadow-lg shadow-rose-600/20 hover:bg-rose-700">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M6 8h2v8H6V8zm6 0h2v8h-2V8z"/><path d="M4 6h12v2H4z"/><path d="M7 2h6v2H7z"/></svg>
                    Delete
                  </button>
                </form>
                <a href="/staff/${id}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                  <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586l-3.293-3.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
                  Verify Attendance
                </a>
              </div>
            </div>
        `;

        overlay.classList.remove('hidden');
        overlay.classList.add('flex');  // ensure centering
        document.body.style.overflow = 'hidden';
    }
    function closeOverlay() {
        const overlay = document.getElementById('staffOverlay');
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.style.overflow = '';
    }
    window.openOverlay = openOverlay;
    window.closeOverlay = closeOverlay;

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeOverlay(); });
    </script>
</body>
</html>
