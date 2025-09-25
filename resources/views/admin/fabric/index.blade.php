<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>StockX Admin Dashboard - Profit Statement</title>
  <script src='https://cdn.tailwindcss.com'></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
      --welcome-bg: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      --welcome-accent: #f87171;
    }
  
    ::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }
  
    ::-webkit-scrollbar-track {
      background: var(--darker);
      border-radius: 5px;
    }
  
    ::-webkit-scrollbar-thumb {
      background: var(--text-muted);
      border-radius: 5px;
    }
  
    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary);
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
  
    .welcome-section {
      background: var(--welcome-bg);
      padding: 2.5rem 1rem;
      border-bottom: 1px solid var(--border-color);
      position: relative;
      overflow: hidden;
    }
  
    .welcome-section::before {
      content: "";
      position: absolute;
      top: -50px;
      right: -50px;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: var(--welcome-accent);
      opacity: 0.1;
      z-index: 0;
    }
  
    .welcome-content {
      position: relative;
      z-index: 1;
    }
  
    .welcome-title {
      font-size: 2.5rem;
      font-weight: 800;
      color: white;
      margin-bottom: 0.5rem;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
  
    .welcome-subtitle {
      color: var(--text-secondary);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
    }
  
    .welcome-icon {
      color: var(--welcome-accent);
      font-size: 3rem;
      margin-bottom: 1rem;
      filter: drop-shadow(0 0 8px rgba(248, 113, 113, 0.4));
    }
  
    .dashboard-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      transition: 0.25s ease;
      margin-bottom: 1.5rem;
      overflow: hidden;
    }
  
    .dashboard-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
    }
  
    .stat-card {
      border: 1px solid var(--border-color);
      border-radius: 14px;
      background: linear-gradient(135deg, var(--card-bg), var(--secondary-dark));
      padding: 1.5rem;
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
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
  
    .stat-card p {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-primary);
    }
  
    .stat-icon {
      font-size: 1.2rem;
      color: var(--primary);
    }
  
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-weight: 600;
      border-radius: 0.75rem;
      padding: 0.75rem 1.25rem;
      border: 1px solid transparent;
      transition: all 0.2s ease;
      text-decoration: none;
      cursor: pointer;
      font-size: 0.95rem;
    }
  
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
    }
  
    .btn-primary:hover {
      background: linear-gradient(135deg, var(--primary-dark), #004090);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 102, 204, 0.4);
    }
  
    .btn-secondary {
      background: var(--secondary);
      color: #fff;
    }
  
    .btn-secondary:hover {
      background: var(--secondary-dark);
      transform: translateY(-2px);
    }
  
    .btn-danger {
      background: var(--danger);
      color: #fff;
    }
  
    .btn-danger:hover {
      background: #dc2626;
    }
  
    .form-control {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid var(--border-color);
      color: var(--text-primary) !important;
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      width: 100%;
      transition: all 0.2s ease;
    }
  
    .form-control:focus {
      background: rgba(255, 255, 255, 0.08);
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.2);
      outline: none;
    }
  
    .form-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text-primary);
      margin-bottom: 0.5rem;
    }
  
    .form-group {
      margin-bottom: 1rem;
    }
  
    .form-section-title {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
  
    .table-wrap {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      border: 1px solid var(--border-color);
      border-radius: 14px;
    }
  
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      min-width: 980px;
      background: var(--card-bg);
      color: var(--text-secondary);
    }
  
    thead th {
      position: sticky;
      top: 0;
      z-index: 5;
      background: var(--table-header);
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      font-size: 0.72rem;
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--border-color);
      font-weight: 600;
    }
  
    th,
    td {
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--border-color);
    }
  
    tbody tr:nth-child(odd) {
      background: rgba(255, 255, 255, 0.02);
    }
  
    tbody tr:hover {
      background: rgba(0, 102, 204, 0.06);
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
  
    .search-container {
      position: relative;
    }
  
    .search-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
    }
  
    .search-input {
      padding-left: 2.5rem !important;
    }
  
    @media (min-width: 1024px) {
      .chart-canvas {
        height: 300px;
      }
    }
  
    @media (max-width: 768px) {
      .welcome-title {
        font-size: 1.75rem;
      }
  
      .welcome-subtitle {
        font-size: 0.95rem;
      }
  
      .dashboard-card {
        padding: 1rem;
      }
  
      .stat-card {
        padding: 1rem;
      }
  
      .stat-card p {
        font-size: 1.5rem;
      }
  
      table {
        font-size: 0.75rem;
      }
  
      th,
      td {
        padding: 0.5rem;
      }
  
      .btn {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
      }
  
      .chart-canvas {
        height: 220px;
      }
    }
  
    @media (max-width: 480px) {
      .welcome-title {
        font-size: 1.5rem;
      }
  
      .welcome-subtitle {
        font-size: 0.85rem;
      }
  
      .grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-3.xl\:grid-cols-4 {
        grid-template-columns: 1fr;
      }
  
      .form-control {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
      }
  
      .form-label {
        font-size: 0.8rem;
      }
  
      .btn {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
      }
  
      .dashboard-card {
        border-radius: 0.75rem;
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
  
    .form-group-wrapper {
      background: rgba(255, 255, 255, 0.02);
      border-radius: 12px;
      padding: 1rem;
      margin-bottom: 1rem;
      border: 1px solid rgba(255, 255, 255, 0.05);
    }
  
    .form-group-title {
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
  </style>
  </head>
  
  <body>
    <section class="welcome-section">
      <div class="container">
        <div class="welcome-content text-center">
          <div class="welcome-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <h1 class="welcome-title">StockX Admin Dashboard</h1>
          <p class="welcome-subtitle mx-auto">Welcome back! Manage your fabric orders, track costs, and generate
            profit/loss statements with ease.</p>
        </div>
      </div>
    </section>
    <section id="profit-loss" class="container py-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-white flex items-center gap-2">
            <i class="fas fa-chart-line text-primary"></i> Profit / Loss Statement
          </h2>
          <p class="text-xs sm:text-sm text-gray-400 mt-1">Track fabric orders, costs & totals at a glance.</p>
          </div>
          <div class="flex flex-wrap gap-2">
          <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
          </a>
          </div>
          </div>
          
          @if(session('success'))
            <div class="mb-4 p-4 bg-green-600 text-white rounded-lg border border-green-500">
              <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span>{{ session('success') }}</span>
              </div>
            </div>
          @endif
          
          @if(session('error'))
            <div class="mb-4 p-4 bg-red-600 text-white rounded-lg border border-red-500">
              <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span>{{ session('error') }}</span>
              </div>
            </div>
          @endif
    
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card fade-in">
          <h3><i class="fas fa-database stat-icon"></i> Total Records</h3>
          <p>{{ number_format($totalRows) }}</p>
        </div>
        <div class="stat-card fade-in" style="animation-delay: 0.1s">
          <h3><i class="fas fa-cubes stat-icon"></i> Total Quantity</h3>
          <p>{{ number_format($sumQty) }}</p>
        </div>
        <div class="stat-card fade-in" style="animation-delay: 0.2s">
          <h3><i class="fas fa-th-large stat-icon"></i> Total Panels</h3>
          <p>{{ number_format($sumPanels) }}</p>
        </div>
        <div class="stat-card fade-in" style="animation-delay: 0.3s">
          <h3><i class="fas fa-money-bill-wave stat-icon"></i> Total Amount</h3>
          <p>Rs {{ number_format($sumAmount, 2) }}</p>
        </div>
        </div>
        
      <div class="dashboard-card p-5 sm:p-6 mb-6 fade-in" style="animation-delay: 0.4s">
        <h3 class="form-section-title">
          <i class="fas fa-plus-circle"></i> Add New Entry
        </h3>
        <form action="{{ route('admin.fabric.store') }}" method="POST">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <div class="form-group">
              <label class="form-label"><i class="fas fa-hashtag mr-1"></i> WO#</label>
              <input type="text" name="wo_number" required class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-sort-numeric-up mr-1"></i> Qty</label>
              <input type="number" name="qty" id="qty" required class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-tshirt mr-1"></i> Fabric</label>
              <input type="text" name="fabric_desc" required class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-palette mr-1"></i> Color</label>
              <input type="text" name="color" required class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-tags mr-1"></i> Category</label>
              <select name="category" class="form-control">
                <option value="fnbridal">FN Bridal</option>
                <option value="fnpret">FN Pret</option>
                <option value="hnpret">HN Pret</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-info-circle mr-1"></i> Description</label>
              <input type="text" name="description" id="description" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-draw-polygon mr-1"></i> Design Stitch</label>
              <input type="text" name="design_stitch" id="design_stitch" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-ruler-combined mr-1"></i> Per Yd / Panel</label>
              <input type="text" name="per_yd_panel" id="per_yd_panel" readonly class="form-control"
                style="background: rgba(255, 255, 255, 0.03);">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-money-bill mr-1"></i> Rate</label>
              <input type="number" step="0.01" name="rate" id="rate" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-th mr-1"></i> Total Panel</label>
              <input type="number" name="total_panel" id="total_panel" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-calculator mr-1"></i> Total Amount</label>
              <input type="text" name="total_amount_unit5" id="total_amount" readonly class="form-control"
                style="background: rgba(255, 255, 255, 0.03);">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-calendar-day mr-1"></i> Delivery Date</label>
              <input type="date" name="delivery_date" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-ticket-alt mr-1"></i> Gate Pass #</label>
              <input type="text" name="gate_pass" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label"><i class="fas fa-cogs mr-1"></i> Type</label>
              <select name="type" id="type" class="form-control">
                <option value="">Select Type</option>
                <option value="panelwork">Panel Work</option>
                <option value="sheetwork">Sheet Work</option>
                <option value="alternate">Alternate</option>
              </select>
            </div>
            </div>
            <div class="mt-5">
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Save & Calculate
              </button>
            </div>
            </form>
            </div>
            <div class="dashboard-card p-5 sm:p-6 fade-in" style="animation-delay: 0.6s">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
          <div>
            <h3 class="text-lg font-semibold text-white mb-2 sm:mb-0 flex items-center gap-2">
              <i class="fas fa-table"></i> Statement Details
            </h3>
            @if($filterInfo)
              <div class="text-xs text-gray-400 mt-1">
                <i class="fas fa-filter mr-1"></i> {{ $filterInfo }}
              </div>
            @endif
          </div>
          <div class="text-sm text-gray-400">
            Showing {{ number_format($totalRows) }} record(s)
            @if($monthName)
              for {{ $monthName }}
            @endif
          </div>
        </div>
              <div class="mb-4">
                <form method="GET" action="{{ route('admin.fabric.index') }}" class="flex flex-col sm:flex-row gap-3">
                  <div class="flex-1">
                    <label class="form-label">Search by WO#</label>
                    <div class="flex gap-2">
                      <div class="search-container flex-1">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Enter WO# to search"
                          class="form-control search-input">
                      </div>
                      <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                      </button>
                    </div>
                  </div>

                  <div class="flex-1">
                    <label class="form-label">Filter by Month</label>
                    <div class="flex gap-2">
                      <select name="month" class="form-control">
                        <option value="">All Months</option>
                        <option value="01" {{ request('month') == '01' ? 'selected' : '' }}>January</option>
                        <option value="02" {{ request('month') == '02' ? 'selected' : '' }}>February</option>
                        <option value="03" {{ request('month') == '03' ? 'selected' : '' }}>March</option>
                        <option value="04" {{ request('month') == '04' ? 'selected' : '' }}>April</option>
                        <option value="05" {{ request('month') == '05' ? 'selected' : '' }}>May</option>
                        <option value="06" {{ request('month') == '06' ? 'selected' : '' }}>June</option>
                        <option value="07" {{ request('month') == '07' ? 'selected' : '' }}>July</option>
                        <option value="08" {{ request('month') == '08' ? 'selected' : '' }}>August</option>
                        <option value="09" {{ request('month') == '09' ? 'selected' : '' }}>September</option>
                        <option value="10" {{ request('month') == '10' ? 'selected' : '' }}>October</option>
                        <option value="11" {{ request('month') == '11' ? 'selected' : '' }}>November</option>
                        <option value="12" {{ request('month') == '12' ? 'selected' : '' }}>December</option>
                      </select>
                      <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i>
                      </button>
                    </div>
                  </div>

                  @if(request('search') || request('month'))
                    <div class="flex items-end">
                      <a href="{{ route('admin.fabric.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Clear All
                      </a>
                    </div>
                  @endif
                </form>
              </div>
              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>WO#</th>
                      <th>Qty</th>
                      <th>Fabric</th>
                      <th>Color</th>
                      <th>Category</th>
                      <th>Description</th>
                      <th>Design Stitch</th>
                      <th>Per Yd/Panel</th>
                      <th>Rate</th>
                      <th>Total Amount</th>
                      <th>Total Panel</th>
                      <th>Delivery Date</th>
                      <th>Gate Pass #</th>
                      <th>Type</th>
                      <th>Actions</th>
                      </tr>
                      </thead>
                      <tbody>
                        @forelse($fabrics as $fabric)
                          <tr>
                            <td>{{ $fabric->wo_number }}</td>
                            <td>{{ $fabric->qty }}</td>
                            <td>{{ $fabric->fabric_desc }}</td>
                            <td>{{ $fabric->color }}</td>
                            <td>{{ $fabric->category }}</td>
                            <td>{{ $fabric->description }}</td>
                            <td>{{ $fabric->design_stitch }}</td>
                            <td>{{ $fabric->per_yd_panel }}</td>
                            <td>{{ $fabric->rate }}</td>
                            <td>{{ $fabric->total_amount_unit5 }}</td>
                            <td>{{ $fabric->total_panel }}</td>
                            <td>{{ $fabric->delivery_date }}</td>
                            <td>{{ $fabric->gate_pass }}</td>
                            <td>{{ ucfirst($fabric->type) }}</td>
                            <td>
                              <form action="{{ route('admin.fabric.destroy', $fabric->id) }}" method="POST" style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this fabric record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                  <i class="fas fa-trash"></i> Delete
                                </button>
                              </form>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="15" class="text-center py-5 text-gray-400">
                              <i class="fas fa-inbox text-3xl mb-2 block"></i>
                              No fabrics found.
                            </td>
                          </tr>
                        @endforelse
                      </tbody>
                </table>
                </div>
                </div>
                </section>
                
                <script>
      document.addEventListener("DOMContentLoaded", () => {
        const desc = document.getElementById("description");
        const type = document.getElementById("type");
        const design = document.getElementById("design_stitch");
        const qty = document.getElementById("qty");
        const totalPanel = document.getElementById("total_panel");
        const rate = document.getElementById("rate");
        const perYdPanel = document.getElementById("per_yd_panel");
        const totalAmount = document.getElementById("total_amount");

        function calculatePerYdPanel(d, t, stitch, r) {
          let per = 0;
          let nt = t.trim().toLowerCase().replace(/\s|_/g, '');
          let dn = d.trim().toLowerCase();

          if (nt === "alternate") {
            if (["front", "back"].includes(dn)) {
              per = (stitch / 1000) * 1.8 * r;
            } else if (["12 heads", "sleeve", "left panel", "right panel"].includes(dn)) {
              per = (stitch / 1000) * 1.5 * r;
            } else {
              per = (stitch / 1000) * 1.5 * r;
            }
          } else if (nt === "panelwork") {
            if (["front", "back", "sleeve", "left panel", "right panel", "trouser"].includes(dn)) {
              per = (stitch / 1000) * 2.5 * r;
            }
          } else if (nt === "sheetwork") {
            per = (stitch / 1000) * 2.77 * r;
          }
          return per;
        }

        function recalc() {
          let d = desc.value || "";
          let t = type.value || "";
          let stitch = parseFloat(design.value) || 0;
          let r = parseFloat(rate.value) || 0;

          let per = calculatePerYdPanel(d, t, stitch, r);
          perYdPanel.value = per.toFixed(2);

          let q = parseFloat(qty.value) || 0;
          let p = parseFloat(totalPanel.value) || 0;
          let nt = t.trim().toLowerCase().replace(/\s|_/g, '');

          let total = 0;
          if (nt === "sheetwork") {
            total = per * q;
          } else if (["alternate", "panelwork"].includes(nt)) {
            total = per * p;
          } else {
            total = per * q;
          }

          totalAmount.value = total.toFixed(2);
        }

        [desc, type, design, qty, totalPanel, rate].forEach(el => el.addEventListener("input", recalc));
      });
    </script>
    </body>
    
    </html>