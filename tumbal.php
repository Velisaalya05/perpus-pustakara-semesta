<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pustakara – Pembelian Buku</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #f5f0e8;
      --sidebar:   #1e1408;
      --sidebar-hover: #2e200e;
      --accent:    #3d1f00;
      --accent2:   #c8860a;
      --card:      #ffffff;
      --text:      #1a1008;
      --muted:     #7a6a55;
      --border:    #e3d9c8;
      --green:     #2d7a3a;
      --green-bg:  #e6f4e9;
      --yellow:    #b07a00;
      --yellow-bg: #fff8e1;
      --red:       #c0392b;
      --red-bg:    #fdecea;
      --radius:    12px;
      --shadow:    0 2px 12px rgba(60,30,0,.08);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      min-height: 100vh;
    }

    /* ── SIDEBAR ── */
    .sidebar {
      width: 210px;
      min-height: 100vh;
      background: var(--sidebar);
      display: flex;
      flex-direction: column;
      padding: 28px 0 20px;
      flex-shrink: 0;
    }
    .sidebar-logo {
      font-size: 1.25rem;
      font-weight: 800;
      color: #fff;
      letter-spacing: .04em;
      padding: 0 24px 28px;
    }
    .sidebar nav { flex: 1; }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 24px;
      color: #c9b49a;
      font-size: .82rem;
      font-weight: 500;
      cursor: pointer;
      transition: background .15s, color .15s;
      text-decoration: none;
    }
    .nav-item:hover { background: var(--sidebar-hover); color: #fff; }
    .nav-item.active { background: var(--accent2); color: #fff; border-radius: 0 8px 8px 0; margin-right: 16px; }
    .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }

    .sidebar-logout {
      padding: 11px 24px;
      display: flex;
      align-items: center;
      gap: 12px;
      color: #c9b49a;
      font-size: .82rem;
      font-weight: 500;
      cursor: pointer;
      transition: color .15s;
    }
    .sidebar-logout:hover { color: #fff; }
    .sidebar-logout svg { width: 17px; height: 17px; }

    /* ── MAIN ── */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    /* ── TOPBAR ── */
    .topbar {
      background: var(--card);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 28px;
    }
    .topbar h1 { font-size: 1.15rem; font-weight: 700; }
    .topbar-right { display: flex; align-items: center; gap: 12px; }
    .btn-new {
      display: flex; align-items: center; gap: 8px;
      background: var(--accent); color: #fff;
      border: none; border-radius: 8px;
      padding: 9px 18px; font-family: 'Poppins', sans-serif;
      font-size: .82rem; font-weight: 600; cursor: pointer;
      transition: background .15s;
    }
    .btn-new:hover { background: #5a2e00; }
    .btn-new svg { width: 15px; height: 15px; }
    .search-bar {
      display: flex; align-items: center; gap: 8px;
      background: var(--bg); border: 1px solid var(--border);
      border-radius: 8px; padding: 8px 14px;
    }
    .search-bar input {
      border: none; background: transparent;
      font-family: 'Poppins', sans-serif; font-size: .82rem; color: var(--text);
      outline: none; width: 180px;
    }
    .search-bar input::placeholder { color: var(--muted); }
    .search-bar svg { width: 15px; height: 15px; color: var(--muted); }
    .avatar {
      width: 38px; height: 38px; border-radius: 50%;
      background: var(--accent); color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: .85rem;
    }

    /* ── CONTENT ── */
    .content {
      flex: 1;
      display: grid;
      grid-template-columns: 1fr 300px;
      gap: 20px;
      padding: 22px 28px;
      overflow-y: auto;
    }

    /* ── CARDS ── */
    .card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 22px;
    }
    .card-title {
      display: flex; align-items: center; gap: 8px;
      font-size: .95rem; font-weight: 700; margin-bottom: 18px;
    }
    .card-title svg { width: 18px; height: 18px; color: var(--accent2); }

    /* ── BOOK DETAIL ── */
    .book-detail {
      display: flex;
      gap: 20px;
      align-items: flex-start;
    }
    .book-cover {
      width: 130px; height: 185px; border-radius: 8px;
      background: linear-gradient(145deg, #3d2205 0%, #7a4010 50%, #c8860a 100%);
      flex-shrink: 0; overflow: hidden; position: relative;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 4px 4px 16px rgba(0,0,0,.25);
    }
    .book-cover-inner { text-align: center; color: #f5ddb0; padding: 12px; }
    .book-cover-inner .bk-title { font-size: .75rem; font-weight: 700; line-height: 1.3; text-transform: uppercase; letter-spacing: .05em; }
    .book-cover-inner .bk-author { font-size: .6rem; margin-top: 6px; opacity: .8; }
    .book-cover-inner .bk-icon { font-size: 2rem; margin-bottom: 6px; }

    .book-info { flex: 1; }
    .book-info h2 { font-size: 1.1rem; font-weight: 700; margin-bottom: 2px; }
    .book-info .author { color: var(--muted); font-size: .82rem; margin-bottom: 14px; }
    .meta-grid { display: grid; grid-template-columns: 80px 1fr; gap: 5px 8px; font-size: .8rem; margin-bottom: 14px; }
    .meta-label { color: var(--muted); }
    .meta-val { color: var(--text); font-weight: 500; }
    .price-tag { font-size: 1.3rem; font-weight: 800; color: var(--accent); }
    .price-label { font-size: .75rem; color: var(--muted); font-weight: 400; margin-bottom: 4px; }

    .ringkasan {
      flex: 0 0 220px;
      background: var(--bg);
      border-radius: 10px;
      padding: 18px;
    }
    .ringkasan .rtitle {
      display: flex; align-items: center; gap: 6px;
      font-size: .85rem; font-weight: 700; margin-bottom: 14px;
    }
    .ringkasan .rtitle svg { width: 15px; height: 15px; color: var(--accent2); }
    .r-row { display: flex; justify-content: space-between; font-size: .8rem; margin-bottom: 8px; color: var(--muted); }
    .r-row span:last-child { color: var(--text); font-weight: 500; }
    .r-divider { border: none; border-top: 1px solid var(--border); margin: 10px 0; }
    .r-total { display: flex; justify-content: space-between; font-weight: 700; font-size: .85rem; margin-bottom: 14px; }
    .r-total .total-amount { color: var(--accent); font-size: 1rem; }
    .btn-pay {
      width: 100%; background: var(--accent); color: #fff;
      border: none; border-radius: 8px; padding: 11px;
      font-family: 'Poppins', sans-serif; font-size: .85rem;
      font-weight: 600; cursor: pointer; display: flex;
      align-items: center; justify-content: center; gap: 8px;
      transition: background .15s;
    }
    .btn-pay:hover { background: #5a2e00; }
    .btn-pay svg { width: 15px; height: 15px; }
    .secure-note { text-align: center; font-size: .7rem; color: var(--muted); margin-top: 8px; display: flex; align-items: center; justify-content: center; gap: 4px; }
    .secure-note svg { width: 11px; height: 11px; }

    /* ── STEPPER ── */
    .stepper {
      display: flex; align-items: center; gap: 0;
      padding: 18px 22px; background: var(--bg);
      border-radius: 10px; margin-top: 18px;
    }
    .step { display: flex; align-items: center; gap: 8px; font-size: .78rem; color: var(--muted); }
    .step.active { color: var(--accent); font-weight: 600; }
    .step.done { color: #92650a; font-weight: 600; }
    .step-icon { width: 28px; height: 28px; border-radius: 50%; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: .7rem; flex-shrink: 0; }
    .step.active .step-icon { border-color: var(--accent); background: var(--accent); color: #fff; }
    .step.done .step-icon { border-color: #c8860a; background: linear-gradient(135deg, #c8860a, #e6a020); color: #fff; box-shadow: 0 2px 8px rgba(200,134,10,.35); }
    .step-arrow { flex: 1; height: 1px; background: var(--border); margin: 0 10px; min-width: 24px; }

    /* ── PURCHASE HISTORY TABLE ── */
    .table-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 16px;
    }
    .filter-select {
      display: flex; align-items: center; gap: 6px;
      border: 1px solid var(--border); border-radius: 8px;
      padding: 7px 14px; font-family: 'Poppins', sans-serif;
      font-size: .78rem; background: var(--card); color: var(--text);
      cursor: pointer;
    }
    .filter-select svg { width: 13px; height: 13px; color: var(--muted); }

    table { width: 100%; border-collapse: collapse; }
    thead th {
      font-size: .75rem; font-weight: 600; color: var(--muted);
      text-align: left; padding: 8px 10px; border-bottom: 1px solid var(--border);
    }
    tbody tr { transition: background .1s; }
    tbody tr:hover { background: var(--bg); }
    tbody td { padding: 12px 10px; font-size: .8rem; vertical-align: middle; border-bottom: 1px solid #f0e9dc; }

    .book-cell { display: flex; align-items: center; gap: 10px; }
    .book-thumb {
      width: 36px; height: 48px; border-radius: 5px;
      background: linear-gradient(135deg, #3d2205, #c8860a);
      flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: .7rem;
    }
    .book-thumb-alt1 { background: linear-gradient(135deg, #1a3a2a, #4a9070); }
    .book-thumb-alt2 { background: linear-gradient(135deg, #2a1a3a, #8060a0); }
    .book-thumb-alt3 { background: linear-gradient(135deg, #3a2a1a, #a08050); }
    .book-thumb-alt4 { background: linear-gradient(135deg, #1a2a3a, #506080); }

    .book-name { font-weight: 600; font-size: .8rem; }
    .book-auth { font-size: .72rem; color: var(--muted); }

    .badge {
      display: inline-block; padding: 3px 10px; border-radius: 20px;
      font-size: .7rem; font-weight: 600;
    }
    .badge-green { background: var(--green-bg); color: var(--green); }
    .badge-yellow { background: var(--yellow-bg); color: var(--yellow); }
    .badge-red { background: var(--red-bg); color: var(--red); }

    .btn-detail {
      display: flex; align-items: center; gap: 5px;
      background: transparent; border: none; color: var(--accent2);
      font-family: 'Poppins', sans-serif; font-size: .78rem;
      font-weight: 600; cursor: pointer; transition: color .15s;
    }
    .btn-detail:hover { color: var(--accent); }
    .btn-detail svg { width: 13px; height: 13px; }

    input[type="checkbox"] { accent-color: var(--accent); width: 14px; height: 14px; cursor: pointer; }

    /* ── PAGINATION ── */
    .pagination {
      display: flex; align-items: center; justify-content: space-between;
      margin-top: 16px; font-size: .78rem; color: var(--muted);
    }
    .page-btns { display: flex; gap: 6px; align-items: center; }
    .page-btn {
      width: 30px; height: 30px; border-radius: 6px;
      border: 1px solid var(--border); background: var(--card);
      display: flex; align-items: center; justify-content: center;
      font-size: .78rem; font-family: 'Poppins', sans-serif;
      cursor: pointer; transition: all .15s; font-weight: 500;
    }
    .page-btn:hover { border-color: var(--accent2); color: var(--accent2); }
    .page-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
    .page-btn svg { width: 12px; height: 12px; }

    /* ── RIGHT SIDEBAR ── */
    .right-col { display: flex; flex-direction: column; gap: 18px; }

    /* RIWAYAT TRANSAKSI */
    .trx-list { display: flex; flex-direction: column; gap: 10px; }
    .trx-item { display: flex; align-items: center; gap: 10px; }
    .trx-thumb {
      width: 42px; height: 56px; border-radius: 6px;
      flex-shrink: 0;
    }
    .trx-info { flex: 1; }
    .trx-id { font-size: .72rem; color: var(--muted); font-weight: 500; }
    .trx-date { font-size: .68rem; color: var(--muted); }
    .trx-name { font-size: .78rem; font-weight: 600; }
    .trx-badge { font-size: .65rem; padding: 2px 8px; border-radius: 12px; font-weight: 600; white-space: nowrap; }

    .btn-lihat {
      width: 100%; background: transparent;
      border: 1px solid var(--border); border-radius: 8px;
      padding: 9px; font-family: 'Poppins', sans-serif;
      font-size: .78rem; font-weight: 600; color: var(--text);
      cursor: pointer; margin-top: 10px; transition: border-color .15s, color .15s;
    }
    .btn-lihat:hover { border-color: var(--accent2); color: var(--accent2); }

    /* BANTUAN */
    .bantuan-text { font-size: .8rem; color: var(--muted); margin-bottom: 14px; }
    .btn-hubungi {
      background: var(--accent); color: #fff; border: none;
      border-radius: 8px; padding: 10px 20px;
      font-family: 'Poppins', sans-serif; font-size: .82rem;
      font-weight: 600; cursor: pointer; transition: background .15s;
    }
    .btn-hubungi:hover { background: #5a2e00; }

    /* FOOTER */
    .footer {
      text-align: center; font-size: .72rem; color: var(--muted);
      padding: 16px 28px; border-top: 1px solid var(--border);
      background: var(--card);
    }
  </style>
</head>
<body>

<!-- ════════ SIDEBAR ════════ -->
<aside class="sidebar">
  <div class="sidebar-logo">PUSTAKARA</div>
  <nav>
    <a class="nav-item" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a class="nav-item" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
      Manajemen User
    </a>
    <a class="nav-item" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
      Manajemen Buku
    </a>
    <a class="nav-item" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
      Peminjaman
    </a>
    <a class="nav-item" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 14l-4-4 4-4"/><path d="M5 10h11a4 4 0 0 1 0 8h-1"/></svg>
      Pengembalian
    </a>
    <a class="nav-item active" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
      Pembelian
    </a>
    <a class="nav-item" href="#">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      Riwayat Pembelian
    </a>
  </nav>
  <div class="sidebar-logout">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    Logout
  </div>
</aside>

<!-- ════════ MAIN ════════ -->
<div class="main">

  <!-- TOPBAR -->
  <header class="topbar">
    <h1>Pembelian Buku</h1>
    <div class="topbar-right">
      <button class="btn-new">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Pembelian Baru
      </button>
      <div class="search-bar">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Cari buku, transaksi..." />
      </div>
      <div class="avatar">AD</div>
    </div>
  </header>

  <!-- CONTENT -->
  <div class="content">

    <!-- LEFT COLUMN -->
    <div>

      <!-- DETAIL BUKU -->
      <div class="card">
        <div class="card-title">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          Detail Buku
        </div>
        <div class="book-detail">
          <!-- Cover -->
          <div class="book-cover">
            <div class="book-cover-inner">
              <div class="bk-icon">🌲</div>
              <div class="bk-title">The Whispering Woods</div>
              <div class="bk-author">A. S. Croft</div>
            </div>
          </div>
          <!-- Info -->
          <div class="book-info">
            <h2>The Whispering Woods</h2>
            <div class="author">A. S. Croft</div>
            <div class="meta-grid">
              <span class="meta-label">Kategori</span><span class="meta-val">: Fiksi, Misteri</span>
              <span class="meta-label">Penerbit</span><span class="meta-val">: Maple Press</span>
              <span class="meta-label">Stok</span><span class="meta-val">: Tersedia (12)</span>
            </div>
            <div class="price-label">Harga</div>
            <div class="price-tag">Rp 125.000</div>
          </div>
          <!-- Ringkasan -->
          <div class="ringkasan">
            <div class="rtitle">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
              Ringkasan Pembelian
            </div>
            <div class="r-row"><span>Subtotal</span><span>Rp 125.000</span></div>
            <hr class="r-divider"/>
            <div class="r-total"><span>Total Bayar</span><span class="total-amount">Rp 138.750</span></div>
            <button class="btn-pay">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
              Bayar Sekarang
            </button>
            <div class="secure-note">
              Pembayaran aman dengan Midtrans
            </div>
          </div>
        </div>

        <!-- STEPPER -->
        <div class="stepper">
          <div class="step done">
            <div class="step-icon">
              <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            1. Pilih Buku
          </div>
          <div class="step-arrow"></div>
          <div class="step active">
            <div class="step-icon">
              <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            2. Konfirmasi &amp; Bayar
          </div>
          <div class="step-arrow"></div>
          <div class="step done">
            <div class="step-icon">
              <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            3. Pembayaran
          </div>
          <div class="step-arrow"></div>
          <div class="step done">
            <div class="step-icon">
              <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            4. Selesai
          </div>
        </div>
      </div>

      <!-- RIWAYAT PEMBELIAN TABLE -->
      <div class="card" style="margin-top:18px;">
        <div class="table-header">
          <div class="card-title" style="margin-bottom:0;">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Riwayat Pembelian
          </div>
          <div style="display:flex;gap:10px;align-items:center;">
            <button class="btn-new" style="font-size:.78rem;padding:7px 14px;">
              <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" width="13" height="13"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Pembelian Baru
            </button>
            <div class="filter-select">
              Semua Status
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
        </div>
        <table>
          <thead>
            <tr>
              <th>ID TRANSAKSI</th>
              <th>BUKU</th>
              <th>TANGGAL</th>
              <th>TOTAL</th>
              <th>METODE</th>
              <th>STATUS</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="font-weight:600;font-size:.78rem;">TRX2504300005</td>
              <td><div class="book-cell"><div class="book-thumb">📖</div><div><div class="book-name">The Whispering Woods</div><div class="book-auth">A. S. Croft</div></div></div></td>
              <td style="font-size:.78rem;">30 Apr 2026<br><span style="color:var(--muted);font-size:.7rem;">13:10</span></td>
              <td style="font-weight:600;font-size:.8rem;">Rp 138.750</td>
              <td style="font-size:.78rem;color:var(--muted);">Midtrans</td>
              <td><span class="badge badge-green">Berhasil</span></td>
            </tr>
            <tr>
              <td style="font-weight:600;font-size:.78rem;">TRX2504300004</td>
              <td><div class="book-cell"><div class="book-thumb book-thumb-alt1">📗</div><div><div class="book-name">The Gilded Quill</div><div class="book-auth">E. J. Vance</div></div></div></td>
              <td style="font-size:.78rem;">30 Apr 2026<br><span style="color:var(--muted);font-size:.7rem;">12:45</span></td>
              <td style="font-weight:600;font-size:.8rem;">Rp 108.780</td>
              <td style="font-size:.78rem;color:var(--muted);">Midtrans</td>
              <td><span class="badge badge-green">Berhasil</span></td>
            </tr>
            <tr>
              <td style="font-weight:600;font-size:.78rem;">TRX2504300003</td>
              <td><div class="book-cell"><div class="book-thumb book-thumb-alt2">📘</div><div><div class="book-name">The Ancient Map</div><div class="book-auth">J. K. Duncan</div></div></div></td>
              <td style="font-size:.78rem;">29 Apr 2026<br><span style="color:var(--muted);font-size:.7rem;">16:22</span></td>
              <td style="font-weight:600;font-size:.8rem;">Rp 124.320</td>
              <td style="font-size:.78rem;color:var(--muted);">Midtrans</td>
              <td><span class="badge badge-yellow">Tertunda</span></td>
            </tr>
            <tr>
              <td style="font-weight:600;font-size:.78rem;">TRX2504300002</td>
              <td><div class="book-cell"><div class="book-thumb book-thumb-alt3">📙</div><div><div class="book-name">Written in Dust</div><div class="book-auth">G. G. Caldwell</div></div></div></td>
              <td style="font-size:.78rem;">29 Apr 2026<br><span style="color:var(--muted);font-size:.7rem;">15:05</span></td>
              <td style="font-weight:600;font-size:.8rem;">Rp 97.230</td>
              <td style="font-size:.78rem;color:var(--muted);">Midtrans</td>
              <td><span class="badge badge-red">Gagal</span></td>
            </tr>
            <tr>
              <td style="font-weight:600;font-size:.78rem;">TRX2504300001</td>
              <td><div class="book-cell"><div class="book-thumb book-thumb-alt4">📕</div><div><div class="book-name">Echoes of the Past</div><div class="book-auth">L. Blackwood</div></div></div></td>
              <td style="font-size:.78rem;">28 Apr 2026<br><span style="color:var(--muted);font-size:.7rem;">11:32</span></td>
              <td style="font-weight:600;font-size:.8rem;">Rp 142.890</td>
              <td style="font-size:.78rem;color:var(--muted);">Midtrans</td>
              <td><span class="badge badge-green">Berhasil</span></td>
            </tr>
          </tbody>
        </table>
        <div class="pagination">
          <span>Menampilkan 1 sampai 5 dari 12 transaksi</span>
          <div class="page-btns">
            <button class="page-btn"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <button class="page-btn"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="right-col">

      <!-- RIWAYAT TRANSAKSI TERAKHIR -->
      <div class="card">
        <div class="card-title">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          Riwayat Transaksi Terakhir
        </div>
        <div class="trx-list">
          <div class="trx-item">
            <div class="book-thumb trx-thumb" style="background:linear-gradient(135deg,#3d2205,#c8860a);">📖</div>
            <div class="trx-info">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                  <div class="trx-id">TRX2504300005</div>
                  <div class="trx-date">30 Apr 2026, 13:10</div>
                  <div class="trx-name">The Whispering Woods</div>
                </div>
                <span class="badge badge-green trx-badge">BERHASIL</span>
              </div>
            </div>
          </div>
          <div class="trx-item">
            <div class="book-thumb trx-thumb" style="background:linear-gradient(135deg,#1a3a2a,#4a9070);">📗</div>
            <div class="trx-info">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                  <div class="trx-id">TRX2504300004</div>
                  <div class="trx-date">30 Apr 2026, 12:45</div>
                  <div class="trx-name">The Gilded Quill</div>
                </div>
                <span class="badge badge-green trx-badge">BERHASIL</span>
              </div>
            </div>
          </div>
          <div class="trx-item">
            <div class="book-thumb trx-thumb" style="background:linear-gradient(135deg,#2a1a3a,#8060a0);">📘</div>
            <div class="trx-info">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                  <div class="trx-id">TRX2504300003</div>
                  <div class="trx-date">29 Apr 2026, 16:22</div>
                  <div class="trx-name">The Ancient Map</div>
                </div>
                <span class="badge badge-yellow trx-badge">TERTUNDA</span>
              </div>
            </div>
          </div>
          <div class="trx-item">
            <div class="book-thumb trx-thumb" style="background:linear-gradient(135deg,#3a2a1a,#a08050);">📙</div>
            <div class="trx-info">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                  <div class="trx-id">TRX2504300002</div>
                  <div class="trx-date">29 Apr 2026, 15:05</div>
                  <div class="trx-name">Written in Dust</div>
                </div>
                <span class="badge badge-red trx-badge">GAGAL</span>
              </div>
            </div>
          </div>
          <div class="trx-item">
            <div class="book-thumb trx-thumb" style="background:linear-gradient(135deg,#1a2a3a,#506080);">📕</div>
            <div class="trx-info">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                  <div class="trx-id">TRX2504300001</div>
                  <div class="trx-date">28 Apr 2026, 11:32</div>
                  <div class="trx-name">Echoes of the Past</div>
                </div>
                <span class="badge badge-green trx-badge">BERHASIL</span>
              </div>
            </div>
          </div>
        </div>
        <button class="btn-lihat">Lihat Semua</button>
      </div>


    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">© 2026 Pustakara Digital Library. All rights reserved.</footer>
</div>

</body>
</html>