<x-header/>

<!-- SECTION GALERI -->
<section class="container my-5">
  <h2 class="text-center mb-5 fw-bold" style="color: #0d47a1;">Galeri</h2>

  <div class="d-flex flex-wrap justify-content-center gap-3">
    @foreach ($data as $item)
      <div style="flex: 0 0 calc(20% - 12px);"> <!-- 100% / 5 = 20% -->
        <div class="cardd h-100 shadow-sm" >
          <img src="{{ $item->foto }}" style="height: 300px;" class="card-img-top rounded-3" alt="Ekstrakurikuler">
        </div>
      </div>
    @endforeach
  </div>
</section>

<x-footer/>
