<?php
include "koneksi.php";

$hlm = $_POST['hlm'] ?? 1;
$limit = 3;
$start = ($hlm - 1) * $limit;
$no = $start + 1;

$data = $conn->query(
    "SELECT * FROM article ORDER BY tanggal DESC LIMIT $start, $limit"
);
$total = $conn->query("SELECT id FROM article")->num_rows;
$pages = ceil($total / $limit);
?>

<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

        <?php while ($row = $data->fetch_assoc()) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <strong><?= $row['judul'] ?></strong><br>
                    <?= $row['tanggal'] ?><br>
                    <?= $row['username'] ?>
                </td>
                <td><?= $row['isi'] ?></td>
                <td>
                    <?php if ($row['gambar']) { ?>
                        <img src="img/<?= $row['gambar'] ?>" width="80">
                    <?php } else { ?>
                        <span class="text-muted">No Image</span>
                    <?php } ?>
                </td>
                <td>
                    <a class="badge bg-success edit-btn" data-id="<?= $row['id'] ?>" data-judul="<?= $row['judul'] ?>"
                        data-isi="<?= $row['isi'] ?>" data-gambar="<?= $row['gambar'] ?>" data-bs-toggle="modal"
                        data-bs-target="#editModal">Edit</a>

                    <form method="post" action="admin.php?page=article" class="d-inline">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="gambar" value="<?= $row['gambar'] ?>">
                        <button type="submit" name="hapus" class="badge bg-danger border-0">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        <?php } ?>

    </tbody>
</table>

<ul class="pagination justify-content-end">
    <?php for ($i = 1; $i <= $pages; $i++) { ?>
        <li class="page-item halaman <?= ($hlm == $i) ? 'active' : '' ?>" id="<?= $i ?>">
            <a class="page-link" href="#"><?= $i ?></a>
        </li>
    <?php } ?>
</ul>