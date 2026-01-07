<?php
include "koneksi.php";
include "upload_foto.php";

/* ================== SIMPAN / EDIT ================== */
if (isset($_POST['simpan'])) {
    $id = $_POST['id'] ?? '';
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = $_POST['gambarlama'] ?? '';

    if (!empty($_FILES['gambar']['name'])) {
        $upload = upload_foto($_FILES['gambar']);

        if ($upload['status']) {
            if ($gambar && file_exists("img/$gambar")) {
                unlink("img/$gambar");
            }
            $gambar = $upload['file'];
        } else {
            echo "<script>alert('{$upload['message']}');location='admin.php?page=article'</script>";
            exit;
        }
    }

    if ($id) {
        $stmt = $conn->prepare(
            "UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?"
        );
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO article (judul, isi, gambar, tanggal, username)
             VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
    }

    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Data berhasil disimpan');location='admin.php?page=article'</script>";
}

/* ================== HAPUS ================== */
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar && file_exists("img/$gambar")) {
        unlink("img/$gambar");
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Data berhasil dihapus');location='admin.php?page=article'</script>";
}
?>

<div class="container">
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
        Tambah Article
    </button>

    <div id="article_data"></div>
</div>

<script>
    $(document).ready(function () {
        load_data(1);

        function load_data(hlm) {
            $.post("article_data.php", { hlm }, function (data) {
                $('#article_data').html(data);
            });
        }

        $(document).on('click', '.halaman', function () {
            load_data($(this).attr("id"));
        });

        $(document).on('click', '.edit-btn', function () {
            $('#edit-id').val($(this).data('id'));
            $('#edit-judul').val($(this).data('judul'));
            $('#edit-isi').val($(this).data('isi'));
            $('#edit-gambar').val($(this).data('gambar'));
        });
    });
</script>

<!-- ================== MODAL TAMBAH ================== -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-2" name="judul" required>
                    <textarea class="form-control mb-2" name="isi" required></textarea>
                    <input type="file" class="form-control" name="gambar">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================== MODAL EDIT ================== -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    <input type="hidden" name="gambarlama" id="edit-gambar">

                    <input type="text" class="form-control mb-2" name="judul" id="edit-judul" required>
                    <textarea class="form-control mb-2" name="isi" id="edit-isi" required></textarea>
                    <input type="file" class="form-control" name="gambar">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>