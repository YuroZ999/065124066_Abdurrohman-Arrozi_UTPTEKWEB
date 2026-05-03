<?php
// header.php — Layout Navbar yang digunakan semua halaman
// Panggil dengan: require_once 'header.php';
// Sebelum include, set $pageTitle dan $activePage
$pageTitle  = $pageTitle  ?? 'Maroon Audio';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> — Maroon Audio Store</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Google Font: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ── Variabel Tema ────────────────────────── */
    :root {
      --maroon:       #8B1A1A;
      --maroon-dark:  #5C0F0F;
      --maroon-light: #B22222;
      --maroon-pale:  #FFF0F0;
      --gold:         #D4A017;
      --text-dark:    #1a1a2e;
      --text-muted:   #6c757d;
      --bg-body:      #f4f6f9;
      --card-shadow:  0 4px 20px rgba(139,26,26,.12);
      --radius:       14px;
      --transition:   .25s ease;
    }

    /* ── Global ───────────────────────────────── */
    * { box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg-body);
      color: var(--text-dark);
      min-height: 100vh;
    }

    /* ── Navbar ───────────────────────────────── */
    .navbar-custom {
      background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 60%, var(--maroon-light) 100%);
      box-shadow: 0 4px 20px rgba(92,15,15,.4);
      padding: .75rem 1.5rem;
      position: sticky;
      top: 0;
      z-index: 1030;
    }
    .navbar-brand-text {
      font-weight: 800;
      font-size: 1.35rem;
      color: #fff !important;
      letter-spacing: -.5px;
      display: flex;
      align-items: center;
      gap: .5rem;
      text-decoration: none;
    }
    .navbar-brand-text .brand-icon {
      width: 38px; height: 38px;
      background: rgba(255,255,255,.18);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem;
      border: 1.5px solid rgba(255,255,255,.3);
    }
    .navbar-brand-text small {
      display: block;
      font-size: .6rem;
      font-weight: 400;
      opacity: .75;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      line-height: 1;
    }

    .nav-link-custom {
      color: rgba(255,255,255,.82) !important;
      font-size: .88rem;
      font-weight: 500;
      padding: .45rem .9rem !important;
      border-radius: 8px;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: .4rem;
    }
    .nav-link-custom:hover, .nav-link-custom.active {
      background: rgba(255,255,255,.18);
      color: #fff !important;
    }
    .nav-link-custom.active {
      background: rgba(255,255,255,.22);
      font-weight: 600;
    }
    .navbar-toggler {
      border: 1.5px solid rgba(255,255,255,.35);
      padding: .3rem .6rem;
    }
    .navbar-toggler-icon {
      filter: brightness(10);
    }

    /* ── Main Content ─────────────────────────── */
    .main-content {
      padding: 1.75rem 1rem;
    }
    @media (min-width: 768px) {
      .main-content { padding: 2rem 2rem; }
    }

    /* ── Page Header ──────────────────────────── */
    .page-header {
      margin-bottom: 1.75rem;
    }
    .page-header h1 {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--maroon-dark);
      margin: 0;
    }
    .page-header p {
      color: var(--text-muted);
      font-size: .88rem;
      margin: .2rem 0 0;
    }
    .breadcrumb-custom {
      font-size: .8rem;
      color: var(--text-muted);
      margin-bottom: .4rem;
      display: flex;
      gap: .35rem;
      align-items: center;
    }
    .breadcrumb-custom a {
      color: var(--maroon);
      text-decoration: none;
    }

    /* ── Stat Cards ───────────────────────────── */
    .stat-card {
      background: #fff;
      border-radius: var(--radius);
      padding: 1.3rem 1.5rem;
      box-shadow: var(--card-shadow);
      display: flex;
      align-items: center;
      gap: 1rem;
      border-left: 4px solid transparent;
      transition: var(--transition);
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(139,26,26,.18); }
    .stat-card.c1 { border-color: var(--maroon); }
    .stat-card.c2 { border-color: #0d6efd; }
    .stat-card.c3 { border-color: #198754; }
    .stat-card.c4 { border-color: var(--gold); }
    .stat-icon {
      width: 52px; height: 52px;
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.4rem;
      flex-shrink: 0;
    }
    .stat-icon.bg-maroon { background: var(--maroon-pale); color: var(--maroon); }
    .stat-icon.bg-blue   { background: #e7f0ff; color: #0d6efd; }
    .stat-icon.bg-green  { background: #e6f5ec; color: #198754; }
    .stat-icon.bg-gold   { background: #fff8e6; color: var(--gold); }
    .stat-info .label {
      font-size: .75rem;
      font-weight: 500;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: .6px;
    }
    .stat-info .value {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text-dark);
      line-height: 1.2;
    }
    .stat-info .sub {
      font-size: .75rem;
      color: var(--text-muted);
    }

    /* ── Cards ────────────────────────────────── */
    .card-custom {
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--card-shadow);
      border: none;
    }
    .card-header-custom {
      background: #fff;
      border-bottom: 1px solid #eee;
      border-radius: var(--radius) var(--radius) 0 0 !important;
      padding: 1rem 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: .5rem;
    }
    .card-header-title {
      font-weight: 700;
      font-size: 1rem;
      color: var(--maroon-dark);
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    /* ── Buttons ──────────────────────────────── */
    .btn-maroon {
      background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
      color: #fff;
      border: none;
      border-radius: 9px;
      font-weight: 600;
      font-size: .875rem;
      padding: .5rem 1.1rem;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: .35rem;
    }
    .btn-maroon:hover { background: linear-gradient(135deg, #3d0808, var(--maroon-dark)); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 15px rgba(139,26,26,.35); }
    .btn-outline-maroon {
      border: 1.5px solid var(--maroon);
      color: var(--maroon);
      border-radius: 9px;
      font-weight: 600;
      font-size: .875rem;
      padding: .48rem 1.1rem;
      background: transparent;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: .35rem;
    }
    .btn-outline-maroon:hover { background: var(--maroon); color: #fff; }

    /* ── Table ────────────────────────────────── */
    .table-custom { border-radius: 0 0 var(--radius) var(--radius); overflow: hidden; }
    .table-custom thead th {
      background: #f8f9fa;
      color: var(--maroon-dark);
      font-size: .78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .7px;
      border: none;
      padding: .85rem 1rem;
    }
    .table-custom tbody tr {
      transition: var(--transition);
      border-bottom: 1px solid #f0f0f0;
    }
    .table-custom tbody tr:hover { background: var(--maroon-pale); }
    .table-custom td {
      padding: .85rem 1rem;
      vertical-align: middle;
      font-size: .88rem;
      border: none;
    }
    .product-img {
      width: 52px; height: 52px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid #eee;
    }
    .product-img-placeholder {
      width: 52px; height: 52px;
      border-radius: 10px;
      background: var(--maroon-pale);
      display: flex; align-items: center; justify-content: center;
      color: var(--maroon);
      font-size: 1.3rem;
      border: 2px solid #f5d0d0;
    }
    .product-name { font-weight: 600; font-size: .9rem; }
    .product-brand { font-size: .78rem; color: var(--text-muted); }
    .price-text { font-weight: 700; color: var(--maroon); font-size: .9rem; }

    /* ── Badges ───────────────────────────────── */
    .badge-cat {
      font-size: .72rem;
      padding: .35em .65em;
      border-radius: 6px;
      font-weight: 600;
    }
    .badge-earphone  { background: #e8f4ff; color: #0050c7; }
    .badge-headphone { background: #fff0e8; color: #c75000; }
    .badge-speaker   { background: #e8fff0; color: #008040; }
    .badge-amplifier { background: #f5e8ff; color: #7000c7; }
    .badge-aksesoris { background: #fff8e8; color: #c79000; }

    .stock-badge {
      font-size: .78rem;
      font-weight: 600;
      padding: .3em .6em;
      border-radius: 6px;
    }
    .stock-ok   { background: #e8f5e9; color: #2e7d32; }
    .stock-low  { background: #fff3e0; color: #e65100; }
    .stock-out  { background: #fde8e8; color: #c62828; }

    /* ── Action Buttons ───────────────────────── */
    .btn-act {
      width: 33px; height: 33px;
      border-radius: 8px;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: .85rem;
      cursor: pointer;
      transition: var(--transition);
      text-decoration: none;
    }
    .btn-edit  { background: #e8f4ff; color: #0050c7; }
    .btn-edit:hover  { background: #0050c7; color: #fff; }
    .btn-del   { background: #fde8e8; color: #c62828; }
    .btn-del:hover   { background: #c62828; color: #fff; }

    /* ── Form Styles ──────────────────────────── */
    .form-label-custom {
      font-size: .82rem;
      font-weight: 600;
      color: var(--maroon-dark);
      margin-bottom: .35rem;
    }
    .form-control-custom, .form-select-custom {
      border: 1.5px solid #ddd;
      border-radius: 9px;
      padding: .55rem .9rem;
      font-size: .88rem;
      font-family: 'Poppins', sans-serif;
      transition: var(--transition);
      background: #fff;
    }
    .form-control-custom:focus, .form-select-custom:focus {
      border-color: var(--maroon);
      box-shadow: 0 0 0 3px rgba(139,26,26,.12);
      outline: none;
    }
    .form-control-custom.is-invalid { border-color: #dc3545; }
    .invalid-msg { font-size: .78rem; color: #dc3545; margin-top: .25rem; }

    /* ── Search Bar ───────────────────────────── */
    .search-wrap {
      position: relative;
    }
    .search-wrap .bi-search {
      position: absolute;
      left: .85rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: .9rem;
    }
    .search-wrap input {
      padding-left: 2.3rem;
    }

    /* ── Alert Toast ──────────────────────────── */
    .alert-custom {
      border-radius: 10px;
      border: none;
      font-size: .88rem;
      font-weight: 500;
      padding: .75rem 1.1rem;
      display: flex;
      align-items: center;
      gap: .6rem;
    }
    .alert-success-custom { background: #e8f5e9; color: #1b5e20; }
    .alert-danger-custom  { background: #fde8e8; color: #7f0000; }

    /* ── Empty State ──────────────────────────── */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
    }
    .empty-state i { font-size: 3.5rem; color: #ddd; margin-bottom: 1rem; }
    .empty-state h5 { color: var(--text-muted); font-weight: 600; }
    .empty-state p  { color: #aaa; font-size: .87rem; }

    /* ── Footer ───────────────────────────────── */
    footer {
      text-align: center;
      font-size: .78rem;
      color: var(--text-muted);
      padding: 1.5rem 1rem;
      border-top: 1px solid #eee;
      margin-top: 2rem;
    }
    footer strong { color: var(--maroon); }

    /* ── Responsive tweaks ────────────────────── */
    @media (max-width: 575px) {
      .stat-card { padding: 1rem; }
      .stat-icon { width: 44px; height: 44px; font-size: 1.2rem; }
      .stat-info .value { font-size: 1.2rem; }
      .hide-xs { display: none !important; }
      .page-header h1 { font-size: 1.3rem; }
    }
  </style>
</head>
<body>

<!-- ════ NAVBAR ════════════════════════════════════════ -->
<nav class="navbar navbar-custom navbar-expand-md">
  <div class="container-fluid">

    <a href="index.php" class="navbar-brand-text">
      <div class="brand-icon"><i class="bi bi-headphones"></i></div>
      <div>
        Maroon Audio
        <small>Sound & Tech Store</small>
      </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-1 mt-2 mt-md-0">
        <li class="nav-item">
          <a class="nav-link-custom <?= $activePage==='home' ? 'active' : '' ?>" href="index.php">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link-custom <?= $activePage==='create' ? 'active' : '' ?>" href="create.php">
            <i class="bi bi-plus-circle-fill"></i> Tambah Produk
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link-custom" href="index.php?category=Earphone">
            <i class="bi bi-earbuds"></i> Earphone
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link-custom" href="index.php?category=Headphone">
            <i class="bi bi-headphones"></i> Headphone
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- ════ END NAVBAR ════════════════════════════════════ -->

<div class="main-content"></div>