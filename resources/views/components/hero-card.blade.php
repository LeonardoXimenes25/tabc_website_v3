 <!-- Hero Section -->
 <div class="hero-wrapper">
    <div class="decorative-element"></div>
    <div class="container hero-container">
        <div class="row align-items-center">
            <!-- Kolom Pertama - Teks Selamat Datang -->
            <div class="col-lg-6 mb-4 mb-lg-0 hero-content">
                <h1 class="display-4 fw-bold mb-4 welcome-text">Bemvindu mai iha Website Igreja TABC</h1>
                <p class="lead mb-4">Partisipa hamutuk ho ami iha misa no kultu. Mai ita moris hamutuk ho fe no domin.</p>
                <div class="d-flex align-items-center">
                    <a href="{{route('schedules.index')}}" class="btn btn-primary btn-lg me-3">
                        <i data-feather="calendar" class="me-1"></i> Horariu Misa
                    </a>
                </div>
            </div>
            
            <!-- Kolom Kedua - Gambar Gereja -->
            <div class="col-lg-6 hero-content">
                 <picture>
                    <source srcset="{{ asset('images/igreja.jpg') }}" type="image/webp">
                    <img src="{{ asset('images/igrejas.jpg') }}" alt="Gereja TABC"  class="img-fluid church-img" loading="lazy">
                </picture>
            </div>
        </div>
    </div>
</div>