@extends('layouts.app')

@section('content')
<div class="container my-4" style="min-height: 100vh">
    {{-- Header --}}
    <div class="row mb-4 bg-light rounded-3 p-3 shadow-sm">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="/" class="text-decoration-none d-flex align-items-center">
                            <i class="fas fa-home me-2"></i> Baranda
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('songs.index') }}" class="text-decoration-none">
                            Letra Musika
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ Str::limit($song->title, 30) }}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4">
            <form class="d-flex" method="GET" action="{{ route('songs.index') }}">
                <input class="form-control form-control-sm shadow-sm" type="search" placeholder="Cari lagu..." aria-label="Search" name="q" value="{{ request('q') }}">
            </form>
        </div>
    </div>
    {{-- End Header --}}

    <div class="row">
        {{-- Column 1: Song Info --}}
        <div class="col-lg-3 pe-lg-4 mb-4">
            <div class="song-info">
                <div class="d-flex align-items-center mb-2">
                    <h6 class="me-2 fw-bold">Artista:</h6>
                    @forelse ($song->artists->where('name', '!=', 'Unknown Artist') as $artist)
    @if(!empty($artist->slug))
        <a href="{{ route('songs.byArtist', ['artistSlug' => $artist->slug]) }}" class="text-decoration-none">
            {{ $artist->name }}
        </a>{{ !$loop->last ? ', ' : '' }}
    @else
        {{ $artist->name }}{{ !$loop->last ? ', ' : '' }}
    @endif
@empty
    <span class="text-muted">Laiha artista</span>
@endforelse

                    </h6>
                </div>

                <div class="d-flex mb-2">
                    <h6 class="me-2 fw-bold">Tema:</h6>
                    <h6 class="text-muted">{{ $song->categorysong->name ?? 'Laiha tema' }}</h6>
                </div>
                <div class="d-flex mb-2">
                    <h6 class="me-2 fw-bold">Tinan Release:</h6>
                    <h6 class="text-muted">{{ $song->year ?? 'Laiha tinan' }}</h6>
                </div>

                {{-- YouTube Embed --}}
                @php
                    $videoId = null;
                    $url = $song->youtube_embed ?? '';

                    if ($url) {
                        // Ambil ID video dari semua format YouTube
                        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
                        $videoId = $matches[1] ?? null;
                    }
                @endphp

                @if (!empty($videoId))
                    <div class="mt-4 d-flex justify-content-center">
                        <div class="ratio ratio-16x9" style="max-width: 100%; width: 100%; height: auto;">
                            <iframe 
                                src="https://www.youtube.com/embed/{{ $videoId }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                @endif
                    {{-- End YouTube Embed --}}
                </div>
        </div>
        {{-- End Column 1 --}}

        {{-- Column 2: Lyrics + Comments --}}
        <div class="col-lg-5 px-lg-4 mb-4">
            <article class="lyrics-content">
                <h1 class="display-6 mb-4 fw-bold">{{ $song->title }}</h1>
                <div class="lyrics-body">
                    {!! ($song->body) !!}
                </div>
            </article>

            {{-- Comments Section --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="far fa-comments me-2 text-primary"></i> Komentariu
                    </h5>
                </div>

                <div class="card-body p-4">
                    @auth
                    <form action="{{ route('songs.comments.store', $song->slug) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <textarea name="body" class="form-control" rows="3" placeholder="Prenxe ita nia komentariu..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="far fa-paper-plane me-1"></i> manda
                        </button>
                    </form>
                    @else
                    <div class="alert alert-light border mb-4">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary me-2">Login</a>
                        Atu fo komentariu.
                    </div>
                    @endauth

                    <div class="comments-list">
                        @forelse ($song->comments->whereNull('parent_id') as $comment)
                            @include('components.comment-song', ['comment' => $comment, 'song' => $song, 'level' => 0])
                        @empty
                            <div class="text-center py-4">
                                <i class="far fa-comment-dots fa-2x text-muted mb-2"></i>
                                <p class="text-muted">Seidauk iha komentariu</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        {{-- End Column 2 --}}

        {{-- Column 3: Sidebar --}}
        <div class="col-lg-4 mb-4">
            @include('partials.sidebar', [
                'title' => 'Letra Musika Foun',
                'items' => \App\Models\Song::latest()->take(4)->get(),
                'route' => 'songs.show',
                'icon' => 'fas fa-music'
            ])

            {{-- Bible Verse --}}
            <div class="card bg-primary text-white shadow-sm border-0 mb-4">
                <div class="card-body text-center py-4">
                    <i class="fas fa-bible fa-2x mb-3"></i>
                    <blockquote class="blockquote mb-0">
                        <p class="fs-5">"Nafatin Orasaun"</p>
                        <footer class="blockquote-footer text-white-50 mt-2">1 Tesalonika 5:17</footer>
                    </blockquote>
                </div>
            </div>
            {{-- Bible verse end --}}
        </div>
        {{-- End Column 3 --}}
    </div>
</div>
@endsection

@push('styles')
<style>
    .youtube-embed {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
        padding-top: 30px;
        height: 0;
        overflow: hidden;
    }
    .youtube-embed iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    
    .lyrics-body {
        white-space: pre-line;
        line-height: 1.8;
    }
    
    .lyrics-body p {
        margin-bottom: 1rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle reply form
    document.querySelectorAll('.toggle-reply-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const form = document.getElementById(`reply-form-${id}`);
            if (form) {
                form.style.display = form.style.display === 'none' || form.style.display === '' ? 'block' : 'none';
            }
        });
    });

    // Toggle show/hide replies
    document.querySelectorAll('.show-more-replies-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const container = document.getElementById(`hidden-replies-${id}`);
            if (!container) return;

            const isHidden = container.classList.contains('d-none');

            if (isHidden) {
                container.classList.remove('d-none');
                this.textContent = `🔼 Hide Replies`;
            } else {
                container.classList.add('d-none');
                const count = container.children.length || 0;
                this.textContent = `🔽 View ${count} Replies`;
            }
        });
    });
});
</script>
@endpush

