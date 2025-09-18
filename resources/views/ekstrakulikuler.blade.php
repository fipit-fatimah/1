
<x-header/>
  <!-- SECTION EKSTRAKULIKULER -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-5 fw-bold" style="color: #0d47a1;">Ekstrakurikuler</h2>
      <div class="row g-4 justify-content-center">

        @foreach ( $data as $item)
        
        <!-- Tari Tradisional -->
        <div class="col-md-4 col-sm-6">
          <div class="card h-100 shadow-sm">
            <img src="{{ $item->foto }}" class="card-img-top" alt="Tari Tradisional" />
            <div class="card-body">
              <h5 class="card-title">  {{ $item->nama_eskul }} </h5>
            </div>
          </div>
        </div>

        @endforeach
      
        
      </div>
    </div>
  </section>

<x-footer/>