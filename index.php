<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Nova Pasta - Compose ta Pasta</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* ... (le CSS est strictement identique à l'original) ... */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --ease-lux: cubic-bezier(0.16, 1, 0.3, 1);
      --ease-soft: cubic-bezier(0.22, 0.61, 0.36, 1);
      --dur-slow: 1.1s;
      --dur-med: 0.7s;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #fefaf5;
      color: #2c2418;
      scroll-behavior: smooth;
    }

    h1, h2, h3, .logo, .hero-title {
      font-family: 'Playfair Display', serif;
    }

    /* ── SCROLL REVEAL (générique, élégant et fluide) ── */
    .reveal {
      opacity: 0;
      transform: translateY(36px);
      transition: opacity var(--dur-slow) var(--ease-lux),
                  transform var(--dur-slow) var(--ease-lux);
      will-change: opacity, transform;
    }
    .reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }
    .reveal-fade {
      opacity: 0;
      transition: opacity 1.3s var(--ease-soft);
    }
    .reveal-fade.is-visible { opacity: 1; }
    .reveal-scale {
      opacity: 0;
      transform: scale(0.94);
      transition: opacity var(--dur-slow) var(--ease-lux),
                  transform var(--dur-slow) var(--ease-lux);
    }
    .reveal-scale.is-visible {
      opacity: 1;
      transform: scale(1);
    }
    .reveal-left {
      opacity: 0;
      transform: translateX(-44px);
      transition: opacity var(--dur-slow) var(--ease-lux),
                  transform var(--dur-slow) var(--ease-lux);
    }
    .reveal-left.is-visible { opacity: 1; transform: translateX(0); }
    .reveal-right {
      opacity: 0;
      transform: translateX(44px);
      transition: opacity var(--dur-slow) var(--ease-lux),
                  transform var(--dur-slow) var(--ease-lux);
    }
    .reveal-right.is-visible { opacity: 1; transform: translateX(0); }

    /* Décalage progressif pour les groupes d'éléments (stagger) */
    .reveal-stagger > * {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.9s var(--ease-lux), transform 0.9s var(--ease-lux);
    }
    .reveal-stagger.is-visible > * {
      opacity: 1;
      transform: translateY(0);
    }
    .reveal-stagger.is-visible > *:nth-child(1) { transition-delay: 0.05s; }
    .reveal-stagger.is-visible > *:nth-child(2) { transition-delay: 0.18s; }
    .reveal-stagger.is-visible > *:nth-child(3) { transition-delay: 0.31s; }
    .reveal-stagger.is-visible > *:nth-child(4) { transition-delay: 0.44s; }
    .reveal-stagger.is-visible > *:nth-child(5) { transition-delay: 0.57s; }
    .reveal-stagger.is-visible > *:nth-child(6) { transition-delay: 0.70s; }
    .reveal-stagger.is-visible > *:nth-child(7) { transition-delay: 0.83s; }

    @media (prefers-reduced-motion: reduce) {
      .reveal, .reveal-fade, .reveal-scale, .reveal-left, .reveal-right,
      .reveal-stagger > * {
        transition: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
    }

    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 32px;
    }

    /* ── HEADER ── */
    header {
      background: #ffffffea;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.04);
      position: sticky;
      top: 0;
      z-index: 100;
      border-bottom: 1px solid #f0e4d4;
    }
    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 0;
      flex-wrap: wrap;
      gap: 14px;
    }
    .logo { font-size: 1.8rem; font-weight: 700; color: #bc6f2c; letter-spacing: -0.5px; }
    .logo span { color: #2c2418; font-weight: 500; }
    .nav-links { display: flex; gap: 2rem; list-style: none; flex-wrap: wrap; }
    .nav-links a { text-decoration: none; font-weight: 500; color: #3e2e21; transition: 0.2s; }
    .nav-links a:hover { color: #bc6f2c; }
    .btn-reserve {
      background: #bc6f2c; color: white !important;
      padding: 8px 20px; border-radius: 40px; transition: 0.2s;
    }
    .btn-reserve:hover { background: #9e581f; }

    /* ── SOCIAL BAR ── */
    .social-bar {
      background: #1a1410;
      padding: 10px 0;
      text-align: center;
    }
    .social-bar-inner {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }
    .social-bar span {
      color: #c4a882;
      font-size: 0.85rem;
      margin-right: 6px;
    }
    .social-link {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 16px;
      border-radius: 30px;
      text-decoration: none;
      font-size: 0.82rem;
      font-weight: 600;
      transition: 0.2s;
      color: white;
    }
    .social-link i { font-size: 1rem; }
    .social-link.fb   { background: #1877F2; }
    .social-link.fb:hover { background: #0f5dc4; }
    .social-link.ig   { background: linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); }
    .social-link.ig:hover { opacity: 0.88; }
    .social-link.sc   { background: #FFFC00; color: #1a1a1a; }
    .social-link.sc:hover { background: #e6e400; }
    .social-link.wa   { background: #25D366; }
    .social-link.wa:hover { background: #1ab853; }
    .social-link.gm   { background: #EA4335; }
    .social-link.gm:hover { background: #c4281c; }

    /* ── HERO ── */
    .hero {
      background: linear-gradient(105deg, #1a0f08 0%, #2e1a0c 50%, #1a0f08 100%);
      padding: 70px 0 80px;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at 60% 50%, rgba(188,111,44,0.15) 0%, transparent 70%);
      animation: heroGlow 9s ease-in-out infinite;
    }
    @keyframes heroGlow {
      0%, 100% { opacity: 0.85; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.06); }
    }
    .hero-grid {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 40px;
      position: relative;
    }
    .hero-content { flex: 1; min-width: 280px; }

    /* Entrée fluide et élégante des éléments du hero, en cascade */
    @keyframes heroRise {
      from { opacity: 0; transform: translateY(26px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .hero-badge,
    .hero-title,
    .hero-subtitle,
    .hero-desc,
    .hero-steps,
    .hero-img {
      opacity: 0;
      animation: heroRise 1.2s var(--ease-lux) forwards;
    }
    .hero-badge   { animation-delay: 0.05s; }
    .hero-title   { animation-delay: 0.22s; }
    .hero-subtitle{ animation-delay: 0.42s; }
    .hero-desc    { animation-delay: 0.58s; }
    .hero-steps   { animation-delay: 0.76s; }
    .hero-img     { animation-delay: 0.5s; }

    .hero-badge {
      display: inline-block;
      background: rgba(188,111,44,0.2);
      border: 1px solid rgba(188,111,44,0.5);
      color: #e8a55a;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 2px;
      padding: 6px 16px;
      border-radius: 30px;
      margin-bottom: 20px;
      text-transform: uppercase;
      transition: background 0.5s var(--ease-soft), border-color 0.5s var(--ease-soft), letter-spacing 0.5s var(--ease-soft);
    }
    .hero-badge:hover {
      background: rgba(188,111,44,0.32);
      border-color: rgba(188,111,44,0.8);
      letter-spacing: 3px;
    }
    .hero-title {
      font-size: 3.2rem;
      font-weight: 600;
      line-height: 1.15;
      color: #f5e8d8;
      margin-bottom: 8px;
      transition: letter-spacing 0.8s var(--ease-soft);
    }
    .hero-title:hover { letter-spacing: 0.4px; }
    .hero-title em { color: #bc6f2c; font-style: italic; display: block; }
    .hero-subtitle {
      font-family: 'Playfair Display';
      font-size: 1.1rem;
      color: #c4a882;
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 24px;
    }
    .hero-desc {
      font-size: 1rem;
      color: #a89070;
      max-width: 460px;
      line-height: 1.6;
      margin-bottom: 30px;
    }
    .hero-steps {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .step-badge {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(188,111,44,0.3);
      border-radius: 14px;
      padding: 10px 16px;
      transition: transform 0.6s var(--ease-lux),
                  background 0.6s var(--ease-soft),
                  border-color 0.6s var(--ease-soft),
                  box-shadow 0.6s var(--ease-soft);
    }
    .step-badge:hover {
      transform: translateY(-6px);
      background: rgba(188,111,44,0.1);
      border-color: rgba(188,111,44,0.55);
      box-shadow: 0 14px 28px -10px rgba(188,111,44,0.35);
    }
    .step-num {
      width: 28px; height: 28px;
      background: #bc6f2c;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.85rem; font-weight: 700; color: white; flex-shrink: 0;
      transition: transform 0.6s var(--ease-lux);
    }
    .step-badge:hover .step-num { transform: scale(1.15) rotate(8deg); }
    .step-text { font-size: 0.82rem; color: #d4b896; line-height: 1.3; }
    .step-text strong { color: #f0d9c0; display: block; font-size: 0.88rem; }
    .hero-img {
      flex: 1; min-width: 280px; max-width: 480px;
      border-radius: 28px;
      overflow: hidden;
      border: 2px solid rgba(188,111,44,0.3);
      transition: border-color 0.6s var(--ease-soft), box-shadow 0.6s var(--ease-soft);
    }
    .hero-img:hover {
      border-color: rgba(188,111,44,0.6);
      box-shadow: 0 24px 50px -16px rgba(188,111,44,0.4);
    }
    .hero-img img {
      width: 100%; height: auto; display: block;
      transition: transform 1.1s var(--ease-lux);
    }
    .hero-img:hover img { transform: scale(1.07); }

    /* ── SECTION BASE ── */
    section { padding: 70px 0; }
    .section-title {
      text-align: center; font-size: 2.5rem;
      font-weight: 600; margin-bottom: 12px;
      position: relative;
      display: inline-block;
      opacity: 0;
      transform: translateY(30px);
      transition: opacity var(--dur-slow) var(--ease-lux),
                  transform var(--dur-slow) var(--ease-lux),
                  letter-spacing 0.8s var(--ease-soft);
    }
    .section-title.is-visible {
      opacity: 1;
      transform: translateY(0);
    }
    .section-title::after {
      content: '';
      position: absolute;
      left: 50%;
      bottom: -10px;
      width: 0;
      height: 2px;
      background: #bc6f2c;
      transform: translateX(-50%);
      transition: width 1s var(--ease-lux) 0.25s;
    }
    .section-title.is-visible::after { width: 64px; }
    .section-title:hover { letter-spacing: 0.5px; }
    .section-sub {
      text-align: center; color: #7f6b58;
      max-width: 650px; margin: 0 auto 50px;
      font-size: 1rem; line-height: 1.6;
      opacity: 0;
      transition: opacity 1.2s var(--ease-soft) 0.15s;
    }
    .section-sub.is-visible { opacity: 1; }

    /* ── MENU SYSTEM ── */
    .menu-wrapper {
      background: #ffffff;
      border-radius: 40px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.06);
      overflow: hidden;
      border: 1px solid #f0e4d8;
    }

    /* Menu header dark */
    .menu-top {
      background: #1a0f08;
      padding: 36px 40px 28px;
      text-align: center;
    }
    .menu-top h2 {
      font-family: 'Playfair Display';
      color: #bc6f2c;
      font-size: 2.6rem;
      font-weight: 700;
      letter-spacing: -0.5px;
      opacity: 0;
      transform: translateY(24px) scale(0.97);
      transition: opacity var(--dur-slow) var(--ease-lux),
                  transform var(--dur-slow) var(--ease-lux),
                  letter-spacing 0.7s var(--ease-soft);
    }
    .menu-top h2.is-visible {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    .menu-top h2:hover { letter-spacing: 0.3px; }
    .menu-top h2 em { color: #f5e8d8; }
    .menu-top .tagline {
      color: #8a6845;
      font-size: 0.8rem;
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-top: 6px;
    }
    .menu-steps {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0;
      margin-top: 28px;
      flex-wrap: wrap;
    }
    .menu-step {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 24px;
      background: rgba(188,111,44,0.1);
      border: 1px solid rgba(188,111,44,0.25);
      border-radius: 12px;
    }
    .menu-step-num {
      width: 32px; height: 32px;
      background: #bc6f2c;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.9rem; font-weight: 700; color: white;
    }
    .menu-step-label { color: #d4b896; font-size: 0.82rem; line-height: 1.3; }
    .menu-step-label strong { color: #f0d9c0; display: block; font-size: 0.9rem; }
    .menu-arrow {
      color: #6b4f2a;
      font-size: 1.4rem;
      margin: 0 10px;
    }

    /* Menu columns */
    .menu-columns {
      display: grid;
      grid-template-columns: 1fr 1.4fr 1fr;
      gap: 0;
    }
    @media (max-width: 900px) {
      .menu-columns { grid-template-columns: 1fr; }
    }

    .menu-col {
      padding: 32px 28px;
      border-right: 1px solid #f0e4d8;
    }
    .menu-col:last-child { border-right: none; }

    .col-title {
      font-family: 'Playfair Display';
      font-size: 1.15rem;
      font-weight: 600;
      color: #2c2418;
      border-bottom: 3px solid #bc6f2c;
      padding-bottom: 10px;
      margin-bottom: 22px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .col-title-num {
      width: 24px; height: 24px;
      background: #bc6f2c;
      border-radius: 50%;
      font-size: 0.75rem; font-weight: 700; color: white;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }

    /* Pâtes list */
    .pasta-list { list-style: none; }
    .pasta-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid #f5eae0;
      cursor: pointer;
      transition: padding 0.5s var(--ease-soft);
    }
    .pasta-item:last-child { border-bottom: none; }
    .pasta-item:hover { padding-left: 6px; }
    .pasta-item:hover .pasta-name { color: #bc6f2c; }
    .pasta-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: #e0c8b0;
      flex-shrink: 0;
      margin-top: 7px;
      transition: background 0.5s var(--ease-soft), transform 0.5s var(--ease-soft);
    }
    .pasta-item:hover .pasta-dot { background: #bc6f2c; transform: scale(1.3); }
    .pasta-name { font-weight: 600; font-size: 0.95rem; color: #2c2418; transition: color 0.4s var(--ease-soft); }
    .pasta-desc { font-size: 0.78rem; color: #9a7f65; margin-top: 3px; line-height: 1.4; }

    /* Sauce cards */
    .sauce-list { display: flex; flex-direction: column; gap: 14px; }
    .sauce-card {
      border-radius: 14px;
      border: 1px solid #f0e4d8;
      overflow: hidden;
      transition: border-color 0.6s var(--ease-soft),
                  box-shadow 0.6s var(--ease-soft),
                  transform 0.6s var(--ease-lux);
    }
    .sauce-card:hover {
      border-color: #bc6f2c;
      box-shadow: 0 14px 30px -10px rgba(188,111,44,0.18);
      transform: translateY(-4px);
    }
    .sauce-inner {
      display: flex;
      align-items: center;
      gap: 0;
    }
    .sauce-img-wrap {
      width: 96px; height: 86px;
      flex-shrink: 0;
      overflow: hidden;
    }
    .sauce-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .sauce-info { padding: 10px 14px; flex: 1; }
    .sauce-name {
      font-weight: 700; font-size: 0.9rem; color: #2c2418;
      display: flex; align-items: center; gap: 6px;
    }
    .sauce-badge {
      font-size: 0.65rem; background: #fef1e6; color: #bc6f2c;
      border: 1px solid #f0d4b8; border-radius: 20px;
      padding: 2px 8px; font-weight: 600;
    }
    .sauce-badge.spicy { background: #fef0ef; color: #d44; border-color: #f8ccc8; }
    .sauce-badge.vege  { background: #edf6e8; color: #3a7d20; border-color: #c4e0b5; }
    .sauce-desc { font-size: 0.75rem; color: #9a7f65; margin-top: 4px; line-height: 1.35; }
    .sauce-price {
      padding: 10px 16px;
      font-weight: 800; font-size: 1rem; color: #bc6f2c;
      white-space: nowrap;
      flex-shrink: 0;
      font-family: 'Playfair Display';
    }

    /* Toppings */
    .topping-list { list-style: none; }
    .topping-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px dashed #f0e0d0;
    }
    .topping-item:last-child { border-bottom: none; }
    .topping-name { font-weight: 600; font-size: 0.9rem; color: #2c2418; }
    .topping-price {
      font-weight: 700; color: #bc6f2c;
      font-size: 0.88rem; white-space: nowrap;
      margin-left: 8px;
    }

    /* Allergens */
    .allergen-bar {
      background: #faf4ee;
      border-top: 1px solid #f0e4d8;
      padding: 16px 36px;
      font-size: 0.78rem;
      color: #9a7f65;
      line-height: 1.5;
    }

    /* ── ABOUT ── */
    .about-grid {
      display: flex; flex-wrap: wrap; gap: 50px; align-items: center;
    }
    .about-text { flex: 1; min-width: 260px; }
    .about-text p { margin-bottom: 18px; line-height: 1.7; color: #4c3b2a; }
    .signature {
      font-family: 'Playfair Display'; font-style: italic;
      margin-top: 20px; font-size: 1.2rem; color: #bc6f2c;
    }
    .about-img {
      flex: 1; min-width: 260px;
      border-radius: 28px; overflow: hidden;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .about-img img { width: 100%; display: block; }

    /* ── GALLERY ── */
    .gallery {
      display: flex; flex-wrap: wrap; gap: 22px; justify-content: center;
    }
    .gallery-item {
      flex: 1 1 230px; border-radius: 24px; overflow: hidden;
      box-shadow: 0 10px 20px -8px rgba(0,0,0,0.1);
      transition: box-shadow 0.6s var(--ease-soft);
    }
    .gallery-item:hover {
      box-shadow: 0 20px 40px -12px rgba(188,111,44,0.28);
    }
    .gallery-item img {
      width: 100%; height: 210px; object-fit: cover; display: block;
      transition: transform 0.9s var(--ease-lux);
    }
    .gallery-item:hover img { transform: scale(1.08); }

    /* ── CONTACT ── */
    .reserve-card {
      background: #fffaf5; border-radius: 36px;
      padding: 44px 40px;
      box-shadow: 0 20px 40px -10px rgba(0,0,0,0.07);
      text-align: center; max-width: 620px; margin: 0 auto;
      border: 1px solid #f0e4d8;
    }
    .reserve-card h3 { font-size: 2rem; margin-bottom: 12px; }
    .reserve-card p { color: #6a5442; line-height: 1.6; }
    .btn-large {
      background: #bc6f2c; color: white;
      padding: 14px 36px; border: none; border-radius: 50px;
      font-weight: 600; font-size: 1.05rem; cursor: pointer;
      margin-top: 22px; transition: 0.2s; display: inline-block;
      text-decoration: none;
    }
    .btn-large:hover { background: #9e581f; }
    .contact-info {
      margin-top: 28px;
      display: flex; justify-content: center; gap: 22px; flex-wrap: wrap;
    }
    .contact-info div { font-size: 0.9rem; color: #6a5442; }
    .contact-info div i { margin-right: 6px; color: #bc6f2c; }

    /* Social icons in contact */
    .social-icons-contact {
      display: flex;
      justify-content: center;
      gap: 12px;
      margin-top: 24px;
      flex-wrap: wrap;
    }
    .soc-btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 18px;
      border-radius: 30px;
      text-decoration: none;
      font-size: 0.82rem;
      font-weight: 600;
      transition: 0.2s;
      color: white;
      border: none;
      cursor: pointer;
    }
    .soc-btn i { font-size: 1rem; }
    .soc-btn.fb  { background: #1877F2; }
    .soc-btn.fb:hover  { background: #0f5dc4; }
    .soc-btn.ig  { background: linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); }
    .soc-btn.ig:hover  { opacity: 0.85; }
    .soc-btn.sc  { background: #FFFC00; color: #1a1a1a; }
    .soc-btn.sc:hover  { background: #e6e400; }
    .soc-btn.wa  { background: #25D366; }
    .soc-btn.wa:hover  { background: #1ab853; }
    .soc-btn.gm  { background: #EA4335; }
    .soc-btn.gm:hover  { background: #c4281c; }

    /* ── FOOTER ── */
    footer {
      background: #1a0f08;
      color: #c4a882;
      padding: 44px 0;
      text-align: center;
    }
    .footer-logo {
      font-family: 'Playfair Display';
      font-size: 1.6rem;
      font-weight: 700;
      color: #bc6f2c;
      margin-bottom: 18px;
    }
    .footer-logo span { color: #f0d9c0; font-weight: 500; }
    .footer-links {
      display: flex; justify-content: center; gap: 26px;
      margin-bottom: 22px; flex-wrap: wrap;
    }
    .footer-links a { color: #c4a882; text-decoration: none; font-size: 0.9rem; transition: 0.2s; }
    .footer-links a:hover { color: #e8a55a; }
    .footer-social {
      display: flex; justify-content: center; gap: 14px;
      margin: 20px 0; flex-wrap: wrap;
    }
    .footer-soc {
      width: 38px; height: 38px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      text-decoration: none; font-size: 1rem; color: white;
      transition: 0.2s; opacity: 0.85;
    }
    .footer-soc:hover { opacity: 1; transform: scale(1.1); }
    .footer-soc.fb { background: #1877F2; }
    .footer-soc.ig { background: linear-gradient(135deg,#f09433,#dc2743,#bc1888); }
    .footer-soc.sc { background: #FFFC00; color: #1a1a1a; }
    .footer-soc.wa { background: #25D366; }
    .footer-soc.gm { background: #EA4335; }
    .footer-copy { font-size: 0.78rem; color: #6b5035; margin-top: 20px; }

    /* ── RESPONSIVE ── */
    @media (max-width: 800px) {
      .container { padding: 0 18px; }
      .hero-title { font-size: 2.3rem; }
      nav { flex-direction: column; gap: 14px; }
      .nav-links { gap: 1.2rem; justify-content: center; }
      .section-title { font-size: 1.9rem; }
      .menu-col { border-right: none; border-bottom: 1px solid #f0e4d8; }
      .menu-top { padding: 28px 24px 22px; }
      .menu-top h2 { font-size: 2rem; }
      .menu-steps { gap: 8px; }
      .menu-arrow { display: none; }
      .reserve-card { padding: 30px 22px; }
    }
  </style>
</head>
<body>

<!-- Barre réseaux sociaux en haut -->
<div class="social-bar">
  <div class="container">
    <div class="social-bar-inner">
      <span><i class="fas fa-share-alt"></i> Suivez-nous :</span>
      <a href="https://www.facebook.com/novapasta" target="_blank" class="social-link fb">
        <i class="fab fa-facebook-f"></i> Facebook
      </a>
      <a href="https://www.instagram.com/novapasta" target="_blank" class="social-link ig">
        <i class="fab fa-instagram"></i> Instagram
      </a>
      <a href="https://www.snapchat.com/add/novapasta" target="_blank" class="social-link sc">
        <i class="fab fa-snapchat-ghost"></i> Snapchat
      </a>
      <a href="https://wa.me/213XXXXXXXXX" target="_blank" class="social-link wa">
        <i class="fab fa-whatsapp"></i> WhatsApp
      </a>
      <a href="mailto:novapasta@gmail.com" class="social-link gm">
        <i class="fas fa-envelope"></i> novapasta@gmail.com
      </a>
    </div>
  </div>
</div>

<header>
  <div class="container">
    <nav>
      <!-- Modification ici : le logo est maintenant une image -->
      <div class="logo">
        <img src="images/logo.png" alt="Nova Pasta" style="height: 50px; width: auto; display: inline-block; vertical-align: middle;">
        <span style="display: none;">NOVA PASTA</span>
      </div>
      <ul class="nav-links">
        <li><a href="#accueil">Accueil</a></li>
        <li><a href="#menu-section">Menu</a></li>
        <li><a href="#about">Notre histoire</a></li>
        <li><a href="#reservation" class="btn-reserve">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>

<main>

  <!-- ── HERO ── -->
  <section id="accueil" class="hero">
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-badge">Simple · Frais · Gourmand</div>
        <h1 class="hero-title">
          Compose ta Pasta,
          <em>à ton goût !</em>
        </h1>
        <p class="hero-subtitle">Nova Pasta</p>
        <p class="hero-desc">Choisis tes pâtes, ta sauce, et ajoute tes toppings — une pasta unique, faite maison avec amour.</p>
        <div class="hero-steps">
          <div class="step-badge">
            <div class="step-num">1</div>
            <div class="step-text"><strong>Choisis tes pâtes</strong>Spaghetti, Penne…</div>
          </div>
          <div class="step-badge">
            <div class="step-num">2</div>
            <div class="step-text"><strong>Choisis ta sauce</strong>7 recettes signatures</div>
          </div>
          <div class="step-badge">
            <div class="step-num">3</div>
            <div class="step-text"><strong>Ajoute tes toppings</strong>Fromages, protéines…</div>
          </div>
        </div>
      </div>
      <div class="hero-img">
        <img src="images/pasta-hero.jpg" alt="Nova Pasta" onerror="this.src='https://placehold.co/480x420/2e1a0c/e8a55a?text=Nova+Pasta'">
      </div>
    </div>
  </section>

  <!-- ── MENU ── -->
  <section id="menu-section" style="background:#fefaf5;">
    <div class="container">
      <h2 class="section-title">Notre <span style="color:#bc6f2c;">Menu</span></h2>
      <p class="section-sub">Compose ta pasta comme tu veux — des pâtes fraîches, des sauces maison et des toppings généreux.</p>

      <div class="menu-wrapper reveal-scale">

        <!-- En-tête sombre du menu -->
        <div class="menu-top">
          <h2><em>Compose</em> ta Pasta, à ton Goût !</h2>
          <p class="tagline">Simple · Frais · Gourmand</p>
          <div class="menu-steps">
            <div class="menu-step">
              <div class="menu-step-num">1</div>
              <div class="menu-step-label"><strong>Choisis tes pâtes</strong>Ta base préférée</div>
            </div>
            <span class="menu-arrow">→</span>
            <div class="menu-step">
              <div class="menu-step-num">2</div>
              <div class="menu-step-label"><strong>Choisis ta sauce</strong>7 recettes</div>
            </div>
            <span class="menu-arrow">→</span>
            <div class="menu-step">
              <div class="menu-step-num">3</div>
              <div class="menu-step-label"><strong>Ajoute tes toppings</strong>Selon ton envie</div>
            </div>
          </div>
        </div>

        <!-- Colonnes menu -->
        <div class="menu-columns reveal-stagger">

          <!-- Col 1 : Pâtes -->
          <div class="menu-col">
            <div class="col-title">
              <span class="col-title-num">1</span>
              Choisis tes pâtes
            </div>
            <ul class="pasta-list">
              <li class="pasta-item">
                <div class="pasta-dot"></div>
                <div>
                  <div class="pasta-name">Spaghetti</div>
                  <div class="pasta-desc">Le grand classique, toujours une valeur sûre.</div>
                </div>
              </li>
              <li class="pasta-item">
                <div class="pasta-dot"></div>
                <div>
                  <div class="pasta-name">Penne</div>
                  <div class="pasta-desc">Idéales pour capturer toutes les sauces.</div>
                </div>
              </li>
              <li class="pasta-item">
                <div class="pasta-dot"></div>
                <div>
                  <div class="pasta-name">Coquillettes</div>
                  <div class="pasta-desc">La douceur réconfortante de l'enfance.</div>
                </div>
              </li>
              <li class="pasta-item">
                <div class="pasta-dot"></div>
                <div>
                  <div class="pasta-name">Tagliatelles</div>
                  <div class="pasta-desc">Larges et fondantes, pour une sauce encore plus onctueuse.</div>
                </div>
              </li>
              <li class="pasta-item">
                <div class="pasta-dot"></div>
                <div>
                  <div class="pasta-name">Fusilli</div>
                  <div class="pasta-desc">Torsadées et généreuses, pour encore plus de goût dans chaque bouchée.</div>
                </div>
              </li>
            </ul>
          </div>

          <!-- Col 2 : Sauces -->
          <div class="menu-col">
            <div class="col-title">
              <span class="col-title-num">2</span>
              Choisis ta sauce
            </div>
            <div class="sauce-list">

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-foresta.jpg" alt="Nova Foresta" onerror="this.src='https://placehold.co/96x86/1e1208/c4852a?text=Foresta'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Nova Foresta <span class="sauce-badge">Chef</span></div>
                    <div class="sauce-desc">Crème, champignons, oignons caramélisés, bœuf, fond de veau, persil.</div>
                  </div>
                  <div class="sauce-price">590 DA</div>
                </div>
              </div>

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-curry.jpg" alt="Nova Coco Curry" onerror="this.src='https://placehold.co/96x86/1a2a10/e8c23a?text=Curry'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Nova Coco Curry <span class="sauce-badge spicy">🌶 Épicé</span></div>
                    <div class="sauce-desc">Lait de coco, curry doux, crevettes, poivrons, coriandre.</div>
                  </div>
                  <div class="sauce-price">650 DA</div>
                </div>
              </div>

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-rossa.jpg" alt="Bella Rossa" onerror="this.src='https://placehold.co/96x86/240a0a/d44e2a?text=Rossa'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Bella Rossa <span class="sauce-badge">Chef</span></div>
                    <div class="sauce-desc">Sauce tomate mijotée, viande hachée, basilic frais, huile d'olive, parmesan.</div>
                  </div>
                  <div class="sauce-price">550 DA</div>
                </div>
              </div>

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-oslo.jpg" alt="Creamy Oslo" onerror="this.src='https://placehold.co/96x86/0a1828/6aaec8?text=Oslo'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Creamy Oslo <span class="sauce-badge">Chef</span></div>
                    <div class="sauce-desc">Crème onctueuse, saumon fumé, Boursin, aneth, citron.</div>
                  </div>
                  <div class="sauce-price">650 DA</div>
                </div>
              </div>

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-quattro.jpg" alt="Quattro Nova" onerror="this.src='https://placehold.co/96x86/201c08/e8c840?text=Nova'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Quattro Nova <span class="sauce-badge vege">🌿 Végé</span></div>
                    <div class="sauce-desc">Crème, mozzarella, parmesan, gorgonzola, emmental.</div>
                  </div>
                  <div class="sauce-price">590 DA</div>
                </div>
              </div>

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-cajun.jpg" alt="Cajun Cream" onerror="this.src='https://placehold.co/96x86/260808/e06030?text=Cajun'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Cajun Cream <span class="sauce-badge spicy">🌶 Épicé</span></div>
                    <div class="sauce-desc">Crème épicée, poulet mariné cajun, poivrons, parmesan.</div>
                  </div>
                  <div class="sauce-price">650 DA</div>
                </div>
              </div>

              <div class="sauce-card">
                <div class="sauce-inner">
                  <div class="sauce-img-wrap">
                    <img src="images/sauce-verde.jpg" alt="Verde Burrata" onerror="this.src='https://placehold.co/96x86/081808/5aac48?text=Verde'">
                  </div>
                  <div class="sauce-info">
                    <div class="sauce-name">Verde Burrata <span class="sauce-badge vege">🌿 Végé</span></div>
                    <div class="sauce-desc">Pesto basilic, tomates cerises, burrata crémeuse, parmesan.</div>
                  </div>
                  <div class="sauce-price">650 DA</div>
                </div>
              </div>

            </div>
          </div>

          <!-- Col 3 : Toppings -->
          <div class="menu-col">
            <div class="col-title">
              <span class="col-title-num">3</span>
              Ajoute tes toppings
            </div>
            <ul class="topping-list">
              <li class="topping-item">
                <span class="topping-name">Nuage de parmesan</span>
                <span class="topping-price">+ 70 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Burrata fondante</span>
                <span class="topping-price">+ 180 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Crispy onions</span>
                <span class="topping-price">+ 60 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Bacon croustillant</span>
                <span class="topping-price">+ 120 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Poulet grillé</span>
                <span class="topping-price">+ 180 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Crevettes sautées</span>
                <span class="topping-price">+ 200 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Œuf coulant</span>
                <span class="topping-price">+ 80 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Piment Nova 🌶</span>
                <span class="topping-price">+ 40 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Persil frais</span>
                <span class="topping-price">+ 40 DA</span>
              </li>
              <li class="topping-item">
                <span class="topping-name">Parmesan supplémentaire</span>
                <span class="topping-price">+ 40 DA</span>
              </li>
            </ul>

            <div style="margin-top:24px; background:#fef8f2; border-radius:16px; padding:16px; border:1px solid #f0e4d8; text-align:center;">
              <p style="font-family:'Playfair Display'; font-style:italic; color:#bc6f2c; font-size:0.95rem;">
                ♡ Fait maison avec amour ♡
              </p>
              <p style="font-size:0.78rem; color:#9a7f65; margin-top:6px;">Merci et à bientôt chez Nova Pasta !</p>
            </div>
          </div>

        </div><!-- /menu-columns -->

        <!-- Allergènes -->
        <div class="allergen-bar">
          <strong>ALLERGÈNES :</strong> gluten, lactose, œufs, fruits de mer, moutarde, céleri, soja, sulfites.<br>
          N'hésitez pas à demander la liste complète à notre équipe.
        </div>

      </div><!-- /menu-wrapper -->
    </div>
  </section>

  <!-- ── ABOUT ── -->
  <section id="about">
    <div class="container about-grid">
      <div class="about-text reveal-left">
        <h2 class="section-title" style="text-align:left;">La storia</h2>
        <p>Nova Pasta est né d'une passion pour la cuisine italienne authentique. Chaque jour, nous préparons nos pâtes fraîches avec soin, en utilisant les meilleurs ingrédients pour vous offrir une expérience unique.</p>
        <p>Notre concept est simple : vous laissez choisir votre pasta, votre sauce et vos toppings — pour une assiette 100% à votre goût, faite avec amour.</p>
        <div class="signature">— L'équipe Nova Pasta</div>
      </div>
      <div class="about-img reveal-right">
        <img src="images/cuisine.jpg" alt="Cuisine Nova Pasta" onerror="this.src='https://placehold.co/560x420/f5e6da/9e7f64?text=Nova+Pasta+Cuisine'">
      </div>
    </div>
  </section>

  <!-- ── GALLERY ── -->
  <section style="background:#fffaf3;">
    <div class="container">
      <h2 class="section-title">Galerie</h2>
      <p class="section-sub">Quelques instants gourmands chez Nova Pasta</p>
      <div class="gallery reveal-stagger">
        <div class="gallery-item"><img src="images/gallery1.jpg" alt="Bella Rossa" onerror="this.src='https://placehold.co/400x280/f2e0d0/a16b3a?text=Bella+Rossa'"></div>
        <div class="gallery-item"><img src="images/gallery2.jpg" alt="Creamy Oslo" onerror="this.src='https://placehold.co/400x280/f2e0d0/a16b3a?text=Creamy+Oslo'"></div>
        <div class="gallery-item"><img src="images/gallery3.jpg" alt="Verde Burrata" onerror="this.src='https://placehold.co/400x280/f2e0d0/a16b3a?text=Verde+Burrata'"></div>
        <div class="gallery-item"><img src="images/gallery4.jpg" alt="Nova Foresta" onerror="this.src='https://placehold.co/400x280/f2e0d0/a16b3a?text=Nova+Foresta'"></div>
      </div>
    </div>
  </section>

  <!-- ── CONTACT ── -->
  <section id="reservation">
    <div class="container">
      <div class="reserve-card reveal-scale">
        <i class="fas fa-utensils" style="font-size:2.5rem; color:#bc6f2c;"></i>
        <h3 style="margin-top:14px;">Contactez-nous</h3>
        <p>Commandez, posez vos questions ou retrouvez-nous sur nos réseaux. On vous répond avec plaisir !</p>

        <!-- Réseaux sociaux -->
        <div class="social-icons-contact">
          <a href="https://www.facebook.com/novapasta" target="_blank" class="soc-btn fb">
            <i class="fab fa-facebook-f"></i> Facebook
          </a>
          <a href="https://www.instagram.com/novapasta" target="_blank" class="soc-btn ig">
            <i class="fab fa-instagram"></i> Instagram
          </a>
          <a href="https://www.snapchat.com/add/novapasta" target="_blank" class="soc-btn sc">
            <i class="fab fa-snapchat-ghost"></i> Snapchat
          </a>
          <a href="https://wa.me/213XXXXXXXXX" target="_blank" class="soc-btn wa">
            <i class="fab fa-whatsapp"></i> WhatsApp
          </a>
          <a href="mailto:novapasta@gmail.com" class="soc-btn gm">
            <i class="fas fa-envelope"></i> Email
          </a>
        </div>

        <div class="contact-info">
          <div><i class="fas fa-envelope"></i> novapasta@gmail.com</div>
          <div><i class="fab fa-whatsapp"></i> WhatsApp disponible</div>
        </div>
      </div>
    </div>
  </section>

</main>

<!-- ── FOOTER ── -->
<footer>
  <div class="container">
    <div class="footer-logo">NOVA <span>PASTA</span></div>
    <p style="font-family:'Playfair Display'; font-style:italic; color:#8a6845; margin-bottom:20px;">
      ♡ Fait maison avec amour ♡
    </p>
    <div class="footer-links">
      <a href="#accueil">Accueil</a>
      <a href="#menu-section">Menu</a>
      <a href="#about">Notre histoire</a>
      <a href="#reservation">Contact</a>
    </div>
    <div class="footer-social">
      <a href="https://www.facebook.com/novapasta" target="_blank" class="footer-soc fb" title="Facebook">
        <i class="fab fa-facebook-f"></i>
      </a>
      <a href="https://www.instagram.com/novapasta" target="_blank" class="footer-soc ig" title="Instagram">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="https://www.snapchat.com/add/novapasta" target="_blank" class="footer-soc sc" title="Snapchat">
        <i class="fab fa-snapchat-ghost"></i>
      </a>
      <a href="https://wa.me/213XXXXXXXXX" target="_blank" class="footer-soc wa" title="WhatsApp">
        <i class="fab fa-whatsapp"></i>
      </a>
      <a href="mailto:novapasta@gmail.com" class="footer-soc gm" title="Email">
        <i class="fas fa-envelope"></i>
      </a>
    </div>
    <p class="footer-copy">© 2025 Nova Pasta — Simple · Frais · Gourmand. Tous droits réservés.</p>
    <p class="footer-copy" style="margin-top:6px;">novapasta@gmail.com</p>
  </div>
</footer>

<script>
  // ── Reveal au scroll, fluide et élégant ──
  const revealSelectors = [
    '.reveal', '.reveal-fade', '.reveal-scale', '.reveal-left', '.reveal-right',
    '.reveal-stagger', '.section-title', '.section-sub', '.menu-top h2'
  ];
  const revealEls = document.querySelectorAll(revealSelectors.join(','));

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.15,
    rootMargin: '0px 0px -60px 0px'
  });

  revealEls.forEach(el => revealObserver.observe(el));

  const menuContainer = document.querySelector('.menu-wrapper');
  if(menuContainer){
    menuContainer.addEventListener('mouseenter', () => {
      menuContainer.style.boxShadow = "0 25px 60px rgba(188,111,44,0.12)";
    });
    menuContainer.addEventListener('mouseleave', () => {
      menuContainer.style.boxShadow = "0 20px 50px rgba(0,0,0,0.06)";
    });
  }
</script>

</body>
</html>