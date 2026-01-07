<?php
include "koneksi.php";

$hlm = $_POST['hlm'] ?? 1;
$limit = 6;
$start = ($hlm - 1) * $limit;

$data = $conn->query(
    "SELECT * FROM gallery ORDER BY tanggal DESC LIMIT $start, $limit"
);

$total = $conn->query("SELECT id FROM gallery")->num_rows;
$pages = ceil($total / $limit);
?>

<div class="row">
    <?php while ($row = $data->fetch_assoc()) { ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="img/<?= $row['gambar'] ?>" class="card-img-top" style="height:200px;object-fit:cover">

                <div class="card-body">
                    <h5><?= $row['judul'] ?></h5>
                    <p class="small text-muted"><?= $row['keterangan'] ?></p>
                </div>

                <div class="card-footer text-center">
                    <a class="badge bg-success edit-btn" data-id="<?= $row['id'] ?>" data-judul="<?= $row['judul'] ?>"
                        data-keterangan="<?= $row['keterangan'] ?>" data-gambar="<?= $row['gambar'] ?>"
                        data-bs-toggle="modal" data-bs-target="#editGallery">
                        Edit
                    </a>

                    <form method="post" action="admin.php?page=gallery" class="d-inline">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="gambar" value="<?= $row['gambar'] ?>">
                        <button type="submit" name="hapus" class="badge bg-danger border-0">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $pages; $i++) { ?>
        <li class="page-item halaman <?= ($hlm == $i) ? 'active' : '' ?>" id="<?= $i ?>">
            <a class="page-link" href="#"><?= $i ?></a>
        </li>
    <?php } ?>
</ul>