<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Website resmi SMKN 4 Tasikmalaya</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    /* Navbar biru tua dengan shadow dan transisi */
    .navbar-dark-blue {
      background-color: #0d47a1 !important;
      box-shadow: 0 4px 8px rgb(13 71 161 / 0.4);
      transition: background-color 0.3s ease;
    }

    .navbar-dark-blue .nav-link {
      transition: color 0.3s ease;
    }

    .navbar-dark-blue .nav-link:hover,
    .navbar-dark-blue .nav-link:focus {
      color: #ffca28 !important;
    }

    /* Hover pada brand */
    

    /* Galeri card dengan hover zoom */
    .card {
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgb(0 0 0 / 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      background-color: #fff;
    }

    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 12px 24px rgb(0 0 0 / 0.25);
      z-index: 10;
    }

    .card img {
      transition: transform 0.3s ease;
      object-fit: cover;
      height: 220px;
      width: 100%;
      display: block;
      border-radius: 12px 12px 0 0;
    }
        body {
      font-family: Arial, sans-serif;
      padding: 40px;
      background-color: #f9f9f9;
    }

    /* Footer styling */
    footer {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      letter-spacing: 0.02em;
      background-color: #0b3d91;
    }

    footer h5 {
      border-bottom: 3px solid #ffca28;
      padding-bottom: 8px;
      margin-bottom: 20px;
      color: #ffca28;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    footer a {
      transition: color 0.3s ease;
      color: #e0e0e0;
    }

    footer a:hover {
      color: #ffca28 !important;
      text-decoration: underline;
    }

    footer ul.list-unstyled.d-flex li a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #144a91;
      color: #fff;
      transition: background-color 0.3s ease, color 0.3s ease;
      box-shadow: 0 2px 6px rgb(0 0 0 / 0.15);
    }

    footer ul.list-unstyled.d-flex li a:hover {
      background-color: #ffca28;
      color: #0d47a1;
      box-shadow: 0 4px 12px rgb(255 202 40 / 0.6);
    }

    /* Responsive tweaks */
    @media (max-width: 576px) {
      .card img {
        height: 160px;
      }
    }

    /* Smooth scroll for better UX */
    html {
      scroll-behavior: smooth;
    }

    

  </style>
</head>

<body>

<!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-dark-blue">
    <div class="container">
      <a class="d-flex align-items-center text-white text-decoration-none">
        <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png" alt="Logo SMKN 4" width="40" class="me-2" />
        <span class="navbar-brand fw-bold mb-0">SMKN 4 Tasikmalaya</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link {{ request()->is("/") ? "active" : false}}" aria-current="page" href="/">Beranda</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("profil") ? "active" : false}}" aria-current="page" href="/profil">Profil Sekolah</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("ekskul") ? "active" : false}}" aria-current="page" href="/ekskul">Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("galeri") ? "active" : false}}" aria-current="page" href="/galeri">Galeri </a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("kontak") ? "active" : false}}" aria-current="page" href="/kontak">Kontak </a>
        </li>
    </div>
    </div>
  </nav>