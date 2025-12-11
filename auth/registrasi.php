<?php
require_once __DIR__ . '/../core/functions.php';


if( isset($_POST["register"]) ) {

    if( registrasi($_POST) > 0 ) {
        echo "<script>
                alert('Registrasi Berhasil! Silakan Login');
                window.location.href = 'login.php';
              </script>";
    } else {
        echo mysqli_error($conn);
    }
}


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f5f7fa;
            --panel: #ffffff;
            --border: #d9e2ec;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --text: #1f2937;
            --muted: #6b7280;
            --danger: #dc2626;
            --radius: 10px;
            --transition: 0.2s ease;
        }
        * { 
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
            background: linear-gradient(135deg,#e0e7ff 0%,#f5f7fa 60%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        h1 {
            margin: 0 0 1.2rem;
            font-size: 1.9rem;
            letter-spacing: .5px;
            text-align: center;
            color: var(--accent);
        }
        .subtitle {
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 1.8rem;
            letter-spacing: 0.3px;
        }
        form {
            width: 100%;
        }
        form ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        form li { 
            display: flex; 
            flex-direction: column; 
            gap: 6px; 
        }
        label {
            font-weight: 600;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
        }
        input[type="text"],
        input[type="password"] {
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: #f9fafb;
            font-size: .95rem;
            transition: var(--transition);
            font-family: system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
            background: #fff;
        }
        button[type="submit"] {
            cursor: pointer;
            padding: 12px 18px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: var(--radius);
            background: var(--accent);
            color: #fff;
            letter-spacing: .5px;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(37,99,235,.35);
            font-family: system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
            width: 100%;
            text-transform: uppercase;
            margin-top: 6px;
        }
        button[type="submit"]:hover { 
            background: var(--accent-hover); 
            box-shadow: 0 6px 16px rgba(29,78,216,.4);
        }
        button[type="submit"]:active { 
            transform: translateY(1px); 
        }
        .container {
            width: min(420px, 100%);
            background: var(--panel);
            padding: 40px 34px 34px;
            border-radius: 22px;
            position: relative;
            border: 1px solid var(--border);
            box-shadow: 0 18px 40px -12px rgba(0,0,0,.12);
            backdrop-filter: blur(4px);
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: var(--muted);
            font-size: 0.9rem;
        }
        .login-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color var(--transition);
        }
        .login-link a:hover {
            color: var(--accent-hover);
            text-decoration: underline;
        }
        @media (max-width: 520px) {
            body { padding: 24px 16px; }
            .container { padding: 32px 26px 28px; }
        }
    </style>

</head>
<body>
<div class="container">

    <h1>Halaman Registrasi</h1>
    <p class="subtitle">Silakan isi form di bawah untuk mendaftar</p>
    
    <form action="" method="post">
        
        
        <ul>
            <li>
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required placeholder="Masukkan username">
            </li>
            <li>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Masukkan password">
            </li>
            <li>
                <label for="konfirmasi">Konfirmasi Password</label>
                <input type="password" name="konfirmasi" id="konfirmasi" required placeholder="Ulangi password">
            </li>
            <li>
                <button type="submit" name="register">Daftar Sekarang</button>
            </li>
        </ul>
        
        
        
        
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
    
</div>

    
</body>
</html>