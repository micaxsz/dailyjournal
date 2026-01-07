<?php
$conn = new mysqli("localhost", "root", "", "webdailyjournal");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
