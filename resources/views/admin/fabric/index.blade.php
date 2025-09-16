<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SmartMart Admin Dashboard - Profit Statement</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --primary-dark:#1a1a2e; --secondary-dark:#16213e; --accent-dark:#0f3460;
      --text-light:#1d1e4dff; --text-secondary:#cccccc;
      --card-bg:#24243bff; --border-color:#2a2a3e;
      --table-bg:#1e1e2f; --table-header:#293146ff;
    }
    body{
      font-family:'Inter',sans-serif;
      background:linear-gradient(135deg,var(--primary-dark),var(--secondary-dark));
      color:var(--text-secondary); min-height:100vh; overflow-x:hidden;
    }

    /* Cards */
    .dashboard-card{ background:var(--card-bg); border:1px solid var(--border-color);
      border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,.35);
      transition:.25s ease; }
    .dashboard-card:hover{ transform:translateY(-3px); box-shadow:0 18px 40px rgba(0,0,0,.45); }
    .stat-card{ border:1px solid var(--border-color); border-radius:14px;
      background:linear-gradient(135deg,var(--card-bg),var(--secondary-dark)); }

    /* Buttons */
    .btn{ display:inline-flex; align-items:center; gap:.5rem; border-radius:.8rem;
      padding:.6rem 1rem; font-weight:600; transition:.2s ease; border:1px solid transparent; }
    .btn-primary{ background:var(--text-light); color:#fff; box-shadow:0 10px 24px rgba(29,30,77,.25); }
    .btn-primary:hover{ background:#d43d51; transform:translateY(-1px); }
    .btn-secondary{ background:var(--accent-dark); color:#fff; }
    .btn-secondary:hover{ background:#0a2a4a; transform:translateY(-1px); }

    /* Tables */
    .table-wrap{ overflow-x:auto; -webkit-overflow-scrolling:touch; border:1px solid var(--border-color);
      border-radius:14px; }
    .table-wrap::-webkit-scrollbar{ height:10px; }
    .table-wrap::-webkit-scrollbar-track{ background:var(--card-bg); }
    .table-wrap::-webkit-scrollbar-thumb{ background:var(--text-light); border-radius:8px; }
    table{ width:100%; border-collapse:separate; border-spacing:0; min-width:980px;
      background:var(--card-bg); color:var(--text-secondary); }
    thead th{ position:sticky; top:0; z-index:5; background:var(--table-header); color:#fff;
      text-transform:uppercase; letter-spacing:.04em; font-size:.72rem; }
    th,td{ padding:.75rem 1rem; border-bottom:1px solid var(--border-color); }
    tbody tr:nth-child(odd){ background:rgba(255,255,255,.02); }
    tbody tr:hover{ background:rgba(233,69,96,.06); }

    /* Toasts (always above everything) */
    .toast-stack{ position:fixed; top:14px; right:14px; z-index:120; width:92vw; max-width:420px; }
    .flash-in{ animation:flashIn .25s ease; }
    @keyframes flashIn{ from{opacity:0; transform:translateY(-6px);} to{opacity:1; transform:translateY(0);} }

    /* Fancy heading underline */
    .title-underline:after{
      content:""; display:block; width:64px; height:3px; margin-top:8px;
      background:linear-gradient(90deg,var(--text-light),#d43d51); border-radius:999px;
    }

    /* Mobile tweaks */
    @media (max-width:640px){
      .btn{ padding:.55rem .9rem; border-radius:.7rem; }
    }
  </style>
</head>

<body>
  {{-- Global toasts --}}
  @if (session('success') || session('error') || $errors->any())
    <div class="toast-stack space-y-3">
      @if (session('success'))
        <div class="flash-in rounded-xl bg-green-600/95 text-white shadow-2xl ring-1 ring-white/10 p-4">
          <div class="flex items-start gap-3">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">✔</span>
            <div class="flex-1">
              <div class="font-semibold">Success</div>
              <div class="text-sm/5 opacity-90">{{ session('success') }}</div>
            </div>
            <button class="opacity-80 hover:opacity-100" onclick="this.parentElement.parentElement.remove()">✖</button>
          </div>
        </div>
      @endif
      @if (session('error'))
        <div class="flash-in rounded-xl bg-rose-600/95 text-white shadow-2xl ring-1 ring-white/10 p-4">
          <div class="flex items-start gap-3">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">!</span>
            <div class="flex-1">
              <div class="font-semibold">Error</div>
              <div class="text-sm/5 opacity-90">{{ session('error') }}</div>
            </div>
            <button class="opacity-80 hover:opacity-100" onclick="this.parentElement.parentElement.remove()">✖</button>
          </div>
        </div>
      @endif
      @if ($errors->any())
        <div class="flash-in rounded-xl bg-amber-600/95 text-white shadow-2xl ring-1 ring-white/10 p-4">
          <div class="flex items-start gap-3">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">!</span>
            <div class="flex-1">
              <div class="font-semibold">Validation</div>
              <ul class="text-sm/5 opacity-90 list-disc pl-5 mt-1">
                @foreach ($errors->all() as $e)
                  <li>{{ $e }}</li>
                @endforeach
              </ul>
            </div>
            <button class="opacity-80 hover:opacity-100" onclick="this.parentElement.parentElement.remove()">✖</button>
          </div>
        </div>
      @endif
    </div>
    <script>setTimeout(()=>document.querySelector('.toast-stack')?.remove(), 5000)</script>
  @endif

  <section id="profit-loss" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
      <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white title-underline">📈 Profit / Loss Statement</h2>
        <p class="text-xs sm:text-sm text-gray-400 mt-1">Track fabric orders, costs & totals at a glance.</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.fabric.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
      </div>
    </div>

    <!-- Summary cards (auto sums) -->
    @php
      $totalRows = isset($fabrics) ? $fabrics->count() : 0;
      $sumQty = isset($fabrics) ? $fabrics->sum('qty') : 0;
      $sumPanels = isset($fabrics) ? $fabrics->sum('total_panel') : 0;
      $sumAmount = isset($fabrics) ? $fabrics->sum('total_amount_unit5') : 0;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="stat-card p-5 text-white">
        <div class="text-sm opacity-80">Total Records</div>
        <div class="text-2xl font-bold mt-1">{{ number_format($totalRows) }}</div>
      </div>
      <div class="stat-card p-5 text-white">
        <div class="text-sm opacity-80">Total Quantity</div>
        <div class="text-2xl font-bold mt-1">{{ number_format($sumQty) }}</div>
      </div>
      <div class="stat-card p-5 text-white">
        <div class="text-sm opacity-80">Total Panels</div>
        <div class="text-2xl font-bold mt-1">{{ number_format($sumPanels) }}</div>
      </div>
      <div class="stat-card p-5 text-white">
        <div class="text-sm opacity-80">Total Amount</div>
        <div class="text-2xl font-bold mt-1">Rs {{ number_format($sumAmount,2) }}</div>
      </div>
    </div>

    <!-- Create form -->
    <div class="dashboard-card p-5 sm:p-6 mb-6">
      <h3 class="text-lg font-semibold text-white mb-4">Add New Entry</h3>

      <form action="{{ route('admin.fabric.store') }}" method="POST" class="bg-transparent">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
          <div>
            <label class="block text-white text-sm mb-2">WO#</label>
            <input type="text" name="wo_number" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" required>
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Qty</label>
            <input type="number" name="qty" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" required>
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Fabric</label>
            <input type="text" name="fabric_desc" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" required>
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Color</label>
            <input type="text" name="color" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" required>
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Category</label>
            <input type="text" name="category" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Description</label>
            <input type="text" name="description" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Design Stitch</label>
            <input type="text" name="design_stitch" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Per Yd / Panel</label>
            <input type="text" name="per_yd_panel" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Rate</label>
            <input type="number" step="0.01" name="rate" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Total Panel</label>
            <input type="number" name="total_panel" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Delivery Date</label>
            <input type="date" name="delivery_date" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Gate Pass #</label>
            <input type="text" name="gate_pass" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
          <div>
            <label class="block text-white text-sm mb-2">Type</label>
            <input type="text" name="type" class="w-full px-4 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
          </div>
        </div>

        <div class="mt-5">
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> Save & Calculate
          </button>
        </div>
      </form>
    </div>

    <!-- List/Table -->
    <div class="dashboard-card p-5 sm:p-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-white">Statement Details</h3>
        <div class="text-sm text-gray-400">Showing {{ number_format($totalRows) }} record(s)</div>
      </div>

      <!-- Mobile Card View -->
      <div class="grid sm:hidden gap-3">
        @forelse($fabrics as $f)
          <div class="rounded-xl border border-border-color bg-white/5 p-4">
            <div class="flex items-center justify-between">
              <div class="text-white font-semibold">WO: {{ $f->wo_number }}</div>
              <span class="text-xs px-2 py-1 rounded bg-text-light text-white">Qty: {{ $f->qty }}</span>
            </div>
            <div class="mt-2 text-sm grid grid-cols-2 gap-y-1 gap-x-3">
              <div class="text-gray-400">Fabric</div><div class="text-white">{{ $f->fabric_desc }}</div>
              <div class="text-gray-400">Color</div><div class="text-white">{{ $f->color }}</div>
              <div class="text-gray-400">Rate</div><div class="text-white">{{ $f->rate }}</div>
              <div class="text-gray-400">Amount</div><div class="text-white">{{ $f->total_amount_unit5 }}</div>
              <div class="text-gray-400">Delivery</div><div class="text-white">{{ $f->delivery_date }}</div>
            </div>
          </div>
        @empty
          <div class="text-center text-gray-400">No fabrics found.</div>
        @endforelse
      </div>

      <!-- Desktop Table -->
      <div class="table-wrap hidden sm:block">
        <table>
          <thead>
            <tr>
              <th class="text-left">WO#</th>
              <th class="text-left">Qty</th>
              <th class="text-left">Fabric</th>
              <th class="text-left">Color</th>
              <th class="text-left">Category</th>
              <th class="text-left">Description</th>
              <th class="text-left">Design Stitch</th>
              <th class="text-left whitespace-nowrap">Per Yd/Panel</th>
              <th class="text-left">Rate</th>
              <th class="text-left whitespace-nowrap">Total Amount</th>
              <th class="text-left">Total Panel</th>
              <th class="text-left">Delivery Date</th>
              <th class="text-left">Gate Pass #</th>
              <th class="text-left">Type</th>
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
                <td class="max-w-xs truncate" title="{{ $fabric->description }}">{{ $fabric->description }}</td>
                <td>{{ $fabric->design_stitch }}</td>
                <td>{{ $fabric->per_yd_panel }}</td>
                <td>{{ $fabric->rate }}</td>
                <td>{{ $fabric->total_amount_unit5 }}</td>
                <td>{{ $fabric->total_panel }}</td>
                <td>{{ $fabric->delivery_date }}</td>
                <td>{{ $fabric->gate_pass }}</td>
                <td>{{ $fabric->type }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="14" class="text-center py-5 text-gray-400">No fabrics found.</td>
              </tr>
            @endforelse
          </tbody>
          @if($totalRows > 0)
          <tfoot>
            <tr>
              <td class="font-semibold text-white">Totals</td>
              <td class="font-semibold text-white">{{ number_format($sumQty) }}</td>
              <td colspan="7"></td>
              <td class="font-semibold text-white">Rs {{ number_format($sumAmount,2) }}</td>
              <td class="font-semibold text-white">{{ number_format($sumPanels) }}</td>
              <td colspan="3"></td>
            </tr>
          </tfoot>
          @endif
        </table>
      </div>
    </div>
  </section>

  <script>
    // if the parent layout has a sidebar, this won’t error:
    function toggleSidebar(){
      const sb = document.querySelector('.sidebar');
      if(sb){ sb.classList.toggle('hidden'); }
    }
  </script>
</body>
</html>
