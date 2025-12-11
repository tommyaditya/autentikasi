<?php
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: auth/login.php");
    exit;
}

require_once __DIR__ . '/core/functions.php';


// pagination
// konfigurasi
$jumlahDataPerhalaman = 5;

// ambil keyword dari POST atau GET
$keyword = '';
if ( isset($_POST["cari"]) ) {
    $keyword = $_POST["keyword"];
} elseif ( isset($_GET["keyword"]) ) {
    $keyword = $_GET["keyword"];
}

// query data berdasarkan keyword
if( $keyword ) {
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE 
        nama LIKE '%$keyword%' OR
        nim LIKE '%$keyword%' OR
        email LIKE '%$keyword%' OR
        prodi LIKE '%$keyword%'
    ");
} else {
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa");
}

$jumlahData = mysqli_num_rows($result);
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
$halamanAktif = ( isset($_GET["halaman"]) ) ? $_GET["halaman"] : 1;
$awalData = ( $jumlahDataPerhalaman * $halamanAktif ) - $jumlahDataPerhalaman;

// query dengan limit untuk pagination
if( $keyword ) {
    $mahasiswa = query("SELECT * FROM mahasiswa WHERE 
        nama LIKE '%$keyword%' OR
        nim LIKE '%$keyword%' OR
        email LIKE '%$keyword%' OR
        prodi LIKE '%$keyword%'
        LIMIT $awalData, $jumlahDataPerhalaman
    ");
} else {
    $mahasiswa = query("SELECT * FROM mahasiswa LIMIT $awalData, $jumlahDataPerhalaman");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <style>
        /* CSS Variables */
        :root {
            --bg: #f5f7fa;
            --panel: #ffffff;
            --border: #d9e2ec;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --danger: #dc2626;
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
            font-family: system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #f5f7fa 60%);
            color: var(--text);
            padding: 40px 32px 80px;
        }

        h1 {
            margin-top: 0;
            font-size: 2.1rem;
            letter-spacing: .5px;
            color: var(--accent);
        }

        a {
            color: var(--accent);
            text-decoration: none;
            transition: var(--transition);
        }

        a:hover {
            color: var(--accent-hover);
        }

        a[href*="mahasiswa/logout.php"] {
            display: inline-block;
            position: absolute;
            top: 16px;
            right: 16px;
            background: var(--danger);
            color: #fff;
            padding: 10px 18px;
            border-radius: var(--radius);
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(220, 38, 38, .35);
            z-index: 1000;
            transition: var(--transition);
        }

        a[href*="mahasiswa/logout.php"]:hover {
            background: #b91c1c;
            box-shadow: 0 6px 18px rgba(220, 38, 38, .4);
        }

        a[href*="tambah.php"] {
            display: inline-block;
            margin-top: 12px;
            background: var(--accent);
            color: #fff;
            padding: 10px 18px;
            border-radius: var(--radius);
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .35);
        }

        a[href*="tambah.php"]:hover {
            background: var(--accent-hover);
        }

        form {
            margin-top: 24px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        input[type=text] {
            flex: 0 1 260px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: #f9fafb;
            font-size: .95rem;
            transition: var(--transition);
        }

        input[type=text]:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .18);
            background: #fff;
        }

        button[name=cari] {
            cursor: pointer;
            padding: 12px 16px;
            font-size: .95rem;
            font-weight: 600;
            border: none;
            border-radius: var(--radius);
            background: var(--accent);
            color: #fff;
            letter-spacing: .5px;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(37, 99, 235, .35);
        }

        button[name=cari]:hover {
            background: var(--accent-hover);
        }

        .loading {
            width: 100px;
            height: 100px;
            display: none;
            margin-left: 12px;
            vertical-align: middle;
        }

        /* Pagination Links */
        a[href*="?halaman="] {
            display: inline-block;
            padding: 6px 12px;
            margin: 0 4px 10px;
            border-radius: 8px;
            background: #e2e8f0;
            font-weight: 500;
        }

        a[href*="?halaman="]:hover {
            background: #cbd5e1;
        }

        a[href*="?halaman="][style*="font-weight: bold"] {
            background: var(--accent);
            color: #fff !important;
            box-shadow: 0 3px 10px rgba(37, 99, 235, .35);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            background: var(--panel);
            border: 1px solid var(--border);
            box-shadow: 0 10px 28px -8px rgba(0, 0, 0, .15);
        }

        th,
        td {
            padding: 12px 14px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            font-size: .8rem;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        tr:hover {
            background: #eef2ff;
        }

        td a {
            font-weight: 600;
        }

        td img {
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .25);
        }

        @media (max-width: 720px) {
            body {
                padding: 28px 18px 60px;
            }
            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }
            th {
                position: absolute;
                left: -9999px;
                top: -9999px;
            }
            tr {
                margin-bottom: 18px;
                border: 1px solid var(--border);
                border-radius: 14px;
                padding: 10px;
                background: var(--panel);
                box-shadow: 0 6px 18px -6px rgba(0, 0, 0, .12);
            }
            td {
                border: none;
                padding: 6px 8px;
                display: flex;
                gap: 6px;
                align-items: center;
            }
            td img {
                width: 60px;
            }
            td:before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--muted);
                font-size: .75rem;
                text-transform: uppercase;
                letter-spacing: .5px;
            }
        }

        @media print {
                    }


    </style>
</head>
<body>


<a href="mahasiswa/logout.php">logout</a>


<h1>Daftar Mahasiswa</h1>

<a href="mahasiswa/tambah.php" >Tambah Data Mahasiswa</a>
<br><br>


<form action=""  method="post">

    <input type="text" name="keyword" size="30" autofocus placeholder="masukan penacarian.." autocomplete="off" value="<?= $keyword; ?>" id="keyword">
    <button type="submit" name="cari" id="tombol-cari">Cari!</button>

    <img src="assets/img/load2.gif" class="loading">

</form>


<br><br>

<!-- navigasi -->

<?php if($halamanAktif > 1) : ?>
    <a href="?halaman=<?= $halamanAktif - 1 ?><?= $keyword ? '&keyword=' . $keyword : '' ?>">&laquo;</a>
<?php endif; ?>


<?php for($i = 1; $i <= $jumlahHalaman; $i++) : ?>
    <?php if($i == $halamanAktif) : ?>
        <a href="?halaman=<?= $i; ?><?= $keyword ? '&keyword=' . $keyword : '' ?>" style="font-weight: bold; color: blue;"><?= $i; ?></a>
    <?php else : ?>
        <a href="?halaman=<?= $i; ?><?= $keyword ? '&keyword=' . $keyword : '' ?>"><?= $i; ?></a>
    <?php endif; ?>
<?php endfor; ?>


<?php if($halamanAktif < $jumlahHalaman) : ?>
    <a href="?halaman=<?= $halamanAktif + 1 ?><?= $keyword ? '&keyword=' . $keyword : '' ?>">&raquo;</a>
<?php endif; ?>

<br>
<div id="container">

    <?php if( count($mahasiswa) > 0 ) : ?>
        <table border="1" cellpadding="10" cellspacing="0">
            
            <tr>
                <th>No.</th>
                <th>Aksi</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Prodi</th>
            </tr>
            
            <?php $i = 1; ?>
            <?php foreach($mahasiswa as $row) : ?>
                <tr>
                    
                    <td><?= $i; ?></td>
                    <td>
            <a href="mahasiswa/ubah.php?id=<?= $row["id"] ?>">ubah</a> |
            <a href="mahasiswa/hapus.php?id=<?= $row["id"] ?>" onclick="return confirm('Anda yakin untuk menghapus data ini?')">hapus</a>
        </td>
        
        <td><img src="assets/img/<?= $row["gambar"] ?>" width="50"></td>
        <td><?= $row["nama"] ?></td>
        <td><?= $row["nim"] ?></td>
        <td><?= $row["email"] ?></td>
        <td><?= $row["prodi"] ?></td>

    </tr>
    <?php $i++; ?>
    <?php endforeach; ?>
    
</table>


<?php else : ?>
    <div style="
        margin-top: 30px;
        padding: 24px;
        background: #fef2f2;
        border: 2px solid #fecaca;
        border-radius: var(--radius);
        text-align: center;
        box-shadow: 0 4px 12px rgba(220, 38, 38, .15);
        ">
        <svg style="width: 48px; height: 48px; margin-bottom: 12px; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 style="margin: 0 0 8px; color: #991b1b; font-size: 1.3rem;">Data Tidak Ditemukan</h3>
        <p style="margin: 0; color: #b91c1c; font-size: 1rem;">
            <?php if($keyword) : ?>
                Tidak ada data mahasiswa dengan <strong>nama</strong>, <strong>NIM</strong>, <strong>email</strong>, atau <strong>prodi</strong> yang sesuai dengan pencarian "<strong><?= htmlspecialchars($keyword); ?></strong>".
                <?php else : ?>
                    Belum ada data mahasiswa yang tersedia.
                <?php endif; ?>
        </p>
    </div>
<?php endif; ?>
            
</div>

<script src="js/jquery-3.7.1.min.js"></script>
<script src="js/script.js"></script>

</body>

</html>