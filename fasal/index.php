<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasal — Fresh from Farm to Table</title>
    <meta name="description" content="Buy fresh crops directly from farmers at fair prices.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --forest: #1a3a2a;
            --forest-mid: #2d5a3d;
            --forest-light: #4a7c59;
            --cream: #faf6ee;
            --warm: #f5ead6;
            --gold: #c9923a;
            --gold-light: #e8b86d;
            --rust: #b5541a;
            --sage: #8aab7a;
            --text-dark: #1a1a1a;
            --text-mid: #4a4a4a;
            --text-light: #7a7a7a;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--cream);
            color: var(--text-dark);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 1.2rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s ease;
            background: transparent !important;
            box-shadow: none !important;
        }
        .navbar.scrolled {
            background: rgba(26, 58, 42, 0.96);
            backdrop-filter: blur(12px);
            padding: 0.8rem 5%;
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
        }
        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--cream);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: -0.02em;
        }
        .nav-logo .leaf { font-size: 1.4rem; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        .nav-links a {
            color: rgba(250, 246, 238, 0.85);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.03em;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--gold-light); }
        .nav-btn {
            background: var(--gold);
            color: var(--forest) !important;
            padding: 0.55rem 1.4rem;
            border-radius: 50px;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        .nav-btn:hover {
            background: var(--gold-light) !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(201, 146, 58, 0.4);
        }
        .nav-btn-outline {
            border: 1.5px solid rgba(250, 246, 238, 0.5);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            transition: all 0.3s !important;
        }
        .nav-btn-outline:hover {
            border-color: var(--gold-light) !important;
            color: var(--gold-light) !important;
        }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            background: var(--forest);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        /* Animated grain texture */
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.08'/%3E%3C/svg%3E");
            opacity: 0.4;
            z-index: 1;
            pointer-events: none;
        }

        /* Decorative circles */
        .hero-orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .orb-1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(74, 124, 89, 0.35) 0%, transparent 70%);
            top: -100px; right: -100px;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(201, 146, 58, 0.15) 0%, transparent 70%);
            bottom: 50px; left: 10%;
        }
        .orb-3 {
            width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(138, 171, 122, 0.2) 0%, transparent 70%);
            top: 30%; right: 25%;
        }

        /* Floating particles */
        .particles {
            position: absolute;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }
        .particle {
            position: absolute;
            width: 3px; height: 3px;
            background: var(--sage);
            border-radius: 50%;
            opacity: 0;
            animation: floatUp var(--dur, 8s) var(--delay, 0s) infinite ease-out;
        }
        @keyframes floatUp {
            0% { transform: translateY(100vh) translateX(0); opacity: 0; }
            10% { opacity: 0.6; }
            90% { opacity: 0.3; }
            100% { transform: translateY(-100px) translateX(var(--drift, 30px)); opacity: 0; }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            padding: 0 5%;
            max-width: 1300px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            padding-top: 80px;
        }

        .hero-left { }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(201, 146, 58, 0.15);
            border: 1px solid rgba(201, 146, 58, 0.3);
            color: var(--gold-light);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 1.8rem;
            opacity: 0;
            animation: fadeUp 0.8s 0.2s forwards;
        }
        .hero-eyebrow::before { content: '✦'; font-size: 0.6rem; }

        .hero-h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 5.5vw, 5.5rem);
            font-weight: 900;
            line-height: 1.05;
            color: var(--cream);
            letter-spacing: -0.03em;
            margin-bottom: 1.5rem;
            opacity: 0;
            animation: fadeUp 0.8s 0.4s forwards;
        }
        .hero-h1 em {
            font-style: italic;
            color: var(--gold-light);
        }

        .hero-sub {
            color: rgba(250, 246, 238, 0.65);
            font-size: 1.1rem;
            line-height: 1.7;
            max-width: 480px;
            margin-bottom: 2.5rem;
            font-weight: 300;
            opacity: 0;
            animation: fadeUp 0.8s 0.6s forwards;
        }

        .hero-ctas {
            display: flex;
            gap: 1rem;
            align-items: center;
            opacity: 0;
            animation: fadeUp 0.8s 0.8s forwards;
        }
        .cta-primary {
            background: var(--gold);
            color: var(--forest);
            padding: 0.9rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(201, 146, 58, 0.35);
        }
        .cta-primary:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(201, 146, 58, 0.5);
        }
        .cta-primary .arrow { transition: transform 0.3s; }
        .cta-primary:hover .arrow { transform: translateX(4px); }

        .cta-secondary {
            color: rgba(250, 246, 238, 0.7);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-bottom: 1px solid rgba(250, 246, 238, 0.3);
            padding-bottom: 2px;
            transition: all 0.3s;
        }
        .cta-secondary:hover {
            color: var(--gold-light);
            border-color: var(--gold-light);
        }

        /* Hero Stats */
        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 3.5rem;
            padding-top: 2.5rem;
            border-top: 1px solid rgba(250, 246, 238, 0.1);
            opacity: 0;
            animation: fadeUp 0.8s 1s forwards;
        }
        .stat-item { }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--cream);
            line-height: 1;
        }
        .stat-label {
            font-size: 0.78rem;
            color: rgba(250, 246, 238, 0.5);
            margin-top: 0.3rem;
            letter-spacing: 0.05em;
        }

        /* Hero Right - Visual */
        .hero-right {
            position: relative;
            height: 580px;
            opacity: 0;
            animation: fadeIn 1.2s 0.5s forwards;
        }

        .hero-img-frame {
            position: absolute;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }
        .frame-main {
            width: 340px; height: 420px;
            top: 40px; left: 50px;
            background: linear-gradient(145deg, #2d5a3d, #4a7c59);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            animation: float1 6s ease-in-out infinite;
        }
        .frame-accent {
            width: 200px; height: 220px;
            bottom: 20px; right: 20px;
            background: linear-gradient(145deg, #c9923a, #e8b86d);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            animation: float2 5s ease-in-out 1s infinite;
        }
        .frame-small {
            width: 140px; height: 140px;
            top: 0; right: 80px;
            background: linear-gradient(145deg, #8aab7a, #4a7c59);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            border-radius: 50%;
            animation: float3 7s ease-in-out 0.5s infinite;
        }

        /* Floating crop badge */
        .crop-badge {
            position: absolute;
            background: rgba(250, 246, 238, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 0.8rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 10;
        }
        .badge-1 {
            top: 30px; left: 0;
            animation: float2 4s ease-in-out 0.3s infinite;
        }
        .badge-2 {
            bottom: 80px; left: 30px;
            animation: float1 5s ease-in-out 1.5s infinite;
        }
        .badge-emoji { font-size: 1.8rem; }
        .badge-text { }
        .badge-name { font-size: 0.75rem; color: var(--text-mid); font-weight: 500; }
        .badge-price { font-size: 1rem; font-weight: 700; color: var(--forest); }
        .badge-tag {
            font-size: 0.65rem;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        @keyframes float1 {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        @keyframes float2 {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(1deg); }
        }
        @keyframes float3 {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.03); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ── MARQUEE STRIP ── */
        .marquee-strip {
            background: var(--gold);
            padding: 0.8rem 0;
            overflow: hidden;
            white-space: nowrap;
        }
        .marquee-track {
            display: inline-flex;
            gap: 0;
            animation: marquee 20s linear infinite;
        }
        .marquee-item {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0 2rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--forest);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .marquee-dot { color: var(--forest-mid); font-size: 1.2rem; }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ── HOW IT WORKS ── */
        .how-section {
            padding: 8rem 5%;
            background: var(--cream);
            position: relative;
        }
        .how-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .section-label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 700;
            color: var(--forest);
            line-height: 1.15;
            letter-spacing: -0.02em;
        }
        .section-title em {
            font-style: italic;
            color: var(--gold);
        }

        .how-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3rem;
            margin-top: 5rem;
        }
        .how-card {
            position: relative;
            padding: 2.5rem;
            background: white;
            border-radius: 24px;
            border: 1px solid rgba(26, 58, 42, 0.08);
            box-shadow: 0 4px 20px rgba(26, 58, 42, 0.04);
            transition: all 0.4s ease;
            overflow: hidden;
        }
        .how-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(74, 124, 89, 0.03), transparent);
            opacity: 0;
            transition: opacity 0.4s;
        }
        .how-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(26, 58, 42, 0.12);
            border-color: rgba(74, 124, 89, 0.2);
        }
        .how-card:hover::before { opacity: 1; }

        .how-num {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 900;
            color: rgba(26, 58, 42, 0.06);
            position: absolute;
            top: 1rem; right: 1.5rem;
            line-height: 1;
        }
        .how-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--forest-light), var(--forest-mid));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(26, 58, 42, 0.2);
        }
        .how-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--forest);
            margin-bottom: 0.8rem;
        }
        .how-desc {
            color: var(--text-light);
            font-size: 0.92rem;
            line-height: 1.7;
        }

        /* ── FEATURES BENTO ── */
        .features-section {
            padding: 6rem 5%;
            background: var(--forest);
            position: relative;
            overflow: hidden;
        }
        .features-section::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0; right: 0;
            height: 80px;
            background: var(--cream);
            clip-path: ellipse(55% 100% at 50% 100%);
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            grid-template-rows: repeat(2, 240px);
            gap: 1.5rem;
            margin-top: 4rem;
        }

        .bento-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            backdrop-filter: blur(4px);
        }
        .bento-card:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(201, 146, 58, 0.3);
            transform: translateY(-4px);
        }

        .bento-1 { grid-column: span 5; }
        .bento-2 { grid-column: span 3; }
        .bento-3 { grid-column: span 4; }
        .bento-4 { grid-column: span 3; }
        .bento-5 { grid-column: span 5; }
        .bento-6 { grid-column: span 4; }

        .bento-bg-emoji {
            position: absolute;
            top: 1.2rem; right: 1.5rem;
            font-size: 3.5rem;
            opacity: 0.3;
        }
        .bento-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--gold-light);
            margin-bottom: 0.6rem;
        }
        .bento-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--cream);
            line-height: 1.2;
        }
        .bento-desc {
            color: rgba(250, 246, 238, 0.5);
            font-size: 0.82rem;
            margin-top: 0.5rem;
            line-height: 1.6;
        }

        .bento-highlight {
            background: linear-gradient(135deg, rgba(201, 146, 58, 0.25), rgba(201, 146, 58, 0.08));
            border-color: rgba(201, 146, 58, 0.25);
        }

        /* ── TESTIMONIALS ── */
        .testimonials-section {
            padding: 8rem 5%;
            background: var(--warm);
        }
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 4rem;
        }
        .testimonial-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid rgba(26,58,42,0.06);
            transition: all 0.3s ease;
        }
        .testimonial-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 50px rgba(26,58,42,0.1);
        }
        .quote-mark {
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            color: var(--gold-light);
            line-height: 0.5;
            margin-bottom: 1.5rem;
            display: block;
        }
        .testimonial-text {
            color: var(--text-mid);
            font-size: 0.95rem;
            line-height: 1.75;
            font-weight: 300;
            font-style: italic;
            margin-bottom: 2rem;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .author-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .avatar-green { background: linear-gradient(135deg, #4a7c59, #2d5a3d); }
        .avatar-gold { background: linear-gradient(135deg, #e8b86d, #c9923a); }
        .avatar-sage { background: linear-gradient(135deg, #8aab7a, #4a7c59); }
        .author-name { font-weight: 600; font-size: 0.9rem; color: var(--text-dark); }
        .author-role { font-size: 0.78rem; color: var(--text-light); }

        /* ── CTA SECTION ── */
        .cta-section {
            padding: 8rem 5%;
            background: var(--forest);
            position: relative;
            text-align: center;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(201, 146, 58, 0.15) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }
        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            color: var(--cream);
            line-height: 1.1;
            letter-spacing: -0.03em;
            max-width: 700px;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 1;
        }
        .cta-title em { color: var(--gold-light); font-style: italic; }
        .cta-sub {
            color: rgba(250,246,238,0.6);
            font-size: 1rem;
            max-width: 480px;
            margin: 0 auto 3rem;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        /* ── FOOTER ── */
        .footer {
            background: #0f2318;
            padding: 3rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--cream);
            text-decoration: none;
        }
        .footer-text {
            color: rgba(250,246,238,0.35);
            font-size: 0.8rem;
        }
        .footer-links {
            display: flex;
            gap: 1.5rem;
        }
        .footer-links a {
            color: rgba(250,246,238,0.4);
            text-decoration: none;
            font-size: 0.82rem;
            transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--gold-light); }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }

        @media (max-width: 1024px) {
            .hero-content { grid-template-columns: 1fr; }
            .hero-right { display: none; }
            .how-grid { grid-template-columns: 1fr; }
            .bento-grid { grid-template-columns: 1fr 1fr; grid-template-rows: auto; }
            .bento-1, .bento-2, .bento-3, .bento-4, .bento-5, .bento-6 { grid-column: span 1; }
            .testimonials-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <a href="index.php" class="nav-logo">
        <span class="leaf">🌾</span> Fasal
    </a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="marketplace.php">Marketplace</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] === 'farmer'): ?>
                <a href="dashboard.php" class="nav-btn-outline">Dashboard</a>
            <?php endif; ?>
            <a href="includes/auth_handler.php?action=logout" class="nav-btn-outline">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="nav-btn">Get Started →</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-orb orb-1"></div>
    <div class="hero-orb orb-2"></div>
    <div class="hero-orb orb-3"></div>

    <!-- Particles -->
    <div class="particles" id="particles"></div>

    <div class="hero-content">
        <div class="hero-left">
            <div class="hero-eyebrow">India's Direct Farm Network</div>
            <h1 class="hero-h1">
                Fresh from<br>
                <em>Farm</em> to<br>
                Your Table
            </h1>
            <p class="hero-sub">
                Eliminate middlemen. Connect directly with local farmers and buy the freshest fruits, vegetables and grains at prices that are fair for everyone.
            </p>
            <div class="hero-ctas">
                <a href="marketplace.php" class="cta-primary">
                    Browse Crops <span class="arrow">→</span>
                </a>
                <a href="register.php" class="cta-secondary">
                    Join as Farmer ↗
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-num">500+</div>
                    <div class="stat-label">Active Farmers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">12K+</div>
                    <div class="stat-label">Orders Fulfilled</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">40%</div>
                    <div class="stat-label">Better Prices</div>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <div class="hero-img-frame frame-main">🥦</div>
            <div class="hero-img-frame frame-accent">🥭</div>
            <div class="hero-img-frame frame-small">🌽</div>

            <div class="crop-badge badge-1">
                <span class="badge-emoji">🍅</span>
                <div class="badge-text">
                    <div class="badge-name">Fresh Tomatoes</div>
                    <div class="badge-price">₹30/kg</div>
                </div>
                <span class="badge-tag">FRESH</span>
            </div>

            <div class="crop-badge badge-2">
                <span class="badge-emoji">🧅</span>
                <div class="badge-text">
                    <div class="badge-name">Onions</div>
                    <div class="badge-price">₹25/kg</div>
                </div>
                <span class="badge-tag">LOCAL</span>
            </div>
        </div>
    </div>
</section>

<!-- MARQUEE -->
<div class="marquee-strip">
    <div class="marquee-track">
        <?php
        $items = ['🍅 Tomatoes', '🥭 Mangoes', '🧅 Onions', '🥕 Carrots', '🌾 Basmati Rice', '🥦 Broccoli', '🌽 Corn', '🫚 Groundnuts', '🍋 Lemons', '🫑 Capsicum'];
        $text = '';
        foreach(array_merge($items, $items) as $item) {
            $text .= "<span class='marquee-item'>$item <span class='marquee-dot'>✦</span></span>";
        }
        echo $text . $text; // duplicate for seamless loop
        ?>
    </div>
</div>

<!-- HOW IT WORKS -->
<section class="how-section">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="reveal">
            <p class="section-label">How it works</p>
            <h2 class="section-title">Three simple steps to<br><em>fresh produce</em></h2>
        </div>

        <div class="how-grid">
            <div class="how-card reveal reveal-delay-1">
                <span class="how-num">01</span>
                <div class="how-icon">🔍</div>
                <h3 class="how-title">Browse & Discover</h3>
                <p class="how-desc">Explore hundreds of fresh crops listed directly by verified local farmers. Filter by category, location, or sale type.</p>
            </div>
            <div class="how-card reveal reveal-delay-2">
                <span class="how-num">02</span>
                <div class="how-icon">🛒</div>
                <h3 class="how-title">Order Directly</h3>
                <p class="how-desc">Add to cart and place your order directly with the farmer. No middlemen, no markups — just honest pricing.</p>
            </div>
            <div class="how-card reveal reveal-delay-3">
                <span class="how-num">03</span>
                <div class="how-icon">🚜</div>
                <h3 class="how-title">Receive Fresh</h3>
                <p class="how-desc">Get farm-fresh produce delivered to you. Know exactly who grew your food and where it came from.</p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES BENTO -->
<section class="features-section">
    <div style="max-width: 1200px; margin: 0 auto; position: relative; z-index: 1;">
        <div class="reveal">
            <p class="section-label" style="color: var(--gold-light);">Why Fasal</p>
            <h2 class="section-title" style="color: var(--cream);">Built for <em>Indian farmers</em><br>and conscious buyers</h2>
        </div>

        <div class="bento-grid">
            <div class="bento-card bento-1 bento-highlight reveal">
                <span class="bento-bg-emoji">💰</span>
                <p class="bento-label">Fair Trade</p>
                <h3 class="bento-title">Better prices for farmers, lower for you</h3>
                <p class="bento-desc">No middlemen means 30–40% better margins all around.</p>
            </div>
            <div class="bento-card bento-2 reveal reveal-delay-1">
                <span class="bento-bg-emoji">⚡</span>
                <p class="bento-label">Urgent Sales</p>
                <h3 class="bento-title">Save food, save money</h3>
                <p class="bento-desc">Heavy discounts on crops at risk of spoilage.</p>
            </div>
            <div class="bento-card bento-3 reveal reveal-delay-2">
                <span class="bento-bg-emoji">🌍</span>
                <p class="bento-label">Multi-language</p>
                <h3 class="bento-title">Hindi, Kannada, Telugu, Tamil & more</h3>
                <p class="bento-desc">Every farmer can use FarmDirect in their own language.</p>
            </div>
            <div class="bento-card bento-4 reveal reveal-delay-1">
                <span class="bento-bg-emoji">🏭</span>
                <p class="bento-label">Wholesale</p>
                <h3 class="bento-title">Bulk orders for shopkeepers</h3>
                <p class="bento-desc">Dedicated wholesale mode with minimum quantity orders.</p>
            </div>
            <div class="bento-card bento-5 bento-highlight reveal reveal-delay-2">
                <span class="bento-bg-emoji">📊</span>
                <p class="bento-label">Smart Pricing</p>
                <h3 class="bento-title">AI-suggested prices for your harvest</h3>
                <p class="bento-desc">Know the fair market rate instantly based on your crop type, quantity, and urgency.</p>
            </div>
            <div class="bento-card bento-6 reveal reveal-delay-3">
                <span class="bento-bg-emoji">🔒</span>
                <p class="bento-label">Verified</p>
                <h3 class="bento-title">Trusted farmers, transparent origins</h3>
                <p class="bento-desc">Know your farmer, their rating, and exact location.</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="reveal" style="text-align: center;">
            <p class="section-label">Stories from the field</p>
            <h2 class="section-title">Farmers & buyers<br>love <em>Fasal</em></h2>
        </div>

        <div class="testimonials-grid">
            <div class="testimonial-card reveal reveal-delay-1">
                <span class="quote-mark">"</span>
                <p class="testimonial-text">I used to sell through agents and barely made enough. Now I list my tomatoes directly and earn 35% more on every kilogram.</p>
                <div class="testimonial-author">
                    <div class="author-avatar avatar-green">👨‍🌾</div>
                    <div>
                        <div class="author-name">Raju Patel</div>
                        <div class="author-role">Tomato farmer, Karnataka</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal reveal-delay-2">
                <span class="quote-mark">"</span>
                <p class="testimonial-text">As a restaurant owner, the wholesale mode is a game changer. Fresh vegetables at bulk prices, straight from the farm.</p>
                <div class="testimonial-author">
                    <div class="author-avatar avatar-gold">👩‍🍳</div>
                    <div>
                        <div class="author-name">Priya Sharma</div>
                        <div class="author-role">Restaurant owner, Bengaluru</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal reveal-delay-3">
                <span class="quote-mark">"</span>
                <p class="testimonial-text">The Kannada interface helped my father who can't read English. He now lists his own crops without any help from me!</p>
                <div class="testimonial-author">
                    <div class="author-avatar avatar-sage">👦</div>
                    <div>
                        <div class="author-name">Arun Kumar</div>
                        <div class="author-role">Farmer's son, Mysuru</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <h2 class="cta-title">Ready to grow <em>together?</em></h2>
    <p class="cta-sub">Join thousands of farmers and buyers who are already making agriculture fairer for everyone.</p>
    <div class="cta-buttons">
        <a href="marketplace.php" class="cta-primary" style="font-size: 1rem; padding: 1rem 2.2rem;">
            Browse Marketplace <span class="arrow">→</span>
        </a>
        <a href="register.php" style="
            background: rgba(250,246,238,0.1);
            color: var(--cream);
            border: 1.5px solid rgba(250,246,238,0.25);
            padding: 1rem 2.2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        " onmouseover="this.style.background='rgba(250,246,238,0.18)'" onmouseout="this.style.background='rgba(250,246,238,0.1)'">
            Join as Farmer
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <a href="index.php" class="footer-logo">🌾 Fasal</a>
    <div class="footer-links">
        <a href="marketplace.php">Marketplace</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </div>
    <p class="footer-text">© 2025 Fasal. Fresh, fair, direct.</p>
</footer>

<script>
// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
});

// Generate floating particles
const particlesContainer = document.getElementById('particles');
const particleCount = 25;
for (let i = 0; i < particleCount; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.left = Math.random() * 100 + '%';
    p.style.setProperty('--dur', (6 + Math.random() * 10) + 's');
    p.style.setProperty('--delay', (Math.random() * 8) + 's');
    p.style.setProperty('--drift', (Math.random() * 80 - 40) + 'px');
    p.style.width = p.style.height = (2 + Math.random() * 3) + 'px';
    particlesContainer.appendChild(p);
}

// Scroll reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>