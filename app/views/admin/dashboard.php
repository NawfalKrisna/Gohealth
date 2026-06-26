// ADMIN DASHBOARD

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../partial/flash.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - GoHealth</title>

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
    background: #1a73e8;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
}

.logo {
    color: #fff;
    font-weight: 700;
    font-size: 20px;
}

.nav-right a {
    color: #e5edff;
    margin-left: 18px;
    text-decoration: none;
    font-size: 14px;
}

.nav-right a:hover {
    color: #fff;
}

.logout {
    font-weight: 600;
}

/* CONTENT */
.container {
    padding: 40px;
}

.container h1 {
    margin-bottom: 5px;
}

.subtitle {
    color: #6b7280;
    margin-bottom: 30px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: #fff;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-4px);
}

.card h3 {
    margin-top: 0;
}

/* PRIMARY CARD */
.primary {
    background: linear-gradient(135deg, #1a73e8, #4f8df7);
    color: #fff;
}

.primary button {
    margin-top: 12px;
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    background: #fff;
    color: #1a73e8;
    font-weight: 600;
    cursor: pointer;
}

.primary button:hover {
    background: #eef3ff;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">GoHealth</div>
    <div class="nav-right">
        <a href="#">Dashboard</a>
        <a href="#">Janji Dokter</a>
        <a href="#">Riwayat</a>
        <a href="#">Profil</a>
        <a href="/GoHealth/public/logout" class="logout">Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
    <h1>Halo, <?= htmlspecialchars($_SESSION['user']['username']); ?> 👋</h1>
    <p class="subtitle">Semoga lekas sehat dan tetap produktif hari ini</p>

    <div class="grid">
        <div class="card primary">
            <h3>Janji Dokter</h3>
            <p>Buat jadwal konsultasi dengan dokter spesialis</p>
            <button>Buat Janji</button>
        </div>

        <div class="card">
            <h3>Riwayat Konsultasi</h3>
            <p>Lihat hasil pemeriksaan & catatan medis</p>
        </div>

        <div class="card">
            <h3>Jadwal Hari Ini</h3>
            <p>Tidak ada jadwal hari ini</p>
        </div>

        <div class="card">
            <h3>Informasi Rumah Sakit</h3>
            <p>Fasilitas, layanan & dokter tersedia</p>
        </div>
    </div>
</div>

</body>
</html>
