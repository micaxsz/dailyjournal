<?php
// ================== PROSES PHP ==================
include "upload_foto.php";

// ================== SIMPAN / EDIT ==================
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $id = $_POST['id'] ?? '';

    // gambar lama (jika edit)
    $gambar = $_POST['gambarlama'] ?? '';

    // upload gambar baru jika ada
    if (!empty($_FILES['gambar']['name'])) {
        $upload = upload_foto($_FILES['gambar']);

        if ($upload['status'] === true) {
            if ($gambar && file_exists("img/$gambar")) {
                unlink("img/$gambar");
            }
            $gambar = $upload['file'];
        } else {
            echo "<script>alert('{$upload['message']}');location='admin.php?page=article'</script>";
            exit;
        }
    }

    // proses update / insert
    if ($id) {
        // UPDATE
        $stmt = $conn->prepare(
            "UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?"
        );
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
    } else {
        // INSERT
        $stmt = $conn->prepare(
            "INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
    }

    $simpan = $stmt->execute();
    $stmt->close();

    echo "<script>alert('" . ($simpan ? 'Data berhasil disimpan' : 'Data gagal disimpan') . "');location='admin.php?page=article'</script>";
}

// ================== HAPUS ==================
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar && file_exists("img/$gambar")) {
        unlink("img/$gambar");
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();
    $stmt->close();

    echo "<script>alert('" . ($hapus ? 'Data berhasil dihapus' : 'Data gagal dihapus') . "');location='admin.php?page=article'</script>";
}
?>

<!-- ================== TABEL ARTICLE ================== -->
<div class="container">
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahArticleModal">
        Tambah Article
    </button>
    <div class="row">
        <div class="table-responsive" id="article_data">
            <script>
                $(document).ready(function () {
                    load_data();
                    function load_data(hlm) {
                        $.ajax({
                            url: "article_data.php",
                            method: "POST",
                            data: {
                                hlm: hlm
                            },
                            success: function (data) {
                                $('#article_data').html(data);
                            }
                        })
                    }
                    $(document).on('click', '.halaman', function () {
                        var hlm = $(this).attr("id");
                        load_data(hlm);
                    });
                });
            </script>
        </div>
    </div>
</div>

<!-- ================== MODAL TAMBAH ================== -->
<div class="modal fade" id="tambahArticleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-2" name="judul" placeholder="Judul" required>
                    <textarea class="form-control mb-2" name="isi" placeholder="Isi" required></textarea>
                    <input type="file" class="form-control" name="gambar">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" name="simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>