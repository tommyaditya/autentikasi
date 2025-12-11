<?php
session_start();
require_once __DIR__ . '/../core/functions.php';

// cek cookie
if( isset($_COOKIE['id']) && isset($_COOKIE['key']) ) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    // ambil username berdasarkan id
    $result = mysqli_query($conn, "SELECT username FROM users WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // cek cookie dan username
    if( $key === hash('sha256', $row['username']) ) {
        $_SESSION['login'] = true;
    }
}



// cek session
if( isset($_SESSION["login"]) ) {
    header("Location: ../index.php");
    exit;  
}



if( isset($_POST["login"]) ) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' ");


    // cek username
    if( mysqli_num_rows($result) === 1) {

        // cek password
        $row = mysqli_fetch_assoc($result);
        if ( password_verify($password, $row["password"]) ) {
            // set session
            $_SESSION["login"] = true;

            // cek remember me
            if( isset($_POST['remember']) ) {

                // buat cookie
                setcookie('id', $row['id'], time() + 60);
                setcookie('key', hash('sha256', $row['username']), time() + 60);
            }

            header("Location: ../index.php");
            exit;
        }
    }
    
    $error = true;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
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
        * { box-sizing: border-box; }
        body {
            margin: 0;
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
        form li { display: flex; flex-direction: column; gap: 6px; }
        label { font-weight: 600; font-size: .85rem; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); }
        input[type=text], input[type=password] {
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: #f9fafb;
            font-size: .95rem;
            transition: var(--transition);
        }
        input[type=text]:focus, input[type=password]:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
            background: #fff;
        }
        input[type=checkbox] { width: 16px; height: 16px; cursor: pointer; }
        input[type=checkbox] + label { font-weight: 500; text-transform: none; letter-spacing: normal; color: var(--text); }
        button[name=login] {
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
        }
        button[name=login]:hover { background: var(--accent-hover); box-shadow: 0 6px 16px rgba(29,78,216,.4); }
        button[name=login]:active { transform: translateY(1px); }
        .login-wrapper {
            width: min(420px, 100%);
            background: var(--panel);
            padding: 40px 34px 34px;
            border-radius: 22px;
            position: relative;
            border: 1px solid var(--border);
            box-shadow: 0 18px 40px -12px rgba(0,0,0,.12);
            backdrop-filter: blur(4px);
        }
        .error-msg {
            background: #fee2e2;
            color: var(--danger);
            padding: 10px 14px;
            font-style: italic;
            border: 1px solid #fecaca;
            border-radius: var(--radius);
            margin: 0 0 18px;
            font-size: .85rem;
            animation: fadeIn .5s ease;
        }

        .registrasi-link {
            text-align: center;
            margin-top: 20px;
            color: var(--muted);
            font-size: 0.9rem;
        }
        .registrasi-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color var(--transition);
        }
        .registrasi-link a:hover {
            color: var(--accent-hover);
            text-decoration: underline;
        }

        @keyframes fadeIn { from { opacity:0; transform: translateY(-4px);} to { opacity:1; transform: translateY(0);} }
        @media (max-width: 520px) {
            body { padding: 24px 16px; }
            .login-wrapper { padding: 32px 26px 28px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
    <h1>Halaman Login</h1>

    <?php if( isset($error) ) : ?>
        <p class="error-msg">username / password salah!</p>
    <?php endif; ?>

<form action="" method="post">

    <ul>
        <li>
            <label for="username">username</label>
            <input type="text" name="username" id="username" required placeholder="masukkan username">
        </li>
        <li>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required placeholder="masukkan password">
        </li>
        <li>
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember Me</label>
        </li>

        <li>
            <button type="submit" name="login">Login</button>
        </li>
    </ul>

</form>
 <div class="registrasi-link">
        Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
    </div>
    



</div>
</body>
</html>