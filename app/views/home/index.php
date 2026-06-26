<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GoHealth</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: Arial, sans-serif;
            background: url("/GoHealth/public/assets/img/landingpage.png") no-repeat center/cover;
        }
        .overlay {
            background: rgba(0,0,0,.6);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            text-align: center;
            background: rgba(255,255,255,.1);
            padding: 40px 50px;
            border-radius: 15px;
            color: #fff;
            backdrop-filter: blur(5px);
        }
        h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }
        p {
            margin-bottom: 30px;
            opacity: .9;
        }
        a {
            display: inline-block;
            padding: 14px 40px;
            background: #00c853;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            transition: .3s;
        }
        a:hover {
            background: #00b34a;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="overlay">
    <div class="card">
        <h1>GoHealth</h1>
        <h2>Selamat Datang</h2>
        <p>Pelayanan Sistem Informasi Rumah Sakit Berbasis Online Website</p>
        <a href="/GoHealth/public/login">Masuk</a>
    </div>
</div>

</body>
</html>
