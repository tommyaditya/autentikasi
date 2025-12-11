<?php 
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: ../auth/login.php");
    exit;
}


require_once __DIR__ . '/../core/functions.php';

// cek apakah tombol submit sudah ditekan atau belum
if( isset($_POST["submit"]) ) {

    // cek apakah data berhasil ditambahkan atau tidak
    if( tambah($_POST) > 0 ) {
        echo "
        <script>
            alert('Data Berhasil Di Tambahkan!');
            document.location.href = '../index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data Gagal Di Tambahkan!');
            document.location.href = '../index.php';
        </script>
        ";
    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <style>
        /* CSS Variables */
        :root {
            --bg: #f5f7fa;
            --panel: #ffffff;
            --border: #d9e2ec;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --text: #1f2937;
            --muted: #64748b;
            --radius: 12px;
            --transition: .2s ease;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #f5f7fa 60%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .card {
            width: min(560px, 100%);
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 18px 40px -12px rgba(0, 0, 0, .15);
            padding: 28px 24px 24px;
        }

        h1 {
            margin: 0 0 1rem;
            font-size: 1.9rem;
            color: var(--accent);
            text-align: center;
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
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        input[type=text],
        input[type=file] {
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: #f9fafb;
            font-size: .95rem;
            transition: var(--transition);
        }

        input[type=text]:focus,
        input[type=file]:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .18);
            background: #fff;
        }

        button[name=submit] {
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
            box-shadow: 0 4px 12px rgba(37, 99, 235, .35);
        }

        button[name=submit]:hover {
            background: var(--accent-hover);
        }

        button[name=cancel] {
            cursor: pointer;
            padding: 12px 18px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: var(--radius);
            background: #dc2626;
            color: #fff;
            letter-spacing: .5px;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(220, 38, 38, .35);
        }

        button[name=cancel]:hover {
            background: #b91c1c;
        }
        
    </style>
</head>
<body>
    <div class="card">
    <h1>Tambah Data Mahasiswa</h1>


    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="nama">Nama : </label>
                <input type="text" name="nama" id="nama" required>
            </li>

            <li>
                <label for="nim">NIM : </label>
                <input type="text" name="nim" id="nim">
            </li>
            
            <li>
                <label for="email">Email : </label>
                <input type="text" name="email" id="email">
            </li>

            <li>
                <label for="prodi">Prodi : </label>
                <input type="text" name="prodi" id="prodi">
            </li>

            <li>
                <label for="gambar">Gambar : </label>
                <input type="file" name="gambar" id="gambar">
            </li>
            <li>
                <button type="submit" name="submit">Tambah Data</button>
            </li>
            <li>
                <button type="button" name="cancel" onclick="window.location.href='../index.php'">Cancel</button>
            </li>
        </ul>





    </form>
    </div>

</body>
</html>