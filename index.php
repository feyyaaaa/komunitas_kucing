<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Komunitas Kucing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>


    <style>
        body {
            background-color: #eae7d6;
        }

        .cat-img {
            border: 5px solid chocolate;
            border-radius: 10px;
        }

        .judul {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .text-merah {
            color: red;
        }

        .text-biru {
            color: blue;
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

<div class="container mt-4">
    <h1 class="judul">Selamat Datang di Komunitas Kucing</h1>

    <div class="row">
        
        <div class="col-md-6">
            <img src="kucing_komun.jpeg" class="img-fluid cat-img">
            
            <a href="https://wolipop.detik.com/home/d-5180681/15-jenis-kucing-peliharaan-yang-populer-menggemaskan-dan-mudah-dirawat" 
               class="btn btn-primary mt-3">
               Informasi Lebih Lanjut
            </a>
        </div>

       
        <div class="col-md-6">
            <p class="text-merah">
                Kucing adalah jenis hewan mamalia karnivora yang berasal dari famili felidae. Habitat kucing adalah di darat, yang biasanya berbaur dengan manusia sebagai hewan peliharaan atau ada juga yang hidup liar. Spesies kucing yang hidup sangat beragam, meliputi kucing besar dan kucing kecil. Ada berbagai ras kucing di seluruh dunia dan setiap ras memiliki ciri, penampilan, dan kepribadian yang berbeda. 
            </p>

            <p class="text-biru">
                Ada beberapa tips agar kucing tetap menggemaskan dan juga sehat. Seperti pemberian vaksin, obat cacing, dan sterilisasi,  Serta pola makan dan minum kucing sangat perlu sekali diperhatikan supaya kucing yang kita pelihara tidak mengalami kekurangan gizi atau mengalami obesitas. 
            </p>

            <h5>Jenis-Jenis Kucing:</h5>
            <ol>
                <p class="text-">
                <li>Kucing Garong</li>
                <li>Kucing Taman</li>
                <li>Kucing Tua Muda</li>
                <li>Kucing Nakal</li>
                <li>dll</li>
                </p>
            </ol>
        </div>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>