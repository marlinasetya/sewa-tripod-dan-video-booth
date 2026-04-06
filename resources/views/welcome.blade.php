<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LensRent') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --black:  #0f0f0f;
            --gray-1: #1c1c1c;
            --gray-2: #3a3a3a;
            --gray-3: #6b6b6b;
            --gray-4: #a8a8a8;
            --gray-5: #d4d4d4;
            --gray-6: #ebebeb;
            --gray-7: #f5f5f5;
            --white:  #ffffff;
            --line:   #e5e5e5;
            --font: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font);
            background: var(--white);
            color: var(--black);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ── MUSIC WIDGET ── */
        #music-widget {
            position: fixed; bottom: 28px; right: 28px; z-index: 999;
            display: flex; align-items: center; gap: 10px;
            background: var(--black); color: var(--white);
            border-radius: 100px; padding: 8px 16px 8px 8px;
            cursor: pointer; user-select: none;
            transition: transform 0.2s;
        }
        #music-widget:hover { transform: translateY(-2px); }
        #music-play-btn {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--white); color: var(--black);
            display: flex; align-items: center; justify-content: center;
            border: none; cursor: pointer; flex-shrink: 0;
        }
        #music-play-btn svg { width: 13px; height: 13px; }
        .eq-bars { display: flex; align-items: flex-end; gap: 2px; height: 14px; }
        .eq-bar { width: 2.5px; background: var(--gray-4); border-radius: 2px; animation: eq 0.7s ease-in-out infinite alternate; }
        .eq-bar:nth-child(1) { height: 5px; animation-delay: 0s; }
        .eq-bar:nth-child(2) { height: 10px; animation-delay: 0.12s; }
        .eq-bar:nth-child(3) { height: 7px; animation-delay: 0.24s; }
        .eq-bar:nth-child(4) { height: 12px; animation-delay: 0.08s; }
        .eq-bar.paused { animation-play-state: paused; }
        @keyframes eq { from { transform: scaleY(0.35); } to { transform: scaleY(1); } }
        #music-status { font-size: 11px; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; color: rgba(255,255,255,0.45); }

        /* ── NAV ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            height: 64px; display: flex; align-items: center; justify-content: space-between;
            padding: 0 48px;
            background: rgba(255,255,255,0.9); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--line);
        }
        .nav-logo {
            font-size: 15px; font-weight: 700; letter-spacing: -0.02em;
            color: var(--black); text-decoration: none;
            display: flex; align-items: center; gap: 10px;
        }
        .logo-box {
            width: 28px; height: 28px; border-radius: 7px;
            background: var(--black);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
        }
        .nav-right { display: flex; align-items: center; gap: 4px; }
        .nav-a {
            font-size: 14px; font-weight: 450; color: var(--gray-3);
            text-decoration: none; padding: 6px 14px; border-radius: 8px;
            transition: color 0.15s, background 0.15s;
        }
        .nav-a:hover { color: var(--black); background: var(--gray-7); }
        .nav-sep { width: 1px; height: 18px; background: var(--line); margin: 0 8px; }
        .btn-outline {
            font-size: 13px; font-weight: 500; color: var(--gray-2);
            text-decoration: none; padding: 7px 16px;
            border: 1px solid var(--line); border-radius: 8px;
            transition: border-color 0.15s, color 0.15s;
        }
        .btn-outline:hover { border-color: var(--gray-3); color: var(--black); }
        .btn-solid {
            font-size: 13px; font-weight: 600; color: var(--white);
            text-decoration: none; padding: 7px 16px;
            background: var(--black); border-radius: 8px;
            transition: background 0.15s;
        }
        .btn-solid:hover { background: var(--gray-1); }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            display: grid; grid-template-columns: 1fr 1fr;
            padding-top: 64px;
        }
        .hero-left {
            display: flex; flex-direction: column; justify-content: center;
            padding: 80px 64px 80px 48px;
            border-right: 1px solid var(--line);
        }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11px; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--gray-3); margin-bottom: 28px;
        }
        .eyebrow-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--black); }
        .hero-h1 {
            font-size: clamp(38px, 4.8vw, 64px);
            font-weight: 700; line-height: 1.06; letter-spacing: -0.03em;
            color: var(--black); margin-bottom: 24px;
        }
        .hero-h1 .muted { color: var(--gray-4); font-weight: 400; }
        .hero-p {
            font-size: 16px; line-height: 1.7; color: var(--gray-3);
            max-width: 420px; margin-bottom: 36px;
        }
        .hero-btns { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-lg {
            font-size: 14px; font-weight: 600; color: var(--white);
            background: var(--black); text-decoration: none;
            padding: 12px 24px; border-radius: 10px;
            display: inline-flex; align-items: center; gap: 8px;
            transition: background 0.15s, transform 0.15s;
        }
        .btn-lg:hover { background: var(--gray-1); transform: translateY(-1px); }
        .btn-lg-ghost {
            font-size: 14px; font-weight: 500; color: var(--gray-2);
            background: transparent; text-decoration: none;
            padding: 12px 24px; border-radius: 10px;
            border: 1px solid var(--line);
            display: inline-flex; align-items: center; gap: 8px;
            transition: border-color 0.15s, color 0.15s;
        }
        .btn-lg-ghost:hover { border-color: var(--gray-3); color: var(--black); }
        .hero-stats {
            display: flex; gap: 0; margin-top: 56px;
            border-top: 1px solid var(--line); padding-top: 32px;
        }
        .stat { flex: 1; padding-right: 28px; border-right: 1px solid var(--line); margin-right: 28px; }
        .stat:last-child { border-right: none; margin-right: 0; padding-right: 0; }
        .stat-n { font-size: 26px; font-weight: 700; letter-spacing: -0.03em; color: var(--black); line-height: 1; margin-bottom: 5px; }
        .stat-l { font-size: 12px; color: var(--gray-3); }

        /* hero right */
        .hero-right { display: grid; grid-template-rows: 1fr 1fr; background: var(--gray-7); }
        .h-top {
            background: var(--gray-6); border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: center; font-size: 72px;
        }
        .h-bottom { display: grid; grid-template-columns: 1fr 1fr; }
        .h-bl {
            background: var(--gray-7); border-right: 1px solid var(--line);
            display: flex; align-items: center; justify-content: center; font-size: 52px;
        }
        .h-br {
            background: var(--black);
            display: flex; flex-direction: column; align-items: flex-start;
            justify-content: flex-end; padding: 32px;
        }
        .h-br-label { font-size: 10px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.35); margin-bottom: 8px; }
        .h-br-price { font-size: 30px; font-weight: 700; letter-spacing: -0.03em; color: var(--white); line-height: 1; margin-bottom: 4px; }
        .h-br-sub { font-size: 13px; color: rgba(255,255,255,0.4); }

        /* ── TICKER ── */
        .ticker { border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); padding: 14px 0; overflow: hidden; }
        .ticker-track { display: flex; gap: 0; animation: ticker 28s linear infinite; width: max-content; }
        .ticker-item {
            font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--gray-4); white-space: nowrap; padding: 0 32px;
            border-right: 1px solid var(--line);
        }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ── SECTION ── */
        .sec { padding: 96px 48px; }
        .sec-inner { max-width: 1200px; margin: 0 auto; }
        .sec-head { margin-bottom: 52px; }
        .sec-tag {
            font-size: 11px; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--gray-3);
            display: flex; align-items: center; gap: 10px; margin-bottom: 14px;
        }
        .sec-tag::before { content: ''; width: 20px; height: 1px; background: var(--gray-3); }
        .sec-h2 { font-size: clamp(26px, 3.2vw, 40px); font-weight: 700; letter-spacing: -0.025em; color: var(--black); line-height: 1.1; margin-bottom: 14px; }
        .sec-p { font-size: 15px; color: var(--gray-3); line-height: 1.65; max-width: 460px; }

        /* ── PRODUCTS ── */
        .prod-grid { display: grid; grid-template-columns: repeat(3,1fr); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        .prod-card { border-right: 1px solid var(--line); transition: background 0.2s; }
        .prod-card:last-child { border-right: none; }
        .prod-card:hover { background: var(--gray-7); }
        .prod-thumb { aspect-ratio: 4/3; background: var(--gray-7); display: flex; align-items: center; justify-content: center; border-bottom: 1px solid var(--line); font-size: 52px; transition: background 0.2s; }
        .prod-card:hover .prod-thumb { background: var(--gray-6); }
        .prod-body { padding: 24px 28px 28px; }
        .prod-cat { font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--gray-3); margin-bottom: 8px; }
        .prod-name { font-size: 17px; font-weight: 700; letter-spacing: -0.02em; color: var(--black); margin-bottom: 8px; }
        .prod-desc { font-size: 13px; color: var(--gray-3); line-height: 1.6; margin-bottom: 20px; }
        .prod-foot { display: flex; align-items: center; justify-content: space-between; }
        .prod-price { font-size: 19px; font-weight: 700; letter-spacing: -0.02em; color: var(--black); }
        .prod-price sub { font-size: 11px; font-weight: 400; color: var(--gray-4); }
        .btn-sm { font-size: 13px; font-weight: 600; color: var(--white); background: var(--black); border: none; border-radius: 8px; padding: 9px 16px; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-sm:hover { background: var(--gray-1); }

        /* ── WHY ── */
        .why-bg { background: var(--gray-7); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .why-grid { display: grid; grid-template-columns: repeat(4,1fr); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; background: var(--white); }
        .why-item { padding: 36px 28px; border-right: 1px solid var(--line); }
        .why-item:last-child { border-right: none; }
        .why-n { font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--gray-4); margin-bottom: 20px; }
        .why-icon { font-size: 26px; margin-bottom: 14px; }
        .why-title { font-size: 14px; font-weight: 700; color: var(--black); margin-bottom: 8px; }
        .why-desc { font-size: 13px; color: var(--gray-3); line-height: 1.6; }

        /* ── PACKAGES ── */
        .pkg-grid { display: grid; grid-template-columns: repeat(3,1fr); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        .pkg-col { border-right: 1px solid var(--line); display: flex; flex-direction: column; }
        .pkg-col:last-child { border-right: none; }
        .pkg-col.dark { background: var(--black); }
        .pkg-head { padding: 32px 32px 24px; border-bottom: 1px solid var(--line); }
        .pkg-col.dark .pkg-head { border-bottom-color: rgba(255,255,255,0.08); }
        .pkg-badge { display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase; padding: 4px 10px; border-radius: 100px; background: var(--gray-7); color: var(--gray-2); margin-bottom: 16px; }
        .pkg-col.dark .pkg-badge { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.6); }
        .pkg-tier { font-size: 12px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: var(--gray-3); margin-bottom: 12px; }
        .pkg-col.dark .pkg-tier { color: rgba(255,255,255,0.4); }
        .pkg-price { font-size: 36px; font-weight: 700; letter-spacing: -0.03em; color: var(--black); line-height: 1; }
        .pkg-col.dark .pkg-price { color: var(--white); }
        .pkg-per { font-size: 12px; color: var(--gray-3); margin-top: 4px; }
        .pkg-col.dark .pkg-per { color: rgba(255,255,255,0.35); }
        .pkg-body { padding: 24px 32px 32px; flex: 1; display: flex; flex-direction: column; }
        .pkg-feats { list-style: none; display: flex; flex-direction: column; gap: 11px; margin-bottom: 28px; flex: 1; }
        .pkg-feat { font-size: 13px; color: var(--gray-2); display: flex; align-items: flex-start; gap: 10px; line-height: 1.5; }
        .pkg-col.dark .pkg-feat { color: rgba(255,255,255,0.65); }
        .feat-chk { width: 16px; height: 16px; border-radius: 50%; background: var(--gray-6); display: flex; align-items: center; justify-content: center; font-size: 9px; color: var(--gray-2); flex-shrink: 0; margin-top: 1px; }
        .pkg-col.dark .feat-chk { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.6); }
        .btn-pkg-d { display: block; width: 100%; font-size: 13px; font-weight: 600; text-align: center; color: var(--white); background: var(--black); border: none; border-radius: 9px; padding: 12px; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-pkg-d:hover { background: var(--gray-1); }
        .btn-pkg-w { display: block; width: 100%; font-size: 13px; font-weight: 600; text-align: center; color: var(--black); background: var(--white); border: none; border-radius: 9px; padding: 12px; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-pkg-w:hover { background: var(--gray-6); }
        .btn-pkg-o { display: block; width: 100%; font-size: 13px; font-weight: 600; text-align: center; color: var(--black); background: transparent; border: 1px solid var(--line); border-radius: 9px; padding: 12px; cursor: pointer; text-decoration: none; transition: border-color 0.15s; }
        .btn-pkg-o:hover { border-color: var(--gray-3); }

        /* ── TESTI ── */
        .testi-bg { background: var(--gray-7); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .testi-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 1px; background: var(--line); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        .testi-card { background: var(--white); padding: 36px; transition: background 0.2s; }
        .testi-card:hover { background: var(--gray-7); }
        .t-stars { font-size: 12px; letter-spacing: 2px; color: var(--black); margin-bottom: 14px; }
        .t-q { font-size: 15px; color: var(--gray-2); line-height: 1.7; margin-bottom: 22px; }
        .t-auth { display: flex; align-items: center; gap: 12px; }
        .t-av { width: 36px; height: 36px; border-radius: 50%; background: var(--gray-6); border: 1px solid var(--line); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: var(--gray-2); }
        .t-name { font-size: 14px; font-weight: 600; color: var(--black); }
        .t-role { font-size: 12px; color: var(--gray-3); }

        /* ── CTA ── */
        .cta-wrap { padding: 0 48px; }
        .cta-box { background: var(--black); border-radius: 20px; padding: 72px 64px; display: flex; align-items: center; justify-content: space-between; gap: 48px; flex-wrap: wrap; }
        .cta-h { font-size: clamp(26px, 3vw, 40px); font-weight: 700; letter-spacing: -0.025em; color: var(--white); margin-bottom: 10px; line-height: 1.1; }
        .cta-p { font-size: 15px; color: rgba(255,255,255,0.4); max-width: 400px; line-height: 1.65; }
        .btn-cta { font-size: 14px; font-weight: 600; color: var(--black); background: var(--white); border: none; border-radius: 10px; padding: 14px 28px; cursor: pointer; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; transition: background 0.15s, transform 0.15s; flex-shrink: 0; }
        .btn-cta:hover { background: var(--gray-6); transform: translateY(-1px); }

        /* ── FOOTER ── */
        footer { border-top: 1px solid var(--line); padding: 64px 48px 40px; margin-top: 96px; }
        .f-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 52px; }
        .f-brand { font-size: 15px; font-weight: 700; letter-spacing: -0.02em; color: var(--black); margin-bottom: 12px; }
        .f-desc { font-size: 14px; color: var(--gray-3); line-height: 1.65; max-width: 230px; }
        .f-col-h { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--black); margin-bottom: 16px; }
        .f-links { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .f-links a { font-size: 14px; color: var(--gray-3); text-decoration: none; transition: color 0.15s; }
        .f-links a:hover { color: var(--black); }
        .f-bottom { max-width: 1200px; margin: 0 auto; border-top: 1px solid var(--line); padding-top: 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
        .f-copy { font-size: 13px; color: var(--gray-3); }
        .f-socials { display: flex; gap: 8px; }
        .f-soc { font-size: 13px; color: var(--gray-3); text-decoration: none; padding: 6px 12px; border: 1px solid var(--line); border-radius: 8px; transition: color 0.15s, border-color 0.15s; }
        .f-soc:hover { color: var(--black); border-color: var(--gray-3); }

        /* ── REVEAL ── */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity 0.5s ease, transform 0.5s ease; }
        .reveal.in { opacity: 1; transform: translateY(0); }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            nav { padding: 0 24px; }
            .nav-a { display: none; }
            .nav-sep { display: none; }
            .hero { grid-template-columns: 1fr; }
            .hero-left { padding: 80px 24px; border-right: none; border-bottom: 1px solid var(--line); }
            .hero-right { display: none; }
            .sec { padding: 72px 24px; }
            .cta-wrap { padding: 0 24px; }
            .cta-box { padding: 48px 32px; }
            .prod-grid { grid-template-columns: 1fr; }
            .prod-card { border-right: none; border-bottom: 1px solid var(--line); }
            .prod-card:last-child { border-bottom: none; }
            .why-grid { grid-template-columns: 1fr 1fr; }
            .why-item:nth-child(2) { border-right: none; }
            .why-item:nth-child(3),
            .why-item:nth-child(4) { border-top: 1px solid var(--line); }
            .why-item:nth-child(4) { border-right: none; }
            .pkg-grid { grid-template-columns: 1fr; }
            .pkg-col { border-right: none; border-bottom: 1px solid var(--line); }
            .pkg-col:last-child { border-bottom: none; }
            .testi-grid { grid-template-columns: 1fr; }
            footer { padding: 64px 24px 40px; }
            .f-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<audio id="bg-music" loop>
    <source src="https://cdn.pixabay.com/audio/2022/10/16/audio_5cca2df009.mp3" type="audio/mpeg">
</audio>

<div id="music-widget" onclick="toggleMusic()">
    <button id="music-play-btn" aria-label="Play/Pause">
        <svg id="icon-pause" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
        <svg id="icon-play"  viewBox="0 0 24 24" fill="currentColor" style="display:none"><path d="M8 5v14l11-7z"/></svg>
    </button>
    <div class="eq-bars">
        <div class="eq-bar"></div><div class="eq-bar"></div>
        <div class="eq-bar"></div><div class="eq-bar"></div>
    </div>
    <span id="music-status">Sedang putar</span>
</div>

<nav>
    <a href="/" class="nav-logo">
        <div class="logo-box">📷</div>
        LensRent
    </a>
    <div class="nav-right">
        <a href="#produk" class="nav-a">Produk</a>
        <a href="#paket" class="nav-a">Paket</a>
        <a href="#kontak" class="nav-a">Kontak</a>
        <div class="nav-sep"></div>
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-solid">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-solid">Daftar</a>
                @endif
            @endauth
        @endif
    </div>
</nav>

{{-- HERO --}}
<div class="hero">
    <div class="hero-left">
        <div class="eyebrow"><div class="eyebrow-dot"></div> Tersedia Hari Ini</div>
        <h1 class="hero-h1">
            Sewa Tripod<br>
            <span class="muted">&</span> Video Booth
        </h1>
        <p class="hero-p">Peralatan foto dan video profesional untuk kreator konten, wedding, corporate, dan event. Kualitas terjamin, pengiriman cepat ke seluruh kota.</p>
        <div class="hero-btns">
            <a href="#produk" class="btn-lg">Lihat Produk <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg></a>
            <a href="#paket"  class="btn-lg-ghost">Cek Paket Harga</a>
        </div>
        <div class="hero-stats">
            <div class="stat"><div class="stat-n">500+</div><div class="stat-l">Pelanggan puas</div></div>
            <div class="stat"><div class="stat-n">50+</div><div class="stat-l">Unit tersedia</div></div>
            <div class="stat"><div class="stat-n">4.9</div><div class="stat-l">Rating rata-rata</div></div>
        </div>
    </div>
    <div class="hero-right">
        <div class="h-top">🎥</div>
        <div class="h-bottom">
            <div class="h-bl">🎬</div>
            <div class="h-br">
                <div class="h-br-label">Video Booth</div>
                <div class="h-br-price">Rp 350K<span style="font-size:14px;font-weight:400;color:rgba(255,255,255,0.35)">/hari</span></div>
                <div class="h-br-sub">Tersedia sekarang</div>
            </div>
        </div>
    </div>
</div>

{{-- TICKER --}}
<div class="ticker">
    <div class="ticker-track">
        <div class="ticker-item">Tripod Profesional</div>
        <div class="ticker-item">Video Booth 360°</div>
        <div class="ticker-item">Ring Light Studio</div>
        <div class="ticker-item">Gimbal Stabilizer</div>
        <div class="ticker-item">Backdrop Variasi</div>
        <div class="ticker-item">Operator Profesional</div>
        <div class="ticker-item">Pengiriman Cepat</div>
        <div class="ticker-item">Tripod Profesional</div>
        <div class="ticker-item">Video Booth 360°</div>
        <div class="ticker-item">Ring Light Studio</div>
        <div class="ticker-item">Gimbal Stabilizer</div>
        <div class="ticker-item">Backdrop Variasi</div>
        <div class="ticker-item">Operator Profesional</div>
        <div class="ticker-item">Pengiriman Cepat</div>
    </div>
</div>

{{-- PRODUCTS --}}
<section class="sec" id="produk">
    <div class="sec-inner">
        <div class="sec-head reveal">
            <div class="sec-tag">Katalog</div>
            <h2 class="sec-h2">Pilihan Peralatan</h2>
            <p class="sec-p">Dari tripod ringan hingga video booth lengkap — semua tersedia untuk disewa kapan saja.</p>
        </div>
        <div class="prod-grid reveal">
            <div class="prod-card">
                <div class="prod-thumb">🎥</div>
                <div class="prod-body">
                    <div class="prod-cat">Tripod</div>
                    <div class="prod-name">Tripod Carbon Fiber Pro</div>
                    <div class="prod-desc">Ringan, kokoh, dan stabil. Ketinggian maksimal 180cm, beban hingga 10kg. Cocok outdoor dan indoor.</div>
                    <div class="prod-foot">
                        <div class="prod-price">Rp 85.000<sub>/hari</sub></div>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-sm">Sewa</a>
                    </div>
                </div>
            </div>
            <div class="prod-card">
                <div class="prod-thumb">🎬</div>
                <div class="prod-body">
                    <div class="prod-cat">Video Booth</div>
                    <div class="prod-name">Video Booth 360° Premium</div>
                    <div class="prod-desc">Booth putar 360° dengan ring light terintegrasi. Sempurna untuk wedding, pesta, dan corporate event.</div>
                    <div class="prod-foot">
                        <div class="prod-price">Rp 350.000<sub>/hari</sub></div>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-sm">Sewa</a>
                    </div>
                </div>
            </div>
            <div class="prod-card">
                <div class="prod-thumb">📸</div>
                <div class="prod-body">
                    <div class="prod-cat">Paket Lengkap</div>
                    <div class="prod-name">Photo Booth Event</div>
                    <div class="prod-desc">Termasuk backdrop, printer instan, lighting, dan operator profesional. All-in-one siap pakai.</div>
                    <div class="prod-foot">
                        <div class="prod-price">Rp 750.000<sub>/hari</sub></div>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-sm">Sewa</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- WHY US --}}
<section class="sec why-bg">
    <div class="sec-inner">
        <div class="sec-head reveal">
            <div class="sec-tag">Keunggulan</div>
            <h2 class="sec-h2">Mengapa LensRent?</h2>
        </div>
        <div class="why-grid reveal">
            <div class="why-item">
                <div class="why-n">01</div>
                <div class="why-icon">⚡</div>
                <div class="why-title">Pengiriman Cepat</div>
                <div class="why-desc">Antar jemput ke lokasi Anda dalam 2–3 jam. Tersedia booking H-1.</div>
            </div>
            <div class="why-item">
                <div class="why-n">02</div>
                <div class="why-icon">🛡</div>
                <div class="why-title">Alat Terlindungi</div>
                <div class="why-desc">Semua unit dilindungi asuransi. Sewa tenang tanpa khawatir kerusakan tak terduga.</div>
            </div>
            <div class="why-item">
                <div class="why-n">03</div>
                <div class="why-icon">🎓</div>
                <div class="why-title">Panduan & Support</div>
                <div class="why-desc">Termasuk panduan pemakaian dan dukungan teknis online 7 hari seminggu.</div>
            </div>
            <div class="why-item">
                <div class="why-n">04</div>
                <div class="why-icon">💬</div>
                <div class="why-title">Responsif 24 Jam</div>
                <div class="why-desc">Tim kami siap membantu melalui WhatsApp kapan saja Anda butuhkan.</div>
            </div>
        </div>
    </div>
</section>

{{-- PACKAGES --}}
<section class="sec" id="paket">
    <div class="sec-inner">
        <div class="sec-head reveal">
            <div class="sec-tag">Harga</div>
            <h2 class="sec-h2">Paket Sewa</h2>
            <p class="sec-p">Pilih paket yang sesuai dengan skala kebutuhan Anda.</p>
        </div>
        <div class="pkg-grid reveal">
            <div class="pkg-col">
                <div class="pkg-head">
                    <div class="pkg-tier">Basic</div>
                    <div class="pkg-price">Rp 85K</div>
                    <div class="pkg-per">per hari · per unit</div>
                </div>
                <div class="pkg-body">
                    <ul class="pkg-feats">
                        <li class="pkg-feat"><span class="feat-chk">✓</span> 1 Unit Tripod</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Tas Penyimpanan</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Antar Jemput</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Support WhatsApp</li>
                    </ul>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-pkg-d">Mulai Sewa</a>
                </div>
            </div>
            <div class="pkg-col dark">
                <div class="pkg-head">
                    <div class="pkg-badge">Terpopuler</div>
                    <div class="pkg-tier">Event</div>
                    <div class="pkg-price">Rp 350K</div>
                    <div class="pkg-per">per hari · per paket</div>
                </div>
                <div class="pkg-body">
                    <ul class="pkg-feats">
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Video Booth 360°</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Ring Light + Backdrop</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> 1 Operator</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Antar Jemput</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Garansi Alat</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Support 24 Jam</li>
                    </ul>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-pkg-w">Pesan Sekarang</a>
                </div>
            </div>
            <div class="pkg-col">
                <div class="pkg-head">
                    <div class="pkg-tier">Wedding</div>
                    <div class="pkg-price">Rp 1,2JT</div>
                    <div class="pkg-per">per hari · all-in-one</div>
                </div>
                <div class="pkg-body">
                    <ul class="pkg-feats">
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Photo + Video Booth</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Printer Instan</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Backdrop Custom</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> 2 Operator Profesional</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Editing On-site</li>
                        <li class="pkg-feat"><span class="feat-chk">✓</span> Album Digital</li>
                    </ul>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-pkg-o">Konsultasi Dulu</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="sec testi-bg">
    <div class="sec-inner">
        <div class="sec-head reveal">
            <div class="sec-tag">Testimoni</div>
            <h2 class="sec-h2">Kata Pelanggan Kami</h2>
        </div>
        <div class="testi-grid reveal">
            <div class="testi-card">
                <div class="t-stars">★★★★★</div>
                <p class="t-q">"Sewa video booth buat nikahan adek, hasilnya luar biasa! Tamu pada excited, operatornya juga sangat ramah dan profesional."</p>
                <div class="t-auth"><div class="t-av">SR</div><div><div class="t-name">Sari Rahayu</div><div class="t-role">Event Organizer, Yogyakarta</div></div></div>
            </div>
            <div class="testi-card">
                <div class="t-stars">★★★★★</div>
                <p class="t-q">"Tripod carbon fiber-nya ringan tapi kokoh. Shooting tutorial outdoor jadi jauh lebih stabil dan profesional hasilnya."</p>
                <div class="t-auth"><div class="t-av">BW</div><div><div class="t-name">Bagas Wibowo</div><div class="t-role">Content Creator</div></div></div>
            </div>
            <div class="testi-card">
                <div class="t-stars">★★★★★</div>
                <p class="t-q">"Paket wedding-nya komplit banget, semua sudah termasuk. Tinggal duduk manis, mereka yang handle semuanya dengan rapi."</p>
                <div class="t-auth"><div class="t-av">DN</div><div><div class="t-name">Dina Nuraini</div><div class="t-role">Pengantin, Surabaya</div></div></div>
            </div>
            <div class="testi-card">
                <div class="t-stars">★★★★★</div>
                <p class="t-q">"Untuk corporate gathering sangat profesional. Respons cepat, alat datang tepat waktu dan kondisinya sangat terawat."</p>
                <div class="t-auth"><div class="t-av">RP</div><div><div class="t-name">Rizky Pratama</div><div class="t-role">HR Manager, Startup Tech</div></div></div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="sec">
    <div class="sec-inner">
        <div class="cta-box reveal">
            <div>
                <h2 class="cta-h">Siap Mulai<br>Sewa Sekarang?</h2>
                <p class="cta-p">Daftar dan dapatkan diskon 20% untuk sewa pertama Anda. Stok terbatas, pesan sebelum kehabisan.</p>
            </div>
            <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-cta">
                Daftar Gratis
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer id="kontak">
    <div class="f-grid">
        <div>
            <div class="f-brand">LensRent Studio</div>
            <div class="f-desc">Platform sewa peralatan foto dan video terpercaya. Kualitas profesional untuk semua kebutuhan Anda.</div>
        </div>
        <div>
            <div class="f-col-h">Produk</div>
            <ul class="f-links">
                <li><a href="#">Tripod & Monopod</a></li>
                <li><a href="#">Video Booth 360°</a></li>
                <li><a href="#">Photo Booth</a></li>
                <li><a href="#">Lighting Studio</a></li>
            </ul>
        </div>
        <div>
            <div class="f-col-h">Layanan</div>
            <ul class="f-links">
                <li><a href="#">Sewa Harian</a></li>
                <li><a href="#">Paket Event</a></li>
                <li><a href="#">Paket Wedding</a></li>
                <li><a href="#">Corporate</a></li>
            </ul>
        </div>
        <div>
            <div class="f-col-h">Kontak</div>
            <ul class="f-links">
                <li><a href="#">WhatsApp</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Email</a></li>
                <li><a href="#">Yogyakarta, ID</a></li>
            </ul>
        </div>
    </div>
    <div class="f-bottom">
        <div class="f-copy">© 2024 LensRent Studio. Hak cipta dilindungi.</div>
        <div class="f-socials">
            <a href="#" class="f-soc">Instagram</a>
            <a href="#" class="f-soc">TikTok</a>
            <a href="#" class="f-soc">WhatsApp</a>
        </div>
    </div>
</footer>

<script>
    const audio     = document.getElementById('bg-music');
    const iconPause = document.getElementById('icon-pause');
    const iconPlay  = document.getElementById('icon-play');
    const statusEl  = document.getElementById('music-status');
    const eqBars    = document.querySelectorAll('.eq-bar');
    audio.volume = 0.3;

    function setPlaying(p) {
        iconPause.style.display = p ? 'block' : 'none';
        iconPlay.style.display  = p ? 'none'  : 'block';
        statusEl.textContent    = p ? 'Sedang putar' : 'Berhenti';
        eqBars.forEach(b => b.classList.toggle('paused', !p));
    }

    function toggleMusic() {
        if (audio.paused) audio.play().then(() => setPlaying(true)).catch(() => {});
        else { audio.pause(); setPlaying(false); }
    }

    const tryPlay = () => audio.play().then(() => {
        setPlaying(true);
        ['click','scroll','keydown'].forEach(e => document.removeEventListener(e, tryPlay));
    }).catch(() => {});

    window.addEventListener('load', () => {
        audio.play().then(() => setPlaying(true)).catch(() => {
            setPlaying(false);
            ['click','scroll','keydown'].forEach(e => document.addEventListener(e, tryPlay));
        });
    });

    const obs = new IntersectionObserver(entries =>
        entries.forEach((e, i) => { if (e.isIntersecting) setTimeout(() => e.target.classList.add('in'), i * 60); }),
        { threshold: 0.08 }
    );
    document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

    document.querySelectorAll('a[href^="#"]').forEach(a =>
        a.addEventListener('click', e => {
            const t = document.querySelector(a.getAttribute('href'));
            if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
        })
    );
</script>
</body>
</html>