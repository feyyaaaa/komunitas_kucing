<?php
session_start();

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar - Komunitas Kucing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
  
  <style>

        body {
            background-color: #eae7d6;
        }

        .form-box {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border: 1px solid #ddd;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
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

<div class="form-box">

     <form action="proses_daftar.php" method="POST">

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Nama Lengkap</label>
            <div class="col-sm-9">
                <input type="text"name="nama_lengkap" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
                <input type="date" name="tanggal_lahir" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Kelompok Umur</label>
            <div class="col-sm-9">
                <select class="form-select">
                    <option value="">Pilih kelompok umur</option>
                    <option value="Anak-anak">Anak-anak</option>
                    <option value="Remaja">Remaja</option>
                    <option value="Dewasa">Dewasa</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-9">
                <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
                <br>
                <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
            </div>
        </div>

          <div class="row mb-3">
              <label class="col-sm-3 col-form-label">Hobi</label>
              <div class="col-sm-9">
                  <input type="checkbox" name="hobi[]" value="Main Game"> Main Game <br>
                  <input type="checkbox" name="hobi[]" value="Ngoding"> Ngoding <br>
                  <input type="checkbox" name="hobi[]" value="Bermain dengan kucing"> Bermain dengan kucing
              </div>
          </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Asal Daerah</label>
            <div class="col-sm-9">
                <input type="text" name="asal_daerah" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Alasan Ingin Bergabung</label>
            <div class="col-sm-9">
                <textarea name="alasan" class="form-control"></textarea>
            </div>
        </div>

        <div class="text-center">
            <button class="btn btn-success px-4">
                KIRIM PENDAFTARAN
            </button>
        </div>

    </form>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>