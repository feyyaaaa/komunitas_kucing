<?php
session_start();


if (!isset($_SESSION['sudah_daftar']) || $_SESSION['sudah_daftar'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Design - Komunitas Kucing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>


  <style>
      body {
          background-color: #eae7d6;
      }

      .box {
          background: white;
          padding: 20px;
          margin: 30px auto;
          max-width: 900px;
          border: 1px solid #ddd;
          text-align: center;
      }

      .img-effect {
          width: 100%;
          max-width: 500px;
          transition: 0.3s;
      }

      .img-effect:hover {
          transform: scale(1.05);
          filter: brightness(1.2);
      }
  </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
      <div class="container">
        

        <div class="d-flex align-items-center">
          <a class="navbar-brand me-4">Komunitas Kucing</a>

          <a href="index.php" class="nav-link text-white me-3">Home</a>
          <a href="login.php" class="nav-link text-white me-3">Daftar</a>
          <a href="design.php" class="nav-link text-white me-3">Design</a>
        </div>

      </div>
    </nav>

    <div class="container text-center mt-5">
      <h1 class="design-title">Design Laboratory</h1>

      <div class="img-card">
        <div class="img-label">Image Effects</div>
        <img
          src="kucing_design.jpeg"
          alt="Kucing"
          class="cat-photo"
        />
      </div>

      <br/>
      <a href="logout.php" class="btn btn-dark mt-3">Logout</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>