<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Foto - {{ $session->session_code }}</title>
    <link rel="stylesheet" href="{{ asset('css/booth.css') }}">
</head>
<body>
    <main class="portal-container">
        <header class="portal-header">
            <span class="studio-badge">{{ $settings->studio_name ?? 'SnapBooth Studio' }}</span>
            <h1>Sesi #{{ $session->session_code }}</h1>
            <p>Frame: <strong>{{ $session->frame_name }}</strong> &bull; {{ $session->total_shots }} Pose</p>
            <a href="{{ route('booth.index') }}" class="btn-back">&larr; Kembali ke Booth</a>
        </header>

        <section class="media-grid">
            @if($session->full_frame_path)
            <div class="media-card">
                <h3>Full Frame</h3>
                <img src="{{ $session->full_frame_path }}" alt="Full Frame">
                <a href="{{ $session->full_frame_path }}" download="fullframe-{{ $session->session_code }}.png" class="btn-download">Unduh Full Frame</a>
            </div>
            @endif

            @if($session->gif_path)
            <div class="media-card">
                <h3>Animasi GIF</h3>
                <img src="{{ $session->gif_path }}" alt="Animasi GIF">
                <a href="{{ $session->gif_path }}" download="animasi-{{ $session->session_code }}.gif" class="btn-download">Unduh GIF</a>
            </div>
            @endif
        </section>

        @if(!empty($session->single_photos_json))
        <section class="single-photos">
            <h3>Foto Satuan</h3>
            <div class="single-grid">
                @foreach($session->single_photos_json as $index => $photoUrl)
                <div class="media-card">
                    <img src="{{ $photoUrl }}" alt="Pose {{ $index + 1 }}">
                    <a href="{{ $photoUrl }}" download="pose-{{ $index + 1 }}-{{ $session->session_code }}.jpg" class="btn-download">Unduh Pose {{ $index + 1 }}</a>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    </main>
</body>
</html>