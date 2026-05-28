<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio Silmah Nabilah, Web Developer, Mobile App Developer, UI/UX Enthusiast, AI Explorer, IoT Explorer, dan Project Coordinator.">
    <title>Silmah Nabilah | Portfolio</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

    <style>
        :root {
            --bg: #fff7fb;
            --bg-soft: #f7eefc;
            --surface: rgba(255, 255, 255, 0.66);
            --surface-strong: rgba(255, 255, 255, 0.84);
            --text: #261d2f;
            --muted: #766b83;
            --line: rgba(115, 94, 128, 0.18);
            --primary: #c45ca1;
            --primary-strong: #8f4fd3;
            --secondary: #7dd3fc;
            --accent: #f9a8d4;
            --glow: rgba(196, 92, 161, 0.28);
            --shadow: 0 24px 80px rgba(107, 72, 122, 0.16);
            --radius: 28px;
            --radius-sm: 18px;
        }

        [data-theme="dark"] {
            --bg: #10131d;
            --bg-soft: #171021;
            --surface: rgba(23, 24, 36, 0.68);
            --surface-strong: rgba(29, 30, 45, 0.88);
            --text: #f7efff;
            --muted: #c7b9d6;
            --line: rgba(255, 255, 255, 0.16);
            --primary: #f0abfc;
            --primary-strong: #d8b4fe;
            --secondary: #93c5fd;
            --accent: #fda4af;
            --glow: rgba(216, 180, 254, 0.24);
            --shadow: 0 24px 80px rgba(0, 0, 0, 0.35);
        }

        [data-theme="blue"] {
            --bg: #f0f8ff;
            --bg-soft: #e4f1ff;
            --surface: rgba(255, 255, 255, 0.7);
            --surface-strong: rgba(255, 255, 255, 0.88);
            --text: #172033;
            --muted: #60708d;
            --line: rgba(53, 111, 166, 0.18);
            --primary: #3b82f6;
            --primary-strong: #2563eb;
            --secondary: #67e8f9;
            --accent: #c4b5fd;
            --glow: rgba(59, 130, 246, 0.22);
        }

        [data-theme="yellow"] {
            --bg: #fffaf0;
            --bg-soft: #fff4ce;
            --surface: rgba(255, 255, 255, 0.74);
            --surface-strong: rgba(255, 255, 255, 0.9);
            --text: #31250e;
            --muted: #7b6943;
            --line: rgba(154, 117, 22, 0.2);
            --primary: #d99c16;
            --primary-strong: #a86c08;
            --secondary: #f0abfc;
            --accent: #fde68a;
            --glow: rgba(217, 156, 22, 0.22);
        }

        [data-theme="orange"] {
            --bg: #fff5ee;
            --bg-soft: #ffe8dc;
            --surface: rgba(255, 255, 255, 0.72);
            --surface-strong: rgba(255, 255, 255, 0.88);
            --text: #321d16;
            --muted: #7d6258;
            --line: rgba(194, 91, 42, 0.2);
            --primary: #f97316;
            --primary-strong: #c2410c;
            --secondary: #fb7185;
            --accent: #fed7aa;
            --glow: rgba(249, 115, 22, 0.2);
        }

        [data-theme="ramadan"] {
            --bg: #f6fbf6;
            --bg-soft: #e8f7ef;
            --surface: rgba(255, 255, 255, 0.74);
            --surface-strong: rgba(255, 255, 255, 0.9);
            --text: #14261f;
            --muted: #557064;
            --line: rgba(40, 118, 90, 0.18);
            --primary: #2f9e74;
            --primary-strong: #19785a;
            --secondary: #d7a94b;
            --accent: #b7e4c7;
            --glow: rgba(47, 158, 116, 0.22);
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
                radial-gradient(circle at 12% 18%, color-mix(in srgb, var(--accent) 34%, transparent), transparent 32%),
                radial-gradient(circle at 86% 8%, color-mix(in srgb, var(--secondary) 30%, transparent), transparent 28%),
                linear-gradient(135deg, var(--bg), var(--bg-soft));
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
            transition: background 300ms ease, color 300ms ease;
        }

        a,
        button,
        select {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        select {
            cursor: none;
        }

        .page-shell {
            position: relative;
            min-height: 100vh;
            isolation: isolate;
        }

        #particle-canvas {
            position: fixed;
            inset: 0;
            z-index: -2;
            opacity: 0.55;
            pointer-events: none;
        }

        .ambient-grid {
            position: fixed;
            inset: 0;
            z-index: -3;
            background-image:
                linear-gradient(color-mix(in srgb, var(--primary) 9%, transparent) 1px, transparent 1px),
                linear-gradient(90deg, color-mix(in srgb, var(--secondary) 9%, transparent) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: linear-gradient(to bottom, transparent, #000 14%, #000 76%, transparent);
            opacity: 0.35;
        }

        .cursor {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            width: 28px;
            height: 28px;
            border: 1px solid color-mix(in srgb, var(--primary) 80%, white);
            border-radius: 999px;
            background: color-mix(in srgb, var(--primary) 16%, transparent);
            box-shadow: 0 0 28px var(--glow);
            pointer-events: none;
            transform: translate3d(-50%, -50%, 0);
            transition: width 160ms ease, height 160ms ease, opacity 160ms ease;
        }

        .cursor.is-active {
            width: 42px;
            height: 42px;
            background: color-mix(in srgb, var(--secondary) 20%, transparent);
        }

        .container {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }

        .nav {
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid var(--line);
            background:
                linear-gradient(180deg, color-mix(in srgb, var(--surface-strong) 92%, transparent), color-mix(in srgb, var(--surface) 74%, transparent));
            box-shadow: 0 18px 60px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(24px) saturate(130%);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 82px;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            letter-spacing: 0;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 12px 34px var(--glow), inset 0 1px 0 rgba(255, 255, 255, 0.42);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 7px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: color-mix(in srgb, var(--surface) 78%, transparent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 14px 40px rgba(0, 0, 0, 0.04);
        }

        .nav-links a {
            padding: 9px 13px;
            border-radius: 999px;
            color: var(--muted);
            font-size: 0.84rem;
            font-weight: 600;
            transition: color 180ms ease, background 180ms ease, box-shadow 180ms ease;
        }

        .nav-links a:hover,
        .nav-links a.is-active {
            color: var(--text);
            background: color-mix(in srgb, var(--primary) 14%, transparent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 8px 24px color-mix(in srgb, var(--glow) 70%, transparent);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .select,
        .icon-button {
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 999px;
            color: var(--text);
            background: color-mix(in srgb, var(--surface-strong) 82%, transparent);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14), 0 10px 28px rgba(0, 0, 0, 0.04);
        }

        .select {
            max-width: 112px;
            padding: 0 12px;
        }

        .icon-button {
            display: inline-grid;
            min-width: 42px;
            padding: 0 12px;
            place-items: center;
            font-weight: 700;
        }

        .mobile-menu-button {
            display: none;
        }

        section {
            position: relative;
            padding: 108px 0;
            scroll-margin-top: 96px;
        }

        section:nth-of-type(even) .section-head {
            grid-template-columns: minmax(260px, 0.54fr) minmax(0, 0.92fr);
        }

        .hero {
            position: relative;
            min-height: calc(100vh - 82px);
            display: grid;
            align-items: center;
            padding-top: 86px;
            padding-bottom: 88px;
        }

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 999px;
            filter: blur(18px);
            pointer-events: none;
        }

        .hero::before {
            width: min(48vw, 620px);
            height: min(48vw, 620px);
            left: -15vw;
            top: 8vh;
            background: radial-gradient(circle, color-mix(in srgb, var(--primary) 20%, transparent), transparent 68%);
        }

        .hero::after {
            width: min(34vw, 420px);
            height: min(34vw, 420px);
            right: 9vw;
            bottom: 7vh;
            background: radial-gradient(circle, color-mix(in srgb, var(--secondary) 18%, transparent), transparent 70%);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(330px, 0.76fr);
            align-items: center;
            gap: clamp(42px, 7vw, 86px);
        }

        .eyebrow,
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: color-mix(in srgb, var(--surface-strong) 72%, transparent);
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .status-rotator {
            justify-content: center;
            min-width: min(100%, 286px);
            text-align: center;
            overflow: hidden;
        }

        .status-text {
            display: inline-block;
            width: 100%;
            transition: opacity 420ms ease, transform 420ms ease;
        }

        .status-text.is-changing {
            opacity: 0;
            transform: translateY(8px);
        }

        .eyebrow {
            padding: 9px 13px;
            margin-bottom: 22px;
        }

        .chip {
            padding: 9px 13px;
            background:
                linear-gradient(180deg, color-mix(in srgb, var(--surface-strong) 80%, transparent), color-mix(in srgb, var(--surface) 56%, transparent));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 10px 28px rgba(0, 0, 0, 0.04);
        }

        h1,
        h2,
        h3,
        p {
            margin: 0;
        }

        h1 {
            max-width: 720px;
            font-size: clamp(3rem, 7vw, 5.9rem);
            line-height: 0.98;
            letter-spacing: 0;
            font-weight: 700;
        }

        h2 {
            max-width: 780px;
            font-size: clamp(1.9rem, 3.6vw, 3.25rem);
            line-height: 1.08;
            letter-spacing: 0;
            font-weight: 700;
        }

        h3 {
            font-size: 1.08rem;
            line-height: 1.3;
        }

        .hero-prelude {
            max-width: 520px;
            margin-bottom: 20px;
            color: var(--primary-strong);
            font-size: clamp(0.98rem, 1.5vw, 1.12rem);
            font-weight: 600;
            line-height: 1.74;
        }

        .gradient-text {
            background: linear-gradient(120deg, var(--primary-strong), var(--primary), var(--secondary));
            background-clip: text;
            color: transparent;
            -webkit-background-clip: text;
        }

        .hero-subtitle {
            max-width: 680px;
            margin-top: 26px;
            color: var(--muted);
            font-size: clamp(1rem, 1.6vw, 1.18rem);
            font-weight: 500;
            line-height: 1.78;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 38px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 0 22px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background:
                linear-gradient(180deg, color-mix(in srgb, var(--surface-strong) 88%, transparent), color-mix(in srgb, var(--surface) 66%, transparent));
            color: var(--text);
            font-weight: 700;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16), 0 14px 40px rgba(0, 0, 0, 0.06);
            transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease, border-color 180ms ease;
        }

        .button.primary {
            border-color: transparent;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            box-shadow: 0 20px 52px var(--glow), inset 0 1px 0 rgba(255, 255, 255, 0.32);
        }

        .button:hover {
            transform: translateY(-2px);
            border-color: color-mix(in srgb, var(--primary) 36%, var(--line));
            box-shadow: 0 18px 48px var(--glow), inset 0 1px 0 rgba(255, 255, 255, 0.18);
        }

        .cv-dropdown {
            position: relative;
            display: inline-flex;
        }

        .cv-toggle {
            gap: 9px;
        }

        .cv-toggle::after {
            content: "";
            width: 8px;
            height: 8px;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: translateY(-2px) rotate(45deg);
            transition: transform 180ms ease;
        }

        .cv-dropdown.is-open .cv-toggle::after,
        .cv-dropdown:hover .cv-toggle::after,
        .cv-dropdown:focus-within .cv-toggle::after {
            transform: translateY(2px) rotate(225deg);
        }

        .cv-menu {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            z-index: 20;
            display: grid;
            min-width: 238px;
            padding: 8px;
            border: 1px solid color-mix(in srgb, var(--line) 74%, white 12%);
            border-radius: 18px;
            background:
                linear-gradient(180deg, color-mix(in srgb, var(--surface-strong) 92%, #10131d 16%), color-mix(in srgb, var(--surface) 78%, #10131d 22%));
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.18), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(22px) saturate(130%);
            opacity: 0;
            pointer-events: none;
            transform: translateY(8px) scale(0.98);
            transform-origin: top left;
            transition: opacity 180ms ease, transform 180ms ease;
        }

        .cv-dropdown.is-open .cv-menu,
        .cv-dropdown:hover .cv-menu,
        .cv-dropdown:focus-within .cv-menu {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }

        .cv-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 44px;
            padding: 10px 12px;
            border-radius: 12px;
            color: var(--text);
            font-size: 0.92rem;
            font-weight: 700;
            transition: background 180ms ease, transform 180ms ease;
        }

        .cv-option:not(.is-disabled):hover {
            background: color-mix(in srgb, var(--primary) 16%, transparent);
            transform: translateY(-1px);
        }

        .cv-option.is-disabled {
            color: var(--muted);
            cursor: not-allowed;
            opacity: 0.68;
        }

        .cv-status {
            white-space: nowrap;
            color: var(--primary-strong);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .hero-visual {
            position: relative;
            min-height: 500px;
        }

        .avatar-card {
            position: relative;
            overflow: hidden;
            min-height: 500px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background:
                linear-gradient(145deg, color-mix(in srgb, var(--surface-strong) 86%, transparent), color-mix(in srgb, var(--surface) 56%, transparent)),
                linear-gradient(135deg, color-mix(in srgb, var(--primary) 18%, transparent), color-mix(in srgb, var(--secondary) 14%, transparent));
            box-shadow: var(--shadow), 0 0 80px color-mix(in srgb, var(--glow) 72%, transparent);
            backdrop-filter: blur(24px);
            transform: translateY(18px);
        }

        .avatar-card::after {
            content: "";
            position: absolute;
            inset: auto 12% -18% 12%;
            height: 42%;
            border-radius: 999px;
            background: radial-gradient(circle, color-mix(in srgb, var(--secondary) 22%, transparent), transparent 68%);
            filter: blur(20px);
        }

        .avatar-card::before {
            content: "";
            position: absolute;
            inset: 18px;
            border: 1px solid color-mix(in srgb, var(--secondary) 30%, transparent);
            border-radius: 22px;
        }

        .avatar-illustration {
            position: absolute;
            left: 50%;
            bottom: 38px;
            width: min(66%, 292px);
            aspect-ratio: 0.74;
            transform: translateX(-50%);
            opacity: 0.92;
        }

        .avatar-face {
            position: absolute;
            left: 50%;
            top: 23%;
            width: 42%;
            aspect-ratio: 0.82;
            border-radius: 48% 48% 44% 44%;
            background: linear-gradient(145deg, #f6cdbd, #eeb9ab);
            transform: translateX(-50%);
            box-shadow: inset 0 -18px 30px rgba(132, 76, 82, 0.11);
        }

        .avatar-hijab {
            position: absolute;
            left: 50%;
            top: 6%;
            width: 74%;
            height: 72%;
            border-radius: 48% 48% 18% 18%;
            background: linear-gradient(145deg, var(--primary), var(--primary-strong));
            transform: translateX(-50%);
            box-shadow: 0 26px 60px var(--glow);
        }

        .avatar-body {
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 86%;
            height: 45%;
            border-radius: 48px 48px 18px 18px;
            background: linear-gradient(145deg, var(--secondary), color-mix(in srgb, var(--primary) 34%, white));
            transform: translateX(-50%);
        }

        .ambient-accent {
            position: absolute;
            pointer-events: none;
            animation: float 7s ease-in-out infinite;
        }

        .ambient-accent.ring {
            top: 60px;
            right: 34px;
            width: 96px;
            height: 96px;
            border: 1px solid color-mix(in srgb, var(--secondary) 36%, transparent);
            border-radius: 999px;
            box-shadow: 0 0 40px color-mix(in srgb, var(--secondary) 28%, transparent), inset 0 0 28px color-mix(in srgb, var(--primary) 18%, transparent);
        }

        .ambient-accent.line {
            left: 34px;
            bottom: 118px;
            width: 132px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--secondary), transparent);
            box-shadow: 0 0 28px var(--glow);
            transform: rotate(-18deg);
            animation-delay: -2s;
        }

        .ambient-accent.sparkle {
            top: 43%;
            right: 18%;
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--accent) 86%, white);
            box-shadow: 0 0 22px var(--accent), 34px -70px 0 -2px color-mix(in srgb, var(--secondary) 82%, transparent), -64px 42px 0 -3px color-mix(in srgb, var(--primary) 86%, transparent);
            animation-delay: -4s;
        }

        .section-head {
            display: grid;
            grid-template-columns: minmax(0, 0.8fr) minmax(260px, 0.55fr);
            gap: 28px;
            align-items: end;
            margin-bottom: 34px;
        }

        .section-head p {
            color: var(--muted);
        }

        .grid {
            display: grid;
            gap: 18px;
        }

        .grid.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid.three {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .grid.four {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .card {
            position: relative;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            background:
                linear-gradient(145deg, color-mix(in srgb, var(--surface-strong) 72%, transparent), color-mix(in srgb, var(--surface) 58%, transparent));
            box-shadow: 0 18px 56px rgba(63, 43, 72, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(22px);
        }

        .card.pad {
            padding: 24px;
        }

        .about-copy {
            color: var(--muted);
            font-size: 1.06rem;
        }

        .edu-list {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .edu-list span {
            display: block;
            color: var(--muted);
            font-size: 0.94rem;
        }

        .project-card {
            display: flex;
            min-height: 100%;
            flex-direction: column;
            overflow: hidden;
            padding: 18px;
            transition: transform 240ms ease, border-color 240ms ease, box-shadow 240ms ease;
        }

        .project-card:hover {
            transform: translateY(-6px);
            border-color: color-mix(in srgb, var(--primary) 34%, var(--line));
            box-shadow: 0 28px 86px rgba(0, 0, 0, 0.16), 0 0 44px color-mix(in srgb, var(--glow) 58%, transparent);
        }

        .project-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(135deg, color-mix(in srgb, var(--primary) 12%, transparent), transparent 42%, color-mix(in srgb, var(--secondary) 10%, transparent));
            opacity: 0;
            transition: opacity 240ms ease;
            pointer-events: none;
        }

        .project-card:hover::before {
            opacity: 1;
        }

        .project-thumb {
            position: relative;
            min-height: 162px;
            margin-bottom: 18px;
            overflow: hidden;
            border: 1px solid color-mix(in srgb, var(--line) 82%, transparent);
            border-radius: 18px;
            background:
                radial-gradient(circle at 24% 28%, color-mix(in srgb, var(--secondary) 26%, transparent), transparent 30%),
                radial-gradient(circle at 74% 18%, color-mix(in srgb, var(--primary) 24%, transparent), transparent 28%),
                linear-gradient(145deg, color-mix(in srgb, var(--surface-strong) 78%, transparent), color-mix(in srgb, var(--surface) 44%, transparent));
        }

        .project-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.01);
            transition: transform 320ms ease, filter 320ms ease;
        }

        .project-thumb::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(180deg, rgba(16, 19, 29, 0.06), rgba(16, 19, 29, 0.62)),
                linear-gradient(135deg, color-mix(in srgb, var(--primary) 16%, transparent), transparent 42%, color-mix(in srgb, var(--secondary) 14%, transparent));
            pointer-events: none;
        }

        .project-thumb::after {
            content: "";
            position: absolute;
            inset: 12px;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            pointer-events: none;
        }

        .project-card:hover .project-thumb img {
            filter: saturate(1.08) contrast(1.04);
            transform: scale(1.05);
        }

        .project-thumb span {
            position: absolute;
            left: 18px;
            bottom: 16px;
            z-index: 2;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 800;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.54);
        }

        .project-thumb .orb {
            position: absolute;
            right: 20px;
            bottom: 18px;
            width: 64px;
            height: 64px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 0 42px var(--glow);
        }

        .project-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .project-index {
            display: grid;
            min-width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 18px 38px var(--glow);
            font-size: 0.84rem;
            font-weight: 800;
        }

        .role {
            margin-top: 6px;
            color: var(--primary-strong);
            font-size: 0.92rem;
            font-weight: 700;
        }

        .project-card p {
            margin-top: 14px;
            color: var(--muted);
            line-height: 1.72;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 20px;
        }

        .tag {
            padding: 7px 10px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background:
                linear-gradient(180deg, color-mix(in srgb, var(--surface-strong) 82%, transparent), color-mix(in srgb, var(--surface) 58%, transparent));
            color: var(--muted);
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
            transition: transform 180ms ease, color 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
        }

        .tag:hover {
            transform: translateY(-2px);
            border-color: color-mix(in srgb, var(--primary) 30%, var(--line));
            color: var(--text);
            box-shadow: 0 10px 28px color-mix(in srgb, var(--glow) 48%, transparent);
        }

        .project-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            padding-top: 26px;
        }

        .text-link {
            color: var(--primary-strong);
            font-weight: 800;
            transition: color 180ms ease, transform 180ms ease;
        }

        .text-link:hover {
            color: var(--text);
            transform: translateX(3px);
        }

        .skill-card {
            padding: 22px;
            overflow: hidden;
            transition: transform 220ms ease, border-color 220ms ease, box-shadow 220ms ease;
        }

        .skill-card h3 {
            margin-bottom: 16px;
            color: color-mix(in srgb, var(--text) 92%, var(--primary));
        }

        .skill-card:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--primary) 28%, var(--line));
            box-shadow: 0 24px 66px rgba(0, 0, 0, 0.12), 0 0 34px color-mix(in srgb, var(--glow) 44%, transparent);
        }

        .skills-flow {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            align-items: stretch;
        }

        .skills-flow .skill-card:hover {
            transform: translateY(-5px);
        }

        .skills-flow .skill-card:nth-child(1),
        .skills-flow .skill-card:nth-child(6) {
            grid-column: span 2;
        }

        .experience-list,
        .timeline {
            display: grid;
            gap: 18px;
        }

        .experience-item,
        .timeline-item {
            position: relative;
            display: block;
            overflow: hidden;
            padding: 24px 24px 24px 30px;
            transition: transform 220ms ease, border-color 220ms ease, box-shadow 220ms ease;
        }

        .experience-item:hover,
        .timeline-item:hover {
            transform: translateY(-3px);
            border-color: color-mix(in srgb, var(--primary) 28%, var(--line));
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.12), 0 0 34px color-mix(in srgb, var(--glow) 42%, transparent);
        }

        .experience-item::before,
        .timeline-item::before {
            content: "";
            position: absolute;
            top: 26px;
            left: 0;
            width: 5px;
            height: calc(100% - 52px);
            border-radius: 99px;
            background: linear-gradient(var(--primary), var(--secondary));
        }

        .timeline-item::after {
            content: "";
            position: absolute;
            top: 20px;
            right: 20px;
            width: 64px;
            height: 64px;
            border-radius: 999px;
            background: radial-gradient(circle, color-mix(in srgb, var(--secondary) 20%, transparent), transparent 70%);
            filter: blur(6px);
            opacity: 0.8;
        }

        .timeline-item .tag {
            display: inline-flex;
            margin-bottom: 14px;
        }

        .timeline-item h3 + p {
            margin-top: 10px;
        }

        .timeline-item.is-featured-archive {
            display: grid;
            grid-template-columns: 108px minmax(0, 1fr);
            gap: 16px;
            padding: 16px;
            align-items: center;
        }

        .timeline-item.is-featured-archive::before {
            display: none;
        }

        .archive-thumb {
            position: relative;
            min-height: 132px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: color-mix(in srgb, var(--surface-strong) 76%, transparent);
        }

        .archive-thumb img {
            width: 100%;
            height: 100%;
            min-height: 132px;
            object-fit: cover;
            transition: transform 320ms ease, filter 320ms ease;
        }

        .archive-thumb::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, transparent, rgba(16, 19, 29, 0.5)),
                linear-gradient(135deg, color-mix(in srgb, var(--primary) 18%, transparent), color-mix(in srgb, var(--secondary) 14%, transparent));
        }

        .archive-content {
            position: relative;
            z-index: 1;
        }

        .archive-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            color: var(--primary-strong);
            font-size: 0.88rem;
            font-weight: 800;
        }

        .archive-cta::after {
            content: "->";
            transition: transform 180ms ease;
        }

        .timeline-item.is-featured-archive:hover .archive-thumb img,
        .gallery-card.is-clickable-memory:hover img {
            filter: saturate(1.1) contrast(1.04);
            transform: scale(1.06);
        }

        .timeline-item.is-featured-archive:hover .archive-cta::after {
            transform: translateX(4px);
        }

        .muted {
            color: var(--muted);
        }

        .museum-layout {
            display: grid;
            grid-template-columns: minmax(0, 0.82fr) minmax(0, 1.18fr);
            gap: 22px;
            align-items: start;
        }

        .gallery-card {
            position: relative;
            display: grid;
            min-height: 210px;
            align-content: end;
            overflow: hidden;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 24px;
            background:
                radial-gradient(circle at 18% 20%, color-mix(in srgb, var(--secondary) 20%, transparent), transparent 30%),
                linear-gradient(145deg, color-mix(in srgb, var(--primary) 19%, transparent), color-mix(in srgb, var(--secondary) 16%, transparent)),
                color-mix(in srgb, var(--surface-strong) 72%, transparent);
            box-shadow: 0 20px 58px rgba(0, 0, 0, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.12);
            transition: transform 240ms ease, border-color 240ms ease, box-shadow 240ms ease;
        }

        .gallery-card:nth-child(2),
        .gallery-card:nth-child(3) {
            transform: translateY(28px);
        }

        .gallery-card:hover {
            transform: translateY(-6px) rotate(-0.5deg);
            border-color: color-mix(in srgb, var(--primary) 32%, var(--line));
            box-shadow: 0 30px 88px rgba(0, 0, 0, 0.16), 0 0 44px color-mix(in srgb, var(--glow) 50%, transparent);
        }

        .gallery-card:nth-child(2):hover,
        .gallery-card:nth-child(3):hover {
            transform: translateY(18px) rotate(0.5deg);
        }

        .gallery-card::before {
            content: "";
            position: absolute;
            inset: 18px;
            border: 1px solid color-mix(in srgb, var(--secondary) 18%, transparent);
            border-radius: 18px;
            background:
                linear-gradient(90deg, transparent, color-mix(in srgb, var(--surface-strong) 36%, transparent), transparent);
            opacity: 0.7;
        }

        .gallery-card::after {
            content: "";
            position: absolute;
            right: 24px;
            top: 22px;
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, color-mix(in srgb, var(--primary) 76%, transparent), color-mix(in srgb, var(--secondary) 70%, transparent));
            box-shadow: 0 0 34px var(--glow);
        }

        .gallery-card span {
            position: relative;
            z-index: 1;
            color: var(--muted);
            font-size: 0.86rem;
            font-weight: 700;
        }

        .gallery-card h3 {
            position: relative;
            z-index: 1;
            max-width: 240px;
            margin-top: 8px;
            font-size: 1.24rem;
        }

        .gallery-card.is-clickable-memory {
            min-height: 100%;
            padding: 0;
            grid-column: span 2;
            aspect-ratio: 16 / 10;
            isolation: isolate;
        }

        .gallery-card.is-clickable-memory img {
            position: absolute;
            inset: 0;
            z-index: -1;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 320ms ease, filter 320ms ease;
        }

        .gallery-card.is-clickable-memory::before {
            inset: 14px;
            z-index: 1;
            background: linear-gradient(90deg, transparent, color-mix(in srgb, var(--surface-strong) 28%, transparent), transparent);
        }

        .gallery-card.is-clickable-memory::after {
            inset: 0;
            top: auto;
            right: auto;
            z-index: 0;
            width: 100%;
            height: 70%;
            border-radius: 0;
            background: linear-gradient(180deg, transparent, rgba(16, 19, 29, 0.84));
            box-shadow: none;
        }

        .gallery-card.is-clickable-memory .gallery-card-content {
            position: absolute;
            inset: auto 22px 22px;
            z-index: 2;
        }

        .gallery-card.is-clickable-memory span {
            color: rgba(255, 255, 255, 0.82);
        }

        .gallery-card.is-clickable-memory h3 {
            color: #fff;
        }

        .gallery-card.is-clickable-memory .archive-cta {
            color: #fff;
            text-shadow: 0 2px 16px rgba(0, 0, 0, 0.42);
        }

        .contact-panel {
            display: grid;
            grid-template-columns: minmax(0, 0.82fr) minmax(320px, 0.78fr);
            gap: 34px;
            align-items: center;
            padding: 38px;
            border-radius: var(--radius);
            background:
                linear-gradient(135deg, color-mix(in srgb, var(--surface-strong) 88%, transparent), color-mix(in srgb, var(--surface) 68%, transparent));
        }

        .contact-links {
            display: grid;
            gap: 12px;
        }

        .contact-links a {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background:
                linear-gradient(180deg, color-mix(in srgb, var(--surface-strong) 74%, transparent), color-mix(in srgb, var(--surface) 52%, transparent));
            color: var(--muted);
            font-weight: 700;
            transition: transform 180ms ease, border-color 180ms ease, color 180ms ease, box-shadow 180ms ease;
        }

        .contact-links a:hover {
            transform: translateX(4px);
            border-color: color-mix(in srgb, var(--primary) 30%, var(--line));
            color: var(--text);
            box-shadow: 0 16px 42px color-mix(in srgb, var(--glow) 40%, transparent);
        }

        .contact-links a span:last-child {
            text-align: right;
        }

        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 560ms ease, transform 560ms ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .footer {
            padding: 34px 0 48px;
            border-top: 1px solid var(--line);
            color: var(--muted);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .footer strong {
            color: var(--text);
        }

        @keyframes float {
            0%,
            100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-14px);
            }
        }

        @media (max-width: 980px) {
            body,
            button,
            select {
                cursor: auto;
            }

            .cursor {
                display: none;
            }

            .nav-inner {
                flex-wrap: wrap;
            }

            .mobile-menu-button {
                display: inline-grid;
            }

            .nav-links {
                order: 3;
                display: none;
                width: 100%;
                flex-wrap: wrap;
                justify-content: center;
                border-radius: 20px;
            }

            .nav-links.is-open {
                display: flex;
            }

            .hero-grid,
            .section-head,
            .museum-layout,
            .contact-panel,
            .skills-flow,
            .grid.two,
            .grid.three,
            .grid.four {
                grid-template-columns: 1fr;
            }

            section:nth-of-type(even) .section-head {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: auto;
            }

            .hero-visual,
            .avatar-card {
                min-height: 430px;
            }

            .skills-flow .skill-card,
            .skills-flow .skill-card:nth-child(1),
            .skills-flow .skill-card:nth-child(2),
            .skills-flow .skill-card:nth-child(4),
            .skills-flow .skill-card:nth-child(5),
            .skills-flow .skill-card:nth-child(6),
            .gallery-card,
            .gallery-card:nth-child(2),
            .gallery-card:nth-child(3) {
                grid-column: auto;
                transform: none;
            }

            .timeline-item.is-featured-archive {
                grid-template-columns: 1fr;
            }

            .archive-thumb {
                aspect-ratio: 16 / 9;
            }
        }

        @media (pointer: coarse) {
            body,
            button,
            select {
                cursor: auto;
            }

            .cursor {
                display: none;
            }
        }

        @media (max-width: 620px) {
            .container {
                width: min(100% - 28px, 1120px);
            }

            section {
                padding: 72px 0;
            }

            .nav-actions {
                width: 100%;
                justify-content: space-between;
            }

            .select {
                flex: 1;
                max-width: none;
            }

            .hero-actions .button {
                width: 100%;
            }

            .cv-dropdown {
                width: 100%;
            }

            .cv-menu {
                right: 0;
                width: 100%;
                min-width: 0;
            }

            .hero-visual,
            .avatar-card {
                min-height: 360px;
            }

            .ambient-accent.ring {
                right: 12px;
            }

            .ambient-accent.line {
                left: 12px;
            }

            .contact-panel {
                padding: 22px;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <canvas id="particle-canvas" aria-hidden="true"></canvas>
        <div class="ambient-grid" aria-hidden="true"></div>
        <div class="cursor" id="cursor" aria-hidden="true"></div>

        <header class="nav">
            <div class="container nav-inner">
                <a class="brand soundable" href="#home" aria-label="Silmah Nabilah">
                    <span class="brand-mark">SN</span>
                    <span>Silmah Nabilah</span>
                </a>

                <nav class="nav-links" id="navLinks" aria-label="Primary navigation">
                    <a class="soundable" href="#home" data-i18n="nav.home">Home</a>
                    <a class="soundable" href="#about" data-i18n="nav.about">About</a>
                    <a class="soundable" href="#projects" data-i18n="nav.projects">Projects</a>
                    <a class="soundable" href="#skills" data-i18n="nav.skills">Skills</a>
                    <a class="soundable" href="#experience" data-i18n="nav.experience">Experience</a>
                    <a class="soundable" href="#journey" data-i18n="nav.journey">Journey</a>
                    <a class="soundable" href="#contact" data-i18n="nav.contact">Contact</a>
                </nav>

                <div class="nav-actions">
                    <select class="select soundable" id="themeSwitcher" aria-label="Theme switcher">
                        <option value="light">Light</option>
                        <option value="dark">Dark</option>
                        <option value="blue">Blue</option>
                        <option value="yellow">Yellow</option>
                        <option value="orange">Orange</option>
                        <option value="ramadan">Ramadan</option>
                    </select>
                    <select class="select soundable" id="languageSwitcher" aria-label="Language switcher">
                        <option value="id">ID</option>
                        <option value="en">EN</option>
                    </select>
                    <button class="icon-button" id="muteButton" type="button" aria-label="Toggle sound">Sound On</button>
                    <button class="icon-button mobile-menu-button" id="menuButton" type="button" aria-label="Open menu">Menu</button>
                </div>
            </div>
        </header>

        <main>
            <section class="hero" id="home">
                <div class="container hero-grid">
                    <div class="reveal">
                        <span class="eyebrow status-rotator" aria-live="polite"><span class="status-text" id="dynamicStatus">Open to Internship Opportunities</span></span>
                        <p class="hero-prelude" data-i18n="home.prelude">Membangun web, mobile, dan pengalaman digital dengan detail yang terasa.</p>
                        <h1><span class="gradient-text" data-i18n="home.title">Silmah Nabilah</span></h1>
                        <p class="hero-subtitle" data-i18n="home.subtitle">Web Developer • Mobile App Developer • UI/UX Enthusiast • AI Explorer • IoT Explorer</p>
                        <div class="hero-meta">
                            <span class="chip" data-i18n="home.badgeBased">Based in Indonesia</span>
                            <span class="chip" data-i18n="home.badgeOpen">Open for Internship</span>
                            <span class="chip">AI & IoT Explorer</span>
                        </div>
                        <div class="hero-actions">
                            <a class="button primary soundable" href="#projects" data-i18n="home.ctaProjects">Lihat Project</a>
                            <a class="button soundable" href="#contact" data-i18n="home.ctaContact">Hubungi Saya</a>
                            <div class="cv-dropdown" id="cvDropdown">
                                <button class="button cv-toggle soundable" id="cvMenuButton" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="cvMenu" data-i18n="home.ctaCv">Lihat CV</button>
                                <div class="cv-menu" id="cvMenu" role="menu" aria-labelledby="cvMenuButton">
                                    <a class="cv-option soundable" href="https://drive.google.com/file/d/1Iw-J2-H6miXWBsy4XL6NaWn8cNc6Gfhh/view?usp=sharing" target="_blank" rel="noopener noreferrer" role="menuitem">
                                        <span data-i18n="home.cvIndonesia">CV Indonesia</span>
                                    </a>
                                    <span class="cv-option is-disabled" role="menuitem" aria-disabled="true">
                                        <span data-i18n="home.cvEnglish">CV English</span>
                                        <span class="cv-status" data-i18n="home.cvComingSoon">Belum tersedia</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hero-visual reveal">
                        <div class="avatar-card" aria-label="Aesthetic placeholder avatar berhijab">
                            <div class="avatar-illustration" aria-hidden="true">
                                <div class="avatar-hijab"></div>
                                <div class="avatar-face"></div>
                                <div class="avatar-body"></div>
                            </div>
                            <div class="ambient-accent ring"></div>
                            <div class="ambient-accent line"></div>
                            <div class="ambient-accent sparkle"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="about">
                <div class="container">
                    <div class="section-head reveal">
                        <div>
                            <span class="eyebrow" data-i18n="about.eyebrow">About</span>
                            <h2 data-i18n="about.title">Merapikan ide, membangun produk yang berguna.</h2>
                        </div>
                    </div>

                    <div class="grid two">
                        <article class="card pad reveal">
                            <p class="about-copy" data-i18n="about.copy">Silmah Nabilah adalah mahasiswa D3 Teknologi Informasi Universitas Brawijaya. Ia tertarik pada web, mobile app, UI/UX, AI, dan IoT, dengan cara kerja yang rapi: memahami kebutuhan, menyusun alur, membangun fitur, lalu menjaga komunikasi tim tetap jelas.</p>
                        </article>
                        <article class="card pad reveal">
                            <h3 data-i18n="about.educationTitle">Education</h3>
                            <div class="edu-list">
                                <strong>Universitas Brawijaya</strong>
                                <span data-i18n="about.degree">Diploma III Teknologi Informasi</span>
                                <span>IPK: 3,92 / 4,00</span>
                                <span data-i18n="about.courses">Mata kuliah relevan: Pemrograman Web, RPL, Basis Data, Pemrograman Mobile, Jaringan Komputer, Kecerdasan Buatan</span>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="projects">
                <div class="container">
                    <div class="section-head reveal">
                        <div>
                            <span class="eyebrow" data-i18n="projects.eyebrow">Project</span>
                            <h2 data-i18n="projects.title">Pilihan karya yang menggabungkan fungsi, desain, dan koordinasi.</h2>
                        </div>
                        <p data-i18n="projects.lead">Beberapa karya yang paling mewakili cara saya berpikir: jelas, fungsional, dan dekat dengan kebutuhan pengguna.</p>
                    </div>

                    <div class="grid two">
                        <article class="card project-card reveal">
                            <div class="project-thumb">
                                <img src="{{ asset('images/projects/Thumbnail BrainLab.png') }}" alt="BrainLab health education web app and AI detection thumbnail" loading="lazy">
                                <span>AI HEALTH PLATFORM</span>
                            </div>
                            <div class="project-top">
                                <div>
                                    <h3>BrainLab — <span data-i18n="project.brainlab.title">Aplikasi Web Edukasi Kesehatan & Deteksi AI</span></h3>
                                    <div class="role">AI & Web Developer</div>
                                </div>
                                <span class="project-index">01</span>
                            </div>
                            <p data-i18n="project.brainlab.desc">Platform kesehatan berbasis web dengan fitur deteksi tumor otak menggunakan integrasi Python dan YOLOv8-nano.</p>
                            <div class="tags"><span class="tag">Laravel</span><span class="tag">Python</span><span class="tag">YOLOv8</span><span class="tag">Web Development</span></div>
                            <div class="project-links">
                                <a class="text-link soundable" href="https://youtu.be/9X0kjlQGWek" target="_blank" rel="noreferrer" data-i18n="projects.video">Video demo</a>
                            </div>
                        </article>

                        <article class="card project-card reveal">
                            <div class="project-thumb">
                                <img src="{{ asset('images/projects/Thumbnail BRL Fashion.png') }}" alt="BRL Fashion e-commerce platform thumbnail" loading="lazy">
                                <span>COMMERCE EXPERIENCE</span>
                            </div>
                            <div class="project-top">
                                <div>
                                    <h3>BRL Fashion — <span data-i18n="project.brl.title">Platform E-Commerce</span></h3>
                                    <div class="role">Lead UI Refinement & Front-end Developer</div>
                                </div>
                                <span class="project-index">02</span>
                            </div>
                            <p data-i18n="project.brl.desc">Platform e-commerce fashion berbasis Laravel. Berkontribusi pada UI refinement, implementasi front-end, alur checkout, dan komunikasi kebutuhan dengan pemilik brand.</p>
                            <div class="tags"><span class="tag">Laravel</span><span class="tag">Blade</span><span class="tag">UI/UX</span><span class="tag">Figma</span></div>
                            <div class="project-links">
                                <a class="text-link soundable" href="https://youtu.be/7Ux7cKORdnk?si=_RlPkeY3zmW-D2MB" target="_blank" rel="noreferrer" data-i18n="projects.video">Video demo</a>
                                <a class="text-link soundable" href="https://brl-fashion-production.up.railway.app/" target="_blank" rel="noreferrer" data-i18n="projects.live">Live hosting</a>
                            </div>
                        </article>

                        <article class="card project-card reveal">
                            <div class="project-thumb">
                                <img src="{{ asset('images/projects/Thumbnail SigmaEdu.png') }}" alt="SigmaEdu kindergarten education website thumbnail" loading="lazy">
                                <span>ADMIN LEARNING SYSTEM</span>
                            </div>
                            <div class="project-top">
                                <div>
                                    <h3>SigmaEdu — <span data-i18n="project.sigma.title">Web Edukasi Anak TK</span></h3>
                                    <div class="role" data-i18n="project.sigma.role">Back-end Developer Sisi Admin</div>
                                </div>
                                <span class="project-index">03</span>
                            </div>
                            <p data-i18n="project.sigma.desc">Website edukasi anak TK dengan dashboard admin untuk mengelola konten edukasi dan data pengguna menggunakan PHP dan MySQL.</p>
                            <div class="tags"><span class="tag">PHP</span><span class="tag">MySQL</span><span class="tag">Figma</span><span class="tag">CRUD</span><span class="tag">Admin Dashboard</span></div>
                            <div class="project-links">
                                <a class="text-link soundable" href="https://youtu.be/TNZJD9hhWd8" target="_blank" rel="noreferrer" data-i18n="projects.video">Video demo</a>
                            </div>
                        </article>

                        <article class="card project-card reveal">
                            <div class="project-thumb">
                                <img src="{{ asset('images/projects/Thumbnail E-Link.png') }}" alt="E-Link to-do list mobile app thumbnail" loading="lazy">
                                <span>MOBILE PRODUCTIVITY</span>
                            </div>
                            <div class="project-top">
                                <div>
                                    <h3>E-Link — <span data-i18n="project.elink.title">Aplikasi To-Do List</span></h3>
                                    <div class="role">Mobile Developer</div>
                                </div>
                                <span class="project-index">04</span>
                            </div>
                            <p data-i18n="project.elink.desc">Aplikasi produktivitas mobile menggunakan Flutter untuk membantu pengguna mengatur tugas berdasarkan kategori.</p>
                            <div class="tags"><span class="tag">Flutter</span><span class="tag">Dart</span><span class="tag">Mobile App</span></div>
                            <div class="project-links">
                                <a class="text-link soundable" href="https://youtube.com/shorts/CUCp0HQyTuk?feature=share" target="_blank" rel="noreferrer" data-i18n="projects.video">Video demo</a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="skills">
                <div class="container">
                    <div class="section-head reveal">
                        <div>
                            <span class="eyebrow" data-i18n="skills.eyebrow">Skills</span>
                            <h2 data-i18n="skills.title">Tools yang dipakai untuk membangun, mendesain, dan menghubungkan tim.</h2>
                        </div>
                    </div>
                    <div class="skills-flow">
                        <article class="card skill-card reveal"><h3>Programming</h3><div class="tags"><span class="tag">PHP</span><span class="tag">JavaScript</span><span class="tag">Python</span><span class="tag">Dart</span><span class="tag">HTML</span><span class="tag">CSS</span></div></article>
                        <article class="card skill-card reveal"><h3>Framework</h3><div class="tags"><span class="tag">Laravel</span><span class="tag">Flutter</span></div></article>
                        <article class="card skill-card reveal"><h3>Database & Tools</h3><div class="tags"><span class="tag">MySQL</span><span class="tag">phpMyAdmin</span><span class="tag">Firebase</span><span class="tag">Supabase</span><span class="tag">GitHub</span></div></article>
                        <article class="card skill-card reveal"><h3>Design & Analysis</h3><div class="tags"><span class="tag">Figma</span><span class="tag">UI/UX Design</span><span class="tag">ERD</span><span class="tag">Normalisasi</span><span class="tag">UML</span><span class="tag">DFD</span></div></article>
                        <article class="card skill-card reveal"><h3>AI & IoT</h3><div class="tags"><span class="tag">YOLOv8</span><span class="tag">Object Detection</span><span class="tag">ESP32</span><span class="tag">RFID</span></div></article>
                        <article class="card skill-card reveal"><h3>Coordination</h3><div class="tags"><span class="tag">Documentation</span><span class="tag">Reporting</span><span class="tag">Scheduling</span><span class="tag">Requirement Gathering</span><span class="tag">Client Communication</span><span class="tag">Team Coordination</span></div></article>
                    </div>
                </div>
            </section>

            <section id="experience">
                <div class="container">
                    <div class="section-head reveal">
                        <div>
                            <span class="eyebrow" data-i18n="experience.eyebrow">Experience</span>
                            <h2 data-i18n="experience.title">Pengalaman akademik, kolaboratif, dan koordinasi project.</h2>
                        </div>
                        <p data-i18n="experience.lead">Pengalaman yang membentuk cara saya bekerja dengan orang, waktu, dan tanggung jawab.</p>
                    </div>
                    <div class="experience-list">
                        <article class="card experience-item reveal">
                            <h3>UB × UTP Malaysia Inbound Program</h3>
                            <div class="role" data-i18n="experience.inbound.role">UB Student Delegate / Representative</div>
                            <p class="muted" data-i18n="experience.inbound.desc">Menjadi salah satu perwakilan mahasiswa Universitas Brawijaya dalam kegiatan inbound bersama mahasiswa Universiti Teknologi PETRONAS Malaysia. Pengalaman ini melibatkan komunikasi lintas budaya, pendampingan, kolaborasi, dan partisipasi aktif dalam kegiatan pertukaran mahasiswa.</p>
                        </article>
                        <article class="card experience-item reveal">
                            <h3>Project Coordinator / Team Coordination</h3>
                            <p class="muted" data-i18n="experience.coordinator.desc">Berperan dalam dokumentasi, pelaporan kegiatan, pengaturan jadwal, komunikasi dengan client/dosen, serta menjadi penghubung antara kebutuhan stakeholder dan tim pengembang.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="journey">
                <div class="container">
                    <div class="section-head reveal">
                        <div>
                            <span class="eyebrow" data-i18n="journey.eyebrow">Journey / Museum</span>
                            <h2 data-i18n="journey.title">Digital museum untuk cerita, proses, dan capaian.</h2>
                        </div>
                        <p data-i18n="journey.lead">Ruang kecil untuk menyimpan proses, momen, dan hal-hal yang membentuk perjalanan belajar.</p>
                    </div>
                    <div class="museum-layout">
                        <div class="timeline">
                            <a class="card timeline-item is-featured-archive reveal" href="{{ url('/journey/inbound') }}">
                                <div class="archive-thumb">
                                    <img src="{{ asset('images/journey/inbound/Section 1 - Hero.webp') }}" alt="Preview of UB and UTP Malaysia inbound program archive" loading="lazy">
                                </div>
                                <div class="archive-content">
                                    <span class="tag">Archive 01</span>
                                    <h3>Inbound Program Documentation</h3>
                                    <p class="muted" data-i18n="journey.inbound">Album dokumentasi kegiatan inbound dan pertukaran budaya.</p>
                                    <span class="archive-cta">Buka Arsip</span>
                                </div>
                            </a>
                            <article class="card timeline-item reveal"><span class="tag">Archive 02</span><h3>Project Behind The Scenes</h3><p class="muted" data-i18n="journey.behind">Catatan proses riset, desain, development, dan koordinasi tim.</p></article>
                            <article class="card timeline-item reveal"><span class="tag">Archive 03</span><h3>Campus Activities</h3><p class="muted" data-i18n="journey.campus">Ruang untuk aktivitas kampus dan kolaborasi akademik.</p></article>
                            <article class="card timeline-item reveal"><span class="tag">Archive 04</span><h3>Certificates & Achievements</h3><p class="muted" data-i18n="journey.certificates">Koleksi sertifikat, pencapaian, dan milestone pembelajaran.</p></article>
                        </div>
                        <div class="grid two">
                            <a class="gallery-card is-clickable-memory reveal" href="{{ url('/journey/inbound') }}">
                                <img src="{{ asset('images/journey/inbound/Section 1 - Hero.webp') }}" alt="Memory 01 preview for inbound program documentation" loading="lazy">
                                <div class="gallery-card-content">
                                    <span>Memory 01</span>
                                    <h3>Inbound Program Documentation</h3>
                                    <div class="archive-cta">Enter Archive</div>
                                </div>
                            </a>
                            <div class="gallery-card reveal"><span>Memory 02</span><h3>Project Behind The Scenes</h3></div>
                            <div class="gallery-card reveal"><span>Memory 03</span><h3>Campus Activities</h3></div>
                            <div class="gallery-card reveal"><span>Memory 04</span><h3>Certificates & Achievements</h3></div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="contact">
                <div class="container">
                    <div class="card contact-panel reveal">
                        <div>
                            <span class="eyebrow" data-i18n="contact.eyebrow">Contact</span>
                            <h2 data-i18n="contact.title">Mari terhubung.</h2>
                            <p class="hero-subtitle" data-i18n="contact.lead">Untuk kolaborasi, project, atau peluang magang, saya senang mendengar ceritanya.</p>
                            <div class="hero-actions">
                                <a class="button primary soundable" href="mailto:silmahnabilah@gmail.com" data-i18n="contact.cta">Mari terhubung</a>
                            </div>
                        </div>
                        <div class="contact-links">
                            <a class="soundable" href="mailto:silmahnabilah@gmail.com"><span>Email</span><span>silmahnabilah@gmail.com</span></a>
                            <a class="soundable" href="https://github.com/silmahnaa" target="_blank" rel="noreferrer"><span>GitHub</span><span>silmahnaa</span></a>
                            <a class="soundable" href="https://linkedin.com/in/silmah-nabilah" target="_blank" rel="noreferrer"><span>LinkedIn</span><span>silmah-nabilah</span></a>
                            <a class="soundable" href="https://www.instagram.com/silnblh._/" target="_blank" rel="noreferrer"><span>Instagram</span><span>@silnblh._</span></a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="container footer-inner">
                <p><strong>Designed & developed by Silmah Nabilah.</strong></p>
                <p>© 2026 All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script>
        const translations = {
            id: {
                nav: { home: "Home", about: "About", projects: "Projects", skills: "Skills", experience: "Experience", journey: "Journey", contact: "Contact" },
                home: {
                    statusOptions: ["Open to Internship Opportunities", "Open to Work", "Building Cool Stuff", "Exploring AI & IoT", "Let's Collaborate", "Creating Digital Experiences"],
                    prelude: "Membangun web, mobile, dan pengalaman digital dengan detail yang terasa.",
                    title: "Silmah Nabilah",
                    subtitle: "Web Developer • Mobile App Developer • UI/UX Enthusiast • AI Explorer • IoT Explorer",
                    badgeBased: "Based in Indonesia",
                    badgeOpen: "Open for Internship",
                    ctaProjects: "Lihat Project",
                    ctaContact: "Hubungi Saya",
                    ctaCv: "Lihat CV",
                    cvIndonesia: "CV Indonesia",
                    cvEnglish: "CV English",
                    cvComingSoon: "Belum tersedia"
                },
                about: {
                    eyebrow: "About",
                    title: "Merapikan ide, membangun produk yang berguna.",
                    copy: "Silmah Nabilah adalah mahasiswa D3 Teknologi Informasi Universitas Brawijaya. Ia tertarik pada web, mobile app, UI/UX, AI, dan IoT, dengan cara kerja yang rapi: memahami kebutuhan, menyusun alur, membangun fitur, lalu menjaga komunikasi tim tetap jelas.",
                    educationTitle: "Education",
                    degree: "Diploma III Teknologi Informasi",
                    courses: "Mata kuliah relevan: Pemrograman Web, RPL, Basis Data, Pemrograman Mobile, Jaringan Komputer, Kecerdasan Buatan"
                },
                projects: {
                    eyebrow: "Project",
                    title: "Pilihan karya yang menggabungkan fungsi, desain, dan koordinasi.",
                    lead: "Beberapa karya yang paling mewakili cara saya berpikir: jelas, fungsional, dan dekat dengan kebutuhan pengguna.",
                    video: "Video demo",
                    live: "Live hosting"
                },
                project: {
                    brainlab: {
                        title: "Aplikasi Web Edukasi Kesehatan & Deteksi AI",
                        desc: "Platform kesehatan berbasis web dengan fitur deteksi tumor otak menggunakan integrasi Python dan YOLOv8-nano."
                    },
                    brl: {
                        title: "Platform E-Commerce",
                        desc: "Platform e-commerce fashion berbasis Laravel. Berkontribusi pada UI refinement, implementasi front-end, alur checkout, dan komunikasi kebutuhan dengan pemilik brand."
                    },
                    sigma: {
                        title: "Web Edukasi Anak TK",
                        role: "Back-end Developer Sisi Admin",
                        desc: "Website edukasi anak TK dengan dashboard admin untuk mengelola konten edukasi dan data pengguna menggunakan PHP dan MySQL."
                    },
                    elink: {
                        title: "Aplikasi To-Do List",
                        desc: "Aplikasi produktivitas mobile menggunakan Flutter untuk membantu pengguna mengatur tugas berdasarkan kategori."
                    }
                },
                skills: {
                    eyebrow: "Skills",
                    title: "Tools yang dipakai untuk membangun, mendesain, dan menghubungkan tim."
                },
                experience: {
                    eyebrow: "Experience",
                    title: "Pengalaman akademik, kolaboratif, dan koordinasi project.",
                    lead: "Pengalaman yang membentuk cara saya bekerja dengan orang, waktu, dan tanggung jawab.",
                    inbound: {
                        role: "UB Student Delegate / Representative",
                        desc: "Menjadi salah satu perwakilan mahasiswa Universitas Brawijaya dalam kegiatan inbound bersama mahasiswa Universiti Teknologi PETRONAS Malaysia. Pengalaman ini melibatkan komunikasi lintas budaya, pendampingan, kolaborasi, dan partisipasi aktif dalam kegiatan pertukaran mahasiswa."
                    },
                    coordinator: {
                        desc: "Berperan dalam dokumentasi, pelaporan kegiatan, pengaturan jadwal, komunikasi dengan client/dosen, serta menjadi penghubung antara kebutuhan stakeholder dan tim pengembang."
                    }
                },
                journey: {
                    eyebrow: "Journey / Museum",
                    title: "Digital museum untuk cerita, proses, dan capaian.",
                    lead: "Ruang kecil untuk menyimpan proses, momen, dan hal-hal yang membentuk perjalanan belajar.",
                    inbound: "Album dokumentasi kegiatan inbound dan pertukaran budaya.",
                    behind: "Catatan proses riset, desain, development, dan koordinasi tim.",
                    campus: "Ruang untuk aktivitas kampus dan kolaborasi akademik.",
                    certificates: "Koleksi sertifikat, pencapaian, dan milestone pembelajaran."
                },
                contact: {
                    eyebrow: "Contact",
                    title: "Mari terhubung.",
                    lead: "Untuk kolaborasi, project, atau peluang magang, saya senang mendengar ceritanya.",
                    cta: "Mari terhubung"
                }
            },
            en: {
                nav: { home: "Home", about: "About", projects: "Projects", skills: "Skills", experience: "Experience", journey: "Journey", contact: "Contact" },
                home: {
                    statusOptions: ["Open to Internship Opportunities", "Open to Work", "Building Cool Stuff", "Exploring AI & IoT", "Let's Collaborate", "Creating Digital Experiences"],
                    prelude: "Building web, mobile, and digital experiences with intentional detail.",
                    title: "Silmah Nabilah",
                    subtitle: "Web Developer • Mobile App Developer • UI/UX Enthusiast • AI Explorer • IoT Explorer",
                    badgeBased: "Based in Indonesia",
                    badgeOpen: "Open for Internship",
                    ctaProjects: "View Projects",
                    ctaContact: "Contact Me",
                    ctaCv: "View CV",
                    cvIndonesia: "CV Indonesia",
                    cvEnglish: "CV English",
                    cvComingSoon: "Coming Soon"
                },
                about: {
                    eyebrow: "About",
                    title: "A developer who turns scattered ideas into useful products.",
                    copy: "Silmah Nabilah is a Diploma III Information Technology student at Universitas Brawijaya. She is drawn to web, mobile apps, UI/UX, AI, and IoT, with a careful way of working: understanding needs, shaping flows, building features, and keeping team communication clear.",
                    educationTitle: "Education",
                    degree: "Diploma III in Information Technology",
                    courses: "Relevant courses: Web Programming, Software Engineering, Databases, Mobile Programming, Computer Networks, Artificial Intelligence"
                },
                projects: {
                    eyebrow: "Projects",
                    title: "Selected work combining function, design, and coordination.",
                    lead: "A few pieces that reflect how I think: clear, functional, and close to real user needs.",
                    video: "Demo video",
                    live: "Live hosting"
                },
                project: {
                    brainlab: {
                        title: "Health Education Web App & AI Detection",
                        desc: "A web-based health platform featuring brain tumor detection through Python and YOLOv8-nano integration."
                    },
                    brl: {
                        title: "E-Commerce Platform",
                        desc: "A Laravel-based fashion e-commerce platform. Contributions included UI refinement, front-end implementation, checkout flow, and communicating requirements with the brand owner."
                    },
                    sigma: {
                        title: "Kindergarten Education Website",
                        role: "Admin-side Back-end Developer",
                        desc: "A kindergarten education website with an admin dashboard for managing educational content and user data using PHP and MySQL."
                    },
                    elink: {
                        title: "To-Do List App",
                        desc: "A Flutter mobile productivity app that helps users organize tasks by category."
                    }
                },
                skills: {
                    eyebrow: "Skills",
                    title: "Tools for building, designing, and keeping a team aligned."
                },
                experience: {
                    eyebrow: "Experience",
                    title: "Academic, collaborative, and project coordination experience.",
                    lead: "Experiences that shaped how I work with people, time, and responsibility.",
                    inbound: {
                        role: "UB Student Delegate / Representative",
                        desc: "Served as one of Universitas Brawijaya's student representatives in an inbound program with Universiti Teknologi PETRONAS Malaysia students. The experience involved cross-cultural communication, mentoring, collaboration, and active participation in student exchange activities."
                    },
                    coordinator: {
                        desc: "Handled documentation, activity reporting, scheduling, communication with clients or lecturers, and acted as a bridge between stakeholder needs and the development team."
                    }
                },
                journey: {
                    eyebrow: "Journey / Museum",
                    title: "A digital museum for stories, process, and achievements.",
                    lead: "A small space for process, moments, and the pieces that shape my learning journey.",
                    inbound: "An album for inbound program and cultural exchange documentation.",
                    behind: "Notes from research, design, development, and team coordination.",
                    campus: "A space for campus activities and academic collaboration.",
                    certificates: "A collection of certificates, achievements, and learning milestones."
                },
                contact: {
                    eyebrow: "Contact",
                    title: "Let's collaborate.",
                    lead: "For collaboration, projects, or internship opportunities, I would love to hear the story.",
                    cta: "Let's collaborate"
                }
            }
        };

        const root = document.documentElement;
        const themeSwitcher = document.getElementById("themeSwitcher");
        const languageSwitcher = document.getElementById("languageSwitcher");
        const muteButton = document.getElementById("muteButton");
        const menuButton = document.getElementById("menuButton");
        const navLinks = document.getElementById("navLinks");
        const cursor = document.getElementById("cursor");
        const dynamicStatus = document.getElementById("dynamicStatus");
        const cvDropdown = document.getElementById("cvDropdown");
        const cvMenuButton = document.getElementById("cvMenuButton");

        let isMuted = localStorage.getItem("portfolio-muted") === "true";
        let audioContext;
        let currentLanguage = localStorage.getItem("portfolio-language") || "id";
        let statusIndex = 0;

        function getNestedValue(source, path) {
            return path.split(".").reduce((value, key) => value && value[key], source);
        }

        function applyLanguage(language) {
            const selectedLanguage = translations[language] ? language : "id";
            currentLanguage = selectedLanguage;
            root.lang = selectedLanguage;
            languageSwitcher.value = selectedLanguage;
            localStorage.setItem("portfolio-language", selectedLanguage);

            document.querySelectorAll("[data-i18n]").forEach((element) => {
                const value = getNestedValue(translations[selectedLanguage], element.dataset.i18n);
                if (value) {
                    element.textContent = value;
                }
            });

            statusIndex = 0;
            updateDynamicStatus(false);
        }

        function applyTheme(theme) {
            const selectedTheme = ["light", "dark", "blue", "yellow", "orange", "ramadan"].includes(theme) ? theme : "light";
            root.dataset.theme = selectedTheme;
            themeSwitcher.value = selectedTheme;
            localStorage.setItem("portfolio-theme", selectedTheme);
        }

        function updateMuteButton() {
            muteButton.textContent = isMuted ? "Sound Off" : "Sound On";
            muteButton.setAttribute("aria-label", isMuted ? "Turn sound on" : "Turn sound off");
            localStorage.setItem("portfolio-muted", String(isMuted));
        }

        // Small generated click tone, so the site does not need an external audio file.
        function playClickSound() {
            if (isMuted) return;
            audioContext = audioContext || new (window.AudioContext || window.webkitAudioContext)();

            const triggerTone = () => {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();
                oscillator.type = "sine";
                oscillator.frequency.setValueAtTime(520, audioContext.currentTime);
                oscillator.frequency.exponentialRampToValueAtTime(760, audioContext.currentTime + 0.04);
                gain.gain.setValueAtTime(0.0001, audioContext.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.05, audioContext.currentTime + 0.01);
                gain.gain.exponentialRampToValueAtTime(0.0001, audioContext.currentTime + 0.12);

                oscillator.connect(gain);
                gain.connect(audioContext.destination);
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 0.13);
            };

            if (audioContext.state === "suspended") {
                audioContext.resume().then(triggerTone).catch(() => {});
                return;
            }

            triggerTone();
        }

        function updateDynamicStatus(animate = true) {
            const options = translations[currentLanguage].home.statusOptions;
            const nextText = options[statusIndex % options.length];

            if (!animate) {
                dynamicStatus.textContent = nextText;
                return;
            }

            dynamicStatus.classList.add("is-changing");
            window.setTimeout(() => {
                dynamicStatus.textContent = nextText;
                dynamicStatus.classList.remove("is-changing");
            }, 260);
        }

        function rotateStatus() {
            statusIndex += 1;
            updateDynamicStatus(true);
        }

        function closeCvMenu() {
            cvDropdown.classList.remove("is-open");
            cvMenuButton.setAttribute("aria-expanded", "false");
        }

        function toggleCvMenu() {
            const isOpen = cvDropdown.classList.toggle("is-open");
            cvMenuButton.setAttribute("aria-expanded", String(isOpen));
        }

        applyTheme(localStorage.getItem("portfolio-theme") || "light");
        applyLanguage(currentLanguage);
        updateMuteButton();
        window.setInterval(rotateStatus, 2800);

        themeSwitcher.addEventListener("change", (event) => {
            applyTheme(event.target.value);
            playClickSound();
        });

        languageSwitcher.addEventListener("change", (event) => {
            applyLanguage(event.target.value);
            playClickSound();
        });

        muteButton.addEventListener("click", () => {
            const wasMuted = isMuted;
            isMuted = !isMuted;
            updateMuteButton();
            if (wasMuted) {
                playClickSound();
            }
        });

        menuButton.addEventListener("click", () => {
            navLinks.classList.toggle("is-open");
            playClickSound();
        });

        cvMenuButton.addEventListener("click", (event) => {
            event.stopPropagation();
            toggleCvMenu();
        });

        cvDropdown.addEventListener("click", (event) => {
            if (event.target.closest("a")) {
                closeCvMenu();
                return;
            }

            event.stopPropagation();
        });

        document.addEventListener("click", (event) => {
            if (!cvDropdown.contains(event.target)) {
                closeCvMenu();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                closeCvMenu();
            }
        });

        document.querySelectorAll(".soundable").forEach((element) => {
            element.addEventListener("click", () => playClickSound());
        });

        document.querySelectorAll('a[href="#"]').forEach((link) => {
            link.addEventListener("click", (event) => event.preventDefault());
        });

        document.querySelectorAll(".nav-links a").forEach((link) => {
            link.addEventListener("click", () => navLinks.classList.remove("is-open"));
        });

        const sectionLinks = [...document.querySelectorAll(".nav-links a")];
        const navObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                sectionLinks.forEach((link) => {
                    link.classList.toggle("is-active", link.getAttribute("href") === `#${entry.target.id}`);
                });
            });
        }, { rootMargin: "-42% 0px -48% 0px", threshold: 0.01 });

        document.querySelectorAll("main section[id]").forEach((section) => navObserver.observe(section));

        if (window.matchMedia("(pointer: fine)").matches) {
            window.addEventListener("pointermove", (event) => {
                cursor.style.left = `${event.clientX}px`;
                cursor.style.top = `${event.clientY}px`;
            });

            document.querySelectorAll("a, button, select").forEach((element) => {
                element.addEventListener("pointerenter", () => cursor.classList.add("is-active"));
                element.addEventListener("pointerleave", () => cursor.classList.remove("is-active"));
            });
        }

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14 });

        document.querySelectorAll(".reveal").forEach((element) => revealObserver.observe(element));

        const canvas = document.getElementById("particle-canvas");
        const context = canvas.getContext("2d");
        let particles = [];

        function resizeCanvas() {
            const ratio = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = window.innerWidth * ratio;
            canvas.height = window.innerHeight * ratio;
            context.setTransform(ratio, 0, 0, ratio, 0, 0);
            const count = window.innerWidth < 680 ? 34 : 58;
            particles = Array.from({ length: count }, () => ({
                x: Math.random() * window.innerWidth,
                y: Math.random() * window.innerHeight,
                radius: Math.random() * 1.8 + 0.8,
                speedX: (Math.random() - 0.5) * 0.22,
                speedY: (Math.random() - 0.5) * 0.22
            }));
        }

        function animateParticles() {
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);
            const style = getComputedStyle(root);
            context.fillStyle = style.getPropertyValue("--primary").trim();
            context.strokeStyle = style.getPropertyValue("--secondary").trim();
            context.globalAlpha = 0.34;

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
                    if (distance < 110) {
                        context.globalAlpha = (110 - distance) / 560;
                        context.beginPath();
                        context.moveTo(particle.x, particle.y);
                        context.lineTo(other.x, other.y);
                        context.stroke();
                    }
                }
                context.globalAlpha = 0.34;
            });

            requestAnimationFrame(animateParticles);
        }

        resizeCanvas();
        animateParticles();
        window.addEventListener("resize", resizeCanvas);
    </script>
</body>
</html>
