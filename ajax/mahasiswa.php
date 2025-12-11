<?php
sleep(2); // simulasi loading

require_once __DIR__ . '/../core/functions.php';

$keyword = isset($_GET["keyword"]) ? $_GET["keyword"] : '';
$query = "SELECT * FROM mahasiswa 
        WHERE 
    nama LIKE '%$keyword%' OR
    nim LIKE '%$keyword%' OR
    email LIKE '%$keyword%' OR
    prodi LIKE '%$keyword%'
";
$mahasiswa = query($query);
?>

<?php if (count($mahasiswa) > 0) : ?>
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
    <?php foreach ($mahasiswa as $row) : ?>
    <tr>
        <td><?= $i; ?></td>
        <td>
            <a href="mahasiswa/ubah.php?id=<?= $row["id"] ?>">ubah</a> |
            <a href="mahasiswa/hapus.php?id=<?= $row["id"] ?>" onclick="return confirm('Anda yakin untuk menghapus data ini?')">hapus</a>
        </td>
        <td><img src="assets/img/<?= $row["gambar"] ?>" width="50" alt="<?= htmlspecialchars($row["nama"], ENT_QUOTES); ?>"></td>
        <td><?= $row["nama"] ?></td>
        <td><?= $row["nim"] ?></td>
        <td><?= $row["email"] ?></td>
        <td><?= $row["prodi"] ?></td>
    </tr>
    <?php $i++; endforeach; ?>
</table>
<?php else : ?>
    <div style="
        margin-top: 30px;
        padding: 24px;
        background: #fef2f2;
        border: 2px solid #fecaca;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(220, 38, 38, .15);
    ">
        <svg style="width: 48px; height: 48px; margin-bottom: 12px; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 style="margin: 0 0 8px; color: #991b1b; font-size: 1.3rem;">Data Tidak Ditemukan</h3>
        <p style="margin: 0; color: #b91c1c; font-size: 1rem;">
            <?php if ($keyword) : ?>
                Tidak ada data mahasiswa dengan <strong>nama</strong>, <strong>NIM</strong>, <strong>email</strong>, atau <strong>prodi</strong> yang sesuai dengan pencarian "<strong><?= htmlspecialchars($keyword); ?></strong>".
            <?php else : ?>
                Belum ada data mahasiswa yang tersedia.
            <?php endif; ?>
        </p>
    </div>
<?php endif; ?>


