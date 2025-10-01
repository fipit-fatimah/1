<x-header/>

<div class="kontak-container my-5" 
     style="max-width:600px;margin:auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);font-family:Arial,sans-serif;">
  
  <h2 style="text-align:center;color:#333;">Kontak Kami</h2>

  <div class="info" style="margin-bottom:20px;">
    <p><strong>Nama:</strong> SMK NEGERI 4 TASIKMALAYA</p>
    <p><strong>Email:</strong> info@smkn4-tsm.sch.id</p>
    <p><strong>Telp / Faks:</strong> (0265) 7528981</p>
  </div>

  <form action="#" method="post">
    <label for="nama" style="display:block;margin-top:15px;">Nama Anda:</label>
    <input type="text" id="nama" name="nama" required 
           style="width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:5px;">

    <label for="email" style="display:block;margin-top:15px;">Email Anda:</label>
    <input type="email" id="email" name="email" required 
           style="width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:5px;">

    <label for="pesan" style="display:block;margin-top:15px;">Pesan:</label>
    <textarea id="pesan" name="pesan" rows="5" required 
              style="width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:5px;"></textarea>

    <button type="submit" 
            style="margin-top:20px;padding:10px 20px;background-color:#007bff;color:#fff;border:none;border-radius:5px;cursor:pointer;">
      Kirim Pesan
    </button>
  </form>
</div>

<x-footer/>