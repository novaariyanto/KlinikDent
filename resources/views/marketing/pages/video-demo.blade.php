@extends('marketing.layout')

@section('title', 'Video Demo KlinikDent — Owner, Operator, dan Dokter Gigi')
@section('og_title', 'Video Demo KlinikDent — Owner, Operator, dan Dokter Gigi')
@section('description', 'Tonton KlinikDent dipakai dari sisi owner, operator, dan dokter gigi: pendaftaran pasien, SOAP, odontogram, resep, kasir, ringkasan pulang, sampai laporan klinik.')
@section('canonical', $canonical)

@push('head')
@php
    $graph = [
        [
            '@type' => 'WebPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => 'Video Demo '.$appName,
            'description' => 'Video demo alur klinik gigi dari sisi owner, operator, dan dokter gigi.',
            'isPartOf' => ['@id' => url('/').'#website'],
            'inLanguage' => 'id-ID',
        ],
        \App\Support\Marketing\SeoMeta::breadcrumbList([
            ['name' => 'Beranda', 'item' => url('/')],
            ['name' => 'Video Demo', 'item' => $canonical],
        ]),
    ];

    // VideoObject hanya untuk video yang sudah tayang dan punya data wajib Google.
    foreach ($videos as $video) {
        if (! $video['src'] || ! $video['poster'] || ! $video['uploadedAt']) {
            continue;
        }

        $object = [
            '@type' => 'VideoObject',
            'name' => $video['title'],
            'description' => $video['summary'],
            'thumbnailUrl' => $video['poster'],
            'uploadDate' => $video['uploadedAt'],
            'inLanguage' => 'id-ID',
            'url' => $canonical.'#'.$video['key'],
        ];
        if ($video['duration'] > 0) {
            $object['duration'] = $video['isoDuration'];
        }
        $object[$video['kind'] === 'youtube' ? 'embedUrl' : 'contentUrl'] = $video['src'];
        if ($video['chapters'] !== []) {
            $object['hasPart'] = collect($video['chapters'])->values()->map(function ($chapter, $i) use ($video, $canonical) {
                $next = $video['chapters'][$i + 1]['seconds'] ?? $video['duration'];

                return [
                    '@type' => 'Clip',
                    'name' => $chapter['label'],
                    'startOffset' => $chapter['seconds'],
                    'endOffset' => max($chapter['seconds'] + 1, (int) $next),
                    'url' => $canonical.'#'.$video['key'],
                ];
            })->all();
        }

        $graph[] = $object;
    }
@endphp
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS) !!}
</script>
<style>
    .vd-jump { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 18px; padding: 0; list-style: none; }
    .vd-jump a { display: inline-block; padding: 7px 14px; border: 1px solid var(--line); border-radius: 999px; background: var(--surface); color: var(--navy); font-size: .92rem; font-weight: 600; text-decoration: none; }
    .vd-jump a:hover, .vd-jump a:focus-visible { border-color: var(--accent); background: var(--accent-soft); }
    .vd-item { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 36px; align-items: start; scroll-margin-top: calc(var(--header-h) + 16px); }
    .vd-player { position: relative; aspect-ratio: 16 / 9; overflow: hidden; border-radius: var(--radius); background: #10352f; box-shadow: var(--shadow); }
    .vd-player iframe, .vd-player video, .vd-player img { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; object-fit: cover; }
    .vd-player video { object-fit: contain; background: #000; }
    .vd-facade { position: absolute; inset: 0; display: grid; place-items: center; width: 100%; padding: 0; border: 0; background: transparent; cursor: pointer; }
    .vd-facade::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(0,0,0,.45)); }
    .vd-play { position: relative; z-index: 1; display: grid; place-items: center; width: 76px; height: 76px; border-radius: 50%; background: var(--accent); box-shadow: 0 10px 30px rgba(0,0,0,.3); transition: transform .15s ease; }
    .vd-play::before { content: ""; margin-left: 6px; border-style: solid; border-width: 14px 0 14px 22px; border-color: transparent transparent transparent #fff; }
    .vd-facade:hover .vd-play, .vd-facade:focus-visible .vd-play { transform: scale(1.06); background: var(--accent-hover); }
    .vd-duration { position: absolute; right: 12px; bottom: 12px; z-index: 1; padding: 3px 8px; border-radius: 6px; background: rgba(0,0,0,.72); color: #fff; font-size: .82rem; font-weight: 600; }
    .vd-soon { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; gap: 8px; padding: 28px; background: linear-gradient(135deg, #00695c, #00897b); color: #e0f2f1; }
    .vd-soon strong { color: #fff; font-size: 1.35rem; font-weight: 600; letter-spacing: -.02em; }
    .vd-soon span { max-width: 30rem; font-size: .95rem; }
    .vd-soon .vd-badge { align-self: flex-start; padding: 3px 10px; border-radius: 999px; background: rgba(255,255,255,.16); color: #fff; font-size: .78rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .vd-body h2 { margin: 0 0 10px; color: var(--navy); font-size: clamp(1.35rem, 2.4vw, 1.7rem); font-weight: 600; letter-spacing: -.03em; }
    .vd-body > p { margin: 0 0 18px; color: var(--muted); }
    .vd-chapters-title { margin: 0 0 8px; color: var(--navy); font-size: .85rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .vd-chapters { display: grid; gap: 2px; margin: 0 0 20px; padding: 0; list-style: none; counter-reset: vd; }
    .vd-chapter { display: flex; gap: 12px; align-items: baseline; width: 100%; padding: 7px 10px; border: 0; border-radius: 10px; background: transparent; color: var(--ink); font: inherit; font-size: .95rem; text-align: left; }
    button.vd-chapter { cursor: pointer; }
    button.vd-chapter:hover, button.vd-chapter:focus-visible { background: var(--accent-soft); }
    .vd-chapter.is-active { background: var(--accent-soft); color: var(--navy); font-weight: 600; }
    .vd-chapter time { flex: 0 0 3.2em; color: var(--accent); font-variant-numeric: tabular-nums; font-weight: 600; }
    .vd-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .vd-actions form { margin: 0; }
    .vd-final .vd-actions { justify-content: center; }
    .vd-final { text-align: center; }
    .vd-final .section-lede { margin-inline: auto; }
    @media (max-width: 860px) {
        .vd-item { grid-template-columns: minmax(0, 1fr); gap: 22px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .vd-play { transition: none; }
    }
</style>
@endpush

@section('content')
<section class="hero hero--page hero--splash">
    <div class="wrap">
        <p class="eyebrow">Video demo</p>
        <h1>Lihat {{ $appName }} dipakai dari tiga sisi klinik.</h1>
        <p class="lede">Satu pasien, satu alur: dari meja pendaftaran, pemeriksaan SOAP dan odontogram, farmasi, kasir, sampai ringkasan pulang dan laporan owner. Semua direkam dari halaman asli aplikasi dengan data pasien fiktif.</p>
        <ul class="vd-jump" aria-label="Pilih video">
            @foreach ($videos as $video)
                <li><a href="#{{ $video['key'] }}">{{ $video['role'] }}</a></li>
            @endforeach
        </ul>
    </div>
</section>

@foreach ($videos as $video)
    <section class="section {{ $loop->odd ? '' : 'section--soft' }}" aria-labelledby="vd-title-{{ $video['key'] }}">
        <div class="wrap vd-item" id="{{ $video['key'] }}" data-video="{{ $video['key'] }}">
            <div class="vd-player" data-video-player>
                @if ($video['kind'] === 'youtube')
                    <button
                        type="button"
                        class="vd-facade"
                        data-youtube-src="{{ $video['src'] }}"
                        data-track="demo_video_played"
                        aria-label="Putar video: {{ $video['title'] }}"
                    >
                        <img src="{{ $video['poster'] }}" alt="" loading="lazy" width="480" height="360">
                        <span class="vd-play" aria-hidden="true"></span>
                        @if ($video['duration'] > 0)
                            <span class="vd-duration">{{ $video['durationLabel'] }}</span>
                        @endif
                    </button>
                @elseif ($video['kind'] === 'file')
                    <video controls preload="metadata" playsinline @if ($video['poster']) poster="{{ $video['poster'] }}" @endif aria-label="{{ $video['title'] }}">
                        <source src="{{ $video['src'] }}">
                    </video>
                @else
                    <div class="vd-soon">
                        <span class="vd-badge">Segera hadir</span>
                        <strong>Video {{ $video['role'] }} sedang diproduksi.</strong>
                        <span>Sambil menunggu, Anda bisa langsung mencoba alur yang sama di akun demo.</span>
                    </div>
                @endif
            </div>

            <div class="vd-body">
                <p class="eyebrow">{{ $video['role'] }}@if ($video['duration'] > 0) · ±{{ (int) ceil($video['duration'] / 60) }} menit @endif</p>
                <h2 id="vd-title-{{ $video['key'] }}">{{ $video['title'] }}</h2>
                <p>{{ $video['summary'] }}</p>

                @if ($video['chapters'] !== [])
                    <p class="vd-chapters-title">{{ $video['src'] ? 'Lompat ke bagian' : 'Alur yang ditampilkan' }}</p>
                    <ol class="vd-chapters">
                        @foreach ($video['chapters'] as $chapter)
                            <li>
                                @if ($video['src'])
                                    <button type="button" class="vd-chapter" data-seek="{{ $chapter['seconds'] }}">
                                        <time datetime="PT{{ $chapter['seconds'] }}S">{{ $chapter['time'] }}</time>
                                        <span>{{ $chapter['label'] }}</span>
                                    </button>
                                @else
                                    <span class="vd-chapter">
                                        <time datetime="PT{{ $chapter['seconds'] }}S">{{ $chapter['time'] }}</time>
                                        <span>{{ $chapter['label'] }}</span>
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif

                <div class="vd-actions">
                    @if ($video['account'])
                        <form method="POST" action="{{ route('login.demo', $video['account']['key']) }}">
                            @csrf
                            <button class="btn btn--primary" type="submit" data-track="demo_login_clicked">Coba langsung sebagai {{ $video['account']['label'] }}</button>
                        </form>
                    @else
                        <a class="btn btn--primary" href="{{ route('register') }}" data-track="register_clicked">Coba {{ $appName }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endforeach

<section class="section section--soft vd-final">
    <div class="wrap">
        <h2 class="section-title">Siap mencoba sendiri?</h2>
        <p class="section-lede">Masuk ke klinik contoh tanpa mendaftar, atau daftarkan klinik Anda dan mulai dari pasien pertama.</p>
        <div class="vd-actions">
            <a class="btn btn--primary" href="{{ route('register') }}" data-track="register_clicked">Daftarkan klinik Anda</a>
            @if (($demoAccounts ?? collect())->isNotEmpty())
                <a class="btn btn--ghost" href="{{ route('home') }}#uji-coba" data-track="demo_login_clicked">Coba akun demo</a>
            @else
                <a class="btn btn--ghost" href="{{ route('home') }}#demo" data-track="demo_clicked">Jadwalkan demo</a>
            @endif
        </div>
    </div>
</section>

<script>
(function () {
    function playYouTube(player, start) {
        var facade = player.querySelector('[data-youtube-src]');
        var frame = player.querySelector('iframe');
        var src = (facade ? facade.dataset.youtubeSrc : frame.dataset.base) || '';
        var url = src + '?autoplay=1&rel=0&modestbranding=1' + (start ? '&start=' + start : '');

        if (!frame) {
            frame = document.createElement('iframe');
            frame.dataset.base = src;
            frame.title = facade.getAttribute('aria-label') || 'Video demo';
            frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
            frame.allowFullscreen = true;
            frame.referrerPolicy = 'strict-origin-when-cross-origin';
            player.replaceChildren(frame);
        }
        frame.src = url;
    }

    document.querySelectorAll('[data-video]').forEach(function (item) {
        var player = item.querySelector('[data-video-player]');
        var facade = player.querySelector('[data-youtube-src]');
        var video = player.querySelector('video');
        var chapters = Array.prototype.slice.call(item.querySelectorAll('[data-seek]'));

        function mark(seconds) {
            var active = null;
            chapters.forEach(function (button) {
                if (Number(button.dataset.seek) <= seconds) active = button;
            });
            chapters.forEach(function (button) {
                button.classList.toggle('is-active', button === active);
                button.setAttribute('aria-current', button === active ? 'true' : 'false');
            });
        }

        if (facade) {
            facade.addEventListener('click', function () { playYouTube(player, 0); });
        }
        if (video) {
            video.addEventListener('timeupdate', function () { mark(video.currentTime); });
        }

        chapters.forEach(function (button) {
            button.addEventListener('click', function () {
                var seconds = Number(button.dataset.seek) || 0;
                if (video) {
                    video.currentTime = seconds;
                    video.play();
                } else {
                    playYouTube(player, seconds);
                }
                mark(seconds);
                player.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
    });
})();
</script>
@endsection
