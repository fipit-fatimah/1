  
  <x-header/>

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
    body {
      font-family: Arial, sans-serif;
      padding: 40px;
      background-color: #f9f9f9;
    }

    .kontak-container {
      max-width: 600px;
      margin: auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #333;
    }

    .info {
      margin-bottom: 20px;
    }

    .info p {
      margin: 5px 0;
    }

    form label {
      display: block;
      margin-top: 15px;
    }

    form input, form textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    form button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    form button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
  <div class="kontak-container my-5">
    <h2>Kontak Kami</h2>

    <div class="info">
      <p><strong>Nama:</strong> SMK NEGERI 4 TASIKMALAYA</p>
      <p><strong>Email:</strong> info@smkn4-tsm.sch.id</p>
      <p><strong>Telp / Faks:</strong>(0265) 7528981</p>
    </div>

    <form action="#" method="post">
      <label for="nama">Nama Anda:</label>
      <input type="text" id="nama" name="nama" required>

      <label for="email">Email Anda:</label>
      <input type="email" id="email" name="email" required>

      <label for="pesan">Pesan:</label>
      <textarea id="pesan" name="pesan" rows="5" required></textarea>

      <button type="submit">Kirim Pesan</button>
    </form>
  </div>

   <x-footer/>