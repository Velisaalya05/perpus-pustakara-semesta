<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluar | Pustakara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Poppins',sans-serif;
            background:rgba(0,0,0,0.45);
            display:flex; align-items:center; justify-content:center;
            min-height:100vh;
            backdrop-filter:blur(4px);
        }
        .card {
            background:#fff;
            border-radius:20px;
            padding:36px 32px 28px;
            width:100%;
            max-width:380px;
            margin:16px;
            box-shadow:0 20px 60px rgba(0,0,0,0.2);
            text-align:center;
            animation:popIn .3s cubic-bezier(.175,.885,.32,1.275);
        }
        @keyframes popIn {
            from { transform:scale(0.85); opacity:0; }
            to   { transform:scale(1);    opacity:1; }
        }
        .icon-wrap {
            width:68px; height:68px;
            background:#fef2f2;
            border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 18px;
        }
        .icon-wrap svg { width:32px; height:32px; color:#dc2626; }
        h2 { font-size:18px; font-weight:700; color:#1e1e1e; margin-bottom:8px; }
        p  { font-size:13px; color:#9e8e82; line-height:1.6; margin-bottom:28px; }
        .btn-group { display:flex; gap:10px; }
        .btn {
            flex:1; padding:12px;
            border-radius:12px;
            font-size:13px; font-weight:700;
            cursor:pointer; border:none;
            font-family:'Poppins',sans-serif;
            transition:all .2s;
        }
        .btn-batal {
            background:#f4efe9;
            color:#3d2b1f;
        }
        .btn-batal:hover { background:#e8ddd4; transform:translateY(-1px); }
        .btn-keluar {
            background:#dc2626;
            color:#fff;
        }
        .btn-keluar:hover { background:#b91c1c; transform:translateY(-1px); box-shadow:0 4px 14px rgba(220,38,38,0.3); }

        @media (max-width:400px) {
            .card { padding:28px 20px 22px; }
            h2 { font-size:16px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-wrap">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" color="#dc2626">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
        </div>
        <h2>Yakin ingin keluar?</h2>
        <p>Sesi kamu akan diakhiri dan kamu perlu login kembali untuk mengakses aplikasi .</p>
        <div class="btn-group">
            <button class="btn btn-batal" onclick="history.back()">Batal</button>
            <button class="btn btn-keluar" onclick="window.location.href='logout_proses.php'">Ya, Keluar</button>
        </div>
    </div>
</body>
</html>