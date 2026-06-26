<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../partial/flash.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Home - GoHealth</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    margin: 0;
    background: #f4f7fb;
    color: #1f2937;
}

/* NAVBAR */
.navbar {
    height: 64px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
}

.logo {
    color: #1a73e8;
    font-weight: 700;
    font-size: 20px;
}

.nav-right a {
    color: #374151;
    margin-left: 20px;
    text-decoration: none;
    font-size: 14px;
}

.nav-right a:hover {
    color: #1a73e8;
}

.logout {
    font-weight: 600;
}

/* HERO */
.hero {
    background: linear-gradient(135deg, #1a73e8, #4f8df7);
    color: white;
    padding: 60px 40px;
    border-radius: 0 0 32px 32px;
}

.hero h1 {
    font-size: 34px;
    margin-bottom: 10px;
}

.hero p {
    max-width: 520px;
    font-size: 15px;
    opacity: 0.95;
}

/* SECTION */
.section {
    padding: 50px 40px;
}

.section-title {
    font-size: 22px;
    margin-bottom: 24px;
}

/* SERVICES */
.services {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

.service-card {
    background: white;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-4px);
}

.service-card h3 {
    margin-top: 0;
}

/* CTA */
.cta {
    background: #ffffff;
    margin: 0 40px 40px;
    padding: 35px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.cta button {
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    background: #1a73e8;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

.cta button:hover {
    background: #1558b0;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">GoHealth</div>
    <div class="nav-right">
        <a href="#">Home</a>
        <a href="#">Janji Dokter</a>
        <a href="#">Riwayat</a>
        <a href="#">Profil</a>
        <a href="/GoHealth/public/logout" class="logout">Keluar</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Halo, <?= htmlspecialchars($_SESSION['user']['username']); ?> 👋</h1>
    <p>
        Kelola kesehatan Anda dengan mudah dan aman.
        Buat janji dokter, cek riwayat medis, dan dapatkan layanan terbaik.
    </p>
</div>

<!-- SERVICES -->
<div class="section">
    <div class="section-title">Layanan Utama</div>
    <div class="services">
        <div class="service-card">
            <h3>Janji Dokter</h3>
            <p>Atur konsultasi dengan dokter spesialis pilihan Anda.</p>
        </div>

        <div class="service-card">
            <h3>Rekam Medis</h3>
            <p>Akses riwayat pemeriksaan kapan saja.</p>
        </div>

        <div class="service-card">
            <h3>Hasil Lab</h3>
            <p>Lihat hasil pemeriksaan laboratorium online.</p>
        </div>

        <div class="service-card">
            <h3>Informasi Rumah Sakit</h3>
            <p>Fasilitas, layanan, dan dokter tersedia.</p>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta">
    <div>
        <h2>Butuh konsultasi hari ini?</h2>
        <p>Dokter siap membantu Anda sekarang</p>
    </div>
    <button>Buat Janji Sekarang</button>
</div>

</body>
</html>
