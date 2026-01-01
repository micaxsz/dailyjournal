<?php 
  session_start();
  include "koneksi.php";

  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["user"];
    $password = md5($_POST["pass"]);

    $stmt = $conn->prepare("SELECT username FROM user WHERE username= ? AND password = ?");

    $stmt->bind_param("ss", $username, $password);

    $stmt->execute();

    $hasil = $stmt->get_result();

    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    if(!empty($row)){
      $_SESSION['username'] = $row['username'];

      header("location:admin.php");
    }

    $stmt -> close() ;
    $conn ->close() ;
  } else {
?>
<!DOCTYPE html>
<html>
  <head>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <title>Login</title>
  </head>
  <style>
    body {
      background-color: #f49bab;
    }
  </style>

  <body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
     <div class="row w-100">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow rounded-5">
            <div class="card-body">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <a href="index.php">
                <img src="img/logo.png"  width="55" height="50">
                <p class="">My Daily Journal</p>
                </a>
                <hr />
              </div>

              <form action="" method="post">
                <input
                  type="text"
                  name="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                  required
                />

                <input
                  type="password"
                  name="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                  required
                />

                <div class="text-center my-3 d-grid">
                  <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
     <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
<?php
  }
  ?>