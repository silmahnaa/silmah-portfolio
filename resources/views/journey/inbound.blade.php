@php
    $timelineMemories = [
        [
            'label' => 'Memory 01',
            'title' => 'Welcoming Session',
            'image' => 'images/journey/inbound/Section 2 - Welcoming Session.webp',
            'alt' => 'Welcoming session during the UB and UTP Malaysia inbound program',
            'caption' => 'Awal pertemuan, sesi penyambutan, dan momen pertama membangun suasana kolaboratif.',
        ],
        [
            'label' => 'Memory 02',
            'title' => 'Cultural Exchange',
            'image' => 'images/journey/inbound/Section 2 - Cultural Exchange.webp',
            'alt' => 'Cultural exchange activity between UB and UTP Malaysia students',
            'caption' => 'Pertukaran budaya yang mempertemukan cerita, kebiasaan, dan perspektif dari dua lingkungan kampus berbeda.',
        ],
        [
            'label' => 'Memory 03',
            'title' => 'Kajoetangan Tour',
            'image' => 'images/journey/inbound/Section 2 - Kajoetangan Tour.webp',
            'alt' => 'Kajoetangan tour with inbound program participants in Malang',
            'caption' => 'Menjelajahi sisi kota Malang bersama peserta inbound sebagai bagian dari pengalaman kebersamaan.',
        ],
    ];

    $memoryGallery = range(1, 10);
    $archiveGallery = range(1, 8);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Digital memory archive for the UB x UTP Malaysia Inbound Program.">
    <title>UB &times; UTP Malaysia Inbound Program | Journey Archive</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

    <style>
        :root {
            --bg: #080a12;
            --bg-soft: #111524;
            --surface: rgba(18, 21, 35, 0.66);
            --surface-strong: rgba(24, 27, 44, 0.88);
            --text: #f8f1ff;
            --muted: #c9bdd7;
            --line: rgba(255, 255, 255, 0.15);
            --primary: #d8b4fe;
            --secondary: #67e8f9;
            --glow: rgba(216, 180, 254, 0.24);
            --cyan-glow: rgba(103, 232, 249, 0.16);
            --shadow: 0 28px 90px rgba(0, 0, 0, 0.44);
            --radius: 28px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            cursor: none;
            color: var(--text);
            background:
                radial-gradient(circle at 12% 10%, rgba(216, 180, 254, 0.2), transparent 31%),
                radial-gradient(circle at 88% 20%, rgba(103, 232, 249, 0.14), transparent 30%),
                linear-gradient(135deg, var(--bg), var(--bg-soft) 54%, #070811);
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.65;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -3;
            background-image:
                linear-gradient(rgba(216, 180, 254, 0.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(103, 232, 249, 0.05) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: linear-gradient(to bottom, transparent, #000 12%, #000 84%, transparent);
        }

        a,
        button {
            color: inherit;
            cursor: none;
            font: inherit;
            text-decoration: none;
        }

        button {
            border: 0;
        }

        img {
            display: block;
            max-width: 100%;
        }

        h1,
        h2,
        h3,
        p,
        figure {
            margin: 0;
        }

        #ambientCanvas {
            position: fixed;
            inset: 0;
            z-index: -2;
            opacity: 0.58;
            pointer-events: none;
        }

        .ambient-orb {
            position: fixed;
            z-index: -1;
            width: 280px;
            height: 280px;
            border-radius: 999px;
            background: radial-gradient(circle, var(--cyan-glow), transparent 70%);
            filter: blur(8px);
            pointer-events: none;
            animation: floatOrb 10s ease-in-out infinite;
        }

        .ambient-orb.one {
            left: -80px;
            top: 28%;
        }

        .ambient-orb.two {
            right: -90px;
            bottom: 16%;
            background: radial-gradient(circle, var(--glow), transparent 70%);
            animation-delay: -4s;
        }

        .cursor {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 200;
            width: 28px;
            height: 28px;
            border: 1px solid rgba(216, 180, 254, 0.9);
            border-radius: 999px;
            background: rgba(216, 180, 254, 0.14);
            box-shadow: 0 0 28px var(--glow);
            pointer-events: none;
            transform: translate3d(-50%, -50%, 0);
            transition: width 160ms ease, height 160ms ease, background 160ms ease, border-color 160ms ease;
        }

        .cursor.is-active {
            width: 44px;
            height: 44px;
            border-color: rgba(103, 232, 249, 0.9);
            background: rgba(103, 232, 249, 0.16);
        }

        .container {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }

        .back-link {
            position: fixed;
            top: 22px;
            left: max(20px, calc((100vw - 1120px) / 2));
            z-index: 30;
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(16, 19, 32, 0.68);
            box-shadow: 0 18px 52px rgba(0, 0, 0, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px) saturate(130%);
            font-size: 0.9rem;
            font-weight: 700;
        }

        .eyebrow,
        .chip,
        .memory-label {
            display: inline-flex;
            width: fit-content;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.04em;
        }

        .eyebrow {
            margin-bottom: 16px;
            padding: 8px 12px;
            text-transform: uppercase;
        }

        .chip,
        .memory-label {
            padding: 8px 11px;
        }

        .hero {
            position: relative;
            min-height: 100vh;
            display: grid;
            align-items: end;
            overflow: hidden;
            padding: 124px 0 72px;
        }

        .hero-image {
            position: absolute;
            inset: -3%;
            z-index: -2;
            animation: heroDrift 18s ease-in-out infinite alternate;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(8, 10, 18, 0.9), rgba(8, 10, 18, 0.42) 52%, rgba(8, 10, 18, 0.78)),
                linear-gradient(180deg, rgba(8, 10, 18, 0.1), rgba(8, 10, 18, 0.9));
        }

        .hero-content {
            max-width: 910px;
        }

        .hero h1 {
            max-width: 950px;
            font-size: clamp(2.8rem, 8vw, 6.8rem);
            line-height: 0.96;
            letter-spacing: 0;
        }

        .hero-subtitle {
            max-width: 740px;
            margin-top: 24px;
            color: #e9ddf5;
            font-size: clamp(1rem, 1.6vw, 1.24rem);
            font-weight: 500;
        }

        .hero-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
        }

        .scroll-hint {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 34px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 0.9rem;
            font-weight: 700;
        }

        .scroll-hint::before {
            content: "";
            width: 8px;
            height: 8px;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: rotate(45deg);
            animation: scrollPulse 1.4s ease-in-out infinite;
        }

        section {
            position: relative;
            padding: 92px 0;
        }

        .section-head {
            display: grid;
            grid-template-columns: minmax(260px, 0.58fr) minmax(0, 0.9fr);
            gap: 34px;
            align-items: end;
            margin-bottom: 34px;
        }

        .section-head h2,
        .archive-note h2,
        .reflection-card h2 {
            font-size: clamp(1.9rem, 4vw, 3.5rem);
            line-height: 1.06;
            letter-spacing: 0;
        }

        .section-head p {
            color: var(--muted);
            font-size: 1.04rem;
        }

        .glass-card {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background:
                linear-gradient(145deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.045)),
                var(--surface);
            box-shadow: var(--shadow), inset 0 1px 0 rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(24px) saturate(130%);
        }

        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 640ms ease, transform 640ms ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Archive note */
        .archive-note {
            position: relative;
            display: grid;
            grid-template-columns: minmax(240px, 0.78fr) minmax(0, 1fr);
            gap: 30px;
            overflow: hidden;
            padding: clamp(28px, 5vw, 54px);
        }

        .archive-note::after {
            content: "";
            position: absolute;
            right: -90px;
            bottom: -110px;
            width: 340px;
            height: 340px;
            border-radius: 999px;
            background: radial-gradient(circle, var(--cyan-glow), transparent 68%);
            pointer-events: none;
        }

        .note-kicker {
            color: var(--primary);
            font-weight: 800;
        }

        .note-text {
            display: grid;
            gap: 16px;
            color: var(--muted);
            font-size: clamp(1rem, 1.45vw, 1.14rem);
            line-height: 1.82;
        }

        .highlight-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 22px;
        }

        .highlight-card {
            min-height: 122px;
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.07);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .highlight-card span {
            color: var(--secondary);
            font-size: 0.78rem;
            font-weight: 800;
        }

        .highlight-card h3 {
            margin-top: 12px;
            font-size: 1rem;
            line-height: 1.3;
        }

        /* Timeline memory reel */
        .memory-reel {
            display: grid;
            gap: 24px;
        }

        .reel-card {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(280px, 0.75fr);
            gap: 0;
            overflow: hidden;
            transition: transform 260ms ease, border-color 260ms ease, box-shadow 260ms ease;
        }

        .reel-card:nth-child(even) {
            grid-template-columns: minmax(280px, 0.75fr) minmax(0, 1.25fr);
        }

        .reel-card:hover {
            transform: translateY(-5px);
            border-color: rgba(216, 180, 254, 0.34);
            box-shadow: 0 32px 96px rgba(0, 0, 0, 0.42), 0 0 44px var(--glow);
        }

        .reel-media {
            position: relative;
            display: grid;
            min-height: 330px;
            place-items: center;
            overflow: hidden;
            background:
                radial-gradient(circle at 20% 20%, rgba(103, 232, 249, 0.14), transparent 34%),
                rgba(5, 7, 13, 0.82);
        }

        .reel-card:nth-child(even) .reel-media {
            order: 2;
        }

        .reel-media img {
            width: 100%;
            height: 100%;
            aspect-ratio: 16 / 9;
            object-fit: contain;
            object-position: center;
            padding: 10px;
        }

        .reel-copy {
            display: grid;
            align-content: center;
            padding: clamp(24px, 4vw, 42px);
        }

        .reel-copy h3 {
            margin-top: 18px;
            font-size: clamp(1.42rem, 2.4vw, 2.12rem);
            line-height: 1.12;
        }

        .reel-copy p {
            margin-top: 14px;
            color: var(--muted);
            font-size: 1.02rem;
        }

        /* Clean 16:9 gallery */
        .gallery-grid,
        .archive-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            padding: 0;
            border: 1px solid var(--line);
            border-radius: 22px;
            background:
                radial-gradient(circle at 24% 18%, rgba(103, 232, 249, 0.11), transparent 32%),
                rgba(5, 7, 13, 0.78);
            box-shadow: 0 22px 70px rgba(0, 0, 0, 0.24);
            aspect-ratio: 16 / 9;
            transition: transform 240ms ease, border-color 240ms ease, box-shadow 240ms ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            border-color: rgba(103, 232, 249, 0.28);
            box-shadow: 0 28px 82px rgba(0, 0, 0, 0.34), 0 0 34px var(--cyan-glow);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            padding: 8px;
            transition: transform 320ms ease, filter 320ms ease;
        }

        .gallery-item:hover img {
            filter: saturate(1.08) contrast(1.04);
            transform: scale(1.018);
        }

        .gallery-item::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, transparent 45%, rgba(8, 10, 18, 0.72)),
                linear-gradient(135deg, rgba(216, 180, 254, 0.1), transparent 44%, rgba(103, 232, 249, 0.1));
            opacity: 0.82;
            pointer-events: none;
        }

        .gallery-overlay {
            position: absolute;
            left: 18px;
            bottom: 16px;
            z-index: 2;
            display: grid;
            gap: 2px;
            text-align: left;
        }

        .gallery-overlay span:first-child {
            color: #fff;
            font-size: 0.9rem;
            font-weight: 800;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.44);
        }

        .gallery-overlay span:last-child {
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .archive-panel {
            overflow: hidden;
            padding: clamp(20px, 3vw, 28px);
        }

        .archive-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .archive-item.is-collapsed {
            display: none;
        }

        .archive-grid.is-expanded .archive-item.is-collapsed {
            display: block;
            animation: revealMemory 360ms ease both;
        }

        .archive-actions {
            display: flex;
            justify-content: center;
            margin-top: 22px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 0 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(216, 180, 254, 0.22), rgba(103, 232, 249, 0.14));
            box-shadow: 0 18px 58px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.14);
            color: #fff;
            font-weight: 800;
        }

        .reflection-card {
            position: relative;
            overflow: hidden;
            padding: clamp(34px, 6vw, 72px);
            text-align: center;
        }

        .reflection-card::before {
            content: "";
            position: absolute;
            inset: 16px;
            border: 1px solid rgba(216, 180, 254, 0.22);
            border-radius: 22px;
            box-shadow: inset 0 0 34px rgba(216, 180, 254, 0.08);
            pointer-events: none;
        }

        .reflection-mark {
            color: var(--secondary);
            font-size: clamp(3rem, 8vw, 5.8rem);
            line-height: 0.8;
        }

        .reflection-card p {
            max-width: 840px;
            margin: 18px auto 0;
            color: #e8ddf3;
            font-size: clamp(1.08rem, 1.8vw, 1.28rem);
            line-height: 1.86;
        }

        .signature {
            display: block;
            margin-top: 22px;
            color: var(--primary);
            font-weight: 800;
        }

        .bottom-actions {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .lightbox {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: none;
            padding: 26px;
            place-items: center;
            background: rgba(5, 7, 13, 0.84);
            backdrop-filter: blur(18px);
        }

        .lightbox.is-open {
            display: grid;
        }

        .lightbox-panel {
            position: relative;
            width: min(1120px, 100%);
            border: 1px solid var(--line);
            border-radius: 24px;
            background: rgba(10, 12, 20, 0.86);
            box-shadow: 0 34px 110px rgba(0, 0, 0, 0.62);
            overflow: hidden;
        }

        .lightbox-panel img {
            width: 100%;
            max-height: 76vh;
            object-fit: contain;
            background: #05070d;
        }

        .lightbox-caption {
            padding: 14px 18px;
            color: var(--muted);
            font-weight: 700;
        }

        .lightbox-close {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
            width: 42px;
            height: 42px;
            border-radius: 999px;
            background: rgba(8, 10, 18, 0.74);
            color: #fff;
            font-size: 1.5rem;
            line-height: 1;
            backdrop-filter: blur(12px);
        }

        @keyframes heroDrift {
            from {
                transform: scale(1.02) translate3d(-1.2%, -0.6%, 0);
            }
            to {
                transform: scale(1.07) translate3d(1.2%, 0.8%, 0);
            }
        }

        @keyframes floatOrb {
            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }
            50% {
                transform: translate3d(18px, -26px, 0);
            }
        }

        @keyframes scrollPulse {
            0%,
            100% {
                transform: translateY(0) rotate(45deg);
            }
            50% {
                transform: translateY(7px) rotate(45deg);
            }
        }

        @keyframes revealMemory {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 960px) {
            .section-head,
            .archive-note,
            .reel-card,
            .reel-card:nth-child(even) {
                grid-template-columns: 1fr;
            }

            .reel-card:nth-child(even) .reel-media {
                order: 0;
            }

            .highlight-grid,
            .archive-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 740px) {
            .container {
                width: min(100% - 28px, 1120px);
            }

            .back-link {
                position: absolute;
                left: 14px;
                top: 14px;
            }

            .hero {
                min-height: 94vh;
                padding: 96px 0 54px;
            }

            section {
                padding: 64px 0;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .reel-media {
                min-height: auto;
            }

            .lightbox {
                padding: 14px;
            }
        }

        @media (pointer: coarse) {
            body,
            a,
            button {
                cursor: auto;
            }

            .cursor {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <canvas id="ambientCanvas" aria-hidden="true"></canvas>
    <div class="ambient-orb one" aria-hidden="true"></div>
    <div class="ambient-orb two" aria-hidden="true"></div>
    <div class="cursor" id="cursor" aria-hidden="true"></div>

    <a class="back-link" href="{{ url('/#journey') }}">← Back to Portfolio</a>

    <main>
        <!-- Hero Memory -->
        <section class="hero" aria-labelledby="archive-title">
            <div class="hero-image" aria-hidden="true">
                <img src="{{ asset('images/journey/inbound/Section 1 - Hero.webp') }}" alt="">
            </div>
            <div class="container">
                <div class="hero-content reveal">
                    <span class="eyebrow">Digital Memory Archive</span>
                    <h1 id="archive-title">UB × UTP Malaysia Inbound Program</h1>
                    <p class="hero-subtitle">A cross-cultural journey between Universitas Brawijaya and Universiti Teknologi PETRONAS Malaysia.</p>
                    <div class="hero-chips" aria-label="Archive metadata">
                        <span class="chip">Student Delegate</span>
                        <span class="chip">Cross-cultural Program</span>
                        <span class="chip">UB × UTP</span>
                    </div>
                    <div class="scroll-hint">Scroll to explore memories</div>
                </div>
            </div>
        </section>

        <!-- Story Intro -->
        <section aria-labelledby="story-title">
            <div class="container">
                <div class="glass-card archive-note reveal">
                    <div>
                        <span class="eyebrow">Archive Note</span>
                        <h2 id="story-title">Catatan kecil dari ruang temu lintas budaya.</h2>
                        <p class="note-kicker">Sebuah pengalaman akademik yang terasa hidup karena dibangun dari percakapan, keberanian hadir, dan kebersamaan.</p>
                    </div>
                    <div>
                        <div class="note-text">
                            <p>Program inbound ini menjadi salah satu pengalaman berharga dalam perjalanan saya sebagai mahasiswa Teknologi Informasi.</p>
                            <p>Melalui kegiatan ini, saya berkesempatan menjadi salah satu perwakilan mahasiswa Universitas Brawijaya, berinteraksi dengan mahasiswa Universiti Teknologi PETRONAS Malaysia, serta belajar tentang kolaborasi, komunikasi lintas budaya, dan cara membangun relasi dalam lingkungan akademik yang berbeda.</p>
                        </div>
                        <div class="highlight-grid" aria-label="Archive highlights">
                            <article class="highlight-card">
                                <span>01</span>
                                <h3>Cross-cultural communication</h3>
                            </article>
                            <article class="highlight-card">
                                <span>02</span>
                                <h3>Team collaboration</h3>
                            </article>
                            <article class="highlight-card">
                                <span>03</span>
                                <h3>Academic networking</h3>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline Memories -->
        <section aria-labelledby="timeline-title">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">Timeline Memories</span>
                        <h2 id="timeline-title">Memory reel dari momen utama.</h2>
                    </div>
                    <p>Tiga potongan memori besar dari awal penyambutan, pertukaran budaya, sampai eksplorasi kota bersama peserta inbound.</p>
                </div>

                <div class="memory-reel">
                    @foreach ($timelineMemories as $memory)
                        <article class="glass-card reel-card reveal">
                            <div class="reel-media">
                                <img src="{{ asset($memory['image']) }}" alt="{{ $memory['alt'] }}" loading="lazy">
                            </div>
                            <div class="reel-copy">
                                <span class="memory-label">{{ $memory['label'] }}</span>
                                <h3>{{ $memory['title'] }}</h3>
                                <p>{{ $memory['caption'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Memory Gallery -->
        <section aria-labelledby="gallery-title">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">Memory Gallery</span>
                        <h2 id="gallery-title">Fragmen visual yang bisa dibuka satu per satu.</h2>
                    </div>
                    <p>Setiap kartu memakai rasio landscape agar dokumentasi terasa lapang dan wajah tidak terlalu terpotong.</p>
                </div>

                <div class="gallery-grid">
                    @foreach ($memoryGallery as $number)
                        @php
                            $imagePath = "images/journey/inbound/Section 3 - {$number}.webp";
                            $caption = "Memory Fragment {$number}";
                        @endphp
                        <button class="gallery-item lightbox-trigger reveal" type="button" data-full="{{ asset($imagePath) }}" data-caption="{{ $caption }}">
                            <img src="{{ asset($imagePath) }}" alt="UB and UTP Malaysia inbound program memory {{ $number }}" loading="lazy">
                            <span class="gallery-overlay">
                                <span>Memory Fragment</span>
                                <span>{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- More Memories -->
        <section aria-labelledby="archive-gallery-title">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">More Memories</span>
                        <h2 id="archive-gallery-title">Lapisan arsip tambahan.</h2>
                    </div>
                    <p>Beberapa dokumentasi lain ditampilkan bertahap supaya halaman tetap ringan dan mudah dinikmati.</p>
                </div>

                <div class="glass-card archive-panel reveal">
                    <div class="archive-grid" id="archiveGrid">
                        @foreach ($archiveGallery as $number)
                            @php
                                $imagePath = "images/journey/inbound/Section 4 - {$number}.webp";
                                $caption = "Additional Memory {$number}";
                            @endphp
                            <button class="gallery-item archive-item lightbox-trigger {{ $number > 3 ? 'is-collapsed' : '' }}" type="button" data-full="{{ asset($imagePath) }}" data-caption="{{ $caption }}">
                                <img src="{{ asset($imagePath) }}" alt="Additional UB and UTP Malaysia inbound program memory {{ $number }}" loading="lazy">
                                <span class="gallery-overlay">
                                    <span>More Memory</span>
                                    <span>{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                    <div class="archive-actions">
                        <button class="button" id="toggleArchive" type="button" aria-expanded="false" aria-controls="archiveGrid">Lihat lebih banyak kenangan</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reflection Section -->
        <section aria-labelledby="reflection-title">
            <div class="container">
                <div class="glass-card reflection-card reveal">
                    <div class="reflection-mark" aria-hidden="true">“</div>
                    <h2 id="reflection-title">Pelajaran yang ikut tinggal.</h2>
                    <p>Dari kegiatan ini, saya belajar bahwa pengalaman akademik tidak hanya dibangun melalui kelas dan project, tetapi juga melalui interaksi, keberanian untuk berkomunikasi, dan kemampuan memahami orang lain. Inbound program ini menjadi pengingat bahwa teknologi dan kolaborasi selalu berjalan berdampingan.</p>
                    <span class="signature">— Silmah Nabilah</span>
                    <div class="bottom-actions">
                        <a class="button" href="{{ url('/#journey') }}">← Back to Portfolio</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Memory preview">
        <div class="lightbox-panel">
            <button class="lightbox-close" id="lightboxClose" type="button" aria-label="Close preview">×</button>
            <img id="lightboxImage" src="" alt="">
            <div class="lightbox-caption" id="lightboxCaption"></div>
        </div>
    </div>

    <script>
        const cursor = document.getElementById("cursor");
        const archiveGrid = document.getElementById("archiveGrid");
        const toggleArchive = document.getElementById("toggleArchive");
        const lightbox = document.getElementById("lightbox");
        const lightboxImage = document.getElementById("lightboxImage");
        const lightboxCaption = document.getElementById("lightboxCaption");
        const lightboxClose = document.getElementById("lightboxClose");

        if (window.matchMedia("(pointer: fine)").matches) {
            window.addEventListener("pointermove", (event) => {
                cursor.style.left = `${event.clientX}px`;
                cursor.style.top = `${event.clientY}px`;
            });

            document.querySelectorAll("a, button").forEach((element) => {
                element.addEventListener("pointerenter", () => cursor.classList.add("is-active"));
                element.addEventListener("pointerleave", () => cursor.classList.remove("is-active"));
            });
        }

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add("is-visible");
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12 });

        document.querySelectorAll(".reveal").forEach((element) => revealObserver.observe(element));

        toggleArchive.addEventListener("click", () => {
            const isExpanded = archiveGrid.classList.toggle("is-expanded");
            toggleArchive.setAttribute("aria-expanded", String(isExpanded));
            toggleArchive.textContent = isExpanded ? "Tampilkan lebih sedikit kenangan" : "Lihat lebih banyak kenangan";
        });

        function openLightbox(button) {
            lightboxImage.src = button.dataset.full;
            lightboxImage.alt = button.querySelector("img").alt;
            lightboxCaption.textContent = button.dataset.caption || "Memory preview";
            lightbox.classList.add("is-open");
            document.body.style.overflow = "hidden";
            lightboxClose.focus();
        }

        function closeLightbox() {
            lightbox.classList.remove("is-open");
            document.body.style.overflow = "";
            lightboxImage.src = "";
        }

        document.querySelectorAll(".lightbox-trigger").forEach((button) => {
            button.addEventListener("click", () => openLightbox(button));
        });

        lightboxClose.addEventListener("click", closeLightbox);
        lightbox.addEventListener("click", (event) => {
            if (event.target === lightbox) closeLightbox();
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && lightbox.classList.contains("is-open")) {
                closeLightbox();
            }
        });

        // Lightweight ambient particles for a museum-like atmosphere.
        const canvas = document.getElementById("ambientCanvas");
        const context = canvas.getContext("2d");
        let particles = [];

        function resizeCanvas() {
            const ratio = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = window.innerWidth * ratio;
            canvas.height = window.innerHeight * ratio;
            context.setTransform(ratio, 0, 0, ratio, 0, 0);
            const count = window.innerWidth < 720 ? 26 : 44;
            particles = Array.from({ length: count }, () => ({
                x: Math.random() * window.innerWidth,
                y: Math.random() * window.innerHeight,
                radius: Math.random() * 1.8 + 0.8,
                speedX: (Math.random() - 0.5) * 0.18,
                speedY: (Math.random() - 0.5) * 0.18,
            }));
        }

        function animateParticles() {
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);
            context.fillStyle = "#d8b4fe";
            context.strokeStyle = "#67e8f9";
            context.globalAlpha = 0.26;

            particles.forEach((particle, index) => {
                particle.x += particle.speedX;
                particle.y += particle.speedY;

                if (particle.x < 0 || particle.x > window.innerWidth) particle.speedX *= -1;
                if (particle.y < 0 || particle.y > window.innerHeight) particle.speedY *= -1;

                context.beginPath();
                context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
                context.fill();

                for (let i = index + 1; i < particles.length; i++) {
                    const other = particles[i];
                    const distance = Math.hypot(particle.x - other.x, particle.y - other.y);
                    if (distance < 118) {
                        context.globalAlpha = (118 - distance) / 720;
                        context.beginPath();
                        context.moveTo(particle.x, particle.y);
                        context.lineTo(other.x, other.y);
                        context.stroke();
                    }
                }
                context.globalAlpha = 0.26;
            });

            requestAnimationFrame(animateParticles);
        }

        resizeCanvas();
        animateParticles();
        window.addEventListener("resize", resizeCanvas);
    </script>
</body>
</html>
