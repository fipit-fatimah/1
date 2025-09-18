<x-header/>

  <style>
    /* Mengatur body agar card berada di tengah halaman */
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background-color: #f4f4f4;
    }

    /* Kontainer untuk kartu, menggunakan flexbox untuk menata kartu secara horizontal */
    .card-container {
      display: flex;
      justify-content: center;
      gap: 20px; /* Jarak antar kartu */
      flex-wrap: wrap; /* Agar kartu bisa turun ke baris berikutnya */
    }

    /* Setiap card */
    .cardd {
      width: 18rem;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
      overflow: hidden;
    }

    .cardd:hover {
      transform: translateY(-5px); /* Efek angkat saat hover */
    }

    /* Gambar pada card, pastikan ukuran gambar pas */
    .card-img-top {
      width: 100%;
      height: 200px;
      object-fit: cover; /* Memastikan gambar mengisi area tanpa distorsi */
    }

    /* Konten card */
    .card-body {
      padding: 15px;
      background-color: #fff;
    }

    /* Judul card */
    .card-title {
      font-size: 1.1rem;
      margin-bottom: 10px;
    }

    /* Deskripsi card */
    .card-text {
      font-size: 0.9rem;
      color: #555;
    }
  </style>
</head>
<body>

  <!-- Container untuk kartu -->
  <div class="card-container">
    <div class="cardd">
      <img src="./jjurusan/pplg.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">PPLG</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
      </div>
    </div>

    <div class="cardd">
      <img src="./jjurusan/tkj.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">TKJ</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
      </div>
    </div>

    <div class="cardd">
      <img src="./jjurusan/dkv.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">DKV</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
      </div>
    </div>

    <div class="cardd">
      <img src="./jjurusan/toi.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">TOI</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
      </div>
    </div>

    <div class="cardd">
      <img src="./jjurusan/tsm.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">TSM</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
      </div>
    </div>
  </div>

<x-footer/>

