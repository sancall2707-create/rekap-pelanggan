<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANHEAD — Bar & Club Palembang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Open+Sans:wght@400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --black:  #080808;
            --dark:   #111111;
            --darker: #0d0d0d;
            --red:    #c8102e;
            --red2:   #e8152f;
            --amber:  #d4880a;
            --amber2: #f0a500;
            --cream:  #f0ece4;
            --gray:   #999999;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--black);
            color: var(--cream);
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        #navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 22px 0;
            transition: all 0.4s ease;
        }

        #navbar.scrolled {
            background: rgba(8,8,8,0.97);
            padding: 13px 0;
            border-bottom: 1px solid rgba(200,16,46,0.3);
            backdrop-filter: blur(12px);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            flex-direction: column;
            text-decoration: none;
            line-height: 1;
        }

        .nav-brand-main {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.9rem;
            letter-spacing: 6px;
            color: var(--cream);
        }

        .nav-brand-main span { color: var(--red); }

        .nav-brand-sub {
            font-family: 'Oswald', sans-serif;
            font-size: 0.55rem;
            letter-spacing: 4px;
            color: var(--gray);
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 35px;
            list-style: none;
        }

        .nav-links a {
            font-family: 'Oswald', sans-serif;
            font-size: 0.78rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover { color: var(--cream); }

        .btn-login-nav {
            font-family: 'Oswald', sans-serif;
            font-size: 0.78rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 11px 26px;
            background: var(--red);
            color: #fff !important;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login-nav:hover {
            background: var(--red2);
            box-shadow: 0 0 20px rgba(200,16,46,0.5);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 5px;
        }

        .hamburger span {
            display: block;
            width: 25px;
            height: 2px;
            background: var(--cream);
            transition: all 0.3s;
        }

        /* ── HERO ── */
        #hero {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 70% 50%, rgba(200,16,46,0.12) 0%, transparent 60%),
                radial-gradient(ellipse at 20% 80%, rgba(200,16,46,0.06) 0%, transparent 50%),
                linear-gradient(180deg, #080808 0%, #0f0608 50%, #080808 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Light rays */
        .light-ray {
            position: absolute;
            top: 0;
            width: 2px;
            height: 70%;
            background: linear-gradient(180deg, rgba(200,16,46,0.15) 0%, transparent 100%);
            transform-origin: top center;
            pointer-events: none;
        }

        .light-ray:nth-child(1) { left: 25%; transform: rotate(-12deg); }
        .light-ray:nth-child(2) { left: 45%; transform: rotate(-3deg); opacity: 0.7; }
        .light-ray:nth-child(3) { left: 55%; transform: rotate(3deg); opacity: 0.7; }
        .light-ray:nth-child(4) { left: 75%; transform: rotate(12deg); }

        .hero-bg-text {
            position: absolute;
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(100px, 20vw, 300px);
            letter-spacing: 15px;
            color: rgba(200,16,46,0.05);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 0 20px;
        }

        .hero-eyebrow {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(0.65rem, 1.5vw, 0.8rem);
            letter-spacing: 6px;
            color: var(--red);
            text-transform: uppercase;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .hero-eyebrow::before,
        .hero-eyebrow::after {
            content: '';
            display: block;
            width: 50px;
            height: 1px;
            background: var(--red);
            opacity: 0.5;
        }

        .hero-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(80px, 18vw, 220px);
            letter-spacing: 15px;
            line-height: 0.85;
            color: var(--cream);
            margin-bottom: 15px;
            text-shadow:
                0 0 60px rgba(200,16,46,0.2),
                0 0 120px rgba(200,16,46,0.08);
        }

        .hero-title .red { color: var(--red); }

        .hero-subtitle {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(0.8rem, 2vw, 1rem);
            letter-spacing: 8px;
            color: var(--gray);
            text-transform: uppercase;
            margin-bottom: 50px;
        }

        .hero-desc {
            max-width: 500px;
            margin: 0 auto 55px;
            font-size: 0.92rem;
            color: var(--gray);
            line-height: 1.9;
        }

        .hero-btns {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            font-family: 'Oswald', sans-serif;
            font-size: 0.82rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 16px 42px;
            background: var(--red);
            color: #fff;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary:hover {
            background: var(--red2);
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(200,16,46,0.45);
        }

        .btn-secondary {
            font-family: 'Oswald', sans-serif;
            font-size: 0.82rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 14px 40px;
            background: transparent;
            color: var(--cream);
            border: 1px solid rgba(240,236,228,0.25);
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-secondary:hover {
            border-color: var(--red);
            color: var(--red);
            transform: translateY(-3px);
        }

        .hero-scroll {
            position: absolute;
            bottom: 35px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: rgba(153,153,153,0.6);
            font-family: 'Oswald', sans-serif;
            font-size: 0.65rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            animation: bounce 2.5s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(8px); }
        }

        /* ── STATS BAR ── */
        #stats {
            background: var(--red);
            padding: 28px 0;
            position: relative;
            overflow: hidden;
        }

        #stats::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.04), transparent);
        }

        .stats-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
            position: relative;
        }

        .stat-item {
            border-right: 1px solid rgba(255,255,255,0.2);
            padding: 8px 0;
        }

        .stat-item:last-child { border-right: none; }

        .stat-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            letter-spacing: 3px;
            color: #fff;
            display: block;
        }

        .stat-label {
            font-family: 'Oswald', sans-serif;
            font-size: 0.7rem;
            color: rgba(255,255,255,0.75);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* ── SECTION BASE ── */
        section { padding: 100px 0; }

        .section-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
        }

        .section-eyebrow {
            font-family: 'Oswald', sans-serif;
            font-size: 0.72rem;
            letter-spacing: 5px;
            color: var(--red);
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2.2rem, 5.5vw, 3.5rem);
            letter-spacing: 4px;
            color: var(--cream);
            line-height: 1.05;
            margin-bottom: 20px;
        }

        .section-title .red { color: var(--red); }

        .section-divider {
            width: 55px;
            height: 3px;
            background: var(--red);
            margin-bottom: 30px;
        }

        /* ── ABOUT ── */
        #about { background: var(--darker); }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .about-visual {
            position: relative;
        }

        .about-frame {
            background: #0f0608;
            border: 1px solid rgba(200,16,46,0.2);
            padding: 60px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-frame::after {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(200,16,46,0.08), transparent 70%);
            pointer-events: none;
        }

        .about-frame-logo {
            width: 110px;
            height: 110px;
            background: #1a0508;
            border: 2px solid rgba(200,16,46,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 3rem;
            color: var(--red);
        }

        .about-frame-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            letter-spacing: 10px;
            color: var(--cream);
        }

        .about-frame-cat {
            font-family: 'Oswald', sans-serif;
            font-size: 0.72rem;
            letter-spacing: 5px;
            color: var(--red);
            text-transform: uppercase;
            margin-top: 8px;
        }

        .about-frame-loc {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.82rem;
            color: var(--gray);
        }

        .about-frame-loc i { color: var(--red); font-size: 0.75rem; }

        .about-text p {
            font-size: 0.93rem;
            line-height: 1.95;
            color: var(--gray);
            margin-bottom: 20px;
        }

        .about-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 13px;
            margin-top: 30px;
        }

        .about-list li {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.88rem;
            color: var(--cream);
        }

        .about-list .check {
            width: 22px;
            height: 22px;
            background: rgba(200,16,46,0.15);
            border: 1px solid rgba(200,16,46,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--red);
            font-size: 0.65rem;
        }

        /* ── EXPERIENCE / SERVICES ── */
        #experience { background: var(--black); }

        .exp-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2px;
            margin-top: 60px;
        }

        .exp-card {
            background: var(--dark);
            padding: 50px 35px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            border-bottom: 3px solid transparent;
        }

        .exp-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(ellipse at bottom left, rgba(200,16,46,0.06), transparent 60%);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .exp-card:hover {
            border-bottom-color: var(--red);
            transform: translateY(-5px);
        }

        .exp-card:hover::before { opacity: 1; }

        .exp-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4.5rem;
            letter-spacing: 2px;
            color: rgba(200,16,46,0.08);
            line-height: 1;
            margin-bottom: -15px;
        }

        .exp-icon {
            font-size: 2.2rem;
            color: var(--red);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }

        .exp-card:hover .exp-icon { transform: scale(1.15); }

        .exp-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.4rem;
            letter-spacing: 3px;
            color: var(--cream);
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .exp-desc {
            font-size: 0.85rem;
            color: var(--gray);
            line-height: 1.85;
        }

        /* ── VENUE VIBE ── */
        #vibe { background: var(--darker); }

        .vibe-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }

        .vibe-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .vibe-card {
            background: var(--dark);
            border: 1px solid rgba(200,16,46,0.1);
            padding: 30px 25px;
            text-align: center;
            transition: all 0.3s;
        }

        .vibe-card:hover {
            border-color: rgba(200,16,46,0.35);
            background: #120508;
        }

        .vibe-card i {
            font-size: 2rem;
            color: var(--red);
            margin-bottom: 12px;
            display: block;
        }

        .vibe-card span {
            font-family: 'Oswald', sans-serif;
            font-size: 0.78rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--gray);
        }

        .vibe-text p {
            font-size: 0.93rem;
            color: var(--gray);
            line-height: 1.9;
            margin-bottom: 18px;
        }

        .hours-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(200,16,46,0.1);
            border: 1px solid rgba(200,16,46,0.25);
            padding: 12px 22px;
            margin-top: 10px;
        }

        .hours-badge i { color: var(--red); }
        .hours-badge span {
            font-family: 'Oswald', sans-serif;
            font-size: 0.82rem;
            letter-spacing: 2px;
            color: var(--cream);
            text-transform: uppercase;
        }

        /* ── CONTACT / LOGIN ── */
        #contact { background: var(--black); }

        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: start; }

        .contact-info h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            letter-spacing: 4px;
            color: var(--cream);
            margin-bottom: 35px;
        }

        .contact-list { list-style: none; display: flex; flex-direction: column; gap: 22px; }

        .contact-list li { display: flex; align-items: flex-start; gap: 18px; }

        .contact-list .icon-wrap {
            width: 42px; height: 42px;
            background: rgba(200,16,46,0.1);
            border: 1px solid rgba(200,16,46,0.25);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--red); font-size: 0.85rem;
        }

        .contact-list .info-label {
            font-family: 'Oswald', sans-serif;
            font-size: 0.7rem; letter-spacing: 2px;
            color: var(--red); text-transform: uppercase;
            display: block; margin-bottom: 5px;
        }

        .contact-list .info-value { font-size: 0.88rem; color: var(--gray); line-height: 1.65; }

        .login-cta-card {
            background: #0f0608;
            border: 1px solid rgba(200,16,46,0.25);
            padding: 55px 45px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-cta-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
            background: var(--red);
        }

        .login-cta-card::after {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(200,16,46,0.08), transparent 70%);
            pointer-events: none;
        }

        .login-cta-card .cta-icon {
            font-size: 2.8rem;
            color: var(--red);
            margin-bottom: 20px;
        }

        .login-cta-card h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 5px;
            color: var(--cream);
            margin-bottom: 14px;
        }

        .login-cta-card p {
            font-size: 0.88rem;
            color: var(--gray);
            line-height: 1.85;
            margin-bottom: 35px;
        }

        .btn-login-cta {
            font-family: 'Oswald', sans-serif;
            font-size: 0.88rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 18px 50px;
            background: var(--red);
            color: #fff;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .btn-login-cta:hover {
            background: var(--red2);
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(200,16,46,0.5);
        }

        /* ── FOOTER ── */
        footer {
            background: #050505;
            border-top: 1px solid rgba(200,16,46,0.15);
            padding: 55px 0 30px;
        }

        .footer-inner { max-width: 1200px; margin: 0 auto; padding: 0 30px; }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .footer-brand-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.2rem;
            letter-spacing: 7px;
            color: var(--cream);
        }

        .footer-brand-name span { color: var(--red); }

        .footer-brand-tag {
            font-family: 'Oswald', sans-serif;
            font-size: 0.65rem;
            letter-spacing: 4px;
            color: rgba(153,153,153,0.7);
            text-transform: uppercase;
            margin-top: 4px;
        }

        .footer-nav { display: flex; gap: 28px; list-style: none; }

        .footer-nav a {
            font-family: 'Oswald', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-nav a:hover { color: var(--red); }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-copy { font-size: 0.78rem; color: rgba(153,153,153,0.4); }

        .footer-ig a {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.78rem; color: var(--gray);
            text-decoration: none; transition: color 0.3s;
        }

        .footer-ig a:hover { color: var(--red); }

        /* ── REVEAL ANIMATION ── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ── MOBILE NAV ── */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(8,8,8,0.98);
            z-index: 999;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 40px;
        }

        .mobile-menu.open { display: flex; }

        .mobile-menu a {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: var(--cream);
            text-decoration: none;
            transition: color 0.3s;
        }

        .mobile-menu a:hover { color: var(--red); }

        .mobile-close {
            position: absolute;
            top: 28px; right: 30px;
            background: none; border: none;
            color: var(--cream); font-size: 1.4rem; cursor: pointer;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .exp-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .nav-links, .btn-login-nav { display: none; }
            .hamburger { display: flex; }
            .about-grid, .vibe-inner, .contact-grid { grid-template-columns: 1fr; gap: 50px; }
            .about-visual { order: -1; }
            .stats-inner { grid-template-columns: repeat(2, 1fr); }
            .stat-item { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.15); }
            .stat-item:nth-child(2n), .stat-item:last-child { border-bottom: none; }
            .exp-grid { grid-template-columns: 1fr; }
            .footer-top { flex-direction: column; gap: 30px; text-align: center; }
            .footer-bottom { flex-direction: column; gap: 15px; text-align: center; }
            .footer-nav { flex-wrap: wrap; justify-content: center; }
        }

        @media (max-width: 480px) {
            .hero-btns { flex-direction: column; align-items: center; }
            .vibe-cards { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav id="navbar">
        <div class="nav-inner">
            <a href="#" class="nav-brand">
                <div class="nav-brand-main">PAN<span>HEAD</span></div>
                <div class="nav-brand-sub">Bar &amp; Club · Palembang</div>
            </a>
            <ul class="nav-links">
                <li><a href="#about">Tentang</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#vibe">Venue</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
            <a href="{{ route('login') }}" class="btn-login-nav">
                <i class="fas fa-sign-in-alt"></i> Dashboard
            </a>
            <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
        <a href="#about" onclick="closeMobile()">Tentang</a>
        <a href="#experience" onclick="closeMobile()">Experience</a>
        <a href="#vibe" onclick="closeMobile()">Venue</a>
        <a href="#contact" onclick="closeMobile()">Kontak</a>
        <a href="{{ route('login') }}" style="color:var(--red)">Dashboard</a>
    </div>

    <!-- HERO -->
    <section id="hero">
        <div class="light-ray"></div>
        <div class="light-ray"></div>
        <div class="light-ray"></div>
        <div class="light-ray"></div>
        <div class="hero-bg-text">PANHEAD</div>

        <div class="hero-content">
            <p class="hero-eyebrow">Palembang &bull; Sumatera Selatan</p>
            <h1 class="hero-title">PAN<span class="red">HEAD</span></h1>
            <p class="hero-subtitle">Bar &nbsp;&bull;&nbsp; Club &nbsp;&bull;&nbsp; Live Entertainment</p>
            <p class="hero-desc">
                Venue malam terbaik di Palembang. Musik yang membakar, suasana yang intens,
                dan momen yang tak terlupakan — setiap malam ada ceritanya sendiri.
            </p>
            <div class="hero-btns">
                <a href="{{ route('login') }}" class="btn-primary">
                    <i class="fas fa-tachometer-alt"></i> Login Dashboard
                </a>
                <a href="#about" class="btn-secondary">
                    <i class="fas fa-arrow-down"></i> Selengkapnya
                </a>
            </div>
        </div>

        <div class="hero-scroll">
            <span>Scroll</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- STATS BAR -->
    <div id="stats">
        <div class="stats-inner">
            <div class="stat-item">
                <span class="stat-number">2020</span>
                <span class="stat-label">Est.</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">19rb+</span>
                <span class="stat-label">Pengikut Instagram</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">402</span>
                <span class="stat-label">Kiriman Konten</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">NEW</span>
                <span class="stat-label">Venue &amp; Atmosphere</span>
            </div>
        </div>
    </div>

    <!-- ABOUT -->
    <section id="about">
        <div class="section-inner">
            <div class="about-grid">
                <div class="about-visual reveal">
                    <div class="about-frame">
                        <div class="about-frame-logo">
                            <i class="fas fa-martini-glass"></i>
                        </div>
                        <div class="about-frame-name">PANHEAD</div>
                        <div class="about-frame-cat">Bar &amp; Club · Palembang</div>
                        <div class="about-frame-loc">
                            <i class="fas fa-map-marker-alt"></i>
                            Jl. KH Ahmad Dahlan, Palembang
                        </div>
                    </div>
                </div>

                <div class="about-text">
                    <span class="section-eyebrow">Tentang Kami</span>
                    <h2 class="section-title">New Venue,<br><span class="red">New Atmosphere</span></h2>
                    <div class="section-divider"></div>
                    <p>
                        <strong style="color:var(--cream)">Panhead</strong> hadir kembali dengan venue baru dan atmosfer yang lebih segar.
                        Sejak berdiri pada 2020, kami terus berkembang menjadi salah satu destinasi
                        hiburan malam terkemuka di Palembang.
                    </p>
                    <p>
                        Dengan penampil DJ terbaik, live performance eksklusif, dan suasana yang dirancang
                        untuk membuat setiap malam terasa luar biasa — Panhead adalah tempat di mana
                        kenangan diciptakan.
                    </p>
                    <ul class="about-list">
                        <li>
                            <div class="check"><i class="fas fa-check"></i></div>
                            Venue baru dengan desain interior premium
                        </li>
                        <li>
                            <div class="check"><i class="fas fa-check"></i></div>
                            DJ &amp; live performer setiap malam
                        </li>
                        <li>
                            <div class="check"><i class="fas fa-check"></i></div>
                            Bar dengan pilihan minuman lengkap
                        </li>
                        <li>
                            <div class="check"><i class="fas fa-check"></i></div>
                            VIP area &amp; private table reservasi
                        </li>
                        <li>
                            <div class="check"><i class="fas fa-check"></i></div>
                            Event &amp; private party tersedia
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- EXPERIENCE -->
    <section id="experience">
        <div class="section-inner">
            <div style="text-align:center" class="reveal">
                <span class="section-eyebrow">Experience</span>
                <h2 class="section-title">Apa yang Menanti<br><span class="red">di Sini</span></h2>
                <div class="section-divider" style="margin: 0 auto 15px;"></div>
                <p style="color:var(--gray);font-size:0.88rem;max-width:480px;margin:0 auto;line-height:1.85">
                    Setiap malam di Panhead adalah pengalaman yang berbeda
                </p>
            </div>

            <div class="exp-grid">
                <div class="exp-card reveal">
                    <div class="exp-number">01</div>
                    <div class="exp-icon"><i class="fas fa-headphones"></i></div>
                    <h3 class="exp-title">DJ & Live Music</h3>
                    <p class="exp-desc">
                        Lineup DJ terbaik dan live performer eksklusif tampil setiap malam.
                        Dari EDM, R&B, hingga pop hits — semua ada untuk membuat lantai dansa
                        terus bergerak.
                    </p>
                </div>

                <div class="exp-card reveal">
                    <div class="exp-number">02</div>
                    <div class="exp-icon"><i class="fas fa-martini-glass"></i></div>
                    <h3 class="exp-title">Premium Bar</h3>
                    <p class="exp-desc">
                        Bar kami menyajikan ratusan pilihan minuman — cocktail signature,
                        mocktail kreatif, dan berbagai pilihan minuman premium untuk
                        setiap selera.
                    </p>
                </div>

                <div class="exp-card reveal">
                    <div class="exp-number">03</div>
                    <div class="exp-icon"><i class="fas fa-star"></i></div>
                    <h3 class="exp-title">VIP Experience</h3>
                    <p class="exp-desc">
                        Nikmati layanan VIP dengan private table, bottle service, dan
                        akses prioritas. Tersedia untuk grup, celebrasi ulang tahun,
                        dan acara khusus.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- VENUE VIBE -->
    <section id="vibe">
        <div class="section-inner">
            <div class="vibe-inner">
                <div class="vibe-text">
                    <span class="section-eyebrow reveal">Venue</span>
                    <h2 class="section-title reveal">Suasana yang<br><span class="red">Tak Tertandingi</span></h2>
                    <div class="section-divider reveal"></div>
                    <p class="reveal">
                        Interior baru Panhead dirancang dengan sistem pencahayaan premium,
                        sound system kelas dunia, dan layout yang memaksimalkan energi
                        setiap malam.
                    </p>
                    <p class="reveal">
                        Buka setiap hari, Panhead siap menjadi latar terbaik untuk momen
                        bersama teman, kolega, dan orang-orang terdekat Anda.
                    </p>
                    <div class="hours-badge reveal">
                        <i class="fas fa-clock"></i>
                        <span>Buka Setiap Hari &mdash; Malam hingga Dini Hari</span>
                    </div>
                </div>

                <div class="vibe-cards reveal">
                    <div class="vibe-card">
                        <i class="fas fa-volume-up"></i>
                        <span>Sound System</span>
                    </div>
                    <div class="vibe-card">
                        <i class="fas fa-lightbulb"></i>
                        <span>Stage Lighting</span>
                    </div>
                    <div class="vibe-card">
                        <i class="fas fa-couch"></i>
                        <span>VIP Lounge</span>
                    </div>
                    <div class="vibe-card">
                        <i class="fas fa-camera"></i>
                        <span>Photo Spot</span>
                    </div>
                    <div class="vibe-card">
                        <i class="fas fa-glass-cheers"></i>
                        <span>Full Bar</span>
                    </div>
                    <div class="vibe-card">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure &amp; Safe</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
        <div class="section-inner">
            <div class="contact-grid">
                <div>
                    <span class="section-eyebrow reveal">Temukan Kami</span>
                    <h2 class="section-title reveal">Informasi<br><span class="red">Kontak</span></h2>
                    <div class="section-divider reveal"></div>

                    <ul class="contact-list">
                        <li class="reveal">
                            <div class="icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <span class="info-label">Alamat</span>
                                <span class="info-value">Jl. KH Ahmad Dahlan, Palembang,<br>Sumatera Selatan</span>
                            </div>
                        </li>
                        <li class="reveal">
                            <div class="icon-wrap"><i class="fab fa-instagram"></i></div>
                            <div>
                                <span class="info-label">Instagram</span>
                                <span class="info-value">@panhead.plg</span>
                            </div>
                        </li>
                        <li class="reveal">
                            <div class="icon-wrap"><i class="fas fa-calendar-alt"></i></div>
                            <div>
                                <span class="info-label">New Venue Opening</span>
                                <span class="info-value">Jumat, 21 November 2025 — Venue &amp; Atmosphere Baru</span>
                            </div>
                        </li>
                        <li class="reveal">
                            <div class="icon-wrap"><i class="fas fa-building"></i></div>
                            <div>
                                <span class="info-label">Perusahaan</span>
                                <span class="info-value">PT. Pilar Indo Utama</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="login-cta-card reveal">
                    <div class="cta-icon"><i class="fas fa-lock"></i></div>
                    <h3>Dashboard</h3>
                    <p>
                        Akses sistem manajemen data pelanggan Panhead. Tersedia untuk
                        Admin dan Manager yang telah terdaftar dalam sistem.
                    </p>
                    <a href="{{ route('login') }}" class="btn-login-cta">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-top">
                <div>
                    <div class="footer-brand-name">PAN<span>HEAD</span></div>
                    <div class="footer-brand-tag">Bar &amp; Club &bull; Palembang</div>
                </div>
                <ul class="footer-nav">
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#experience">Experience</a></li>
                    <li><a href="#vibe">Venue</a></li>
                    <li><a href="#contact">Kontak</a></li>
                    <li><a href="{{ route('login') }}">Dashboard</a></li>
                </ul>
            </div>
            <div class="footer-bottom">
                <p class="footer-copy">&copy; {{ date('Y') }} PT. Pilar Indo Utama (Panhead). All rights reserved.</p>
                <div class="footer-ig">
                    <a href="https://www.instagram.com/panhead.plg/" target="_blank" rel="noopener">
                        <i class="fab fa-instagram"></i> @panhead.plg
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function () {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
        });

        document.getElementById('hamburgerBtn').addEventListener('click', function () {
            document.getElementById('mobileMenu').classList.add('open');
        });

        document.getElementById('mobileClose').addEventListener('click', function () {
            document.getElementById('mobileMenu').classList.remove('open');
        });

        function closeMobile() {
            document.getElementById('mobileMenu').classList.remove('open');
        }

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) e.target.classList.add('visible');
            });
        }, { threshold: 0.13 });

        document.querySelectorAll('.reveal').forEach(function (el) { observer.observe(el); });

        document.querySelectorAll('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                e.preventDefault();
                const t = document.querySelector(href);
                if (t) t.scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>

</body>
</html>
