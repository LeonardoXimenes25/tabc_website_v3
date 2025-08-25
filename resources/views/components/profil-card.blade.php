<div class="profile-slider-section py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Profil Pastoral no Majelis</h2>

        <div class="profile-slider">
            {{-- Gembala --}}
            @foreach($pastors as $pastor)
                <div class="px-2">
                    <div class="profile-item text-center p-3 h-100">
                        <div class="profile-image-wrapper mx-auto mb-3">
                            <img src="{{ $pastor->photo ? asset('storage/'.$pastor->photo) : asset('images/default-avatar.png') }}"
                                 alt="{{ $pastor->username }}" class="img-fluid rounded-circle">
                        </div>
                        <h5 class="fw-bold mb-1">{{ $pastor->username }}</h5>
                        <p class="text-muted small mb-0">Gembala Sidang</p>
                    </div>
                </div>
            @endforeach

            {{-- Struktur Majelis --}}
            @foreach($structureMembers as $member)
                <div class="px-2">
                    <div class="profile-item text-center p-3 h-100">
                        <div class="profile-image-wrapper mx-auto mb-3">
                            <img src="{{ $member->user->photo ? asset('storage/'.$member->user->photo) : asset('images/default-avatar.png') }}"
                                 alt="{{ $member->user->username }}" class="img-fluid rounded-circle">
                        </div>
                        <h5 class="fw-bold mb-1">{{ $member->user->username }}</h5>
                        <p class="text-muted small mb-0">{{ $member->position->name }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- CSS --}}
<style>
    .profile-slider-section {
        background-color: #f8f9fa;
    }
    .profile-item {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .profile-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .profile-image-wrapper {
        width: 150px;
        height: 150px;
        border: 3px solid #e9ecef;
        border-radius: 50%;
        padding: 5px;
    }
    .profile-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }
</style>

{{-- JS --}}
@push('scripts')
<script>
    $(document).ready(function(){
        $('.profile-slider').not('.slick-initialized').slick({
            infinite: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: true,
            responsive: [
                { breakpoint: 992, settings: { slidesToShow: 3 }},
                { breakpoint: 768, settings: { slidesToShow: 2 }},
                { breakpoint: 576, settings: { slidesToShow: 1 }},
            ]
        });
    });
</script>
@endpush
