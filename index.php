<?php
include "koneksi.php"; 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daily Journal</title>
    <link rel="icon" href="img/logo.png" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />

    <style>
      /* Tema light */
      [data-bs-theme="light"] {
        background-color: #ffe1e0;
        color: #ea3939;
      }

      [data-bs-theme="light"] .navbar {
        background-color: #f49bab;
      }

      [data-bs-theme="light"] .navlink {
        color: #f08787;
      }

      [data-bs-theme="light"] #themeToggle {
        border-color: #fff;
        color: #fff;
      }

      /* Tema dark */
      [data-bs-theme="dark"] {
        background-color: #735557;
        color: #f8f9fa;
      }

      [data-bs-theme="dark"] .navbar {
        background-color: #604652;
      }

      [data-bs-theme="dark"] .nav-link {
        color: #ffdddc;
      }

      [data-bs-theme="dark"] #themeToggle {
        border-color: #ffdcdc;
        color: #ffdcdc;
      }

      #home {
        background-color: #f6f0f0;
      }

      html {
        scroll-behavior: smooth;
      }
    </style>
  </head>

  <body data-bs-theme="light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center text-white">
          <img
            src="img/nav.png"
            alt="logo"
            width="80"
            height="80"
            class="rounded-circle me-2"
          />
          Daily Jurnal
        </a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div
          class="collapse navbar-collapse justify-content-center"
          id="navbarNav"
        >
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active text-white" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" href="#jadwal">Jadwal</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" href="#profile">Profile</a>
            </li>
            <li>
              <li class="nav-item">
                <a class="nav-link active text-white" href="login.php">Login</a>
              </li>
            </li>
          </ul>
        </div>

        <div class="d-flex align-items-center me-3">
          <button id="themeToggle" class="btn btn-outline-light me-2">
            🌙
          </button>
          <span id="clock" class="text-white small fw-semibold"></span>
        </div>
      </div>
    </nav>

    <!-- Home -->
    <section
      id="home"
      class="text-center d-flex align-items-center justify-content-center vh-100 position-relative bg-light"
    >
      <img
        src="img/stars.png"
        alt="stars"
        class="position-absolute"
        style="top: 20px; left: 20px; width: 300px; max-width: 20vw"
      />
      <img
        src="img/flower.png"
        alt="flower"
        class="position-absolute"
        style="bottom: 20px; left: 20px; width: 290px; max-width: 20vw"
      />

      <img src="img/selamat.png" alt="selamat" class="img-fluid" />

      <img
        src="img/cat.png"
        alt="cat"
        class="position-absolute"
        style="top: 20px; right: 20px; width: 190px; max-width: 20vw"
      />
      <img
        src="img/bear.png"
        alt="bear"
        class="position-absolute"
        style="bottom: 20px; right: 20px; width: 190px; max-width: 20vw"
      />
    </section>

    <!-- Article -->
<section id="article" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">Article</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql); 

      while($row = $hasil->fetch_assoc()){
      ?>
        <div class="col">
          <div class="card h-100">
            <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
            <div class="card-body">
              <h5 class="card-title"><?= $row["judul"]?></h5>
              <p class="card-text">
                <?= $row["isi"]?>
              </p>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary">
                <?= $row["tanggal"]?>
              </small>
            </div>
          </div>
        </div>
        <?php
      }
      ?> 
    </div>
  </div>
</section>

    <br />

    <!-- Gallery -->
    <section id="gallery" class="text-center p-5 bg-light">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>

        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/tobeli.jpg" class="d-block w-100" />
            </div>
            <div class="carousel-item">
              <img src="img/mpus.jpg" class="d-block w-100" />
            </div>
            <div class="carousel-item">
              <img src="img/semak.jpg" class="d-block w-100" />
            </div>
            <div class="carousel-item">
              <img src="img/bungaw.jpg" class="d-block w-100" />
            </div>
            <div class="carousel-item">
              <img src="img/empus.jpg" class="d-block w-100" />
            </div>
          </div>

          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">prev</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">next</span>
          </button>
        </div>
      </div>
    </section>

    <!-- Jadwal -->
    <section id="jadwal" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>

        <div
          class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center"
        >
          <!-- SENIN -->
          <div class="col">
            <div
              class="card text-center shadow-sm border-primary"
              style="border-radius: 10px"
            >
              <h5
                class="card-tittle text-white shadow-sm border-primary"
                style="
                  background-color: #ffcdb2;
                  border-top-left-radius: 10px;
                  border-top-right-radius: 10px;
                "
              >
                Senin
              </h5>
              <div class="card-body">
                <p class="fw-bold m-0">09.30 - 12.00</p>
                <p class="m-0">Logika Informatika <br />Ruang H.5.12</p>

                <p class="fw-bold m-0">14.10 - 15.50</p>
                <p class="m-0">Basis Data <br />Ruang H.5.10</p>
                <br />
              </div>
            </div>
          </div>

          <!-- SELASA -->
          <div class="col">
            <div
              class="card text-center shadow-sm border-primary"
              style="border-radius: 10px"
            >
              <h5
                class="card-tittle text-white shadow-sm border-primary"
                style="
                  background-color: #ffb4a2;
                  border-top-left-radius: 10px;
                  border-top-right-radius: 10px;
                "
              >
                Selasa
              </h5>
              <div class="card-body">
                <p class="fw-bold m-0">12.30 - 15.00</p>
                <p class="m-0">Rekayasa Perangkat Lunak <br />Ruang H.5.10</p>

                <p class="fw-bold m-0">15.30 - 18.00</p>
                <p class="m-0">Sistem Operasi <br />Ruang H.3.2</p>
                <br />
              </div>
            </div>
          </div>

          <!-- RABU -->
          <div class="col">
            <div
              class="card text-center shadow-sm border-primary"
              style="border-radius: 10px"
            >
              <h5
                class="card-tittle text-white shadow-sm border-primary"
                style="
                  background-color: #e5989b;
                  border-top-left-radius: 10px;
                  border-top-right-radius: 10px;
                "
              >
                Rabu
              </h5>
              <div class="card-body">
                <p class="fw-bold m-0">09.30 - 12.00</p>
                <p class="m-0">Kriptografi <br />Ruang H.5.13</p>

                <p class="fw-bold m-0">12.30 - 15.00</p>
                <p class="m-0">Program Berbasis Web <br />Ruang D.2.J</p>
                <br />
              </div>
            </div>
          </div>

          <!-- KAMIS -->
          <div class="col">
            <div
              class="card text-center shadow-sm border-primary"
              style="border-radius: 10px"
            >
              <h5
                class="card-tittle text-white shadow-sm border-primary"
                style="
                  background-color: #e6b2ba;
                  border-top-left-radius: 10px;
                  border-top-right-radius: 10px;
                "
              >
                Kamis
              </h5>
              <div class="card-body">
                <p class="fw-bold m-0">14.10 - 15.50</p>
                <p class="m-0">Basis Data <br />Ruang D.2.K</p>
                <br /><br /><br /><br />
              </div>
            </div>
          </div>

          <!-- JUMAT -->
          <div class="col">
            <div
              class="card text-center shadow-sm border-primary"
              style="border-radius: 10px"
            >
              <h5
                class="card-tittle text-white shadow-sm border-primary"
                style="
                  background-color: #b5828c;
                  border-top-left-radius: 10px;
                  border-top-right-radius: 10px;
                "
              >
                Jumat
              </h5>
              <div class="card-body">
                <p class="fw-bold m-0">09.30 - 12.00</p>
                <p class="m-0">Probabilitas Statistika <br />Ruang H.3.2</p>

                <p class="fw-bold m-0">12.30 - 15.00</p>
                <p class="m-0">Data Mining <br />Kulino</p>
                <br />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Profile -->
    <section id="profile" class="py-5 bg-light">
      <div class="container text-center">
        <h1 class="fw-bold mb-5">Profile Mahasiswa</h1>

        <div class="row align-items-center justify-content-center">
          <div class="col-md-4 mb-4 mb-md-0">
            <img
              src="img/fotoku.png"
              alt="fotoku"
              class="img-fluid rounded-circle shadow"
              style="width: 450px; height: 500px; object-fit: cover"
            />
          </div>

          <div class="col-md-6">
            <div
              class="card shadow-sm border-0 mx-auto"
              style="max-width: 300px"
            >
              <div class="card-body">
                <h5 class="fw-bold mb-0">Diassafira MullyanDaru</h5>
                <p class="text-muted mb-3">Mahasiswa Teknik Informatika</p>

                <p class="fw-bold m-0">NIM :</p>
                <p class="m-0">A11.2024.16069</p>

                <p class="fw-bold m-0">Program Studi :</p>
                <p class="m-0">Teknik Informatika</p>

                <p class="fw-bold m-0">Email :</p>
                <p class="m-0">111202416069@mhs.dinus.ac.id</p>

                <p class="fw-bold m-0">Telepon :</p>
                <p class="m-0">085702364647</p>

                <p class="fw-bold m-0">Alamat :</p>
                <p class="m-0">Jl. Imam Bonjol No. 123, Semarang</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/iamfinethankyouandryu">
          <i class="bi bi-instagram h2 p-2 text-dark"></i>
        </a>
        <a href="https://www.tiktok.com/@itzyofficial?_r=1&_t=ZS-918GnLfEGnZ">
          <i class="bi bi-tiktok h2 p-2 text-dark"></i>
        </a>
        <a href="https://x.com/itzyofficial?s=21&t=IdaTzQuMwO_jpPWs5UaQDA">
          <i class="bi bi-twitter h2 p-2 text-dark"></i>
        </a>
      </div>
      <div>Mica &copy; 2025</div>
    </footer>

    <!-- Script -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script>
      const toggleButton = document.getElementById("themeToggle");
      const body = document.body;
      const clock = document.getElementById("clock");

      toggleButton.addEventListener("click", () => {
        const isLight = body.getAttribute("data-bs-theme") === "light";
        body.setAttribute("data-bs-theme", isLight ? "dark" : "light");
        toggleButton.textContent = isLight ? "☀️" : "🌙";
      });

      function updateClock() {
        const now = new Date();
        const date = now.toLocaleDateString("en-GB", {
          weekday: "short",
          day: "2-digit",
          month: "short",
          year: "numeric",
        });
        const time = now.toLocaleTimeString("en-GB", {
          hour: "2-digit",
          minute: "2-digit",
          second: "2-digit",
        });
        clock.textContent = `${date} | ${time}`;
      }

      updateClock();
      setInterval(updateClock, 1000);
    </script>
  </body>
</html>
