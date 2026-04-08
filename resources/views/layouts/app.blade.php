<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'TiffinBox') – Smart Mess System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary:   #f97316;
            --primary-dark: #ea6a0a;
            --secondary: #1e293b;
            --accent:    #0ea5e9;
            --success:   #10b981;
            --danger:    #ef4444;
            --warning:   #f59e0b;
            --bg:        #0f172a;
            --bg2:       #1e293b;
            --bg3:       #273549;
            --card:      #1e293b;
            --border:    #334155;
            --text:      #f1f5f9;
            --muted:     #94a3b8;
            --radius:    14px;
            --shadow-sm:    0 2px 8px rgba(0,0,0,.12);
            --shadow-md:    0 4px 16px rgba(0,0,0,.2);
            --shadow-lg:    0 8px 32px rgba(0,0,0,.3);
            --shadow-xl:    0 12px 48px rgba(0,0,0,.4);
            --transition:   all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.light-mode {
            --primary:   #f97316;
            --primary-dark: #ea6a0a;
            --secondary: #e2e8f0;
            --accent:    #0ea5e9;
            --success:   #10b981;
            --danger:    #ef4444;
            --warning:   #f59e0b;
            --bg:        #f8fafc;
            --bg2:       #f1f5f9;
            --bg3:       #e2e8f0;
            --card:      #ffffff;
            --border:    #cbd5e1;
            --text:      #0f172a;
            --muted:     #64748b;
            --radius:    14px;
            --shadow-sm:    0 2px 8px rgba(0,0,0,.06);
            --shadow-md:    0 4px 16px rgba(0,0,0,.08);
            --shadow-lg:    0 8px 32px rgba(0,0,0,.1);
            --shadow-xl:    0 12px 48px rgba(0,0,0,.12);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family:'Inter',sans-serif; background:var(--bg); color:var(--text);
            min-height:100vh; transition: var(--transition);
            font-weight: 500; letter-spacing: -0.3px;
        }

        /* ── Animations ── */
        @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
        @keyframes slideIn { from { opacity:0; transform:translateX(-20px); } to { opacity:1; transform:translateX(0); } }
        @keyframes pulse { 0%, 100% { opacity:1; } 50% { opacity:.6; } }
        @keyframes shimmer { 0% { background-position: -1000px 0; } 100% { background-position: 1000px 0; } }
        @keyframes glow { 0%, 100% { box-shadow: 0 0 5px rgba(249,115,22,0); } 50% { box-shadow: 0 0 15px rgba(249,115,22,.3); } }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top:0; left:0; width:260px; height:100vh;
            background:var(--bg2); border-right:1px solid var(--border);
            display:flex; flex-direction:column; z-index:100;
            transition: var(--transition);
            box-shadow: 2px 0 20px rgba(0,0,0,.1);
        }
        .sidebar-logo {
            padding:24px 20px 20px;
            display:flex; align-items:center; gap:12px;
            border-bottom:1px solid var(--border);
            animation: slideIn 0.5s ease-out;
        }
        .sidebar-logo .logo-icon {
            width:48px; height:48px;
            background:linear-gradient(135deg,var(--primary),#fb923c);
            border-radius:12px; display:flex; align-items:center; justify-content:center;
            font-size:24px; box-shadow: var(--shadow-md);
            transition: var(--transition);
            animation: glow 2s ease-in-out infinite;
        }
        .sidebar-logo .logo-icon:hover { transform: scale(1.05); }
        .sidebar-logo .logo-text { font-size:18px; font-weight:800; letter-spacing:-0.5px; }
        .sidebar-logo .logo-sub  { font-size:11px; color:var(--muted); margin-top:2px; }

        .sidebar-nav { flex:1; padding:16px 12px; overflow-y:auto; }
        .nav-section-title {
            font-size:10px; font-weight:700; color:var(--muted);
            text-transform:uppercase; letter-spacing:.12em; padding:8px 10px 4px;
        }
        .nav-item {
            display:flex; align-items:center; gap:12px; padding:12px 14px;
            border-radius:10px; color:var(--muted); text-decoration:none;
            font-size:14px; font-weight:500; transition: var(--transition);
            margin-bottom:4px; position:relative;
        }
        .nav-item:hover {
            background:rgba(249,115,22,.15); color:var(--primary);
            transform: translateX(4px);
        }
        .nav-item.active {
            background:rgba(249,115,22,.2); color:var(--primary);
            border-left:3px solid var(--primary);
            padding-left:11px;
        }
        .nav-item i { width:18px; text-align:center; transition: var(--transition); }
        .nav-item:hover i { transform: scale(1.1); }
        .nav-badge {
            margin-left:auto; background:linear-gradient(135deg,var(--primary),#fb923c);
            color:#fff; font-size:10px; padding:3px 8px; border-radius:20px;
            font-weight:700; animation: pulse 1.5s ease-in-out infinite;
        }

        .sidebar-footer {
            padding:16px; border-top:1px solid var(--border);
            animation: slideIn 0.5s ease-out 0.2s both;
        }
        .user-info {
            display:flex; align-items:center; gap:10px; padding:12px;
            background:var(--bg3); border-radius:12px;
            transition: var(--transition); cursor:pointer;
        }
        .user-info:hover { background:rgba(249,115,22,.1); transform: scale(1.02); }
        .user-avatar {
            width:40px; height:40px; border-radius:50%;
            background:linear-gradient(135deg,var(--primary),#fb923c);
            display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:14px; box-shadow: var(--shadow-md);
        }
        .user-name { font-size:13px; font-weight:700; }
        .user-role { font-size:11px; color:var(--muted); }
        .logout-btn {
            margin-top:12px; width:100%; padding:10px;
            background:rgba(239,68,68,.08); color:var(--danger);
            border:1px solid rgba(239,68,68,.2); border-radius:10px;
            cursor:pointer; font-size:13px; font-weight:600;
            font-family:inherit; transition: var(--transition);
        }
        .logout-btn:hover {
            background:var(--danger); color:#fff;
            transform: translateY(-2px); box-shadow: var(--shadow-md);
        }

        /* ── Main Content ── */
        .main-content { margin-left:260px; min-height:100vh; display:flex; flex-direction:column; }
        .topbar {
            background:var(--bg2); border-bottom:1px solid var(--border);
            padding:16px 28px; display:flex; align-items:center; justify-content:space-between;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }
        .topbar-title { font-size:22px; font-weight:800; letter-spacing:-0.5px; }
        .topbar-right { display:flex; align-items:center; gap:20px; }
        .wallet-badge {
            background:rgba(16,185,129,.12); color:var(--success);
            border:1px solid rgba(16,185,129,.3); padding:8px 16px;
            border-radius:20px; font-size:13px; font-weight:600;
            transition: var(--transition);
            animation: fadeIn 0.5s ease-out;
        }
        .wallet-badge:hover { background:rgba(16,185,129,.2); transform: scale(1.05); }

        .page-content { padding:28px; flex:1; animation: fadeIn 0.4s ease-out; }

        /* ── Cards ── */
        .card {
            background:var(--card); border:1px solid var(--border);
            border-radius:var(--radius); padding:24px;
            box-shadow: var(--shadow-md); transition: var(--transition);
            animation: fadeIn 0.5s ease-out;
        }
        .card:hover { box-shadow: var(--shadow-lg); }
        .card-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:24px;
        }
        .card-title { font-size:18px; font-weight:800; letter-spacing:-0.3px; }

        /* ── Stats ── */
        .stats-grid {
            display:grid; grid-template-columns:repeat(4,1fr);
            gap:24px; margin-bottom:32px;
        }
        .stat-card {
            background:var(--card); border:1px solid var(--border);
            border-radius:18px; padding:24px; box-shadow: var(--shadow-md);
            position:relative; overflow:hidden; transition: var(--transition);
            animation: fadeIn 0.5s ease-out;
        }
        .stat-card::before {
            content:''; position:absolute; top:0; right:0;
            width:100px; height:100px; border-radius:50%;
            transform:translate(30px,-30px); opacity:.08;
            transition: var(--transition);
        }
        .stat-card:hover {
            transform: translateY(-6px); box-shadow: var(--shadow-xl);
        }
        .stat-card:hover::before { opacity:.15; transform:translate(20px,-20px); }
        .stat-card.orange::before { background:var(--primary); }
        .stat-card.blue::before   { background:var(--accent); }
        .stat-card.green::before  { background:var(--success); }
        .stat-card.purple::before { background:#8b5cf6; }
        .stat-icon {
            width:52px; height:52px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            font-size:24px; margin-bottom:16px; transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        .stat-card:hover .stat-icon { transform: scale(1.1) rotate(5deg); }
        .stat-icon.orange { background:rgba(249,115,22,.15); color:var(--primary); }
        .stat-icon.blue   { background:rgba(14,165,233,.15);  color:var(--accent); }
        .stat-icon.green  { background:rgba(16,185,129,.15);  color:var(--success); }
        .stat-icon.purple { background:rgba(139,92,246,.15);  color:#8b5cf6; }
        .stat-value { font-size:32px; font-weight:900; letter-spacing:-0.5px; }
        .stat-label { font-size:12px; color:var(--muted); margin-top:6px; font-weight:600; }

        /* ── Tables ── */
        .table-wrap { overflow-x:auto; border-radius:12px; }
        table { width:100%; border-collapse:collapse; }
        th {
            text-align:left; font-size:11px; font-weight:700;
            color:var(--muted); text-transform:uppercase;
            letter-spacing:.08em; padding:14px 16px;
            border-bottom:1px solid var(--border);
            background:rgba(0,0,0,.05);
        }
        td {
            padding:16px; border-bottom:1px solid var(--border);
            font-size:14px; vertical-align:middle; transition: var(--transition);
        }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:rgba(249,115,22,.05); }

        /* ── Badges ── */
        .badge {
            display:inline-flex; align-items:center; padding:4px 12px;
            border-radius:20px; font-size:11px; font-weight:600;
            text-transform:capitalize; transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        .badge:hover { transform: scale(1.05); }
        .badge-active   { background:rgba(16,185,129,.15); color:var(--success); border:1px solid rgba(16,185,129,.3); }
        .badge-paused   { background:rgba(245,158,11,.15); color:var(--warning); border:1px solid rgba(245,158,11,.3); }
        .badge-cancelled{ background:rgba(239,68,68,.15);  color:var(--danger); border:1px solid rgba(239,68,68,.3); }
        .badge-expired  { background:rgba(148,163,184,.1); color:var(--muted); }
        .badge-pending  { background:rgba(245,158,11,.15); color:var(--warning); border:1px solid rgba(245,158,11,.3); }
        .badge-completed{ background:rgba(16,185,129,.15); color:var(--success); border:1px solid rgba(16,185,129,.3); }
        .badge-veg      { background:rgba(16,185,129,.15); color:var(--success); border:1px solid rgba(16,185,129,.3); }
        .badge-nonveg   { background:rgba(239,68,68,.15);  color:var(--danger);  border:1px solid rgba(239,68,68,.3); }
        .badge-weekly   { background:rgba(14,165,233,.15); color:var(--accent); border:1px solid rgba(14,165,233,.3); }
        .badge-monthly  { background:rgba(139,92,246,.15); color:#8b5cf6; border:1px solid rgba(139,92,246,.3); }

        /* ── Buttons ── */
        .btn {
            display:inline-flex; align-items:center; gap:8px; padding:10px 20px;
            border-radius:10px; font-size:14px; font-weight:600; cursor:pointer;
            border:none; text-decoration:none; transition: var(--transition);
            font-family:inherit; position:relative; overflow:hidden;
        }
        .btn::before {
            content:''; position:absolute; top:50%; left:50%;
            width:0; height:0; background:rgba(255,255,255,.2);
            border-radius:50%; transform:translate(-50%,-50%);
            transition: width 0.5s, height 0.5s;
        }
        .btn:active::before { width:300px; height:300px; }
        .btn-primary   {
            background:linear-gradient(135deg,var(--primary),#fb923c);
            color:#fff; box-shadow: var(--shadow-md);
        }
        .btn-primary:hover {
            transform:translateY(-2px); box-shadow: 0 8px 24px rgba(249,115,22,.4);
        }
        .btn-primary:active { transform:scale(0.98); }
        .btn-secondary {
            background:var(--bg3); color:var(--text);
            border:1px solid var(--border); transition: var(--transition);
        }
        .btn-secondary:hover {
            background:var(--bg2); border-color:var(--primary);
            transform:translateY(-2px); box-shadow: var(--shadow-md);
        }
        .btn-danger    {
            background:rgba(239,68,68,.08); color:var(--danger);
            border:1px solid rgba(239,68,68,.2); transition: var(--transition);
        }
        .btn-danger:hover {
            background:var(--danger); color:#fff;
            transform:translateY(-2px); box-shadow: var(--shadow-md);
        }
        .btn-success   {
            background:rgba(16,185,129,.08); color:var(--success);
            border:1px solid rgba(16,185,129,.2); transition: var(--transition);
        }
        .btn-success:hover {
            background:var(--success); color:#fff;
            transform:translateY(-2px); box-shadow: var(--shadow-md);
        }
        .btn-sm { padding:8px 14px; font-size:12px; }
        .btn-icon {
            width:40px; height:40px; padding:0; justify-content:center;
            border-radius:10px; transition: var(--transition);
        }
        .btn-icon:hover { transform: scale(1.08) rotate(5deg); }

        /* ── Forms ── */
        .form-group { margin-bottom:24px; }
        .form-label {
            display:block; font-size:13px; font-weight:700;
            color:var(--muted); margin-bottom:10px; letter-spacing:-0.2px;
        }
        .form-control {
            width:100%; padding:12px 16px; background:var(--bg3);
            border:1px solid var(--border); border-radius:10px;
            color:var(--text); font-size:14px; font-family:inherit;
            transition: var(--transition); font-weight:500;
        }
        .form-control:focus {
            outline:none; border-color:var(--primary);
            box-shadow: 0 0 0 4px rgba(249,115,22,.1);
            transform: translateY(-2px);
        }
        .form-control option { background:var(--bg2); }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
        .form-row-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:24px; }
        .form-check { display:flex; align-items:center; gap:12px; }
        .form-check input[type=checkbox] {
            width:18px; height:18px; accent-color:var(--primary);
            cursor:pointer; transition: var(--transition);
        }
        .form-check label { font-size:14px; cursor:pointer; font-weight:500; }

        /* ── Alerts ── */
        .alert {
            padding:16px 20px; border-radius:12px; font-size:14px;
            margin-bottom:24px; display:flex; align-items:center; gap:12px;
            animation: slideIn 0.3s ease-out; box-shadow: var(--shadow-md);
        }
        .alert-success {
            background:rgba(16,185,129,.12); border:1px solid rgba(16,185,129,.3);
            color:var(--success);
        }
        .alert-error   {
            background:rgba(239,68,68,.12);  border:1px solid rgba(239,68,68,.3);
            color:var(--danger);
        }
        .alert-warning {
            background:rgba(245,158,11,.12); border:1px solid rgba(245,158,11,.3);
            color:var(--warning);
        }

        /* ── Pagination ── */
        .pagination { display:flex; justify-content:center; gap:8px; margin-top:32px; }
        .pagination a, .pagination span {
            padding:8px 14px; border-radius:8px; font-size:13px;
            background:var(--bg3); border:1px solid var(--border);
            color:var(--text); text-decoration:none;
            transition: var(--transition); font-weight:600;
            cursor:pointer;
        }
        .pagination a:hover {
            background:var(--primary); border-color:var(--primary);
            color:#fff; transform:translateY(-2px);
        }
        .pagination .active span {
            background:linear-gradient(135deg,var(--primary),#fb923c);
            border-color:var(--primary); color:#fff;
            box-shadow: var(--shadow-md);
        }

        /* ── Meals grid ── */
        .meals-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:24px; }
        .meal-card {
            background:var(--card); border:1px solid var(--border);
            border-radius:18px; overflow:hidden;
            transition: var(--transition); animation: fadeIn 0.5s ease-out;
            box-shadow: var(--shadow-md);
        }
        .meal-card:hover {
            transform:translateY(-8px); box-shadow: var(--shadow-xl);
            border-color:var(--primary);
        }
        .meal-card-img {
            height:160px; background:linear-gradient(135deg,#f97316,#fb923c);
            display:flex; align-items:center; justify-content:center;
            font-size:48px; overflow:hidden; transition: var(--transition);
        }
        .meal-card:hover .meal-card-img { transform:scale(1.08) rotate(2deg); }
        .meal-card-body { padding:18px; }
        .meal-card-title { font-size:15px; font-weight:800; margin-bottom:8px; letter-spacing:-0.3px; }
        .meal-card-desc  { font-size:12px; color:var(--muted); margin-bottom:14px; line-height:1.6; font-weight:500; }
        .meal-card-meta  { display:flex; align-items:center; justify-content:space-between; }
        .meal-price      { font-size:18px; font-weight:800; color:var(--primary); }

        /* ── Plan cards ── */
        .plans-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:28px; }
        .plan-card {
            background:var(--card); border:2px solid var(--border);
            border-radius:20px; padding:32px; position:relative;
            transition: var(--transition); animation: fadeIn 0.5s ease-out;
            box-shadow: var(--shadow-lg);
        }
        .plan-card:hover {
            transform:translateY(-10px); border-color:var(--primary);
            box-shadow: 0 20px 50px rgba(249,115,22,.25);
        }
        .plan-card.popular {
            border-color:var(--primary);
            background:linear-gradient(135deg,var(--card),rgba(249,115,22,.05));
            transform:scale(1.02);
        }
        .popular-badge {
            position:absolute; top:-16px; left:50%; transform:translateX(-50%);
            background:linear-gradient(135deg,var(--primary),#fb923c);
            color:#fff; padding:6px 20px; border-radius:20px;
            font-size:11px; font-weight:700; white-space:nowrap;
            box-shadow: var(--shadow-md); animation: glow 2s ease-in-out infinite;
        }
        .plan-type {
            font-size:11px; font-weight:800; text-transform:uppercase;
            letter-spacing:.12em; color:var(--primary); margin-bottom:12px;
        }
        .plan-name { font-size:24px; font-weight:900; margin-bottom:8px; letter-spacing:-0.5px; }
        .plan-price { font-size:40px; font-weight:900; color:var(--primary); }
        .plan-price span { font-size:16px; color:var(--muted); font-weight:500; }
        .plan-features { list-style:none; margin:24px 0 32px; }
        .plan-features li {
            display:flex; align-items:center; gap:12px; font-size:13px;
            padding:10px 0; color:var(--muted); font-weight:500;
            transition: var(--transition);
        }
        .plan-features li:hover { transform:translateX(4px); }
        .plan-features li i { color:var(--success); width:18px; font-weight:700; }

        /* ── Day schedule ── */
        .day-row {
            background:var(--card); border:1px solid var(--border);
            border-radius:14px; padding:18px 22px; margin-bottom:14px;
            display:flex; align-items:center; gap:18px;
            transition: var(--transition); animation: slideIn 0.4s ease-out;
        }
        .day-row:hover {
            border-color:var(--primary); background:rgba(249,115,22,.03);
            box-shadow: var(--shadow-md);
        }
        .day-label { font-size:13px; font-weight:800; min-width:90px; color:var(--text); }
        .day-meals  { display:flex; gap:10px; flex:1; flex-wrap:wrap; }
        .meal-tag {
            background:var(--bg3); border:1px solid var(--border);
            border-radius:10px; padding:8px 14px; font-size:12px;
            font-weight:600; display:flex; align-items:center; gap:8px;
            transition: var(--transition);
        }
        .meal-tag:hover {
            background:rgba(249,115,22,.15); border-color:var(--primary);
            transform:scale(1.05);
        }
        .meal-tag .meal-time { color:var(--muted); font-weight:400; }
        .skipped { opacity:.5; text-decoration:line-through; }

        /* ── Utility ── */
        .text-primary { color:var(--primary); }
        .text-muted   { color:var(--muted); }
        .text-success { color:var(--success); }
        .text-danger  { color:var(--danger); }
        .fw-600 { font-weight:600; }
        .fw-700 { font-weight:700; }
        .fw-800 { font-weight:800; }
        .fw-900 { font-weight:900; }
        .mt-4 { margin-top:16px; }
        .mb-4 { margin-bottom:16px; }
        .d-flex { display:flex; align-items:center; }
        .gap-2 { gap:8px; }
        .gap-3 { gap:12px; }
        .justify-between { justify-content:space-between; }
        .ms-auto { margin-left:auto; }
        .text-right { text-align:right; }
        .w-100 { width:100%; }
        section.empty-state {
            text-align:center; padding:80px 40px; color:var(--muted);
            animation: fadeIn 0.5s ease-out;
        }
        section.empty-state i {
            font-size:64px; margin-bottom:20px; opacity:.2;
            display:block; transition: var(--transition);
        }
        section.empty-state:hover i { opacity:.4; transform:scale(1.1); }
        section.empty-state p { font-size:15px; font-weight:500; }

        /* ── Theme Toggle ── */
        .theme-toggle {
            background:var(--bg3); border:1px solid var(--border);
            color:var(--text); cursor:pointer; font-size:16px;
            width:40px; height:40px; display:flex; align-items:center;
            justify-content:center; border-radius:10px;
            transition: var(--transition); padding:0; font-weight:600;
            position:relative;
        }
        .theme-toggle:hover {
            background:rgba(249,115,22,.15); border-color:var(--primary);
            transform:scale(1.08) rotate(-10deg);
        }
        .theme-toggle i { transition: var(--transition); }

        @media(max-width:768px){
            .sidebar { transform:translateX(-260px); }
            .main-content { margin-left:0; }
            .stats-grid { grid-template-columns:1fr 1fr; }
            .form-row, .form-row-3 { grid-template-columns:1fr; }
            .meals-grid { grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:16px; }
            .plans-grid { grid-template-columns:1fr; }
        }
        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top:0; left:0; width:260px; height:100vh;
            background:var(--bg2); border-right:1px solid var(--border);
            display:flex; flex-direction:column; z-index:100;
            transition: transform .3s;
        }
        .sidebar-logo {
            padding:24px 20px 20px;
            display:flex; align-items:center; gap:12px;
            border-bottom:1px solid var(--border);
        }
        .sidebar-logo .logo-icon {
            width:42px; height:42px; background:linear-gradient(135deg,var(--primary),#fb923c);
            border-radius:10px; display:flex; align-items:center; justify-content:center;
            font-size:20px;
        }
        .sidebar-logo .logo-text { font-size:18px; font-weight:800; }
        .sidebar-logo .logo-sub  { font-size:11px; color:var(--muted); }

        .sidebar-nav { flex:1; padding:16px 12px; overflow-y:auto; }
        .nav-section-title { font-size:10px; font-weight:600; color:var(--muted); text-transform:uppercase;
            letter-spacing:.08em; padding:8px 10px 4px; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:11px 12px; border-radius:10px;
            color:var(--muted); text-decoration:none; font-size:14px; font-weight:500;
            transition:all .2s; margin-bottom:2px; }
        .nav-item:hover, .nav-item.active {
            background:rgba(249,115,22,.12); color:var(--primary);
        }
        .nav-item.active { border-left:3px solid var(--primary); }
        .nav-item i { width:18px; text-align:center; }
        .nav-badge { margin-left:auto; background:var(--primary); color:#fff;
            font-size:10px; padding:2px 7px; border-radius:20px; font-weight:700; }

        .sidebar-footer { padding:16px; border-top:1px solid var(--border); }
        .user-info { display:flex; align-items:center; gap:10px; padding:10px;
            background:var(--bg3); border-radius:10px; }
        .user-avatar { width:36px; height:36px; border-radius:50%;
            background:linear-gradient(135deg,var(--primary),#fb923c);
            display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; }
        .user-name { font-size:13px; font-weight:600; }
        .user-role { font-size:11px; color:var(--muted); }
        .logout-btn { margin-top:10px; width:100%; padding:9px; background:rgba(239,68,68,.1); color:var(--danger);
            border:1px solid rgba(239,68,68,.2); border-radius:8px; cursor:pointer; font-size:13px;
            font-family:inherit; transition:all .2s; }
        .logout-btn:hover { background:var(--danger); color:#fff; }

        /* ── Main Content ── */
        .main-content { margin-left:260px; min-height:100vh; display:flex; flex-direction:column; }
        .topbar { background:var(--bg2); border-bottom:1px solid var(--border);
            padding:16px 28px; display:flex; align-items:center; justify-content:space-between; }
        .topbar-title { font-size:20px; font-weight:700; }
        .topbar-right { display:flex; align-items:center; gap:16px; }
        .wallet-badge { background:rgba(16,185,129,.15); color:var(--success); border:1px solid rgba(16,185,129,.25);
            padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; }

        .page-content { padding:28px; flex:1; }

        /* ── Cards ── */
        .card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius);
            padding:24px; box-shadow:var(--shadow); }
        .card-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .card-title { font-size:16px; font-weight:700; }

        /* ── Stats ── */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:28px; }
        .stat-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius);
            padding:22px; box-shadow:var(--shadow); position:relative; overflow:hidden; }
        .stat-card::before { content:''; position:absolute; top:0; right:0; width:80px; height:80px;
            border-radius:50%; transform:translate(25px,-25px); opacity:.12; }
        .stat-card.orange::before { background:var(--primary); }
        .stat-card.blue::before   { background:var(--accent); }
        .stat-card.green::before  { background:var(--success); }
        .stat-card.purple::before { background:#8b5cf6; }
        .stat-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center;
            justify-content:center; font-size:18px; margin-bottom:14px; }
        .stat-icon.orange { background:rgba(249,115,22,.15); color:var(--primary); }
        .stat-icon.blue   { background:rgba(14,165,233,.15);  color:var(--accent); }
        .stat-icon.green  { background:rgba(16,185,129,.15);  color:var(--success); }
        .stat-icon.purple { background:rgba(139,92,246,.15);  color:#8b5cf6; }
        .stat-value { font-size:28px; font-weight:800; }
        .stat-label { font-size:12px; color:var(--muted); margin-top:4px; }

        /* ── Tables ── */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { text-align:left; font-size:11px; font-weight:600; color:var(--muted); text-transform:uppercase;
            letter-spacing:.06em; padding:12px 16px; border-bottom:1px solid var(--border); }
        td { padding:14px 16px; border-bottom:1px solid rgba(51,65,85,.5); font-size:14px; vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:rgba(255,255,255,.02); }

        /* ── Badges ── */
        .badge { display:inline-flex; align-items:center; padding:3px 10px; border-radius:20px;
            font-size:11px; font-weight:600; text-transform:capitalize; }
        .badge-active   { background:rgba(16,185,129,.15); color:var(--success); }
        .badge-paused   { background:rgba(245,158,11,.15); color:var(--warning); }
        .badge-cancelled{ background:rgba(239,68,68,.15);  color:var(--danger); }
        .badge-expired  { background:rgba(148,163,184,.1); color:var(--muted); }
        .badge-pending  { background:rgba(245,158,11,.15); color:var(--warning); }
        .badge-completed{ background:rgba(16,185,129,.15); color:var(--success); }
        .badge-veg      { background:rgba(16,185,129,.15); color:var(--success); border:1px solid rgba(16,185,129,.3); }
        .badge-nonveg   { background:rgba(239,68,68,.15);  color:var(--danger);  border:1px solid rgba(239,68,68,.3); }
        .badge-weekly   { background:rgba(14,165,233,.15); color:var(--accent); }
        .badge-monthly  { background:rgba(139,92,246,.15); color:#8b5cf6; }

        /* ── Buttons ── */
        .btn { display:inline-flex; align-items:center; gap:8px; padding:9px 18px; border-radius:9px;
            font-size:14px; font-weight:600; cursor:pointer; border:none; text-decoration:none;
            transition:all .2s; font-family:inherit; }
        .btn-primary   { background:linear-gradient(135deg,var(--primary),#fb923c); color:#fff; }
        .btn-primary:hover { transform:translateY(-1px); box-shadow:0 4px 16px rgba(249,115,22,.4); }
        .btn-secondary { background:var(--bg3); color:var(--text); border:1px solid var(--border); }
        .btn-secondary:hover { background:var(--bg2); }
        .btn-danger    { background:rgba(239,68,68,.1); color:var(--danger); border:1px solid rgba(239,68,68,.2); }
        .btn-danger:hover { background:var(--danger); color:#fff; }
        .btn-success   { background:rgba(16,185,129,.1); color:var(--success); border:1px solid rgba(16,185,129,.2); }
        .btn-success:hover { background:var(--success); color:#fff; }
        .btn-sm { padding:6px 12px; font-size:12px; }
        .btn-icon { width:34px; height:34px; padding:0; justify-content:center; border-radius:8px; }

        /* ── Forms ── */
        .form-group { margin-bottom:20px; }
        .form-label { display:block; font-size:13px; font-weight:600; color:var(--muted); margin-bottom:8px; }
        .form-control {
            width:100%; padding:11px 14px; background:var(--bg3); border:1px solid var(--border);
            border-radius:9px; color:var(--text); font-size:14px; font-family:inherit; transition:border-color .2s;
        }
        .form-control:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(249,115,22,.1); }
        .form-control option { background:var(--bg2); }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .form-row-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px; }
        .form-check { display:flex; align-items:center; gap:10px; }
        .form-check input[type=checkbox] { width:18px; height:18px; accent-color:var(--primary); cursor:pointer; }
        .form-check label { font-size:14px; cursor:pointer; }

        /* ── Alerts ── */
        .alert { padding:14px 18px; border-radius:10px; font-size:14px; margin-bottom:20px;
            display:flex; align-items:center; gap:10px; }
        .alert-success { background:rgba(16,185,129,.1); border:1px solid rgba(16,185,129,.25); color:var(--success); }
        .alert-error   { background:rgba(239,68,68,.1);  border:1px solid rgba(239,68,68,.25); color:var(--danger); }
        .alert-warning { background:rgba(245,158,11,.1); border:1px solid rgba(245,158,11,.25); color:var(--warning); }

        /* ── Pagination ── */
        .pagination { display:flex; justify-content:center; gap:6px; margin-top:24px; }
        .pagination a, .pagination span { padding:7px 13px; border-radius:8px; font-size:13px;
            background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none; transition:all .2s; }
        .pagination .active span { background:var(--primary); border-color:var(--primary); color:#fff; }
        .pagination a:hover { background:var(--primary); color:#fff; border-color:var(--primary); }

        /* ── Meals grid ── */
        .meals-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:20px; }
        .meal-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius);
            overflow:hidden; transition:transform .2s,box-shadow .2s; }
        .meal-card:hover { transform:translateY(-4px); box-shadow:0 8px 32px rgba(0,0,0,.4); }
        .meal-card-img { height:140px; background:linear-gradient(135deg,#f97316,#fb923c);
            display:flex; align-items:center; justify-content:center; font-size:48px; overflow:hidden; }
        .meal-card-body { padding:16px; }
        .meal-card-title { font-size:15px; font-weight:700; margin-bottom:6px; }
        .meal-card-desc  { font-size:12px; color:var(--muted); margin-bottom:12px; line-height:1.6; }
        .meal-card-meta  { display:flex; align-items:center; justify-content:space-between; }
        .meal-price      { font-size:16px; font-weight:800; color:var(--primary); }

        /* ── Plan cards ── */
        .plans-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:24px; }
        .plan-card { background:var(--card); border:1px solid var(--border); border-radius:18px;
            padding:28px; position:relative; transition:all .3s; }
        .plan-card:hover { transform:translateY(-6px); border-color:var(--primary); box-shadow:0 12px 40px rgba(249,115,22,.2); }
        .plan-card.popular { border-color:var(--primary); }
        .popular-badge { position:absolute; top:-12px; left:50%; transform:translateX(-50%);
            background:linear-gradient(135deg,var(--primary),#fb923c); color:#fff;
            padding:4px 16px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
        .plan-type { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em;
            color:var(--primary); margin-bottom:8px; }
        .plan-name { font-size:22px; font-weight:800; margin-bottom:6px; }
        .plan-price { font-size:36px; font-weight:800; color:var(--primary); }
        .plan-price span { font-size:16px; color:var(--muted); font-weight:400; }
        .plan-features { list-style:none; margin:18px 0 24px; }
        .plan-features li { display:flex; align-items:center; gap:10px; font-size:13px;
            padding:6px 0; color:var(--muted); }
        .plan-features li i { color:var(--success); width:16px; }

        /* ── Day schedule ── */
        .day-row { background:var(--card); border:1px solid var(--border); border-radius:12px;
            padding:16px 20px; margin-bottom:12px; display:flex; align-items:center; gap:16px; }
        .day-label { font-size:13px; font-weight:700; min-width:90px; }
        .day-meals  { display:flex; gap:10px; flex:1; flex-wrap:wrap; }
        .meal-tag { background:var(--bg3); border:1px solid var(--border); border-radius:8px;
            padding:8px 14px; font-size:12px; font-weight:600; display:flex; align-items:center; gap:8px; }
        .meal-tag .meal-time { color:var(--muted); font-weight:400; }
        .skipped { opacity:.4; text-decoration:line-through; }

        /* ── Utility ── */
        .text-primary { color:var(--primary); }
        .text-muted   { color:var(--muted); }
        .text-success { color:var(--success); }
        .text-danger  { color:var(--danger); }
        .fw-600 { font-weight:600; }
        .fw-700 { font-weight:700; }
        .fw-800 { font-weight:800; }
        .mt-4 { margin-top:16px; }
        .mb-4 { margin-bottom:16px; }
        .d-flex { display:flex; align-items:center; }
        .gap-2 { gap:8px; }
        .gap-3 { gap:12px; }
        .justify-between { justify-content:space-between; }
        .ms-auto { margin-left:auto; }
        .text-right { text-align:right; }
        .w-100 { width:100%; }
        section.empty-state { text-align:center; padding:60px 20px; color:var(--muted); }
        section.empty-state i { font-size:56px; margin-bottom:16px; opacity:.3; display:block; }
        section.empty-state p { font-size:15px; }

        /* ── Theme Toggle ── */
        .theme-toggle {
            background:none; border:none; color:var(--text); cursor:pointer; font-size:16px;
            width:36px; height:36px; display:flex; align-items:center; justify-content:center;
            border-radius:8px; transition:all .2s; padding:0;
        }
        .theme-toggle:hover { background:var(--bg3); }
        .theme-toggle i { transition:transform .3s; }

        @media(max-width:768px){
            .sidebar { transform:translateX(-260px); }
            .main-content { margin-left:0; }
            .stats-grid { grid-template-columns:1fr 1fr; }
            .form-row, .form-row-3 { grid-template-columns:1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon" style="background: transparent; box-shadow: none;">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
        </div>
        <div>
            <div class="logo-text">TiffinBox</div>
            <div class="logo-sub">Smart Mess System</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="nav-section-title">Admin Panel</div>
            <a href="{{ route('admin.dashboard') }}"     class="nav-item {{ request()->routeIs('admin.dashboard')    ? 'active':'' }}"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="{{ route('admin.plans') }}"         class="nav-item {{ request()->routeIs('admin.plans*')        ? 'active':'' }}"><i class="fas fa-tags"></i> Plans</a>
            <a href="{{ route('admin.meals') }}"         class="nav-item {{ request()->routeIs('admin.meals*')        ? 'active':'' }}"><i class="fas fa-utensils"></i> Meals</a>
            <a href="{{ route('admin.weekly-menu') }}"   class="nav-item {{ request()->routeIs('admin.weekly-menu*')  ? 'active':'' }}"><i class="fas fa-calendar-week"></i> Weekly Menu</a>
            <div class="nav-section-title" style="margin-top:8px">Management</div>
            <a href="{{ route('admin.users') }}"         class="nav-item {{ request()->routeIs('admin.users*')        ? 'active':'' }}"><i class="fas fa-users"></i> Users</a>
            <a href="{{ route('admin.payments') }}"      class="nav-item {{ request()->routeIs('admin.payments*')     ? 'active':'' }}"><i class="fas fa-indian-rupee-sign"></i> Payments</a>
            <a href="{{ route('admin.subscriptions') }}" class="nav-item {{ request()->routeIs('admin.subscriptions') ? 'active':'' }}"><i class="fas fa-file-contract"></i> Subscriptions</a>
            <a href="{{ route('admin.reports') }}"       class="nav-item {{ request()->routeIs('admin.reports')       ? 'active':'' }}"><i class="fas fa-chart-bar"></i> Reports</a>
        @else
            <div class="nav-section-title">My Account</div>
            <a href="{{ route('user.dashboard') }}"      class="nav-item {{ request()->routeIs('user.dashboard')      ? 'active':'' }}"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('plans.index') }}"         class="nav-item {{ request()->routeIs('plans.*')             ? 'active':'' }}"><i class="fas fa-tags"></i> Browse Plans</a>
            <a href="{{ route('user.subscriptions') }}"  class="nav-item {{ request()->routeIs('user.subscriptions')  ? 'active':'' }}"><i class="fas fa-file-contract"></i> My Subscriptions</a>
            <a href="{{ route('user.meal-selections') }}" class="nav-item {{ request()->routeIs('user.meal-selections') ? 'active':'' }}"><i class="fas fa-utensils"></i> Meal Selections</a>
            <div class="nav-section-title" style="margin-top:8px">Finance</div>
            <a href="{{ route('wallet.index') }}"        class="nav-item {{ request()->routeIs('wallet.*')           ? 'active':'' }}"><i class="fas fa-wallet"></i> Wallet</a>
            <a href="{{ route('user.payments') }}"       class="nav-item {{ request()->routeIs('user.payments')       ? 'active':'' }}"><i class="fas fa-receipt"></i> Payment History</a>
            <a href="{{ route('user.profile') }}"        class="nav-item {{ request()->routeIs('user.profile')        ? 'active':'' }}"><i class="fas fa-user-circle"></i> Profile</a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            @if(auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Avatar" style="width:36px;height:36px;border-radius:10px;object-fit:cover;flex-shrink:0;">
            @else
                <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--primary),#fb923c);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:800;color:#fff;flex-shrink:0;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
            @endif
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn" type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</aside>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            @if(!auth()->user()->isAdmin())
            <a href="{{ route('wallet.index') }}" class="wallet-badge" style="text-decoration:none">
                <i class="fas fa-wallet"></i> ₹{{ number_format(auth()->user()->wallet_balance, 2) }}
            </a>
            @endif
            <button class="theme-toggle" id="themeToggle" title="Toggle theme">
                <i class="fas fa-moon"></i>
            </button>
            <span style="font-size:13px; color:var(--muted)">{{ now()->format('D, d M Y') }}</span>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            </div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')

<script>
    // Theme toggle functionality
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;

    // Initialize theme from localStorage or system preference
    function initializeTheme() {
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const theme = savedTheme || (prefersDark ? 'dark' : 'dark');

        setTheme(theme);
    }

    function setTheme(theme) {
        if (theme === 'light') {
            document.body.classList.add('light-mode');
            themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            localStorage.setItem('theme', 'light');
        } else {
            document.body.classList.remove('light-mode');
            themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            localStorage.setItem('theme', 'dark');
        }
    }

    // Toggle theme on button click
    themeToggle.addEventListener('click', () => {
        const currentTheme = document.body.classList.contains('light-mode') ? 'light' : 'dark';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        setTheme(newTheme);
    });

    // Initialize on page load
    initializeTheme();
</script>
</body>
</html>
