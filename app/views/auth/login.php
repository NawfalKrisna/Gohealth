<?php
// include flash global (SweetAlert)
require_once __DIR__ . '/../partial/flash.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - GoHealth</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: url("/GoHealth/public/assets/img/landingpage.png")
                        no-repeat center center / cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.55);
        }

        .login-box {
            position: relative;
            background: rgba(255,255,255,0.95);
            width: 360px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            z-index: 2;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-box h2 {
            margin: 0 0 10px;
            text-align: center;
            color: #333;
        }

        .login-box p {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 2px rgba(26,115,232,0.15);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #1a73e8;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #1558b0;
        }

        .divider {
            text-align: center;
            margin: 20px 0;
            font-size: 13px;
            color: #aaa;
        }

        .register {
            text-align: center;
            font-size: 14px;
        }

        .register a {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 600;
        }

        .register a:hover {
            text-decoration: underline;
        }

        .password-wrapper {
            position: relative;
        }
        .password-wrapper input {
            padding-right: 40px;    
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #666;
            user-select: none;
        }

        .toggle-password:hover {
            color: #1a73e8;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 44px;
        }

        .eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            cursor: pointer;
            stroke: #777;
            fill: none;
            stroke-width: 2;
        }

        .eye:hover {
            stroke: #1a73e8;
        }

        #eye-slash {
            display: none;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="login-box">
    <h2>Masuk</h2>
    <p>Gunakan akun GoHealth Anda</p>

    <form method="POST" action="/GoHealth/public/login/process">
        <div class="form-group">
            <input type="text" name="login" placeholder="Email atau Username" required>
        </div>

    <div class="form-group">
        <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Password" required>

            <!-- ICON EYE -->
            <svg class="eye" id="eye" onclick="togglePassword()" 
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path id="eye-open" d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                <circle id="eye-ball" cx="12" cy="12" r="3"/>
                <line id="eye-slash" x1="3" y1="3" x2="21" y2="21"/>
            </svg>
        </div>
    </div>

        <button type="submit" class="btn-login">Masuk</button>
    </form>

    <div class="divider">atau</div>

    <div class="register">
        Belum punya akun?
        <a href="/GoHealth/public/register">Daftar akun</a>
    </div>
</div>

<script>
function togglePassword() {
    const pwd = document.getElementById("password");
    const slash = document.getElementById("eye-slash");

    if (pwd.type === "password") {
        pwd.type = "text";
        slash.style.display = "block";
    } else {
        pwd.type = "password";
        slash.style.display = "none";
    }
}
</script>

<script>
document.getElementById("loginForm").addEventListener("submit", async function(e) {
    e.preventDefault(); // ⛔ cegah reload

    const formData = new FormData(this);

    const res = await fetch("/GoHealth/public/login/process", {
        method: "POST",
        body: formData
    });

    const data = await res.json();

    if (data.status === "success") {
        // kasih jeda dikit biar Chrome sempet munculin popup
        setTimeout(() => {
            window.location.href = data.redirect;
        }, 500);
    } else {
        Swal.fire("Gagal", data.message, "error");
    }
});
</script>

</body>
</html>
