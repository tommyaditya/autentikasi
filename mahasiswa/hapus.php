<?php 
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../core/functions.php';

$id = $_GET["id"];

// cek apakah data berhasil dihapus atau tidak
if( hapus($id) > 0 ) {
    echo "
    <script>
        alert('Data Berhasil Di Hapus!');
        document.location.href = '../index.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Data Gagal Di Hapus!');
        document.location.href = '../index.php';
    </script>
    ";

}


?>