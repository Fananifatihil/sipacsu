<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Navbar Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar-brand img {
      height: 60px;
      padding-right: 10px;
    }
    .navbar {
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .navbar-nav .nav-link {
      transition: background 0.2s, color 0.2s;
      border-radius: 5px;
      margin-left: 5px;
      margin-right: 5px;
      padding: 8px 16px;
    }
    .navbar-nav .nav-link:hover, .navbar-nav .nav-link:focus {
      background: #218838;
      color: #fff;
    }
    .search-form {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .search-form input[type="text"] {
      border-radius: 5px;
      border: 1px solid #ccc;
      padding: 4px 10px;
      height: 36px;
    }
    .search-form button {
      border-radius: 5px;
      height: 36px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="login.php"><img src="img/SIPACSU.png" alt="Logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php?page=beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=berita">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=informasi">Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=agenda">Agenda</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=kontak">Kontak</a></li>
      </ul>
      <form class="d-flex ms-lg-3 search-form" role="search" action="index.php" method="get">
        <input type="hidden" name="page" value="search">
        <input class="form-control me-2" type="text" name="q" placeholder="Cari..." aria-label="Search">
        <button class="btn btn-light" type="submit">Cari</button>
      </form>
    </div>
  </div>
</nav>