<?php
ob_start(); 
include 'config.php';
session_start();

$message = "";
$register_success = false;
$message_type = "error";

$list_kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$list_jurusan = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");

if(isset($_POST['register_submit'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $nisn     = mysqli_real_escape_string($conn, $_POST['nisn']);
    $password = md5($_POST['password']);
    $id_kelas   = (int)$_POST['id_kelas'];
    $id_jurusan = (int)$_POST['id_jurusan'];
    $user_type = 'user';

    $check = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' OR NISN='$nisn'");
    if(mysqli_num_rows($check) > 0){
        $message = "Email atau NISN sudah terdaftar!";
        $message_type = "error";
    } else {
        mysqli_query($conn, "INSERT INTO user (username, email, NISN, password, role, status, user_type, id_kelas, id_jurusan) 
                             VALUES ('$username', '$email', '$nisn', '$password', '$user_type', 'aktif', '$user_type', '$id_kelas', '$id_jurusan')");
        $message = "Registrasi Berhasil! Silakan Login.";
        $message_type = "success";
        $register_success = true;
    }
}

if(isset($_POST['login_submit'])){
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        session_unset();
        if($row['user_type'] == 'admin'){
            $_SESSION['admin']    = $row['username'];
            $_SESSION['id_admin'] = $row['id'];
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $_SESSION['user']    = $row['username'];
            $_SESSION['id_user'] = $row['id'];
            header('Location: user_dashboard.php');
            exit();
        }
    } else {
        $message = "Email atau Password salah!";
        $message_type = "error";
    }
}

$open_modal  = ($message != "") ? "true" : "false";
$default_tab = (isset($_POST['register_submit']) && !$register_success) ? "register" : "login";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pustakara Semesta Sterida</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brown:   #5C3D2E;
            --brown2:  #8B5E3C;
            --accent:  #C8963E;
            --dark:    #2C1A0E;
            --text:    #3D2B1F;
            --muted:   #9C8070;
            --error:   #C0392B;
            --success: #2E7D32;
        }

        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }

        .hero {
            position: relative;
            width: 100%; height: 100vh;
            background: linear-gradient(160deg, #2a1508 0%, #5a3018 35%, #8a5828 65%, #b07830 100%);
            display: flex;
            flex-direction: column;
            transition: filter .4s ease;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0;
        }

        .hero-blob1, .hero-blob2 {
            position: absolute; border-radius: 50%;
            pointer-events: none; z-index: 0;
        }
        .hero-blob1 {
            width: 600px; height: 600px;
            top: -200px; left: -150px;
            background: radial-gradient(circle, rgba(255,200,80,.12) 0%, transparent 70%);
        }
        .hero-blob2 {
            width: 500px; height: 500px;
            bottom: -160px; right: -100px;
            background: radial-gradient(circle, rgba(44,26,14,.3) 0%, transparent 70%);
        }

        .hero.blurred { filter: blur(6px) brightness(0.7); }

        nav {
            position: relative; z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 60px;
        }

        .nav-logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .nav-logo-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            backdrop-filter: blur(6px);
        }
        .nav-logo-icon svg { width: 20px; height: 20px; fill: #fff; }
        .nav-logo-text {
            font-size: 1rem; font-weight: 700;
            color: #fff; letter-spacing: .3px;
        }

        .nav-right {
            display: flex; align-items: center; gap: 4px;
        }

        .nav-links {
            display: flex; align-items: center; gap: 2px;
            list-style: none;
        }
        .nav-links a {
            font-size: .88rem; font-weight: 400;
            color: rgba(255,255,255,.82);
            text-decoration: none; padding: 7px 16px;
            border-radius: 8px;
            transition: background .2s, color .2s;
        }
        .nav-links a:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }

        .btn-masuk {
            font-family: 'Poppins', sans-serif;
            font-size: .88rem; font-weight: 600;
            color: #fff;
            background: transparent;
            border: 1.5px solid rgba(255,255,255,.6);
            padding: 8px 24px;
            border-radius: 8px; cursor: pointer;
            transition: background .2s, border-color .2s, transform .15s;
            letter-spacing: .2px;
            margin-left: 8px;
        }
        .btn-masuk:hover {
            background: rgba(255,255,255,.15);
            border-color: #fff;
            transform: translateY(-1px);
        }

        .nav-hamburger {
            display: none;
            flex-direction: column; gap: 5px;
            background: none; border: none; cursor: pointer;
            padding: 4px;
        }
        .nav-hamburger span {
            display: block; width: 24px; height: 2px;
            background: rgba(255,255,255,.85);
            border-radius: 2px;
            transition: .3s;
        }

        .hero-content {
            position: relative; z-index: 1;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 80px 60px 120px;
            gap: 60px;
            width: 100%;
        }

        .hero-text { flex: 1; max-width: 520px; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(8px);
            border-radius: 20px;
            padding: 5px 14px 5px 8px;
            font-size: .75rem; font-weight: 500;
            color: rgba(255,255,255,.9);
            margin-bottom: 20px;
        }
        .hero-badge-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: #C8963E;
            box-shadow: 0 0 6px rgba(200,150,62,.8);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 6px rgba(200,150,62,.8); }
            50%      { box-shadow: 0 0 14px rgba(200,150,62,1); }
        }

        .hero-title {
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.18;
            margin-bottom: 18px;
            letter-spacing: -.5px;
        }
        .hero-title span { color: #C8963E; }

        .hero-desc {
            font-size: .95rem; font-weight: 300;
            color: rgba(255,255,255,.72);
            line-height: 1.75;
            margin-bottom: 32px;
            max-width: 420px;
        }

        .hero-cta {
            display: flex; gap: 14px; flex-wrap: wrap;
        }
        .btn-cta-primary {
            font-family: 'Poppins', sans-serif;
            font-size: .9rem; font-weight: 600;
            background: #C8963E; color: #fff;
            border: none; padding: 12px 28px;
            border-radius: 10px; cursor: pointer;
            box-shadow: 0 4px 20px rgba(200,150,62,.45);
            transition: transform .15s, box-shadow .2s;
        }
        .btn-cta-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(200,150,62,.55); }

        .btn-cta-ghost {
            font-family: 'Poppins', sans-serif;
            font-size: .9rem; font-weight: 500;
            background: transparent; color: rgba(255,255,255,.85);
            border: 1.5px solid rgba(255,255,255,.35);
            padding: 12px 28px; border-radius: 10px; cursor: pointer;
            transition: background .2s, border-color .2s, transform .15s;
        }
        .btn-cta-ghost:hover {
            background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.6);
            transform: translateY(-2px);
        }

        .hero-stats {
            display: flex; gap: 28px; margin-top: 40px;
        }
        .stat { display: flex; flex-direction: column; }
        .stat-num {
            font-size: 1.5rem; font-weight: 700; color: #fff;
            line-height: 1;
        }
        .stat-label {
            font-size: .73rem; font-weight: 400;
            color: rgba(255,255,255,.55);
            margin-top: 3px;
        }
        .stat-div {
            width: 1px; background: rgba(255,255,255,.2);
            align-self: stretch;
        }

        .hero-illustration {
            flex: 0 0 auto;
            width: 420px;
            margin-left: auto;
            position: relative;
            display: flex; align-items: center; justify-content: center;
        }

        .hero-illustration svg {
            width: 100%; height: auto;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,.35));
        }

        .float-card {
            position: absolute;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.25);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            padding: 10px 16px;
            font-size: .72rem; font-weight: 500;
            color: rgba(255,255,255,.9);
            white-space: nowrap;
            animation: floatY 3s ease-in-out infinite;
        }
        .float-card.fc1 { top: 18%; right: -10px; animation-delay: 0s; }
        .float-card.fc2 { bottom: 22%; left: -10px; animation-delay: 1.5s; }
        .float-card .fc-icon { font-size: 1rem; margin-right: 5px; }

        @keyframes floatY {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }

        .modal-overlay {
            position: fixed; inset: 0; z-index: 1000;
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            visibility: hidden; opacity: 0;
            transition: visibility .35s, opacity .35s;
        }
        .modal-overlay.open {
            visibility: visible; opacity: 1;
        }

        .modal-card {
            position: relative;
            width: 100%; max-width: 440px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            border: 1px solid rgba(255,255,255,.45);
            border-radius: 24px;
            box-shadow: 0 32px 80px rgba(44,26,14,.4), 0 0 0 1px rgba(255,255,255,.1) inset;
            overflow: hidden;
            transform: translateY(30px) scale(.97);
            transition: transform .35s cubic-bezier(.34,1.56,.64,1), opacity .3s;
            opacity: 0;
        }
        .modal-overlay.open .modal-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .modal-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.6), transparent);
        }

        .modal-close {
            position: absolute; top: 16px; right: 16px;
            width: 32px; height: 32px;
            background: rgba(255,255,255,.18);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 50%; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s, transform .15s;
            z-index: 2;
        }
        .modal-close:hover { background: rgba(255,255,255,.3); transform: scale(1.1); }
        .modal-close svg { width: 13px; height: 13px; stroke: #fff; }

        .modal-body { padding: 36px 36px 32px; }

        .modal-title {
            font-size: 1.55rem; font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
            text-shadow: 0 1px 8px rgba(0,0,0,.2);
        }
        .modal-sub {
            font-size: .8rem; font-weight: 300;
            color: rgba(255,255,255,.65);
            margin-bottom: 24px;
        }

        .msg {
            padding: 9px 13px; border-radius: 9px;
            font-size: .78rem; font-weight: 500;
            margin-bottom: 16px;
        }
        .msg.error   { background: rgba(192,57,43,.2); color: #ffc8c2; border-left: 3px solid #e74c3c; }
        .msg.success { background: rgba(46,125,50,.2); color: #b9f0be; border-left: 3px solid #4caf50; }

        .tab-bar {
            display: flex;
            background: rgba(0,0,0,.15);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 10px; padding: 3px;
            margin-bottom: 22px;
        }
        .tab-btn {
            flex: 1; padding: 8px;
            border: none; background: transparent;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: .8rem; font-weight: 500;
            color: rgba(255,255,255,.55);
            cursor: pointer;
            transition: background .25s, color .25s;
        }
        .tab-btn.active {
            background: rgba(255,255,255,.22);
            color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }

        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        .input-group { display: flex; flex-direction: column; gap: 13px; margin-bottom: 20px; }

        .input-wrap { position: relative; }
        .input-wrap label {
            display: block;
            font-size: .7rem; font-weight: 600;
            color: rgba(255,255,255,.55);
            text-transform: uppercase; letter-spacing: .7px;
            margin-bottom: 5px;
        }
        .input-wrap input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: .85rem; font-weight: 400;
            color: #fff;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
        }
        .input-wrap input::placeholder { color: rgba(255,255,255,.35); }
        .input-wrap input:focus {
            border-color: rgba(200,150,62,.8);
            background: rgba(255,255,255,.18);
            box-shadow: 0 0 0 3px rgba(200,150,62,.18);
        }
        .input-wrap select {
            width: 100%;
            padding: 11px 14px 11px 40px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: .85rem; font-weight: 400;
            color: #fff;
            outline: none;
            cursor: pointer;
            transition: border-color .2s, background .2s, box-shadow .2s;
            appearance: none;
            -webkit-appearance: none;
        }
        .input-wrap select option { background: #3d2b1f; color: #fff; }
        .input-wrap select:focus {
            border-color: rgba(200,150,62,.8);
            background: rgba(255,255,255,.18);
            box-shadow: 0 0 0 3px rgba(200,150,62,.18);
        }
        .input-icon {
            position: absolute; bottom: 11px; left: 12px;
            width: 16px; height: 16px;
            stroke: rgba(255,255,255,.45);
            pointer-events: none;
        }
        .input-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 13px;
        }

        .btn-submit {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, #C8963E 0%, #9a6e2a 100%);
            color: #fff; border: none;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: .88rem; font-weight: 600;
            cursor: pointer; letter-spacing: .2px;
            box-shadow: 0 4px 20px rgba(200,150,62,.4);
            transition: transform .15s, box-shadow .2s, opacity .2s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(200,150,62,.5); }
        .btn-submit:active { transform: translateY(0); }

        .toggle-row {
            text-align: center; margin-top: 16px;
            font-size: .78rem; color: rgba(255,255,255,.5);
        }
        .toggle-row a {
            color: #C8963E; font-weight: 600;
            text-decoration: none; cursor: pointer;
            transition: color .2s;
        }
        .toggle-row a:hover { color: #e5b060; }

        @media (max-width: 900px) {
            .hero-illustration { width: 300px; }
            nav { padding: 18px 28px; }
            .hero-content { padding: 0 28px 40px 60px; gap: 36px; }
        }

        @media (max-width: 700px) {
            nav { padding: 16px 20px; position: relative; }
            .nav-links { display: none; }

            .nav-links.open {
                display: flex; flex-direction: column;
                position: absolute; top: calc(100% + 6px); right: 20px;
                width: 180px;
                background: rgba(38,18,6,.96);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                padding: 8px; gap: 4px;
                border: 1px solid rgba(255,255,255,.15);
                border-radius: 12px;
                z-index: 50;
                box-shadow: 0 8px 24px rgba(0,0,0,.3);
            }
            .nav-links.open li { width: 100%; }
            .nav-links.open a {
                display: block; padding: 9px 14px;
                border-radius: 8px;
                font-size: .9rem;
            }
            .nav-links.open a:hover { background: rgba(255,255,255,.08); }

            .nav-hamburger { display: flex; }
            .nav-right .btn-masuk { display: none; }

            .hero-content {
                flex-direction: column-reverse;
                padding: 0 24px 36px;
                gap: 20px; align-items: center;
                justify-content: center;
            }
            .hero-illustration {
                width: 100%; max-width: 240px;
                margin-left: 0;
                align-self: center;
            }
            .float-card { display: none; }
            .hero-text { max-width: 100%; text-align: left; }
            .hero-title { font-size: clamp(1.6rem, 6vw, 2.2rem); }
            .hero-stats { gap: 18px; }

            .modal-body { padding: 28px 22px 26px; }
            .modal-card { border-radius: 20px; }
            .input-row { grid-template-columns: 1fr; }
        }

        @media (max-width: 400px) {
            .modal-body { padding: 24px 18px 22px; }
            .hero-stats { flex-wrap: wrap; gap: 14px; }
            .stat-div { display: none; }
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px rgba(255, 255, 255, 0.12) inset !important;
            -webkit-text-fill-color: #fff !important;
            caret-color: #fff;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body>

<div class="hero" id="hero">
    <div class="hero-blob1"></div>
    <div class="hero-blob2"></div>

    <nav>
        <a class="nav-logo" href="#">
            <span class="nav-logo-text">Pustakara Semesta</span>
        </a>

        <button class="nav-hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>

        <div class="nav-right">
            <button class="btn-masuk" onclick="openModal('login')">Masuk</button>
        </div>
    </nav>

    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-badge">
                <div class="hero-badge-dot"></div>
                Perpustakaan Digital Terpadu
            </div>
            <h1 class="hero-title">
                Temukan Ribuan<br>
                Buku di <span>Satu Tempat</span>
            </h1>
            <p class="hero-desc">
                Akses koleksi lengkap perpustakaan, kelola peminjaman, dan nikmati pengalaman membaca digital yang mudah dan menyenangkan kapan saja.
            </p>
            <div class="hero-cta">
                <button class="btn-cta-primary" onclick="openModal('register')">Mulai Sekarang</button>
                <button class="btn-cta-ghost" onclick="openModal('login')">Masuk Akun</button>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-num">5.000+</span>
                    <span class="stat-label">Koleksi Buku</span>
                </div>
                <div class="stat-div"></div>
                <div class="stat">
                    <span class="stat-num">1.200+</span>
                    <span class="stat-label">Pengguna Aktif</span>
                </div>
                <div class="stat-div"></div>
                <div class="stat">
                    <span class="stat-num">24/7</span>
                    <span class="stat-label">Akses Online</span>
                </div>
            </div>
        </div>

        <div class="hero-illustration">
            <svg viewBox="0 0 380 340" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <ellipse cx="190" cy="325" rx="155" ry="14" fill="rgba(0,0,0,.2)"/>
                <rect x="30" y="40" width="320" height="270" rx="10" fill="rgba(44,26,14,.55)"/>
                <rect x="30" y="40" width="320" height="270" rx="10" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="1"/>
                <rect x="30" y="148" width="320" height="10" rx="3" fill="rgba(255,255,255,.12)"/>
                <rect x="30" y="238" width="320" height="10" rx="3" fill="rgba(255,255,255,.12)"/>
                <rect x="48"  y="60"  width="26" height="88" rx="4" fill="#E8874A"/>
                <rect x="48"  y="60"  width="7"  height="88" rx="3" fill="rgba(0,0,0,.2)"/>
                <line x1="55" y1="88" x2="70" y2="88" stroke="rgba(255,255,255,.4)" stroke-width="1.5"/>
                <line x1="55" y1="97" x2="70" y2="97" stroke="rgba(255,255,255,.3)" stroke-width="1.5"/>
                <rect x="78"  y="74"  width="22" height="74" rx="4" fill="#EDD9BC"/>
                <rect x="78"  y="74"  width="6"  height="74" rx="3" fill="rgba(0,0,0,.12)"/>
                <line x1="84" y1="98" x2="96" y2="98" stroke="rgba(92,61,46,.35)" stroke-width="1.5"/>
                <rect x="104" y="68"  width="20" height="80" rx="4" fill="#6B3A20"/>
                <rect x="104" y="68"  width="5"  height="80" rx="3" fill="rgba(0,0,0,.2)"/>
                <rect x="128" y="58"  width="24" height="90" rx="4" fill="#4A8FA8"/>
                <rect x="128" y="58"  width="6"  height="90" rx="3" fill="rgba(0,0,0,.18)"/>
                <line x1="134" y1="84" x2="148" y2="84" stroke="rgba(255,255,255,.4)" stroke-width="1.5"/>
                <rect x="156" y="72"  width="22" height="76" rx="4" fill="#D4A63A"/>
                <rect x="156" y="72"  width="5"  height="76" rx="3" fill="rgba(0,0,0,.15)"/>
                <rect x="182" y="62"  width="28" height="86" rx="4" fill="#C07B8A"/>
                <rect x="182" y="62"  width="7"  height="86" rx="3" fill="rgba(0,0,0,.18)"/>
                <line x1="189" y1="88" x2="206" y2="88" stroke="rgba(255,255,255,.35)" stroke-width="1.5"/>
                <line x1="189" y1="97" x2="206" y2="97" stroke="rgba(255,255,255,.25)" stroke-width="1.5"/>
                <rect x="214" y="76"  width="20" height="72" rx="4" fill="#5A8A60"/>
                <rect x="214" y="76"  width="5"  height="72" rx="3" fill="rgba(0,0,0,.18)"/>
                <rect x="238" y="66"  width="20" height="82" rx="4" fill="#E8C49A" transform="rotate(5 248 107)"/>
                <rect x="238" y="66"  width="5"  height="82" rx="3" fill="rgba(0,0,0,.12)" transform="rotate(5 248 107)"/>
                <rect x="270" y="98"  width="18" height="50" rx="4" fill="#8B5E3C"/>
                <rect x="270" y="98"  width="5"  height="50" rx="3" fill="rgba(0,0,0,.2)"/>
                <rect x="292" y="68"  width="24" height="80" rx="4" fill="#4A6FA8"/>
                <rect x="292" y="68"  width="6"  height="80" rx="3" fill="rgba(0,0,0,.18)"/>
                <line x1="298" y1="94" x2="312" y2="94" stroke="rgba(255,255,255,.35)" stroke-width="1.5"/>
                <rect x="48"  y="162" width="24" height="76" rx="4" fill="#D4855A"/>
                <rect x="48"  y="162" width="6"  height="76" rx="3" fill="rgba(0,0,0,.18)"/>
                <rect x="76"  y="170" width="28" height="68" rx="4" fill="#7A9E6E"/>
                <rect x="76"  y="170" width="7"  height="68" rx="3" fill="rgba(0,0,0,.15)"/>
                <line x1="83" y1="194" x2="100" y2="194" stroke="rgba(255,255,255,.35)" stroke-width="1.5"/>
                <rect x="108" y="158" width="22" height="80" rx="4" fill="#C8963E"/>
                <rect x="108" y="158" width="6"  height="80" rx="3" fill="rgba(0,0,0,.2)"/>
                <rect x="134" y="168" width="20" height="70" rx="4" fill="#EADBC8"/>
                <rect x="134" y="168" width="5"  height="70" rx="3" fill="rgba(0,0,0,.1)"/>
                <rect x="158" y="160" width="26" height="78" rx="4" fill="#5C7EA8"/>
                <rect x="158" y="160" width="7"  height="78" rx="3" fill="rgba(0,0,0,.18)"/>
                <line x1="165" y1="182" x2="180" y2="182" stroke="rgba(255,255,255,.3)" stroke-width="1.5"/>
                <rect x="188" y="166" width="20" height="72" rx="4" fill="#A0522D"/>
                <rect x="188" y="166" width="5"  height="72" rx="3" fill="rgba(0,0,0,.2)"/>
                <rect x="212" y="156" width="24" height="82" rx="4" fill="#D4A96A"/>
                <rect x="212" y="156" width="6"  height="82" rx="3" fill="rgba(0,0,0,.14)"/>
                <rect x="240" y="170" width="18" height="68" rx="4" fill="#8B7355"/>
                <rect x="266" y="162" width="22" height="76" rx="4" fill="#C8645A"/>
                <rect x="266" y="162" width="6"  height="76" rx="3" fill="rgba(0,0,0,.18)"/>
                <line x1="272" y1="186" x2="284" y2="186" stroke="rgba(255,255,255,.3)" stroke-width="1.5"/>
                <rect x="292" y="158" width="26" height="80" rx="4" fill="#6B8E6B"/>
                <rect x="292" y="158" width="6"  height="80" rx="3" fill="rgba(0,0,0,.15)"/>
                <rect x="48"  y="252" width="30" height="58" rx="4" fill="#4A8FA8"/>
                <rect x="82"  y="258" width="22" height="52" rx="4" fill="#C8963E"/>
                <rect x="108" y="252" width="26" height="58" rx="4" fill="#EADBC8"/>
                <rect x="108" y="252" width="6"  height="58" rx="3" fill="rgba(0,0,0,.1)"/>
                <rect x="138" y="256" width="20" height="54" rx="4" fill="#A0522D"/>
                <rect x="162" y="250" width="28" height="60" rx="4" fill="#7A9E6E"/>
                <rect x="162" y="250" width="7"  height="60" rx="3" fill="rgba(0,0,0,.15)"/>
                <line x1="169" y1="270" x2="186" y2="270" stroke="rgba(255,255,255,.3)" stroke-width="1.5"/>
                <rect x="194" y="254" width="22" height="56" rx="4" fill="#C07B8A"/>
                <rect x="220" y="250" width="26" height="60" rx="4" fill="#5C3D2E"/>
                <rect x="220" y="250" width="6"  height="60" rx="3" fill="rgba(0,0,0,.2)"/>
                <rect x="250" y="256" width="20" height="54" rx="4" fill="#D4A63A"/>
                <rect x="274" y="252" width="24" height="58" rx="4" fill="#4A6FA8"/>
                <rect x="274" y="252" width="6"  height="58" rx="3" fill="rgba(0,0,0,.15)"/>
                <rect x="302" y="250" width="20" height="60" rx="4" fill="#8B5E3C" transform="rotate(-4 312 280)"/>
                <path d="M155 42 Q190 30 225 42 Q190 54 155 42Z" fill="rgba(200,150,62,.7)" stroke="rgba(255,255,255,.3)" stroke-width="1"/>
                <path d="M155 42 Q172 36 190 42" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="1.2"/>
                <path d="M190 42 Q207 36 225 42" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="1.2"/>
                <circle cx="340" cy="55"  r="3"   fill="rgba(200,150,62,.8)"/>
                <circle cx="355" cy="70"  r="1.8" fill="rgba(255,255,255,.5)"/>
                <circle cx="335" cy="75"  r="1.5" fill="rgba(255,255,255,.4)"/>
                <circle cx="40"  cy="55"  r="2"   fill="rgba(255,255,255,.4)"/>
                <circle cx="22"  cy="72"  r="1.5" fill="rgba(200,150,62,.6)"/>
            </svg>

            <div class="float-card fc1">
                <span class="fc-icon">📚</span> 5.000+ Koleksi
            </div>
            <div class="float-card fc2">
                <span class="fc-icon">✅</span> Peminjaman Online
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalOverlay">
    <div class="modal-card" id="modalCard">

        <button class="modal-close" onclick="closeModal()" aria-label="Tutup">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <div class="modal-body">

            <div id="modal-title-login">
                <p class="modal-title">Selamat Datang</p>
                <p class="modal-sub">Masuk untuk mengakses perpustakaan digital.</p>
            </div>
            <div id="modal-title-register" style="display:none;">
                <p class="modal-title">Buat Akun Baru</p>
                <p class="modal-sub">Daftar gratis dan mulai membaca sekarang.</p>
            </div>

            <?php if($message != ""): ?>
                <div class="msg <?= $message_type ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="tab-bar">
                <button class="tab-btn" id="tab-btn-login"    onclick="switchTab('login')">Masuk</button>
                <button class="tab-btn" id="tab-btn-register" onclick="switchTab('register')">Daftar</button>
            </div>

            <div class="tab-pane" id="tab-login">
                <form action="" method="POST">
                    <div class="input-group">
                        <div class="input-wrap">
                            <label for="l-email">Email</label>
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <input type="email" id="l-email" name="email" placeholder="nama@email.com" required>
                        </div>
                        <div class="input-wrap">
                            <label for="l-pass">Kata Sandi</label>
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input type="password" id="l-pass" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" name="login_submit" class="btn-submit">Masuk</button>
                </form>
                <div class="toggle-row">
                    Belum punya akun? <a onclick="switchTab('register')">Daftar di sini</a>
                </div>
            </div>

            <div class="tab-pane" id="tab-register">
                <form action="" method="POST">
                    <div class="input-group">
                        <div class="input-wrap">
                            <label for="r-name">Nama Pengguna</label>
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input type="text" id="r-name" name="username" placeholder="Nama lengkap kamu" required>
                        </div>
                        <div class="input-wrap">
                            <label for="r-nisn">NISN</label>
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                            <input type="text" id="r-nisn" name="nisn" placeholder="Nomor Induk Siswa Nasional" required>
                        </div>
                        <div class="input-wrap">
                            <label for="r-email">Email</label>
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <input type="email" id="r-email" name="email" placeholder="nama@email.com" required>
                        </div>
                        <div class="input-wrap">
                            <label for="r-pass">Kata Sandi</label>
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input type="password" id="r-pass" name="password" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="input-row">
                            <div class="input-wrap">
                                <label for="r-kelas">Kelas</label>
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                    <polyline points="9 22 9 12 15 12 15 22"/>
                                </svg>
                                <select id="r-kelas" name="id_kelas" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php while($k = mysqli_fetch_array($list_kelas)): ?>
                                        <option value="<?= $k['id_kelas'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="input-wrap">
                                <label for="r-jurusan">Jurusan</label>
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                </svg>
                                <select id="r-jurusan" name="id_jurusan" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php while($j = mysqli_fetch_array($list_jurusan)): ?>
                                        <option value="<?= $j['id_jurusan'] ?>"><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="register_submit" class="btn-submit">Buat Akun</button>
                </form>
                <div class="toggle-row">
                    Sudah punya akun? <a onclick="switchTab('login')">Masuk di sini</a>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const hero    = document.getElementById('hero');
    const overlay = document.getElementById('modalOverlay');

    function openModal(tab) {
        overlay.classList.add('open');
        hero.classList.add('blurred');
        document.body.style.overflow = 'hidden';
        switchTab(tab || 'login');
    }

    function closeModal() {
        overlay.classList.remove('open');
        hero.classList.remove('blurred');
        document.body.style.overflow = '';
    }

    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    function switchTab(name) {
        ['login','register'].forEach(t => {
            document.getElementById('tab-' + t).classList.remove('active');
            document.getElementById('tab-btn-' + t).classList.remove('active');
            document.getElementById('modal-title-' + t).style.display = 'none';
        });
        document.getElementById('tab-' + name).classList.add('active');
        document.getElementById('tab-btn-' + name).classList.add('active');
        document.getElementById('modal-title-' + name).style.display = 'block';
    }

    const hamburger = document.getElementById('hamburger');
    const navLinks  = document.getElementById('navLinks');

    hamburger.addEventListener('click', function(e) {
        e.stopPropagation();
        navLinks.classList.toggle('open');
    });

    document.addEventListener('click', function(e) {
        if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {
            navLinks.classList.remove('open');
        }
    });

    <?php if($open_modal === 'true'): ?>
    document.addEventListener('DOMContentLoaded', function() {
        openModal('<?= $default_tab ?>');
    });
    <?php endif; ?>
</script>

</body>
</html>