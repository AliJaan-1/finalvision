﻿<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>StockX Admin Dashboard</title>

  <script src='https://cdn.tailwindcss.com'></script>
  <script src='https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js'></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --sidebar-w: 280px;
      --gap-x: 16px;
      --primary:#0066cc; --primary-dark:#0052a3;
      --secondary:#1a365d; --secondary-dark:#0f2749;
      --accent:#f5f5f5; --dark:#0d1117; --darker:#020617;
      --card-bg:rgba(26,26,26,.95); --border-color:rgba(255,255,255,.1);
      --table-bg:#1e1e2f; --table-header:#293146ff;
      --text-primary:#ffffff; --text-secondary:#e0e0e0; --text-muted:#a0a0a0;
      --success:#10b981; --warning:#f59e0b; --danger:#ef4444; --info:#3b82f6;
    }
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:radial-gradient(ellipse at bottom,#0a0a0a 0%,#000 100%);color:var(--text-secondary);overflow-x:hidden;min-height:100vh}

    html, body, .main-content{
      scrollbar-width: thin;
      scrollbar-color: #333 var(--darker);
    }
    html::-webkit-scrollbar, body::-webkit-scrollbar, .main-content::-webkit-scrollbar{ width:10px; height:10px; }
    html::-webkit-scrollbar-track, body::-webkit-scrollbar-track, .main-content::-webkit-scrollbar-track{ background:var(--card-bg); }
    html::-webkit-scrollbar-thumb, body::-webkit-scrollbar-thumb, .main-content::-webkit-scrollbar-thumb{ background:#333; border-radius:8px; }
    html::-webkit-scrollbar-thumb:hover, body::-webkit-scrollbar-thumb:hover, .main-content::-webkit-scrollbar-thumb:hover{ background:#555; }

    .sidebar{
      background:var(--card-bg); border-right:1px solid var(--border-color);
      transition:all .3s ease; overflow-y:auto; scrollbar-width:thin;
      scrollbar-color:var(--primary) var(--card-bg);
      position:fixed; top:0; left:0; width:var(--sidebar-w); height:100vh;
      z-index:100; box-shadow:2px 0 10px rgba(0,0,0,.3);
        scrollbar-color: #333 #0a0a0a;
    }
    .sidebar::-webkit-scrollbar{width:8px;display:none;
     background: #0a0a0a;}
    .sidebar:hover::-webkit-scrollbar{display:block}
    .sidebar::-webkit-scrollbar-track{background:var(--card-bg)}
    .sidebar::-webkit-scrollbar-thumb{background:var(--primary);border-radius:4px;background: #333;}
    .sidebar::-webkit-scrollbar-thumb:hover{background:var(--primary-dark);background: #555;}
    .sidebar-header{padding:1.5rem;border-bottom:1px solid var(--border-color)}

    .nav-item{transition:all .2s ease;border-radius:8px;margin:4px 8px;padding:12px 16px;display:flex;align-items:center;cursor:pointer;color:var(--text-secondary)}
    .nav-item:hover{transform:translateX(5px);background:rgba(0,102,204,.1);color:var(--text-primary)}
    .nav-item.no-hover{cursor:default}
    .nav-item.no-hover:hover{background:transparent !important;color:var(--text-secondary) !important;transform:none !important}
    .nav-item.active-section{background:linear-gradient(90deg,var(--primary),var(--primary-dark));color:#fff;box-shadow:0 4px 15px rgba(0,102,204,.3);transform:translateX(5px)}
    .nav-item i{margin-right:12px;font-size:1.1rem;width:20px;text-align:center}
    .nav-text{font-weight:500;font-size:.95rem}

    
    header{
          background:var(--card-bg);
      backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px);
      border-bottom:1px solid var(--border-color);
      position:fixed; top:0; left:0; right:0; height:80px;
      z-index:110; box-shadow:0 4px 20px rgba(0,0,0,.2);
      transition:left .3s ease, width .3s ease;
      border-radius:12px; overflow:hidden;
    }
    
    @media (min-width:1025px){
      header{ left:calc(var(--sidebar-w) + var(--gap-x)); right:var(--gap-x); width:auto; }
    }


    .main-content{
      transition:all .3s ease; margin-left:0; width:100%;
      min-height:100vh; padding-top:80px; display:flex; flex-direction:column;
    }
    @media (min-width:1025px){
      .main-content{ margin-left:var(--sidebar-w); width:calc(100% - var(--sidebar-w)); }
    }

    .dashboard-card{background:var(--card-bg);border:1px solid var(--border-color);box-shadow:0 10px 30px rgba(0,0,0,.3);transition:all .3s;border-radius:16px;overflow:hidden;margin-bottom:1.5rem}
    .dashboard-card:hover{transform:translateY(-5px);box-shadow:0 20px 40px rgba(0,0,0,.4)}
    .stat-card{background:linear-gradient(135deg,var(--card-bg) 0%,var(--secondary-dark) 100%);border:1px solid var(--border-color);border-radius:16px;padding:1.5rem;transition:all .3s;position:relative;overflow:hidden;height:100%}
    .stat-card::before{content:'';position:absolute;top:0;right:0;width:100px;height:100px;background:rgba(255,255,255,.05);border-radius:50%;transform:translate(30px,-30px)}
    .stat-card h3{font-size:.95rem;font-weight:600;color:var(--text-muted);margin-bottom:.5rem}
    .stat-card p{font-size:1.75rem;font-weight:700;color:var(--text-primary)}

    .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;font-weight:600;border-radius:.75rem;padding:.625rem 1rem;border:1px solid transparent;transition:all .2s;text-decoration:none;cursor:pointer;white-space:nowrap}
    .btn-primary{background:var(--primary);color:#fff;box-shadow:0 4px 15px rgba(0,102,204,.3)}
    .btn-primary:hover{background:var(--primary-dark);transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,102,204,.4)}
    .btn-secondary{background:var(--secondary);color:#fff}
    .btn-secondary:hover{background:var(--secondary-dark);transform:translateY(-2px)}
    .btn-danger{background:var(--danger);color:#fff}.btn-danger:hover{background:#dc2626}
    .btn-logout{background:transparent;color:var(--text-secondary);border:1px solid var(--border-color)}
    .btn-logout:hover,.btn-logout:focus{background:var(--danger);color:#fff;border-color:var(--danger)}
    .btn-logout:active{background:#dc2626;color:#fff;border-color:#dc2626}
    .btn-success{background:var(--success);color:#fff}.btn-success:hover{background:#059669}
    .btn-outline{background:transparent;color:var(--primary);border-color:var(--primary)} .btn-outline:hover{background:rgba(0,102,204,.1)}

    .table-container{background:var(--card-bg);border:1px solid var(--border-color);border-radius:12px;overflow:hidden}
    .table-header{background:var(--table-header);color:#fff}
    .table-responsive{overflow-x:auto;-webkit-overflow-scrolling:touch}
    table{width:100%;border-collapse:separate;border-spacing:0;background:var(--card-bg);color:var(--text-secondary)}
    thead th{position:sticky;top:0;z-index:5;background:var(--table-header);color:#fff;border-bottom:1px solid var(--border-color);text-transform:uppercase;letter-spacing:.04em;font-size:.72rem;font-weight:600;padding:.75rem 1rem;text-align:left}
    th,td{padding:.75rem 1rem;border-bottom:1px solid var(--border-color)}
    tbody tr:nth-child(odd){background:rgba(255,255,255,.02)}
    tbody tr:hover{background:rgba(0,102,204,.06)}

    .form-input{background:rgba(255,255,255,.08);border:1px solid var(--border-color);color:var(--text-primary);border-radius:.5rem;padding:.625rem .875rem;width:100%;transition:all .2s}
    .form-input:focus{background:rgba(255,255,255,.12);border-color:var(--primary);box-shadow:0 0 0 3px rgba(0,102,204,.2);outline:none}
    .form-label{display:block;font-size:.875rem;font-weight:500;color:var(--text-primary);margin-bottom:.5rem}

    .badge{display:inline-flex;align-items:center;padding:.25rem .5rem;border-radius:999px;font-size:.75rem;font-weight:600}
    .badge-success{background:rgba(16,185,129,.2);color:#10b981}
    .badge-warning{background:rgba(245,158,11,.2);color:#f59e0b}
    .badge-danger{background:rgba(239,68,68,.2);color:#ef4444}
    .badge-info{background:rgba(59,130,246,.2);color:#3b82f6}

    .mobile-menu-btn{display:none;background:var(--primary);color:#fff;border:none;padding:8px 12px;border-radius:6px;cursor:pointer}

    .fade-in{animation:fadeIn .5s ease-in}
    @keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
    .section{display:none;width:100%;flex:1}
    .section.active{display:block;animation:fadeIn .5s ease-in}
    .section.hidden{display:none!important}

    .text-primary{color:var(--primary)} .text-success{color:var(--success)}
    .text-warning{color:var(--warning)} .text-danger{color:var(--danger)}
    .text-info{color:var(--info)} .text-muted{color:var(--text-muted)}
    .bg-primary{background-color:var(--primary)} .bg-success{background-color:var(--success)}
    .bg-warning{background-color:var(--warning)} .bg-danger{background-color:var(--danger)} .bg-info{background-color:var(--info)}

    @media (max-width:1024px){
      .sidebar{transform:translateX(-100%);box-shadow:2px 0 15px rgba(0,0,0,.5)}
      .sidebar:not(.hidden){transform:translateX(0)}
      .mobile-menu-btn{display:block}
      .main-content{margin-left:0;width:100%}
      header{left:0;width:100%}
    }
    @media (max-width:768px){
      .stat-card{padding:1.25rem} .stat-card h3{font-size:.875rem} .stat-card p{font-size:1.5rem}
      .dashboard-card{padding:1rem} th,td{padding:.5rem;font-size:.875rem}
      header{height:70px} .main-content{padding-top:70px}
    }
    @media (max-width:640px){
      .table-responsive{margin:0 -1rem;padding:0 1rem} table{min-width:640px}
      th,td{padding:.55rem .625rem;font-size:.85rem}
      .stat-card{margin-bottom:1rem}
      header{height:60px} .main-content{padding-top:60px}
      .dashboard-card{padding:0.75rem}
    }

    .flash-stack{position:fixed;top:1rem;right:1rem;z-index:120;display:flex;flex-direction:column;gap:.75rem;width:92vw;max-width:24rem}
    .flash-message{border-radius:.75rem;padding:1rem;box-shadow:0 10px 25px rgba(0,0,0,.2);animation:slideIn .3s ease-out}
    @keyframes slideIn{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
    .flash-success{background:rgba(16,185,129,.9);color:#fff}
    .flash-error{background:rgba(239,68,68,.9);color:#fff}
    .flash-warning{background:rgba(245,158,11,.9);color:#fff}

    /* Improved Modal Styles */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(8px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      padding: 1rem;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }
    
    .modal-overlay.active {
      opacity: 1;
      visibility: visible;
    }
    
    .modal-content {
      background: linear-gradient(145deg, var(--card-bg), rgba(26, 26, 26, 0.8));
      border: 1px solid var(--border-color);
      border-radius: 1rem;
      width: 100%;
      max-width: 500px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
      transform: scale(0.9);
      transition: transform 0.3s ease;
    }
    
    .modal-overlay.active .modal-content {
      transform: scale(1);
    }
    
    .modal-header {
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(0, 102, 204, 0.1);
      border-radius: 1rem 1rem 0 0;
    }
    
    .modal-body {
      padding: 1.5rem;
      color: var(--text-secondary);
    }
    
    .modal-close {
      background: rgba(255, 255, 255, 0.1);
      border: none;
      color: var(--text-muted);
      font-size: 1.5rem;
      cursor: pointer;
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
    }
    
    .modal-close:hover {
      background: rgba(255, 255, 255, 0.2);
      color: var(--text-primary);
      transform: rotate(90deg);
    }
    
    .modal-title {
      color: #ffffff;
      font-size: 1.25rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .modal-title i {
      color: var(--primary);
    }
    
    /* Modal content styling */
    .modal-profile-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--primary);
      box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
    }
    
    .modal-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin: 1.5rem 0;
    }
    
    .modal-info-item {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 0.75rem;
      padding: 1rem;
      border: 1px solid var(--border-color);
      transition: all 0.2s;
    }
    
    .modal-info-item:hover {
      background: rgba(255, 255, 255, 0.08);
      transform: translateY(-3px);
    }
    
    .modal-info-label {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted);
      margin-bottom: 0.25rem;
    }
    
    .modal-info-value {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-primary);
    }
    
    .modal-actions {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-top: 1.5rem;
      flex-wrap: wrap;
    }
    
    .modal-btn {
      padding: 0.625rem 1.25rem;
      border-radius: 0.5rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s;
    }
    
    /* Prevent body scroll when modal is open */
    body.modal-open {
      overflow: hidden;
    }
    
    h1, h2, h3, h4, h5, h6 {
      color: var(--text-primary);
      font-weight: 600;
    }
    
    p, span, div, td, th {
      color: var(--text-secondary);
    }
    
    .text-white {
      color: #ffffff !important;
    }
    
    .text-light {
      color: #e0e0e0 !important;
    }
    
    input[type="text"], 
    input[type="number"], 
    input[type="date"], 
    input[type="file"], 
    select, 
    textarea {
      color: var(--text-primary) !important;
      background-color: rgba(255, 255, 255, 0.1) !important;
      border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
    
    input[type="text"]:focus, 
    input[type="number"]:focus, 
    input[type="date"]:focus, 
    input[type="file"]:focus, 
    select:focus, 
    textarea:focus {
      background-color: #363333ff !important;
      border-color: var(--primary) !important;
      box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.3) !important;
      outline: none !important;
    }
    
    table {
      color: var(--text-secondary) !important;
    }
    
    th {
      color: #ffffff !important;
      font-weight: 600 !important;
    }
    
    td {
      color: var(--text-secondary) !important;
    }
    
    .btn {
      font-weight: 600 !important;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }
    
    .dashboard-card, .stat-card {
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
    }
    
    .nav-item {
      color: var(--text-secondary) !important;
    }
    
    .nav-item:hover {
      color: var(--text-primary) !important;
    }
    
    .nav-item.active-section {
      color: #ffffff !important;
    }
    
    header h1, header p {
      color: #ffffff !important;
    }
    
    .flash-message {
      color: #ffffff !important;
      font-weight: 500 !important;
    }
    
    .modal-header h3 {
      color: #ffffff !important;
    }
    
    .modal-body {
      color: var(--text-secondary) !important;
    }
    
    .badge {
      font-weight: 600 !important;
    }
    
    .stat-card h3 {
      color: var(--text-muted) !important;
    }
    
    .stat-card p {
      color: var(--text-primary) !important;
    }
    
    .form-label {
      color: var(--text-primary) !important;
      font-weight: 500 !important;
    }
    
    @media (max-width: 768px) {
      .stat-card h3 {
        font-size: 0.9rem !important;
      }
      
      .stat-card p {
        font-size: 1.4rem !important;
      }
      
      h2 {
        font-size: 1.5rem !important;
      }
      
      .btn {
        padding: 0.5rem 0.75rem !important;
        font-size: 0.9rem !important;
      }
    }
    
    @media (max-width: 640px) {
      .stat-card h3 {
        font-size: 0.85rem !important;
      }
      
      .stat-card p {
        font-size: 1.3rem !important;
      }
      
      h2 {
        font-size: 1.3rem !important;
      }
      
      .btn {
        padding: 0.4rem 0.6rem !important;
        font-size: 0.85rem !important;
      }
      
      .dashboard-card {
        padding: 0.5rem !important;
      }
      
      .table-responsive {
        margin: 0 -0.75rem !important;
        padding: 0 0.75rem !important;
      }
      
      .modal-content {
        max-width: 95%;
      }
      
      .modal-info-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body class="min-h-screen">

  @if (session('success') || session('error') || $errors->any())
    <div id="flash-stack" class="flash-stack">
      @if (session('success'))
        <div role="alert" class="flash-message flash-success">
          <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">✓</span>
            <div class="flex-1">
              <div class="font-semibold">Success</div>
              <div class="text-sm/5 opacity-90">{{ session('success') }}</div>
            </div>
            <button class="opacity-70 hover:opacity-100" onclick="this.closest('div[role=alert]').remove()">✕</button>
          </div>
        </div>
      @endif
      @if (session('error'))
        <div role="alert" class="flash-message flash-error">
          <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">!</span>
            <div class="flex-1">
              <div class="font-semibold">Error</div>
              <div class="text-sm/5 opacity-90">{{ session('error') }}</div>
            </div>
            <button class="opacity-70 hover:opacity-100" onclick="this.closest('div[role=alert]').remove()">✕</button>
          </div>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="flash-message flash-warning">
          <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/20">!</span>
            <div class="flex-1">
              <div class="font-semibold">Validation</div>
              <ul class="text-sm/5 opacity-90 list-disc pl-4 mt-1">
                @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
              </ul>
            </div>
            <button class="opacity-70 hover:opacity-100" onclick="this.closest('div[role=alert]').remove()">✕</button>
          </div>
        </div>
      @endif
    </div>
    <script> setTimeout(()=>document.getElementById('flash-stack')?.remove(), 5000); </script>
  @endif

  <header>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
      <div class="flex items-center justify-between w-full">
        <div class="flex items-center space-x-2 sm:space-x-4">
          <div class="flex items-center space-x-2 sm:space-x-3">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-primary rounded-lg flex items-center justify-center shadow-lg">
              <i class="fas fa-shield-alt text-white text-lg sm:text-xl"></i>
            </div>
            <div class="min-w-0">
              <h1 class="text-xl sm:text-2xl font-bold text-white truncate">StockX</h1>
              <p class="text-xs text-white hidden sm:block">Admin Dashboard</p>
            </div>
          </div>
        </div>
        <div class="flex items-center space-x-4">
          <button class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="Toggle Menu">
            <i class="fas fa-bars text-xl"></i>
          </button>
          <div class="hidden lg:flex items-center space-x-4">
            <div class="w-10 h-10 bg-gradient-to-r from-primary to-primary-dark rounded-full flex items-center justify-center text-white font-semibold shadow-lg border-2 border-white">
              {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 2)) }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <aside class="sidebar hidden">
    <div class="sidebar-header">
      <div class="flex items-center space-x-3">
        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
          <i class="fas fa-shield-alt text-white text-lg"></i>
        </div>
        <h2 class="text-xl font-bold text-white">StockX</h2>
      </div>
    </div>
    <nav class="p-4">
      <div class="mb-6">
        <h2 class="text-sm font-semibold mb-4 text-text-muted uppercase tracking-wider">Main Menu</h2>
        <ul class="space-y-1">
          <li class="nav-item" onclick="showSection('staff-login')" id="nav-staff-login"><i class="fas fa-users"></i><span class="nav-text">Staff Registered</span></li>
          <li class="nav-item" onclick="showSection('staff-register')" id="nav-staff-register"><i class="fas fa-user-plus"></i><span class="nav-text">Add New Staff</span></li>
          <li class="nav-item" onclick="showSection('staff-details')" id="nav-staff-details"><i class="fas fa-id-card"></i><span class="nav-text">Staff Details</span></li>
          <li class="nav-item" onclick="showSection('attendance')" id="nav-attendance"><i class="fas fa-calendar-check"></i><span class="nav-text">Attendance Details</span></li>
          <li class="nav-item" onclick="showSection('billing')" id="nav-billing"><i class="fas fa-receipt"></i><span class="nav-text">Salaries Details</span></li>
          <li class="nav-item"><a href="{{ route('admin.fabric.index') }}" class="flex items-center w-full"><i class="fas fa-plus-circle"></i><span>Add Statement</span></a></li>
          <li class="nav-item"><a href="{{ route('admin.fabric.monthly.form') }}" class="flex items-center w-full"><i class="fas fa-receipt"></i><span>Monthly Statement</span></a></li>
          <li class="nav-item" onclick="showSection('statement-details')" id="nav-statement-details"><i class="fas fa-chart-line"></i><span class="nav-text">Statement Details</span></li>
          <li class="nav-item" onclick="showSection('reports')" id="nav-reports"><i class="fas fa-download"></i><span class="nav-text">Report Download</span></li>
        </ul>
      </div>
      <div>
        <h2 class="text-sm font-semibold mb-4 text-text-muted uppercase tracking-wider">Quick Actions</h2>
        <ul class="space-y-1">
          <li class="nav-item no-hover">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
              @csrf
              <button type="submit" class="btn btn-danger btn-logout w-full justify-start">
                <i class="fas fa-right-from-bracket"></i>
                <span class="nav-text">Logout</span>
              </button>
            </form>
          </li>
        </ul>
      </div>
    </nav>
  </aside>

  <main class="main-content">
    @php
      $activeSection = 'staff-login';
      if (session('active_section')) $activeSection = session('active_section');
      elseif (request()->has('active_section')) $activeSection = request('active_section');
    @endphp

        <section id="staff-login" class="section {{ $activeSection === 'staff-login' ? 'active' : 'hidden' }}">
            <div class="p-4 sm:p-6">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Staff Login</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                        <div class="stat-card">
                            <h3 class="text-base sm:text-lg font-semibold">Total Users</h3>
                            <p class="text-2xl sm:text-3xl font-bold text-white">{{ $totalUsers }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-base sm:text-lg font-semibold">Total Staff</h3>
                            <p class="text-2xl sm:text-3xl font-bold text-white">{{ $totalStaff }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-base sm:text-lg font-semibold">Pending Staff</h3>
                            <p class="text-2xl sm:text-3xl font-bold text-white">{{ $pendingCount }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-base sm:text-lg font-semibold">Approved Staff</h3>
                            <p class="text-2xl sm:text-3xl font-bold text-white">{{ $approvedCount }}</p>
                        </div>
                    </div>

                    <div class="bg-card-bg p-6 rounded-lg">
                        <h2 class="text-xl font-semibold text-white mb-4">Staff Management</h2>
                        <div class="table-responsive">
                            <table class="min-w-full">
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
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $staff->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $staff->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="badge 
                                                    @if($staff->status == 'approved') badge-success
                                                    @elseif($staff->status == 'pending') badge-warning
                                                    @else badge-danger @endif">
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
                                                        <button type="submit" class="btn-danger px-3 py-1 rounded-md text-xs" onclick="return confirm('Are you sure you want to reject this staff member?')">Reject</button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('admin.reject', ['id' => $staff->id]) }}" class="inline">
                                                        @csrf @method('DELETE')
                                                        <input type="hidden" name="active_section" value="staff-login" />
                                                        <button type="submit" class="btn-danger px-3 py-1 rounded-md text-xs" onclick="return confirm('Are you sure you want to delete this approved staff member?')">Delete</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-4 text-center text-white">No staff found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="staff-register" class="section {{ $activeSection === 'staff-register' ? 'active' : 'hidden' }}">
            <div class="p-4 sm:p-6">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Staff Registration</h2>

                    <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="active_section" value="staff-register" />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Staff Id</label>
                                <input type="text" name="staff_id" placeholder="Staff ID" class="form-input" />
                            </div>
                           <div>
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" placeholder="Full Name" value="{{ old('full_name') }}" class="form-input" />
    @error('full_name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
    <label class="form-label">Cnic</label>
    <input type="text" name="cnic" placeholder="CNIC" value="{{ old('cnic') }}" class="form-input" />
    @error('cnic')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
                            <div>
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-input">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Shift</label>
                                <select name="shift" class="form-input">
                                    <option value="">Select Shift</option>
                                    <option value="day_08_20">Day 08:00 - 20:00</option>
                                    <option value="night_20_08">Night 20:00 - 08:00</option>
                                    <option value="day_09_18">Day 09:00 - 18:00</option>
                                    <option value="day_10_19">Day 10:00 - 19:00</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Phone</label>
                                <input type="number" name="phone" placeholder="Phone" class="form-input" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Joining Date</label>
                                <input type="date" name="joining_date" class="form-input" />
                            </div>
                            <div>
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-input" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" placeholder="Designation" class="form-input" />
                            </div>
                            <div>
                                <label class="form-label">Salary</label>
                                <input type="number" name="salary" placeholder="Salary" class="form-input" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-input" />
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4 mt-4">
                            <button type="submit" class="btn-primary px-6 py-2 rounded-lg">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section id="staff-details" class="section {{ $activeSection === 'staff-details' ? 'active' : 'hidden' }}">
            <div class="p-4 sm:p-6">
                <div class="dashboard-card p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                        <h2 class="text-2xl font-bold text-white">Staff Details</h2>
                        <button onclick="showSection('staff-register')" class="btn-primary px-4 py-2 rounded">Add Staff Info</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                        <div class="stat-card">
                            <h3 class="text-lg font-semibold">Total Staff</h3>
                            <p class="text-3xl font-bold text-white">{{ $totalStaff }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-lg font-semibold">Morning Shift (08–20)</h3>
                            <p class="text-2xl font-bold text-white">{{ $shiftMorning }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-lg font-semibold">Night Shift (20–08)</h3>
                            <p class="text-2xl font-bold text-white">{{ $shiftNight }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-lg font-semibold">Office Shift (09–18)</h3>
                            <p class="text-2xl font-bold text-white">{{ $shiftOffice1 }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-lg font-semibold">Office Shift (10–19)</h3>
                            <p class="text-2xl font-bold text-white">{{ $shiftOffice2 }}</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-6 p-4 bg-card-bg rounded-lg border border-border-color">
    <input type="hidden" name="active_section" value="staff-details" />
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <!-- Search -->
        <div class="col-span-1 md:col-span-1 lg:col-span-2">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name" class="form-input w-full" />
        </div>

        <!-- Shift -->
        <div class="col-span-1 md:col-span-1 lg:col-span-2">
            <label class="form-label">Shift</label>
            <select name="shift" class="form-input w-full">
                <option value="All Shifts">All Shifts</option>
                <option value="day_08_20" {{ request('shift') == 'day_08_20' ? 'selected' : '' }}>Day 08:00 - 20:00</option>
                <option value="night_20_08" {{ request('shift') == 'night_20_08' ? 'selected' : '' }}>Night 20:00 - 08:00</option>
                <option value="day_09_18" {{ request('shift') == 'day_09_18' ? 'selected' : '' }}>Day 09:00 - 18:00</option>
                <option value="day_10_19" {{ request('shift') == 'day_10_19' ? 'selected' : '' }}>Day 10:00 - 19:00</option>
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex gap-2 col-span-1">
            <button type="submit" class="btn-primary px-4 py-2 rounded-md w-full">Filter</button>
            <a href="{{ route('admin.dashboard', ['active_section' => 'staff-details']) }}" class="btn-secondary px-4 py-2 rounded-md w-full">Reset</a>
        </div>
    </div>
</form>

                    <div id="staffTableWrapper" class="table-responsive mt-6">
                        <table class="min-w-full">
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
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->staff_id }}</td>
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->full_name }}</td>
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->phone }}</td>
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->cnic }}</td>
                                        <td class="py-3 px-3 text-sm text-white">{{ ucfirst($staff->gender) }}</td>
                                        <td class="py-3 px-3">
                                            @if($staff->image)
                                                <img src="{{ asset('storage/' . $staff->image) }}" alt="{{ $staff->full_name }}" class="w-10 h-10 rounded-full object-cover border border-border-color"/>
                                            @else
                                                <span class="text-white text-sm">No Image</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->joining_date }}</td>
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->end_date ?? '-' }}</td>
                                        <td class="py-3 px-3 text-sm text-white">
                                            @switch($staff->shift)
                                                @case('day_08_20') Day 08:00 - 20:00 @break
                                                @case('night_20_08') Night 20:00 - 08:00 @break
                                                @case('day_09_18') Day 09:00 - 18:00 @break
                                                @case('day_10_19') Day 10:00 - 19:00 @break
                                                @default {{ $staff->shift }}
                                            @endswitch
                                        </td>
                                        <td class="py-3 px-3 text-sm text-white">{{ $staff->designation }}</td>
                                        <td class="py-3 px-3 text-sm text-white">{{ number_format($staff->salary) }} PKR</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="py-4 text-center text-white">No staff details found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Improved Modal Overlay -->
                    <div id="staffOverlay" class="modal-overlay">
                        <div class="modal-content" onclick="event.stopPropagation()">
                            <div class="modal-header">
                                <h3 class="modal-title">
                                    <i class="fas fa-user-circle"></i>
                                    Staff Details
                                </h3>
                                <button onclick="closeOverlay()" class="modal-close">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="staffOverlayContent" class="space-y-4">
                                    <!-- Content will be dynamically inserted here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="attendance" class="section {{ $activeSection === 'attendance' ? 'active' : 'hidden' }}">
            <div class="p-4 sm:p-6">
                <div class="dashboard-card p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Attendance Management</h2>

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

                    

                    @if(isset($filteredAttendances) && $filteredAttendances->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="ml-3">
                                    <p class="text-lg font-semibold">Present Days</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-white">{{ $filteredAttendances->where('status', 'Present')->count() + $filteredAttendances->where('status', 'present')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="ml-3">
                                    <p class="text-lg font-semibold">Absent Days</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-white">{{ $filteredAttendances->where('status', 'Absent')->count() + $filteredAttendances->where('status', 'absent')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="ml-3">
                                    <p class="text-md font-semibold">Leave Days</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-white">{{ $filteredAttendances->where('status', 'Leave')->count() + $filteredAttendances->where('status', 'leave')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center">
                                <div class="ml-3">
                                    <p class="text-md font-semibold ">Off Days</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-white">{{ $filteredAttendances->where('status', 'Off Day')->count() + $filteredAttendances->where('status', 'off day')->count() + $filteredAttendances->where('status', 'Off')->count() + $filteredAttendances->where('status', 'off')->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mb-6 p-6 bg-card-bg rounded-lg border border-border-color">
                        <form method="GET" action="{{ route('admin.dashboard') }}" 
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end w-full">
    <input type="hidden" name="active_section" value="attendance" />

    <!-- Staff Select -->
    <div class="col-span-1 md:col-span-1 lg:col-span-2">
        <label class="form-label">Select Staff</label>
        <select name="staff_id" class="form-input w-full">
            <option value="All Staff">All Staff</option>
            @foreach(\App\Models\Staff::all() as $staff)
            <option value="{{ $staff->staff_id }}" {{ request('staff_id') == $staff->staff_id ? 'selected' : '' }}>
                {{ $staff->full_name }} ({{ $staff->staff_id }})
            </option>
            @endforeach
        </select>
    </div>

    <!-- Quick Select -->
    <div class="col-span-1 md:col-span-1 lg:col-span-2">
        <label class="form-label">Quick Select</label>
        <select name="quick_month" class="form-input w-full" onchange="setMonthRange(this.value)">
            <option value="">Select Month</option>
            @for($i = 0; $i < 12; $i++)
            <option value="{{ now()->subMonths($i)->format('Y-m') }}">
                {{ now()->subMonths($i)->format('F Y') }}
            </option>
            @endfor
        </select>
    </div>

    <!-- Buttons -->
    <div class="flex gap-2 col-span-1">
        <button type="submit" class="btn-primary px-4 py-2 rounded-lg w-full">Filter</button>
        <a href="{{ route('admin.dashboard', ['active_section' => 'attendance']) }}" class="btn-secondary px-4 py-2 rounded-lg w-full">Clear</a>
    </div>
</form>

                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                        <h3 class="text-lg font-semibold text-white">Import Zkteco Excel File </h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <form id="importForm" action="{{ route('attendance.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="active_section" value="attendance" />
                                <input id="fileInput" type="file" name="file" class="form-input" required>
                                <button type="submit" class="btn-primary px-4 py-2 rounded-lg">Import</button>
                                <button type="button" id="removeFileBtn" class="btn-secondary px-4 py-2 rounded-md hidden">Remove File</button>
                            </form>
                            <a href="{{ route('attendance.export') }}" class="btn-primary px-4 py-2 rounded-md">Export</a>
                            <form action="{{ route('attendance.clear') }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to clear all attendance records? This action cannot be undone.')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="active_section" value="attendance" />
                                <button type="submit" class="btn-secondary px-4 py-2 rounded-md">Clear All</button>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="min-w-full">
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
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white">{{ $a->staff_id }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white">{{ $a->full_name }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white">{{ \Carbon\Carbon::parse($a->date)->format('d-m-Y') }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white hidden sm:table-cell">{{ \Carbon\Carbon::parse($a->date)->format('l') }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap">
                                            <span class="badge 
                                                @if($a->status == 'Present') badge-success
                                                @elseif($a->status == 'Absent') badge-danger
                                                @elseif($a->status == 'Leave') badge-info
                                                @else badge-warning @endif">
                                                {{ $a->status }}
                                            </span>
                                        </td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white hidden md:table-cell">{{ $a->time_in ?? '-' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white hidden md:table-cell">{{ $a->time_out ?? '-' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white hidden lg:table-cell">{{ $a->formatted_working_hours }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white hidden xl:table-cell">{{ in_array($a->status, ['Off', 'Off Day']) ? 'Yes' : 'No' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm text-white hidden lg:table-cell">{{ $a->salary_deduct ? 'Yes' : 'No' }}</td>
                                        <td class="px-2 md:px-4 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('attendance.edit', $a->id) }}" class="text-info hover:text-blue-300 transition-colors">Edit</a>
                                            <a href="{{ route('staff.show', $a->staff_id) }}" class="text-success hover:text-green-300 transition-colors">View</a>
                                            <form action="{{ route('attendance.destroy', $a->staff_id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                                @csrf 
                                                @method('DELETE')
                                                <input type="hidden" name="active_section" value="attendance" />
                                                <button type="submit" class="text-danger hover:text-red-300 transition-colors">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="px-2 md:px-4 py-4 text-center text-white">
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

                    <div class="mt-4">
                        @if(method_exists($attendances, 'links'))
                            {{ $attendances->appends(request()->query())->appends(['active_section' => 'attendance'])->links() }}
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section id="billing" class="section {{ $activeSection === 'billing' ? 'active' : 'hidden' }}">
    <div class="p-4 sm:p-6">
        <div class="dashboard-card p-6">
            <h2 class="text-2xl font-bold text-white mb-6">Salary Report ({{ $month }})</h2>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="stat-card">
                    <h3 class="text-lg font-semibold">Total Salary</h3>
                    <p class="text-3xl font-bold text-white">Rs {{ number_format($totalSalary) }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="text-lg font-semibold">Salary Deduction</h3>
                    <p class="text-2xl font-bold text-white">Rs {{ number_format($salaryDeduction, 0) }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="text-lg font-semibold">Net Salary</h3>
                    <p class="text-2xl font-bold text-white">Rs {{ number_format($netSalary, 0) }}</p>
                </div>
            </div>

            <!-- Filter Form -->
            <form method="GET" action="{{ route('admin.dashboard') }}" 
                  class="mb-6 p-6 bg-card-bg rounded-lg border border-border-color">
                <input type="hidden" name="active_section" value="billing" />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <!-- Month Input -->
                    <div class="w-full">
                        <label for="month" class="form-label">Select Month:</label>
                        <input type="month" name="month" value="{{ $month }}" class="form-input w-full">
                    </div>

                    <!-- Name Search -->
                    <div class="w-full">
                        <label for="search" class="form-label">Search by Name:</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Enter Staff Name" class="form-input w-full">
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2 w-full">
                        <button type="submit" class="btn-primary px-6 py-2 rounded-md w-full">Filter</button>
                        <a href="{{ route('admin.dashboard', ['active_section' => 'billing']) }}" 
                           class="btn-secondary px-6 py-2 rounded-md w-full">Reset</a>
                    </div>
                </div>
            </form>

            <!-- Salary Report Table -->
            <div class="table-responsive">
                <table class="min-w-full">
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
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['staff_id'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['name'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['designation'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['present'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['absent'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['leave'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $r['off_days'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">Rs {{ number_format($r['salary'], 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">Rs {{ number_format($r['net_salary'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-4 text-center text-white">No salary report data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>


        <section id="statement-details" class="section {{ $activeSection === 'statement-details' ? 'active' : 'hidden' }}">
            <div class="p-4 sm:p-6">
                <div class="dashboard-card p-6 space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-white">Statement Overview</h2>
                            <p class="text-sm text-white">A quick look at revenue and expenses for {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                                <input type="hidden" name="active_section" value="statement-details" />
                                <div>
                                    <label class="block text-white text-sm font-medium mb-1">Select Month</label>
                                    <input type="month"
                                           name="month"
                                           value="{{ $month }}"
                                           class="form-input px-3 py-2 rounded-lg border border-border-color bg-card-bg text-white focus:border-primary focus:ring-2 focus:ring-primary focus:outline-none transition w-48" />
                                </div>
                                <button type="submit" class="btn-primary px-4 py-2 rounded-lg flex items-center gap-2 mt-5">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                            </form>
                            <a href="{{ route('admin.fabric.monthly.form') }}" class="btn-primary px-5 py-2 rounded-lg inline-flex items-center gap-2 mt-4">
                                <i class="fas fa-file-invoice"></i>
                                <span>Generate Statement</span>
                            </a>
                        </div>
                    </div>
                    @php $isProfitPositive = $netProfitLoss >= 0; @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="stat-card">
                            <h3 class="text-base font-semibold">Total Revenue</h3>
                            <p class="text-3xl font-bold text-white">{{ number_format($totalFabricRevenue, 0) }} PKR</p>
                            <div class="mt-3 space-y-1 text-xs text-white">
                                <div class="flex items-center justify-between"><span>Overall ({{ \Carbon\Carbon::parse($month.'-01')->format('M Y') }})</span><span class="font-semibold">{{ number_format($overallMonthTotal ?? 0, 0) }}</span></div>
                                <div class="flex items-center justify-between"><span>FN Bridal</span><span class="font-semibold">{{ number_format($fnBridalMonthTotal ?? 0, 0) }}</span></div>
                                <div class="flex items-center justify-between"><span>FN Pret</span><span class="font-semibold">{{ number_format($fnPretMonthTotal ?? 0, 0) }}</span></div>
                                <div class="flex items-center justify-between"><span>HN Pret</span><span class="font-semibold">{{ number_format($hnPretMonthTotal ?? 0, 0) }}</span></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-base font-semibold">Overall Salary</h3>
                            <p class="text-3xl font-bold text-white">{{ number_format($totalSalaryCosts, 0) }} PKR</p>
                            <span class="text-xs text-white mt-2 block">Gross salaries before deductions</span>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-base font-semibold">Salary Deduct</h3>
                            <p class="text-3xl font-bold text-danger">{{ number_format($totalDeductions, 0) }} PKR</p>
                            <span class="text-xs text-white mt-2 block">Salary cut this month</span>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-base font-semibold">Net Salary</h3>
                            <p class="text-3xl font-bold text-success">{{ number_format($netSalary, 0) }} PKR</p>
                            <span class="text-xs text-white mt-2 block">After salary deduction</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 xl:grid-cols-[2fr,1fr] gap-6">
                        <div class="bg-card-bg border border-border-color rounded-2xl p-4 sm:p-6">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                                <h3 class="text-xl font-semibold text-white">Revenue</h3>
                                <div class="flex flex-wrap gap-2 text-xs uppercase tracking-wide text-white">
                                    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full" style="background: var(--info);"></span>Revenue</span>
                                </div>
                            </div>
                            <div class="relative h-80 sm:h-[22rem]">
                                <canvas id="statementTrendChart" class="absolute inset-0"></canvas>
                            </div>
                        </div>
                        <div class="bg-card-bg border border-border-color rounded-2xl p-4 sm:p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl font-semibold text-white mb-2">Monthly Insights</h3>
                                <p class="text-sm text-white leading-relaxed">Track how your revenue and expense trends are moving over time. Use this to plan staffing, inventory, and sales targets for the upcoming months.</p>
                            </div>
                            <ul class="mt-6 space-y-3 text-sm text-white">
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check-circle text-success mt-1"></i>
                                    <span>Identify months where expenses outpace revenue.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-sack-dollar text-warning mt-1"></i>
                                    <span>Monitor salary and deduction impact on profitability.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-chart-line text-info mt-1"></i>
                                    <span>Align fabric production with financial targets.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="bg-card-bg border border-border-color rounded-2xl p-4 sm:p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">Statement Detail Timeline</h3>
                        <div class="table-responsive">
                            <table class="min-w-full">
                                <thead class="table-header">
                                    <tr>
                                        <th class="px-6 py-3 text-left">Month</th>
                                        <th class="px-6 py-3 text-left">Revenue</th>
                                        <th class="px-6 py-3 text-left">Expenses</th>
                                        <th class="px-6 py-3 text-left">Overall Salary</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-color">
                                    @forelse($profitLossTrend as $trend)
                                        <tr>
                                            <td class="px-6 py-3 text-sm text-white">{{ $trend['month'] }}</td>
                                            <td class="px-6 py-3 text-sm font-semibold text-white">{{ number_format($trend['revenue'] ?? 0, 0) }} PKR</td>
                                            <td class="px-6 py-3 text-sm font-semibold text-white">{{ number_format($trend['expenses'] ?? 0, 0) }} PKR</td>
                                            <td class="px-6 py-3 text-sm font-semibold text-white">{{ number_format($trend['salary'] ?? 0, 0) }} PKR</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-5 text-center text-white">No statement data available yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="reports" class="section {{ $activeSection === 'reports' ? 'active' : 'hidden' }}">
            <div class="p-4 sm:p-6">
                <div class="dashboard-card p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        <h2 class="text-2xl font-bold text-white">Reports & Insights</h2>
                       <form method="GET" action="{{ route('admin.dashboard') }}" 
      class="flex flex-wrap items-end gap-3">

    <input type="hidden" name="active_section" value="reports" />

    <div>
        <label class="block text-white text-sm font-medium mb-1">Quick Select</label>
        <input type="month" 
               name="month" 
               value="{{ $month ?? now()->format('Y-m') }}"
               class="form-input px-3 py-2 rounded-lg border border-border-color 
                      bg-card-bg text-white focus:border-primary focus:ring-2 
                      focus:ring-primary focus:outline-none transition w-48" />
    </div>

    <button type="submit" 
            class="btn-primary px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="fas fa-filter"></i> Filter
    </button>

    <a href="{{ route('admin.dashboard', ['active_section' => 'reports']) }}"
       class="btn-secondary px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="fas fa-times"></i> Clear
    </a>
</form>

                    </div>

                    @php
                        $repCol = collect($report ?? []);
                        $totals = [
                            'present' => (int) $repCol->sum('present'),
                            'absent' => (int) $repCol->sum('absent'),
                            'leave' => (int) $repCol->sum('leave'),
                            'half_day' => (int) $repCol->sum('half_day'),
                            'off_days' => (int) $repCol->sum('off_days'),
                            'salary' => (float) $repCol->sum('salary'),
                            'deduction' => (float) $repCol->sum('deduction'),
                            'net_salary' => (float) $repCol->sum('net_salary'),
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="stat-card">
                            <h3>Total Staff</h3>
                            <p class="text-white">{{ number_format($totalStaff ?? 0) }}</p>
                        </div>
                        <div class="stat-card">
                            <h3>Monthly Salary</h3>
                            <p class="text-white">Rs {{ number_format($totals['salary'] ?? 0, 0) }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-red-300">Total Deductions</h3>
                            <p class="text-red-400">- Rs {{ number_format($totals['deduction'] ?? 0, 0) }}</p>
                        </div>
                        <div class="stat-card">
                            <h3 class="text-green-300">Net Salary</h3>
                            <p class="text-green-400">Rs {{ number_format($totals['net_salary'] ?? 0, 0) }}</p>
                        </div>
                    </div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-card-bg p-6 rounded-lg border border-border-color">
        <div class="text-center">
            <i class="fas fa-users text-4xl text-primary mb-4"></i>
            <h3 class="text-lg font-semibold text-white mb-2">Staff Report</h3>
            <p class="text-white text-sm mb-4">Generate comprehensive staff reports</p>
            <a href="{{ route('reports.staff') }}" class="btn-primary px-4 py-2 rounded-lg inline-block">Download</a>
        </div>
    </div>

    <div class="bg-card-bg p-6 rounded-lg border border-border-color">
        <div class="text-center">
            <i class="fas fa-calendar-check text-4xl text-primary mb-4"></i>
            <h3 class="text-lg font-semibold text-white mb-2">Attendance Report</h3>
            <p class="text-white text-sm mb-4">Monthly attendance summary reports</p>
            <a href="{{ route('reports.attendance') }}" class="btn-primary px-4 py-2 rounded-lg inline-block">Download</a>
        </div>
    </div>

    <div class="bg-card-bg p-6 rounded-lg border border-border-color">
        <div class="text-center">
            <i class="fas fa-receipt text-4xl text-primary mb-4"></i>
            <h3 class="text-lg font-semibold text-white mb-2">Salary Report</h3>
            <p class="text-white text-sm mb-4">Monthly salary and deduction reports</p>
            <a href="{{ route('reports.salary') }}" class="btn-primary px-4 py-2 rounded-lg inline-block">Download</a>
        </div>
    </div>
</div>

                </div>
            </div>
        </section>

    </main>
<script>
    document.addEventListener('DOMContentLoaded', function(){
      initializeSidebar();
      showSection('{{ $activeSection }}');

      ensureChartJs(function(){
        initializeStatementChart();
        initializeReportsChart();
        initializeReportsMonthlyTrendChart();
      });
    });

    function ensureChartJs(cb){
      if (typeof Chart !== 'undefined') { try { cb && cb(); } catch(e) { console.warn('Chart init error', e); } return; }
      var s = document.createElement('script');
      s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
      s.onload = function(){ try { cb && cb(); } catch(e){ console.warn('Chart init error', e); } };
      s.onerror = function(){ console.warn('Chart.js failed to load'); };
      document.head.appendChild(s);
    }
    function initializeStatementChart(){
      const chartEl = document.getElementById('statementTrendChart');
      if (!chartEl || typeof Chart === 'undefined') return;
      const trendData = @json($profitLossTrend);
      if (!Array.isArray(trendData) || trendData.length === 0) return;

      const rootStyles = getComputedStyle(document.documentElement);
      const revenueColor = rootStyles.getPropertyValue('--info').trim() || '#3b82f6';
      // We only plot Revenue on the chart now

      const toRgba = (hex, alpha = 1) => {
        const normalized = hex.replace('#','').trim();
        if (normalized.length !== 6) return hex;
        const r = parseInt(normalized.substring(0,2), 16);
        const g = parseInt(normalized.substring(2,4), 16);
        const b = parseInt(normalized.substring(4,6), 16);
        return `rgba(${r}, ${g}, ${b}, ${alpha})`;
      };

      const labels = trendData.map(item => item.month);
      const revenue = trendData.map(item => Number(item.revenue || 0));
      // Removed expenses and profit series for single-line chart

      const ctx = chartEl.getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [
            {
              label: 'Revenue',
              data: revenue,
              borderColor: revenueColor,
              backgroundColor: toRgba(revenueColor, 0.15),
              borderWidth: 2,
              tension: 0.35,
              fill: true,
              pointRadius: 4,
              pointHoverRadius: 6
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(17,24,39,0.9)',
              padding: 12,
              borderColor: 'rgba(255,255,255,0.05)',
              borderWidth: 1,
              titleColor: '#ffffff',
              bodyColor: '#e5e7eb'
            }
          },
          scales: {
            x: {
              ticks: { color: '#ffffff' },
              grid: { color: 'rgba(255,255,255,0.1)' }
            },
            y: {
              ticks: {
                color: '#ffffff',
                callback: function(value){
                  if (Math.abs(value) >= 1000) {
                    return (value / 1000).toFixed(1) + 'k';
                  }
                  return value;
                }
              },
              grid: { color: 'rgba(255,255,255,0.1)' },
              beginAtZero: true
            }
          }
        }
      });
    }
    function initializeReportsChart(){
      const el = document.getElementById('reportsAttendanceChart');
      if (!el || typeof Chart === 'undefined') return;
      let totals = {};
      try { totals = JSON.parse(el.getAttribute('data-totals') || '{}'); } catch(e){ totals = {}; }
      const data = [
        Number(totals.present || 0),
        Number(totals.absent || 0),
        Number(totals.leave || 0),
        Number(totals.half_day || 0),
        Number(totals.off_days || 0)
      ];
      const labels = ['Present','Absent','Leave','Half Day','Off Day'];
      const colors = ['#10b981','#ef4444','#3b82f6','#f59e0b','#9ca3af'];

      const ctx = el.getContext('2d');
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels,
          datasets: [{
            data,
            backgroundColor: colors.map(c => c + 'cc'),
            borderColor: colors,
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { position: 'bottom', labels: { color: '#ffffff' } },
            tooltip: {
              backgroundColor: 'rgba(17,24,39,0.9)',
              padding: 10,
              titleColor: '#ffffff',
              bodyColor: '#e5e7eb'
            }
          }
        }
      });
    }
    function initializeReportsMonthlyTrendChart(){
      const el = document.getElementById('reportsMonthlySalaryChart');
      if (!el || typeof Chart === 'undefined') return;
      let trend = [];
      try { trend = JSON.parse(el.getAttribute('data-trend') || '[]'); } catch(e){ trend = []; }
      if (!Array.isArray(trend) || trend.length === 0) return;

      const labels = trend.map(t => t.month);
      const salary = trend.map(t => Number(t.salary || 0));
      const deduction = trend.map(t => Number(t.deduction || 0));
      const net = trend.map(t => Number(t.net_salary || 0));

      const root = getComputedStyle(document.documentElement);
      const info = (root.getPropertyValue('--info')||'#3b82f6').trim();
      const warn = (root.getPropertyValue('--warning')||'#f59e0b').trim();
      const succ = (root.getPropertyValue('--success')||'#10b981').trim();

      const ctx = el.getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [
            { label: 'Salary', data: salary, backgroundColor: info, borderColor: info, borderWidth: 1 },
            { label: 'Deduction', data: deduction, backgroundColor: warn, borderColor: warn, borderWidth: 1 },
            { label: 'Net', data: net, backgroundColor: succ, borderColor: succ, borderWidth: 1 }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: 'bottom', labels: { color: '#ffffff' } } },
          scales: {
            x: { ticks: { color: '#ffffff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
            y: { ticks: { color: '#ffffff', callback: v => (Math.abs(v)>=1000? (v/1000).toFixed(1)+'k': v) }, grid: { color: 'rgba(255,255,255,0.1)' }, beginAtZero: true }
          }
        }
      });
    }
    function initializeSidebar(){
      const s=document.querySelector('.sidebar'); if(!s) return;
      if(window.innerWidth<=1024) s.classList.add('hidden'); else s.classList.remove('hidden');
    }
    function showSection(id){
      document.querySelectorAll('.section').forEach(s=>{s.classList.add('hidden'); s.classList.remove('active');});
      document.querySelectorAll('.nav-item').forEach(i=>i.classList.remove('active-section'));
      const nav=document.getElementById('nav-'+id); if(nav) nav.classList.add('active-section');
      const sec=document.getElementById(id); if(sec){sec.classList.remove('hidden'); sec.classList.add('active');}
      if(window.innerWidth<=1024){ document.querySelector('.sidebar')?.classList.add('hidden'); }
    }
    function toggleSidebar(){ document.querySelector('.sidebar')?.classList.toggle('hidden'); }
    document.addEventListener('click',function(e){
      const s=document.querySelector('.sidebar'); const b=document.querySelector('.mobile-menu-btn');
      if(window.innerWidth<=1024 && s && !s.contains(e.target) && !b.contains(e.target) && !s.classList.contains('hidden')) s.classList.add('hidden');
    });
    window.addEventListener('resize',function(){
      const s=document.querySelector('.sidebar'); if(!s) return;
      if(window.innerWidth>1024) s.classList.remove('hidden'); else s.classList.add('hidden');
    });

    // keep your helper functions:
    function setMonthRange(monthYear){ if(!monthYear) return; const [y,m]=monthYear.split('-'); const fd=new Date(y, m-1, 1); const ld=new Date(y, m, 0); const from=fd.toISOString().split('T')[0]; const to=ld.toISOString().split('T')[0]; const fi=document.querySelector('input[name="from_date"]'); const ti=document.querySelector('input[name="to_date"]'); if(fi) fi.value=from; if(ti) ti.value=to; }
    window.setMonthRange=setMonthRange;

    // Improved modal functions
    function openOverlay(id,name,designation,image,salary){
      const editTpl = "{{ route('staff.edit', ['staff' => '__STAFF__']) }}";
      const destroyTpl = "{{ route('staff.destroy', ['staff' => '__STAFF__']) }}";
      const verifyTpl = "{{ route('staff.show', ['staff' => '__STAFF__']) }}";
      const editUrl = editTpl.replace('__STAFF__', encodeURIComponent(id));
      const destroyUrl = destroyTpl.replace('__STAFF__', encodeURIComponent(id));
      const verifyUrl = verifyTpl.replace('__STAFF__', encodeURIComponent(id));
      const overlay=document.getElementById('staffOverlay');
      const slot=document.getElementById('staffOverlayContent');
      const salaryNum=Number(salary||0);
      const salaryPretty=isNaN(salaryNum)?(salary||'-'):salaryNum.toLocaleString();

      const img=image
        ? `<img src="${image}" alt="${name}" class="modal-profile-img" />`
        : `<div class="modal-profile-img bg-white/10 flex items-center justify-center"><i class="fas fa-user text-4xl text-white/30"></i></div>`;

      slot.innerHTML = `
        <div class="flex flex-col items-center text-center mb-6">
          ${img}
          <h2 class="text-2xl font-bold text-white mt-4">${name}</h2>
          <p class="text-sm text-gray-400">ID: ${id}</p>
        </div>

        <div class="modal-info-grid">
          <div class="modal-info-item">
            <div class="modal-info-label">Designation</div>
            <div class="modal-info-value">${designation||'-'}</div>
          </div>
          <div class="modal-info-item">
            <div class="modal-info-label">Salary</div>
            <div class="modal-info-value">Rs ${salaryPretty} PKR</div>
          </div>
        </div>

        <div class="modal-actions">
          <a href="${editUrl}" class="modal-btn btn btn-primary">
            <i class="fas fa-edit"></i> Edit
          </a>
          <form action="${destroyUrl}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this staff member?')">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="modal-btn btn btn-danger">
              <i class="fas fa-trash"></i> Delete
            </button>
          </form>
          <a href="${verifyUrl}" class="modal-btn btn btn-success">
            <i class="fas fa-check"></i> Verify
          </a>
        </div>
      `;

      // Show modal with animation
      overlay.classList.add('active');
      document.body.classList.add('modal-open');
    }
    
    function closeOverlay(){
      const overlay=document.getElementById('staffOverlay');
      overlay.classList.remove('active');
      document.body.classList.remove('modal-open');
    }
    
    // Close modal when clicking outside the modal content
    document.getElementById('staffOverlay').addEventListener('click', function(e) {
      if (e.target === this) {
        closeOverlay();
      }
    });
    
    // Prevent modal from closing when clicking inside modal content
    document.querySelector('.modal-content').addEventListener('click', function(e) {
      e.stopPropagation();
    });

  </script>


</body>
</html>