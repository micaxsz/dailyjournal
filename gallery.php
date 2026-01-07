<?php
include "koneksi.php";
include "upload_foto.php";

/* ================== SIMPAN / EDIT ================== */
if (isset($_POST['simpan'])) {
    $id = $_POST['id'] ?? '';
    $judul = $_POST['judul'];
    $keterangan = $_POST['keterangan'];
    $gambar = $_POST['gambarlama'] ?? '';
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];

    if (!empty($_FILES['gambar']['name'])) {
        $upload = upload_foto($_FILES['gambar']);

        if ($upload['status']) {
            if ($gambar && file_exists("img/$gambar")) {
                unlink("img/$gambar");
            }
            $gambar = $upload['file'];
        } else {
            echo "<script>alert('{$upload['message']}')</script>";
            exit;
        }
    }

    if ($id) {
        // UPDATE
        $stmt = $conn->prepare(
            "UPDATE gallery 
             SET judul=?, keterangan=?, gambar=?, tanggal=?, username=? 
             WHERE id=?"
        );
        $stmt->bind_param("sssssi", $judul, $keterangan, $gambar, $tanggal, $username, $id);
    } else {
        // INSERT
        $stmt = $conn->prepare(
            "INSERT INTO gallery (judul, keterangan, gambar, tanggal, username)
             VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param("sssss", $judul, $keterangan, $gambar, $tanggal, $username);
    }

    $stmt->execute();
    $stmt->close();

    header("Location: admin.php?page=gallery");
    exit;
}

/* ================== HAPUS ================== */
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar && file_exists("img/$gambar")) {
        unlink("img/$gambar");
    }

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php?page=gallery");
    exit;
}
?>

<div class="container">
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahGallery">
        Tambah Gallery
    </button>

    <div id="gallery_data"></div>
</div>

<script>
    $(document).ready(function () {
        load_data(1);

        function load_data(hlm) {
            $.post("gallery_data.php", { hlm: hlm }, function (data) {
                $("#gallery_data").html(data);
            });
        }

        $(document).on("click", ".halaman", function () {
            load_data($(this).attr("id"));
        });

        $(document).on("click", ".edit-btn", function () {
            $("#edit-id").val($(this).data("id"));
            $("#edit-judul").val($(this).data("judul"));
            $("#edit-keterangan").val($(this).data("keterangan"));
            $("#edit-gambarlama").val($(this).data("gambar"));
        });
    });
</script>

<!-- ================== MODAL TAMBAH ================== -->
<div class="modal fade" id="tambahGallery" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="admin.php?page=gallery" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Gallery</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>
                    <textarea name="keterangan" class="form-control mb-2" placeholder="Keterangan" required></textarea>
                    <input type="file" name="gambar" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="simpan" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================== MODAL EDIT ================== -->
<div class="modal fade" id="editGallery" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="admin.php?page=gallery" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Gallery</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    <input type="hidden" name="gambarlama" id="edit-gambarlama">

                    <input type="text" name="judul" id="edit-judul" class="form-control mb-2" required>
                    <textarea name="keterangan" id="edit-keterangan" class="form-control mb-2" required></textarea>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <div class="modal-footer">
                    <button type="submit" name="simpan" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>