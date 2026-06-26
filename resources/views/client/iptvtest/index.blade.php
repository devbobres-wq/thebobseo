

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

   <!-- SEO Meta Fields -->
<title>Bobres System Portal | Official Web App & System Access</title>
<meta name="title" content="K365 System Portal | Official Web App & System Access">
<meta name="description" content="Access the official K365 application portal. Manage your secure configuration, system settings, and enjoy a stable connection with 24/7 technical support.">
<meta name="keywords" content="k365, k365 app, k365 login, digital dashboard, online portal v4, system configuration, media manager">

<!-- Canonical URL -->
<link rel="canonical" href="https://www.BobresTV-tv.co/">

<!-- Favicons -->
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon_king_365_com_32x32.png') }}">
<link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/favicon_king_365_com_64x64.png') }}">
<link rel="apple-touch-icon" href="{{ asset('assets/favicon_king_365_com_64x64.png') }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.BobresTV-tv.co/">
<meta property="og:title" content="K365 System | Official Application Suite">
<meta property="og:description" content="Connect to the original K365 network dashboard for streamlined service management, global infrastructure stability, and secure access.">
<meta property="og:image" content="{{ asset('assets/BobresTV.webp') }}">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="https://www.BobresTV-tv.co/">
<meta name="twitter:title" content="K365 System | Secure Infrastructure Portal">
<meta name="twitter:description" content="The official K365 ecosystem. Streamlined utility features, reliable service uptime, and fast setup configuration.">
<meta name="twitter:image" content="{{ asset('assets/BobresTV.webp') }}">

<!-- Structured Data -->
    <link rel="stylesheet" href="{{ asset('assets/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DEKR8SD6NS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-DEKR8SD6NS');
</script>

</head>
<style>
    /* MODERN CSS RESET & VARIABLES */
:root {
    --primary: #7c3aed;
    --primary-hover: #0056b3;
    --dark: #0a0f1d;
    --dark-accent: #161c2d;
    --light: #f8f9fa;
    --white: #ffffff;
    --red: #ff4757;
    --green: #2ed573;
    --text-main: #2f3542;
    --text-muted: #747d8c;
    --transition: all 0.3s ease;
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body { font-family: 'Inter', sans-serif; color: var(--text-main); line-height: 1.6; }

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.section-padding { padding: 80px 0; }
.bg-light { background: var(--light); }
.bg-dark { background: var(--dark); }
.text-center { text-align: center; }
.text-white { color: var(--white); }

/* HEADER & HERO */
.main-header {
    background: linear-gradient(135deg, rgba(10,15,29,0.95), rgba(10,15,29,0.85)),
                url('https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=1500');
    background-size: cover;
    color: white;
    min-height: 100vh;
}

.navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 20px; }
.logo { font-size: 26px; font-weight: 800; text-decoration: none; color: white; }
.logo span { color: var(--primary); }
.nav-links { display: flex; list-style: none; gap: 30px; }
.nav-links a { color: white; text-decoration: none; font-weight: 500; font-size: 15px; transition: var(--transition); }
.nav-links a:hover { color: var(--primary); }

.hero { padding-top: 100px; text-align: center; }
.badge-new { background: var(--primary); padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: bold; }
.hero h1 { font-size: 4rem; line-height: 1.1; margin: 20px 0; }
.hero h1 span { color: var(--primary); }
.hero p { max-width: 700px; margin: 0 auto 40px; font-size: 1.2rem; color: #dcdde1; }

/* BUTTONS */
.btn { padding: 15px 35px; border-radius: 8px; text-decoration: none; font-weight: 700; transition: var(--transition); display: inline-block; cursor: pointer; }
.btn-primary { background: var(--primary); color: white; border: none; }
.btn-primary:hover { background: var(--primary-hover); transform: translateY(-3px); }
.btn-glass { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(5px); }
.btn-dark { background: var(--dark); color: white; }

/* PAIN POINTS */
.pain-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 50px; }
.pain-card { background: white; padding: 40px; border-radius: 15px; border: 1px solid #eee; transition: var(--transition); }
.pain-card:hover { border-color: var(--red); transform: translateY(-5px); }
.icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; }
.icon-circle.red { background: #fff1f2; color: var(--red); }

/* TABLE */
.table-responsive { overflow-x: auto; margin-top: 40px; border-radius: 12px; border: 1px solid #eee; }
.comp-table { width: 100%; border-collapse: collapse; background: white; }
.comp-table th, .comp-table td { padding: 20px; text-align: center; border-bottom: 1px solid #eee; }
.comp-table th { background: #fcfcfc; font-weight: 700; }
.highlight-col { color: var(--primary); font-size: 1.1rem; border-left: 2px solid var(--primary); border-right: 2px solid var(--primary); }

/* PRICING */
.price-wrapper { display: flex; justify-content: center; gap: 30px; margin-top: 50px; flex-wrap: wrap; }
.price-card { background: white; padding: 50px 40px; border-radius: 20px; width: 320px; border: 1px solid #eee; position: relative; }
.price-card.popular { border: 2px solid var(--primary); box-shadow: 0 20px 40px rgba(0,123,255,0.1); transform: scale(1.05); }
.ribbon { position: absolute; top: 15px; right: -10px; background: var(--primary); color: white; padding: 5px 15px; font-size: 10px; font-weight: bold; border-radius: 4px; }
.cost { font-size: 3.5rem; font-weight: 800; color: var(--dark); margin: 20px 0; }
.cost span { font-size: 1.5rem; vertical-align: super; }
.price-features { list-style: none; margin-bottom: 30px; color: var(--text-muted); }
.price-features li { margin-bottom: 10px; }

/* FOOTER */
.main-footer { background: #000; color: #888; padding: 80px 0 20px; }
.footer-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 100px; }
.footer-bottom { border-top: 1px solid #222; margin-top: 50px; padding-top: 20px; text-align: center; font-size: 13px; }

/* MOBILE */
@media (max-width: 768px) {
    .hero h1 { font-size: 2.5rem; }
    .nav-links { display: none; }
    .footer-grid { grid-template-columns: 1fr; gap: 40px; }
    .price-card.popular { transform: none; }
}

/* FOOTER STYLING */
.main-footer {
    background-color: #05080f; /* Deeper than basic black */
    color: #abb8c3;
    padding: 80px 0 0 0;
    font-size: 14px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1.5fr;
    gap: 40px;
    padding-bottom: 60px;
}

.footer-column h4 {
    color: #fff;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 25px;
    position: relative;
}

/* Subtle line under titles */
.footer-column h4::after {
    content: '';
    display: block;
    width: 30px;
    height: 2px;
    background: var(--primary);
    margin-top: 10px;
}

.footer-column ul {
    list-style: none;
    padding: 0;
}

.footer-column ul li {
    margin-bottom: 12px;
}

.footer-column ul li a {
    color: #abb8c3;
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-column ul li a:hover {
    color: var(--primary);
    padding-left: 5px;
}

/* Brand Section */
.brand-info .logo {
    margin-bottom: 20px;
    display: block;
}

.social-icons {
    margin-top: 20px;
    display: flex;
    gap: 15px;
}

.social-icons a {
    font-size: 20px;
    color: #fff;
    background: rgba(255,255,255,0.05);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: 0.3s;
}

.social-icons a:hover {
    background: var(--primary);
    transform: translateY(-3px);
}

/* Payment & Trust Icons */
.payment-methods {
    font-size: 32px;
    display: flex;
    gap: 15px;
    color: #fff;
    margin-bottom: 25px;
    opacity: 0.8;
}

.trust-badges {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.trust-badges .badge {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.03);
    padding: 8px 15px;
    border-radius: 5px;
    border: 1px solid rgba(255,255,255,0.05);
}

.trust-badges .badge i {
    color: var(--primary);
}

/* Footer Bottom */
.footer-bottom {
    background: #03050a;
    padding: 25px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.bottom-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.server-status {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
}

.status-dot {
    width: 8px;
    height: 8px;
    background-color: #00d084; /* Green */
    border-radius: 50%;
    box-shadow: 0 0 8px #00d084;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.4; }
    100% { opacity: 1; }
}

/* Responsive */
@media (max-width: 992px) {
    .footer-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 576px) {
    .footer-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }
    .footer-column h4::after { margin: 10px auto; }
    .bottom-flex { flex-direction: column; gap: 15px; }
    .payment-methods { justify-content: center; }
}

/* FAQ SECTION STYLING */
.faq-section {
    background-color: #ffffff;
    color: #333;
}

.faq-header {
    margin-bottom: 50px;
}

.badge-blue {
    background: #e7f3ff;
    color: var(--primary);
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    display: inline-block;
    margin-bottom: 15px;
}

.faq-grid {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    margin-bottom: 15px;
    border: 1px solid #edf2f7;
    border-radius: 12px;
    overflow: hidden;
    transition: var(--transition);
}

.faq-item:hover {
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}

.faq-question {
    width: 100%;
    padding: 20px 25px;
    background: #fff;
    border: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    text-align: left;
    color: var(--dark);
    transition: var(--transition);
}

.faq-question i {
    font-size: 14px;
    color: var(--text-muted);
    transition: transform 0.3s ease;
}

.faq-answer {
    padding: 0 25px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
    background: #fafbfc;
}

.faq-answer p {
    padding-bottom: 20px;
    color: var(--text-muted);
    line-height: 1.6;
}

/* Active State for Accordion (Toggle via JS or :focus-within) */
.faq-item:focus-within .faq-question {
    color: var(--primary);
}

.faq-item:focus-within .faq-question i {
    transform: rotate(180deg);
}

.faq-item:focus-within .faq-answer {
    max-height: 200px; /* Adjust based on content */
    padding-top: 10px;
}

@media (max-width: 768px) {
    .faq-question { font-size: 15px; padding: 15px 20px; }
}
/* ACTION ZONE - LIGHT BACKGROUND */
.action-zone {
    background-color: #ffffff; /* Clean, modern light grey */
    color: #1e293b; /* Dark text for the light background */
    padding: 80px 0;
}

/* MAIN PROMO CARD - DARK & PREMIUM */
.promo-card-main {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    border-radius: 24px;
    padding: 60px 40px;
    text-align: center;
    margin-bottom: 40px;
    color: #ffffff; /* Text inside card stays white */
}

.promo-card-main h2 span {
    color: #94a3b8; /* Lighter grey for the sub-headline inside the dark card */
}

/* SECONDARY CARDS - DARK */
.secondary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.action-card {
    background: #0f172a;
    padding: 35px;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    border: 1px solid rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
    color: #ffffff;
}

.action-card:hover {
    transform: translateY(-5px);
    background: #1e293b;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.action-card p {
    color: #94a3b8; /* Muted text inside dark cards */
}

/* Adjustment for the Trust List on light background */
.trust-list {
    color: #64748b; /* Darker grey to be readable on the light section */
}

/* Button Outline for dark cards */
.btn-outline {
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    background: rgba(255, 255, 255, 0.05);
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-outline:hover {
    background: #ffffff;
    color: #0f172a;
}
.promo-card-main h2 {
    font-size: 2.8rem;
    margin-bottom: 30px;
}

.promo-card-main h2 span {
    color: #abb8c3;
    font-size: 1.5rem;
    font-weight: 400;
}

/* Stats Row */
.stats-row {
    display: flex;
    justify-content: center;
    gap: 50px;
    margin-bottom: 40px;
}

.stat-item {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--primary);
}

.stat-item.highlight .stat-number {
    color: #00d084; /* Success green */
}

.stat-label {
    color: #747d8c;
    font-size: 14px;
    font-weight: 500;
}
/* CONTAINER & SECTION */
.action-zone {
    background-color: #f8fafc; /* Professional light grey */
    padding: 100px 0;
}

/* MAIN PROMO CARD */
.promo-card-main {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: 32px;
    padding: 60px 40px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 40px 80px -20px rgba(15, 23, 42, 0.3);
    margin-bottom: 40px;
}

/* Subtle Glow behind the main card content */
.promo-card-main::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.05) 0%, transparent 50%);
    pointer-events: none;
}

/* PROMO BADGE */
.promo-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    padding: 8px 16px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 25px;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.promo-content h2 {
    color: #ffffff;
    font-size: 2.8rem;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 40px;
}

.promo-content h2 span {
    color: #94a3b8;
    font-size: 1.3rem;
    font-weight: 400;
    display: block;
    margin-top: 10px;
}

/* STATS ROW REFINED */
.stats-row {
    display: flex;
    justify-content: center;
    gap: 0;
    margin: 40px 0;
    border-top: 1px solid rgba(255,255,255,0.05);
    border-bottom: 1px solid rgba(255,255,255,0.05);
    padding: 30px 0;
}

.stat-item {
    background: #000000; /* Pure Black */
    padding: 30px 20px;
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.05); /* Very subtle edge */
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s ease, border-color 0.3s ease;
}

/* Subtle hover effect so it doesn't feel "dead" */
.stat-item:hover {
    border-color: rgba(59, 130, 246, 0.3); /* Soft blue glow on hover */
    transform: translateY(-5px);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #ffffff; /* Contrast against black */
    margin-bottom: 5px;
}

.stat-label {
    color: #94a3b8; /* Muted text */
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stat-item:not(:last-child)::after {
    content: "";
    position: absolute;
    right: 0; top: 20%; height: 60%; width: 1px;
    background: rgba(255,255,255,0.1);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #fff;
    display: block;
}

.stat-item.highlight .stat-number {
    color: #10b981;
}

.stat-label {
    font-size: 12px;
    color: #64748b;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* SECONDARY GRID */
.secondary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.action-card {
    background: #ffffff;
    padding: 35px;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: 0.3s ease;
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    border-color: #3b82f6;
}

.card-icon {
    width: 45px; height: 45px;
    background: #f1f5f9;
    color: #3b82f6;
    border-radius: 12px;
    display: flex;
    align-items: center; justify-content: center;
    font-size: 20px;
    margin-bottom: 20px;
}

.action-card h3 {
    color: #0f172a;
    font-size: 20px;
    margin-bottom: 10px;
}

.action-card p {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 20px;
    line-height: 1.5;
}

/* BUTTONS */
.btn-outline {
    border: 1px solid #cbd5e1;
    color: #0f172a;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    text-align: center;
    transition: 0.2s;
}

.btn-outline:hover {
    background: #0f172a;
    color: #fff;
    border-color: #0f172a;
}
/* Trust List */
.trust-list {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 25px;
    font-size: 13px;
    color: #abb8c3;
}

.trust-list i {
    color: #00d084;
}

/* Secondary Cards */
.secondary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.action-card {
    background: #161c2d;
    padding: 35px;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    border: 1px solid rgba(255,255,255,0.05);
    transition: 0.3s;
}

.action-card:hover {
    transform: translateY(-5px);
    background: #1c253a;
}

.card-icon {
    font-size: 24px;
    color: var(--primary);
    margin-bottom: 20px;
}

.action-card h3 {
    margin-bottom: 10px;
    font-size: 20px;
}

.action-card p {
    color: #747d8c;
    margin-bottom: 20px;
    font-size: 14px;
}

.btn-outline {
    border: 1px solid var(--primary);
    color: white;
    padding: 10px 20px;
    font-size: 14px;
}

.shadow-pulse {
    box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7);
    animation: pulse-blue 2s infinite;
}

@keyframes pulse-blue {
    0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }
    70% { box-shadow: 0 0 0 15px rgba(0, 123, 255, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
}

@media (max-width: 768px) {
    .stats-row { flex-direction: column; gap: 20px; }
    .secondary-grid { grid-template-columns: 1fr; }
    .promo-card-main h2 { font-size: 2rem; }
}

.how-it-works {
    background-color: #f8fafc;
    padding: 100px 0;
    color: #1e293b;
}

.section-header h2 {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 15px 0 25px;
}

/* Steps Grid */
.steps-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: 50px;
}

.step-card {
    background: #0f172a; /* Dark Card */
    color: white;
    padding: 40px 30px;
    border-radius: 20px;
    position: relative;
    transition: 0.3s;
    text-align: center;
}

.step-card.highlight {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

.step-number {
    position: absolute;
    top: -15px;
    left: 20px;
    background: #2563eb;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    border: 3px solid #f8fafc;
}

.step-icon {
    font-size: 32px;
    margin-bottom: 20px;
    color: #38bdf8;
}

.step-card h3 {
    font-size: 18px;
    margin-bottom: 12px;
}

.step-card p {
    font-size: 14px;
    color: #94a3b8;
    line-height: 1.6;
}

.step-time {
    display: block;
    margin-top: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #38bdf8;
}

/* Inclusions Box */
.inclusions-box {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 24px;
    padding: 40px;
    margin: 60px 0;
}

.inclusions-header h3 {
    text-align: center;
    margin-bottom: 40px;
    color: #0f172a;
}

.inclusions-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.inc-item {
    background: #f1f5f9;
    padding: 15px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.inc-item i {
    color: #2563eb;
}

/* CTA Styles */
.final-cta {
    margin-top: 50px;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 30px 0;
}

.trust-footer {
    font-size: 14px;
    color: #64748b;
}

/* Responsive */
@media (max-width: 1024px) {
    .steps-container, .inclusions-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 600px) {
    .steps-container, .inclusions-grid { grid-template-columns: 1fr; }
}

.king-pricing {
    background-color: #0b1426; /* Deep Dark Navy */
    color: #ffffff;
    padding: 80px 20px;
    font-family: 'Inter', sans-serif;
}

.pricing-container {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
}

/* Header */
.offer-badge {
    background: rgba(37, 99, 235, 0.2);
    color: #3b82f6;
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
}

.pricing-header h1 {
    font-size: 3rem;
    margin: 20px 0;
    font-weight: 800;
}

.limited-promo {
    background: #ef4444;
    display: inline-block;
    padding: 12px 25px;
    border-radius: 12px;
    font-weight: 700;
    margin-top: 20px;
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

/* Grid & Cards */
.pricing-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: 60px;
}

.king-card {
    background: #161f32;
    padding: 40px 20px;
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.05);
    transition: 0.3s ease;
}

/* The Glow Effect for the Active Card */
.active-glow {
    border: 1px solid #3b82f6;
    box-shadow: 0 0 30px rgba(59, 130, 246, 0.2);
    transform: scale(1.05);
}

.card-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
}

.card-price {
    font-size: 56px;
    font-weight: 800;
}

.card-price span {
    font-size: 24px;
    vertical-align: top;
}

.card-subtext {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 30px;
}

/* Features */
.card-features {
    list-style: none;
    padding: 0;
    text-align: left;
    margin-bottom: 35px;
}

.card-features li {
    font-size: 13px;
    margin-bottom: 12px;
    color: #cbd5e1;
    display: flex;
    align-items: center;
}

.card-features li i {
    margin-right: 10px;
    color: #22c55e;
}

/* Buttons */
.btn-king {
    display: block;
    padding: 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 700;
    color: white;
    transition: 0.3s;
}

.btn-teal { background: #337a8b; }
.btn-mint { background: #64b3a8; }
.btn-blue { background: #3b82f6; }
.btn-orange { background: #f97316; }

.btn-king:hover { opacity: 0.9; transform: translateY(-2px); }

/* Trust Row */
.trust-row {
    display: flex;
    justify-content: center;
    gap: 50px;
    margin-top: 60px;
}

.trust-badge {
    display: flex;
    align-items: center;
    gap: 15px;
    text-align: left;
}

.trust-badge i {
    font-size: 30px;
    color: #22c55e;
}

.trust-badge span {
    font-size: 14px;
    color: #94a3b8;
}

/* Mobile */
@media (max-width: 992px) {
    .pricing-grid { grid-template-columns: repeat(2, 1fr); }
    .active-glow { transform: none; }
}

.king-social-proof-light {
    background-color: #ffffff;
    padding: 80px 20px;
    color: #1e293b;
    font-family: 'Inter', sans-serif;
}

.proof-container {
    max-width: 1200px;
    margin: 0 auto;
}

.proof-header {
    text-align: center;
    margin-bottom: 50px;
}

.proof-badge {
    background: #f1f5f9;
    color: #2563eb;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
}

.proof-header h2 {
    font-size: 2.5rem;
    color: #0f172a;
    margin: 15px 0;
}

.proof-header p {
    color: #64748b;
}

/* Stats Styling */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 60px;
}

.stat-item {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    border: 1px solid #e2e8f0;
}

.stat-item h3 {
    font-size: 24px;
    margin: 5px 0;
    color: #2563eb;
}

.stat-item p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

/* Testimonial Grid */
.testimonial-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
}

.testimonial-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.stars {
    color: #fbbf24;
    margin-bottom: 12px;
}

.quote {
    font-size: 15px;
    line-height: 1.6;
    color: #334155;
    margin-bottom: 20px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 40px;
    height: 40px;
    background: #2563eb;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.details .name {
    display: block;
    font-weight: 700;
    font-size: 14px;
}

.details .location {
    font-size: 12px;
    color: #94a3b8;
}

/* Mobile Adjustments */
@media (max-width: 768px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .testimonial-grid { grid-template-columns: 1fr; }
}

:root {
  --primary: #3b82f6;
  --accent: #60a5fa;
  --bg-dark: #0f172a;
  --card-bg: rgba(30, 41, 59, 0.7);
  --text-main: #f8fafc;
  --text-muted: #94a3b8;
}

body {
  background-color: var(--bg-dark);
  color: var(--text-main);
  font-family: 'Inter', sans-serif;
  line-height: 1.6;
}

.container {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 20px;
}

.section-header {
  text-align: center;
  margin-bottom: 50px;
}

.badge {
  background: rgba(59, 130, 246, 0.1);
  color: var(--primary);
  padding: 5px 15px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
  border: 1px solid rgba(59, 130, 246, 0.2);
}

.text-gradient {
  background: linear-gradient(to right, #60a5fa, #a855f7);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Bento Grid */
.bento-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 25px;
}

/* Glassmorphism Card */
.glass-card {
  background: var(--card-bg);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 24px;
  padding: 40px;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  display: flex;
  flex-direction: column;
}

.glass-card:hover {
  transform: translateY(-10px);
  border-color: rgba(59, 130, 246, 0.4);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.glass-card.highlight {
  border: 1px solid rgba(59, 130, 246, 0.3);
  background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
}

.icon-box {
  width: 50px;
  height: 50px;
  background: var(--primary);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 25px;
  color: white;
  box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
}

.glass-card h3 {
  font-size: 1.4rem;
  margin: 0 0 15px 0;
}

.glass-card p {
  color: var(--text-muted);
  font-size: 0.95rem;
  margin-bottom: 25px;
  flex-grow: 1;
}

.card-footer {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--accent);
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  padding-top: 15px;
}

/* --- Optimized Hero Spacing --- */
.pro-hero {
  position: relative;
  /* Reduced top padding because header is now slimmer */
  padding: 120px 0 60px;
  min-height: auto; /* Removed 100vh to prevent huge empty spaces */
  overflow: hidden;
  background: radial-gradient(circle at top right, #161c2d, #0a0f1d);
}

/* Adjust button sizes for a tighter feel */
.btn-nav-primary {
  padding: 8px 18px;
  font-size: 0.85rem;
  border-radius: 6px;
  background: var(--primary);
  color: white;
  text-decoration: none;
}

.hero-glow {
  position: absolute;
  top: -10%; right: -10%;
  width: 500px; height: 500px;
  background: var(--blue-glow);
  filter: blur(150px);
  z-index: 0;
}

.hero-grid {
  display: grid;
  grid-template-columns: 1.2fr 0.8fr;
  align-items: center;
  gap: 50px;
  position: relative;
  z-index: 1;
}

.review-badge {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: rgba(255, 255, 255, 0.05);
  padding: 8px 20px;
  border-radius: 50px;
  border: 1px solid var(--glass-border);
  margin-bottom: 25px;
}

.star-rating { color: var(--gold); letter-spacing: 2px; }

.pro-hero h1 {
  font-size: clamp(2.5rem, 5vw, 4.5rem);
  font-weight: 900;
  line-height: 1.1;
  color: white;
  margin-bottom: 25px;
}

.text-gradient {
  background: linear-gradient(90deg, #60a5fa, #a855f7);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.hero-subtitle {
  font-size: 1.25rem;
  color: #94a3b8;
  max-width: 600px;
  margin-bottom: 40px;
}

.highlight-text { color: #fff; font-weight: 700; border-bottom: 2px solid var(--primary); }

/* Feature Icons */
.hero-features {
  display: flex;
  gap: 20px;
  margin-bottom: 40px;
}
.main-footer {
    background: #0a0f1d;
    color: #94a3b8;
    padding: 80px 0 0;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.footer-grid {
    display: grid;
    /* This makes it responsive automatically: 1 col on mobile, 4 on desktop */
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 40px;
    margin-bottom: 60px;
}

.footer-column h4 {
    color: #fff;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 25px;
}

.footer-column ul {
    list-style: none;
    padding: 0;
}

.footer-column ul li {
    margin-bottom: 12px;
}

.footer-column ul li a {
    color: #94a3b8;
    text-decoration: none;
    transition: 0.3s;
    font-size: 14px;
}

.footer-column ul li a:hover {
    color: #3b82f6; /* Your primary blue */
    padding-left: 5px;
}

/* Brand Section */
.brand-info .logo {
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 20px;
}

.brand-info .logo span { color: #3b82f6; }

.brand-info p {
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
}

/* Icons & Badges */
.social-icons {
    display: flex;
    gap: 15px;
}

.social-icons a {
    width: 35px;
    height: 35px;
    background: rgba(255,255,255,0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    color: #fff;
    text-decoration: none;
    transition: 0.3s;
}

.social-icons a:hover { background: #3b82f6; }

.payment-methods {
    font-size: 28px;
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    color: #fff;
}

.trust-badges {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.badge {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    background: rgba(255,255,255,0.03);
    padding: 8px 12px;
    border-radius: 6px;
}

.badge i { color: #10b981; }

/* Footer Bottom */
.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    padding: 25px 0;
    background: #070b14;
}

.bottom-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.server-status {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #10b981;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    box-shadow: 0 0 10px #10b981;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.4; }
    100% { opacity: 1; }
}

/* Mobile Alignment Fix */
@media (max-width: 600px) {
    .main-footer { text-align: center; }
    .social-icons, .payment-methods, .bottom-flex { justify-content: center; }
    .footer-column ul li a:hover { padding-left: 0; }
}
.feat {
  font-size: 0.85rem;
  font-weight: 600;
  color: #cbd5e1;
  background: rgba(255,255,255,0.03);
  padding: 10px 15px;
  border-radius: 8px;
}

.feat i { color: var(--primary); margin-right: 8px; }

/* CTAs */
.hero-cta {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}

.btn-hero-main {
  background: var(--primary);
  color: white;
  padding: 20px 35px;
  border-radius: 12px;
  text-decoration: none;
  font-weight: 800;
  display: flex;
  flex-direction: column;
}

.btn-hero-main span { font-size: 0.75rem; opacity: 0.8; font-weight: 400; }

.btn-hero-outline {
  border: 1px solid var(--glass-border);
  color: white;
  padding: 20px 35px;
  border-radius: 12px;
  text-decoration: none;
  font-weight: 600;
  display: flex;
  align-items: center;
  backdrop-filter: blur(5px);
}

.promo-ticker {
  font-size: 0.9rem;
  color: #f87171;
  animation: float 3s infinite ease-in-out;
}

/* Floating Visual Card */
.glass-stat-card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  padding: 30px;
  border-radius: 20px;
  border: 1px solid var(--glass-border);
  text-align: center;
  width: 200px;
  margin: 0 auto;
}

.stat-circle {
  font-size: 2.5rem;
  font-weight: 900;
  color: var(--green);
  margin-bottom: 10px;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

/* Responsive */
@media (max-width: 992px) {
  .hero-grid { grid-template-columns: 1fr; text-align: center; }
  .hero-features, .hero-cta { justify-content: center; }
  .hero-subtitle { margin: 0 auto 40px; }
  .nav-menu { display: none; }
}

.slim-header {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 60px; /* Crucial: Fixed small height */
  background: rgba(10, 15, 29, 0.9);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  display: flex;
  align-items: center;
  z-index: 1000;
}

.header-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
}

/* Logo: Smaller and tighter */
.logo {
  font-size: 20px;
  font-weight: 800;
  text-decoration: none;
  color: #fff;
  letter-spacing: -0.5px;
}

.logo span { color: #3b82f6; }

/* Nav Links: Using inline-flex for tighter spacing */
.nav-links {
  display: flex;
  gap: 24px;
}

.nav-links a {
  color: #94a3b8;
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  transition: 0.2s ease;
}

.nav-links a:hover { color: #fff; }

.support-link i {
  color: #22c55e;
  margin-right: 4px;
}

/* Button: Compact and high-contrast */
.btn-subscribe {
  background: #3b82f6;
  color: #fff;
  padding: 8px 18px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 700;
  text-decoration: none;
  transition: 0.3s;
  box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
}

.btn-subscribe:hover {
  background: #2563eb;
  transform: translateY(-1px);
}

/* Mobile: Clean hide */
@media (max-width: 768px) {
  .nav-links { display: none; }
  .slim-header { height: 55px; }
}

.hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 400px;
}

/* The purple/blue glow behind everything */
.visual-glow {
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.4) 0%, rgba(168, 85, 247, 0.2) 100%);
    filter: blur(80px);
    z-index: 1;
}

/* The Glass Card Styling */
.glass-stat-card {
    position: absolute;
    z-index: 10;
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 15px 20px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.stat-icon {
    width: 40px;
    height: 40px;
    background: rgba(34, 197, 94, 0.2);
    color: #22c55e;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.stat-icon.pink {
    background: rgba(236, 72, 153, 0.2);
    color: #ec4899;
}

.stat-number {
    display: block;
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1;
    color: #fff;
}

.glass-stat-card p {
    margin: 0;
    font-size: 0.75rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Floating Animations */
.card-1 {
    top: 10%;
    left: 5%;
    animation: floating 3s infinite ease-in-out;
}

.card-2 {
    bottom: 15%;
    right: 5%;
    animation: floating 3s infinite ease-in-out 1.5s; /* delayed start */
}

@keyframes floating {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}

/* Mobile Fix */
@media (max-width: 768px) {
    .hero-visual {
        margin-top: 50px;
        min-height: 300px;
    }
    .glass-stat-card {
        padding: 10px 15px;
    }
    .stat-number { font-size: 1.2rem; }
}

@media (max-width: 768px) {
    .hero-visual {
        display: none !important;
    }

    /* Optional: Center the text since the image is gone */
    .hero-text {
        text-align: center;
        width: 100%;
    }

    .hero-features {
        justify-content: center;
    }
}

<style>
  .streaming-hub {
    background: #000;
    padding: 0; /* Removed padding */
  }

  /* Remove gaps between rows */
  .scrolling-row {
    overflow: hidden;
    width: 100%;
    margin-bottom: 0; /* Removed margin */
  }

  /* Remove gaps between images */
  .scrolling-wrapper {
    display: inline-flex;
    gap: 0; /* Removed gap */
    animation: scroll-left 40s linear infinite;
  }

  /* Remove margin from items */
  .show-slide {
    width: 150px;
    height: 106px;
    flex-shrink: 0;
    margin: 0; /* Removed margin */
    position: relative;
    overflow: hidden;
  }

  /* Bigger Movie Size */
  .movie-slide {
    width: 260px;
    height: 400px;
  }

  /* Ensure images fill perfectly */
  .show-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block; /* Removes tiny extra space below images */
  }
</style>
</style>



<header class="slim-header" role="banner">
<div class="container header-flex">
    <!-- Clean Brand Logo Anchor -->
    <a href="/" class="logo" title="@lang('king.header.logo_title')" rel="home">
        <strong>Bobres</strong><span>TV</span>
    </a>

    <!-- Navigation Area -->
    <nav class="nav-links" role="navigation" itemscope itemtype="http://schema.org/SiteNavigationElement">
        <!-- Direct anchor references to your main landing content if needed, keeping it minimal -->
    </nav>

    <!-- High-Converting Action Panel for Paid Ads -->
    <div class="header-actions">
        <a href="https://api.whatsapp.com/send?phone=447482795110&text=@lang('king.header.whatsapp_text')"
           class="btn-subscribe"
           target="_blank"
           rel="nofollow noopener noreferrer"
           title="@lang('king.header.button_title')">
           <i class="fab fa-whatsapp" aria-hidden="true"></i> @lang('king.header.button_text')
        </a>
    </div>
</div>

<style>
    /* Optionnel : Style pour faire ressortir le bouton WhatsApp */
    .btn-subscribe {
        background: #25D366; /* Couleur officielle WhatsApp */
        color: white;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.3s ease, background 0.3s ease;
    }

    .btn-subscribe:hover {
        background: #128C7E;
        transform: scale(1.05);
        color: white;
    }

    .btn-subscribe i {
        font-size: 1.2rem;
    }
</style>


<style>
  .streaming-hub { background: #000; padding: 20px; }

  /* Scrolling Logic */
  .scrolling-row { overflow: hidden; width: 100%; }
  .scrolling-wrapper { display: inline-flex; animation: scroll-left 40s linear infinite; }
  @keyframes scroll-left { from { transform: translateX(0); } to { transform: translateX(-50%); } }
  .scrolling-row:hover .scrolling-wrapper { animation-play-state: paused; }

  /* Standard Slide (Live/Series) */
  .show-slide {
    width: 150px;
    height: 106px;
    flex-shrink: 0;
    margin-right: 10px;
    position: relative;
    border-radius: 8px;
    overflow: hidden;
  }

  /* Movie Slide (Bigger and Taller) */
  .movie-slide {
    width: 260px; /* Increased width */
    height: 400px; /* Increased height - change this to adjust how tall they are */
  }

  .show-slide img { width: 100%; height: 100%; object-fit: cover; transition: 0.3s; }
  .show-slide:hover img { transform: scale(1.05); }

  .extra { position: absolute; bottom: 0; width: 100%; height: 20px; background: rgba(0,0,0,0.5); }
</style>


  </div>
</header>


<section class="pro-hero" aria-labelledby="hero-title">
    <div class="hero-bg"></div>

    <div class="container hero-grid">
        <div class="hero-text">
            <div class="review-badge">
                <span>
                    <strong>@lang('king.hero.rating_bold')</strong>
                    @lang('king.hero.rating_text')
                    <strong>BobresTV</strong>
                    @lang('king.hero.rating_users')
                </span>
            </div>

            <h1 id="hero-title">
                <span class="text-gradient">@lang('king.hero.title_gradient')</span>:
                @lang('king.hero.title_main')
            </h1>

            <p class="hero-subtitle">
                @lang('king.hero.subtitle_1')
                Powered by
                <span class="highlight-text">@lang('king.hero.subtitle_highlight')</span>
                @lang('king.hero.subtitle_2')
            </p>

            <div class="hero-features">
                <div class="feat"><i class="fa-solid fa-bolt"></i> @lang('king.hero.feat_zapping')</div>
                <div class="feat"><i class="fa-solid fa-tv"></i> @lang('king.hero.feat_devices')</div>
                <div class="feat"><i class="fa-solid fa-shield-halved"></i> @lang('king.hero.feat_uptime')</div>
            </div>
        </div>
    </div>
</section>

<style>
.pro-hero {
    position: relative;
    min-height: 80vh;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.hero-bg {
    position: absolute;
    inset: 0;
    background-image: url('{{ asset("iptv-v2/images/backgound.jpg") }}');
    background-size: cover;
    background-position: center;
}

.hero-bg::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,.65);
}

.hero-grid {
    position: relative;
    z-index: 2;
}

.hero-text {
    color: #fff;
}
</style>
<section class="streaming-hub">

  <!-- LIVE CHANNELS (Looping) -->
  <div class="scrolling-row" id="livelist">
    <div class="scrolling-wrapper">
      <!-- Your items, duplicated once for the seamless loop -->
        <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/1.jpg') }}" title="ESPN"  alt="ESPN" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/2.jpg') }}" title="APPLE TV+"  alt="APPLE TV+" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/3.jpg') }}" title="ARD"  alt="ARD" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/4.jpg') }}" title="BBC"   alt="BBC" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/5.jpg') }}" title="BIEN SPORTS"  alt="BIEN SPORTS" />

          </div>
           <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/6.jpg') }}" title="CANAL +"   alt="CANAL +"  />

          </div>    <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/7.jpg') }}" title="CRUNCHYROLL"  alt="CRUNCHYROLL"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/8.jpg') }}" title="DAZN"  alt="DAZN"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/9.jpg') }}" title="DISNEY +"  alt="DISNEY +" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/10.jpg') }}" title="FORMULA 1"  alt="FORMULA 1" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/11.jpg') }}" title="FOX"  alt="FOX" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/12.jpg') }}" title="HBO"  alt="HBO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/13.jpg') }}" title="SKY SPORTS"  alt="SKY SPORTS"  />

          </div>
          <!-- dp -->
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/14.jpg') }}" title="ZDF"   alt="ZDF"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/15.jpg') }}" title="3SAT"   alt="3SAT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/16.jpg') }}" title="JOYUN"   alt="JOYUN"  />

          </div>
         <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/17.jpg') }}"  alt=""  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/18.jpg') }}" title="MAGENTA"  alt="MAGENTA"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/19.jpg') }}" title="MOTOGP"  alt="MOTOGP"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/20.jpg') }}" title="MUBI"  alt="MUBI"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/21.jpg') }}" title="NBA"  alt="NBA"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" title="NETFLIX"  alt="NETFLIX"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/23.jpg') }}" title="NATIONAL GEOGRAPHIC"   alt="NATIONAL GEOGRAPHIC"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/24.jpg') }}" title="PRIME VIDEO"  alt="PRIME VIDEO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/25.jpg') }}" title="ROKUTEN"  alt="ROKUTEN"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/26.jpg') }}" title="RTL"  alt="RTL"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/27.jpg') }}" title="BT"   alt="BT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/28.jpg') }}" title="SQT"  alt="SQT" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/29.jpg') }}" title="TV NOW PREMIUM"  alt="TV NOW PREMIUM"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/30.jpg') }}" title="TNT"  alt="TNT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/31.jpg') }}" title="VIMEO"  alt="VIMEO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/32.jpg') }}" title="UFC"   alt="UFC"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/33.jpg') }}" title="WAIPU TV"  alt="WAIPU TV"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/34.jpg') }}" title="ZATTOD"  alt="ZATTOD"  />

          </div>


          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/bloomberg.png') }}" title="bloomberg"  alt="bloomberg"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/cnbc.jpeg') }}" title="cnbc"   alt="cnbc"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/cnn.png') }}" title="cnn"   alt="cnn"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/duetsche_welle.jpg') }}" title="duetsche welle"  alt="duetsche welle"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/euro_news.jpg') }}" title="euro news"  alt="euro news"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/mtv.jpeg') }}" title="mtv"   alt="mtv"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/Nova_International.png') }}" title="Nova International"  alt="Nova International"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/TF1.jpg') }}" title="TF1"   alt="TF1"  />

          </div>

          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/20.jpg') }}" title="MUBI"   alt="MUBI"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/21.jpg') }}" title="NBA"   alt="NBA"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" title="NETFLIX"  alt="NETFLIX"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/23.jpg') }}" title="NATIONAL GEOGRAPHIC"  alt="NATIONAL GEOGRAPHIC"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/24.jpg') }}" title="PRIME VIDEO"  alt="PRIME VIDEO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/25.jpg') }}" title="ROKUTEN"  alt="ROKUTEN"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/26.jpg') }}" title="RTL"   alt="RTL"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/27.jpg') }}" title="BT"  alt="BT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/28.jpg') }}" title="SQT"  alt="SQT" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/29.jpg') }}" title="TV NOW PREMIUM"   alt="TV NOW PREMIUM"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/30.jpg') }}" title="TNT"   alt="TNT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/31.jpg') }}" title="VIMEO"  alt="VIMEO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/32.jpg') }}" title="UFC"   alt="UFC"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/33.jpg') }}" title="WAIPU TV"  alt="WAIPU TV"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/34.jpg') }}" title="ZATTOD"  alt="ZATTOD"  />

          </div>    <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/20.jpg') }}" title="MUBI"   alt="MUBI"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/21.jpg') }}" title="NBA"   alt="NBA"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" title="NETFLIX"  alt="NETFLIX"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/23.jpg') }}" title="NATIONAL GEOGRAPHIC"  alt="NATIONAL GEOGRAPHIC"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/24.jpg') }}" title="PRIME VIDEO"  alt="PRIME VIDEO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/25.jpg') }}" title="ROKUTEN"  alt="ROKUTEN"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/26.jpg') }}" title="RTL"  alt="RTL"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/27.jpg') }}" title="BT"  alt="BT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/28.jpg') }}"  alt="SQT" />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/29.jpg') }}" title="TV NOW PREMIUM"  alt="TV NOW PREMIUM"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/30.jpg') }}" title="TNT"  alt="TNT"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/31.jpg') }}" title="VIMEO"  alt="VIMEO"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/32.jpg') }}" title="UFC"  alt="UFC"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/33.jpg') }}" title="WAIPU TV"  alt="WAIPU TV"  />

          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/34.jpg') }}" title="ZATTOD"  alt="ZATTOD"  />

          </div>
    </div>
  </div>



  <!-- MOVIES (Now Looping) -->
  <div class="scrolling-row" id="movieslist">
    <div class="scrolling-wrapper">

        <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/3 Days in Quiberon (2018).jpg') }}" title="3 Days in Quiberon (2018)"  alt="3 Days in Quiberon (2018)" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Aguirre, the Wrath of God (1972).jpg') }}" title="Aguirre, the Wrath of God"   alt="Aguirre, the Wrath of God" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Avengers Endgame _(2019).jpg') }}" title="Avengers Endgame"  alt="Avengers Endgame" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Balloon (2018).jpg') }}" title="Balloon"  alt="Balloon" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Black Panther (2018).jpg') }}" title="Black Panther"  alt="Black Panther" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Bohemian Rhapsody (2018).jpg') }}" title="Bohemian Rhapsody"  alt="Bohemian Rhapsody" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Captain America  Civil War (2016).jpg') }}" title="Captain America  Civil War"  alt="Captain America  Civil War" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Downfall (2004).jpg') }}" title="Downfall"  alt="Downfall" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Dunkirk (2017).jpg') }}" title="Dunkirk"  alt="Dunkirk" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Frozen 2 (2019).jpg') }}" title="Frozen 2"  alt="Frozen 2" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Good Bye, Lenin! (2003).jpg') }}" title="Good Bye, Lenin!"  alt="Good Bye, Lenin!" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/In the Aisles (2018).jpg') }}" title="In the Aisles"  alt="In the Aisles" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Interstellar (2014).jpg') }}" title="Interstellar"  alt="Interstellar" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Joker (2019).jpg') }}" title="Joker"   alt="Joker" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/fritz long (1931).jpg') }}" title="fritz long"  alt="fritz long" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Metropolis (1927).jpg') }}" title="Metropolis (1927).jpg"  alt="Metropolis (1927).jpg" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Once Upon a Time in Hollywood.jpg') }}" title="Once Upon a Time in Hollywood"  alt="Once Upon a Time in Hollywood" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/run lola run .jpg') }}" title="Run Lola Run"  alt="Run Lola Run" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Spider-Man   Homecoming (2017).jpg') }}" title="Spider-Man  Homecoming"  alt="Spider-Man  Homecoming" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Star Wars The Rise of Skywalker (2019).jpg') }}" title="Star Wars The Rise of Skywalker"  alt="Star Wars The Rise of Skywalker" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Systemsprenger (2019).jpg') }}" title="Systemsprenger"  alt="Systemsprenger" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Cabinet of Dr. Caligari (1920).jpg') }}" title="The Cabinet of Dr. Caligari"  alt="The Cabinet of Dr. Caligari" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/the captain.jpg') }}" title="The Captain"  alt="The Captain" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Lion King (2019).jpg') }}" title="The Lion King"  alt="The Lion King" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Martian (2015).jpg') }}" title="The Martian"  alt="The Martian" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Revenant (2015).jpg') }}" title="The Revenant"  alt="The Revenant" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Shape of Water (2017).jpg') }}" title="The Shape of Water"  alt="The Shape of Water" />

          </div>


          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Silent Revolution (2018).jpg') }}" title="The Silent Revolution"  alt="The Silent Revolution" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Tin Drum (1979).jpg') }}" title="The Tin Drum"   alt="The Tin Drum" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Tobacconist (2018).jpg') }}" title="The Tobacconist"  alt="The Tobacconist" />

          </div>


          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/the_lives_of_others.jpg') }}" title="the lives of Others"  alt="the lives of Others" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Toni Erdmann (2016).jpg') }}" title="Toni Erdmann"  alt="Toni Erdmann" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Transit (2018).jpg') }}" title="Transit"  alt="Transit" />

          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Victoria (2015).jpg') }}" title="Victoria"  alt="Victoria" />

          </div>
    </div>
  </div>


  <!-- SERIES (Looping) -->
  <div class="scrolling-row" id="serieslist">
    <div class="scrolling-wrapper">
    <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Alarm für Cobra 11.jpg') }}" title="Alarm für Cobra 11.jpg"  alt="Alarm für Cobra 11.jpg" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Babylon Berlin.jpg') }}" title="Babylon Berlin"  alt="Babylon Berlin" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Bad Banks (2018-2020).jpg') }}" title="Bad Banks"   alt="Bad Banks" />

          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Better Call Saul.jpg') }}" title="Better Call Saul"  alt="Better Call Saul" />

          </div>



          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Big Little Lies.jpg') }}" title="Big Little Lies"  alt="Big Little Lies" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Black Mirror.jpg') }}" title="Black Mirror"   alt="Black Mirror" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/breaking-bad-wallpaper-preview.jpg') }}" title="breaking bad"   alt="breaking bad" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Charité (2017-present).jpg') }}" title="Charité"  alt="Charité" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Chernobyl.jpg') }}" title="Chernobyl"  alt="Chernobyl" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Dark (2017-2020).png') }}" title="Dark"  alt="Dark" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/das bootsss.jpg') }}" title="das boot"  alt="das boot" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Der Alte (1977-present).jpg') }}" title="Der Alte"  alt="Der Alte" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Der Tatortreiniger (2011-2018).jpg') }}" title="Der Tatortreiniger"  alt="Der Tatortreiniger" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Derrick (1974-1998).jpg') }}" title="Derrick"  alt="Derrick" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Dogs of Berlin (2018).jpg') }}" title="Dogs of Berlin"  alt="Dogs of Berlin" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Fargo.jpg') }}" title="Fargo"  alt="Fargo" />

          </div>



          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Forsthaus Falkenau (1989-2013).jpg') }}" title="Forsthaus Falkenau"   alt="Forsthaus Falkenau" />

          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Game of Thrones.jpg') }}" title="Game of Thrones"  alt="Game of Thrones" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/House of Cards.jpg') }}" title="House of Cards"  alt="House of Cards" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/House of the Dragon.jpg') }}" title="House of the Dragon"  alt="House of the Dragon" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/How to Sell Drugs Online (Fast) (2019-present).jpg') }}" title="How to Sell Drugs"  alt="How to Sell Drugs" />

          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/In aller Freundschaft.jpg') }}" title="In aller Freundschaft"  alt="In aller Freundschaft" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Killing Eve.jpg') }}" title="Killing Eve"   alt="Killing Eve" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Mindhunter.JPG') }}" title="Mindhunter"  alt="Mindhunter" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Narcos .jpg') }}" title="Narcos"  alt="Narcos" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Peaky Blinders.jpg') }}" title="Peaky Blinders"  alt="Peaky Blinders" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Polizeiruf 110.jpg') }}" title="Polizeiruf 110"  alt="Polizeiruf 110" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/SOKO Leipzig.jpg') }}" title="SOKO Leipzig"  alt="SOKO Leipzig" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Stranger Things.jpg') }}" title="Stranger Things"  alt="Stranger Things" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/succession.webp') }}" title="Succession"  alt="Succession" />

          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Tatort.jpg') }}" title="Tatort"  alt="Tatort" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Big Bang Theory.jpg') }}" title="The Big Bang Theory"  alt="The Big Bang Theory" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Crown.jpg') }}" title="The Crown"  alt="The Crown" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Handmaid Tale.jpg') }}" title="The Handmaid's Tale"  alt="The Handmaid's Tale" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Haunting of Hill House.jpg') }}" title="The Haunting of Hill House"  alt="The Haunting of Hill House" />

          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Unsere Mütter, unsere Väter.jpg') }}" title="Unsere Mütter, unsere Väter"  alt="Unsere Mütter, unsere Väter" />

          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Weissensee.jpg') }}" title="Weissensee"  alt="Weissensee" />

          </div>

    </div>


<div style="display: flex; justify-content: center; align-items: center; padding: 20px;">
    <a href="https://testadsthree-79cb1405445a.herokuapp.com/playlist"
       target="_blank"
       rel="nofollow"
       class="btn-king btn-blue"
       style="background-color: white; color: #2563eb; border: 2px solid #2563eb; padding: 12px 24px; border-radius: 16px; text-decoration: none; font-weight: bold; transition: all 0.3s ease;">
       PlayList
    </a>
</div>
  </div>
</section>

<style>
  .streaming-hub { background: #000; padding: 5px; }



  .scrolling-row { overflow: hidden; width: 100%; }
  .scrolling-wrapper { display: inline-flex; animation: scroll-left 30s linear infinite; }
  @keyframes scroll-left { from { transform: translateX(0); } to { transform: translateX(-50%); } }
  .scrolling-row:hover .scrolling-wrapper { animation-play-state: paused; }

  /* Grid Layout for Movies */
  .movie-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px; }

  /* Standard Slide Style */
   .show-slide img { width: 100%; height: 100%; object-fit: cover; transition: 0.3s; }
  .show-slide:hover img { transform: scale(1.1); }

 #serieslist .show-slide { width: 200px !important; height: 106px; flex-shrink: 0; margin-right: 15px; position: relative; border-radius: 8px; overflow: hidden; }
 #livelist .show-slide { width: 100px !important; height: 106px; flex-shrink: 0; margin-right: 15px; position: relative; border-radius: 8px; overflow: hidden; }
 #movieslist .show-slide { width: 250px !important; height: 106px; flex-shrink: 0; margin-right: 15px; position: relative; border-radius: 8px; overflow: hidden; }


  .extra { position: absolute; bottom: 0; width: 100%; height: 20px; background: rgba(0,0,0,0.5); }
</style>

<main>
<section class="king-features">
  <div class="container">
    <div class="section-header">
      <span class="proof-badge">@lang('king.features.badge')</span>
      <h2>@lang('king.features.heading_1') <span class="text-gradient">BobresTV</span>?</h2>
      <p>@lang('king.features.subheading')</p>
    </div>

    <div class="bento-grid">
      <!-- Live TV -->
      <article class="glass-card">
        <div class="icon-box">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="15" x="2" y="7" rx="2" ry="2"></rect><polyline points="17 2 12 7 7 2"></polyline></svg>
        </div>
        <h3>@lang('king.features.live_title')</h3>
        <p>@lang('king.features.live_desc')</p>
        <span class="card-footer">@lang('king.features.live_footer')</span>
      </article>

      <!-- VOD -->
      <article class="glass-card highlight">
        <div class="icon-box">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M7 3v18"></path><path d="M3 7.5h4"></path><path d="M3 12h18"></path><path d="M3 16.5h4"></path><path d="M17 3v18"></path><path d="M17 7.5h4"></path><path d="M17 16.5h4"></path></svg>
        </div>
        <h3>@lang('king.features.vod_title')</h3>
        <p>@lang('king.features.vod_desc')</p>
        <span class="card-footer">@lang('king.features.vod_footer')</span>
      </article>

      <!-- Technology -->
      <article class="glass-card">
        <div class="icon-box">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
        </div>
        <h3>@lang('king.features.tech_title')</h3>
        <p>@lang('king.features.tech_desc')</p>
        <span class="card-footer">@lang('king.features.tech_footer')</span>
      </article>
    </div>
  </div>
</section><section class="how-it-works section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="badge-pill"><i class="fas fa-shopping-cart"></i> @lang('king.process.badge')</span>
            <h2>@lang('king.process.title')</h2>
            <p class="lead-text">@lang('king.process.subtitle')</p>
        </div>

        <div class="steps-container">
            <!-- Step 1 -->
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon"><i class="fas fa-shopping-basket"></i></div>
                <h3>@lang('king.process.step1_title')</h3>
                <p>@lang('king.process.step1_desc')</p>
                <span class="step-time"><i class="far fa-clock"></i> @lang('king.process.step1_time')</span>
            </div>

            <!-- Step 2 -->
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon"><i class="fas fa-credit-card"></i></div>
                <h3>@lang('king.process.step2_title')</h3>
                <p>@lang('king.process.step2_desc')</p>
                <span class="step-time"><i class="far fa-clock"></i> @lang('king.process.step2_time')</span>
            </div>

            <!-- Step 3 -->
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h3>@lang('king.process.step3_title')</h3>
                <p>@lang('king.process.step3_desc')</p>
                <span class="step-time"><i class="far fa-clock"></i> @lang('king.process.step3_time')</span>
            </div>

            <!-- Step 4 -->
            <div class="step-card highlight">
                <div class="step-number">4</div>
                <div class="step-icon"><i class="fas fa-play-circle"></i></div>
                <h3>@lang('king.process.step4_title')</h3>
                <p>@lang('king.process.step4_desc')</p>
                <span class="step-time">@lang('king.process.step4_time')</span>
            </div>
        </div>

        <!-- Inclusions Box -->
        <div class="inclusions-box">
            <div class="inclusions-header">
                <h3><i class="fas fa-check-circle"></i> @lang('king.process.inc_header')</h3>
            </div>
            <div class="inclusions-grid">
                <div class="inc-item"><i class="fas fa-key"></i> @lang('king.process.inc_key')</div>
                <div class="inc-item"><i class="fas fa-link"></i> @lang('king.process.inc_link')</div>
                <div class="inc-item"><i class="fas fa-mobile-alt"></i> @lang('king.process.inc_app')</div>
                <div class="inc-item"><i class="fas fa-book"></i> @lang('king.process.inc_guide')</div>
                <div class="inc-item"><i class="fas fa-user-shield"></i> @lang('king.process.inc_dashboard')</div>
                <div class="inc-item"><i class="fas fa-headset"></i> @lang('king.process.inc_support')</div>
                <div class="inc-item"><i class="fas fa-sync"></i> @lang('king.process.inc_updates')</div>
                <div class="inc-item"><i class="fas fa-medal"></i> @lang('king.process.inc_guarantee')</div>
            </div>
        </div>
    </div>
</section>

<section class="king-pricing" id="pricing">
    <div class="pricing-container">
        <div class="pricing-header">
            <span class="offer-badge"><i class="fas fa-money-bill-wave"></i> @lang('king.pricing.badge')</span>
            <h1>@lang('king.pricing.title')</h1>
            <p>@lang('king.pricing.subtitle_1')<br>
            <strong>@lang('king.pricing.subtitle_bold')</strong></p>
        </div>

        <div class="pricing-grid">
            <!-- 3 Months Plan Card -->
            <div class="king-card">
                <div class="card-title">@lang('king.pricing.plan_3m_title')</div>
                <div class="card-price">39<span>€</span></div>
                <div class="card-subtext">@lang('king.pricing.plan_3m_sub')</div>
                <ul class="card-features">
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_channels')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_vod')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_quality')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_catchup')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_support')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_app')</li>
                </ul>
                <a href="{{ url('/checkout') }}?duration=3&price=39&plan=premium_3m"
                   rel="nofollow"
                   class="btn-king btn-teal">@lang('king.pricing.btn_3m')</a>
            </div>

            <!-- 6 Months Plan Card -->
            <div class="king-card">
                <div class="card-title">@lang('king.pricing.plan_6m_title')</div>
                <div class="card-price">49<span>€</span></div>
                <div class="card-subtext">@lang('king.pricing.plan_6m_sub')</div>
                <ul class="card-features">
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_channels')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_vod')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_quality')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_catchup')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_support')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_app')</li>
                </ul>
                <a href="{{ url('/checkout') }}?duration=6&price=49&plan=premium_6m"
                   rel="nofollow"
                   class="btn-king btn-mint">@lang('king.pricing.btn_6m')</a>
            </div>

            <!-- 12 Months Plan Card (Active) -->
            <div class="king-card active-glow">
                <div class="card-title">@lang('king.pricing.plan_12m_title')</div>
                <div class="card-price">59<span>€</span></div>
                <div class="card-subtext">@lang('king.pricing.plan_12m_sub')</div>
                <ul class="card-features">
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_channels')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_vod')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_quality')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_catchup')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_vip_support')</li>
                    <li><i class="fas fa-check"></i> @lang('king.pricing.feat_app')</li>
                </ul>
                <a href="{{ url('/checkout') }}?duration=12&price=59&plan=premium_12m"
                   rel="nofollow"
                   class="btn-king btn-blue">@lang('king.pricing.btn_12m')</a>
            </div>
        </div>

        <div class="trust-row">
            <div class="trust-badge">
                <i class="fas fa-gift"></i>
                <span><strong>@lang('king.pricing.trust_1_bold')</strong><br>@lang('king.pricing.trust_1_text')</span>
            </div>
            <div class="trust-badge">
                <i class="fas fa-bolt"></i>
                <span><strong>@lang('king.pricing.trust_2_bold')</strong><br>@lang('king.pricing.trust_2_text')</span>
            </div>
            <div class="trust-badge">
                <i class="fas fa-shield-alt"></i>
                <span><strong>@lang('king.pricing.trust_3_bold')</strong><br>@lang('king.pricing.trust_3_text')</span>
            </div>
        </div>
    </div>
</section>




<style>



.banner {
    max-width: 1100px;
    /* 10px top/bottom, auto left/right */
    margin: 10px auto;
    position: relative;
    overflow: hidden;
    border-radius: 32px;
    min-height: 420px;
    background: #ffffff;
    box-shadow: 0 25px 60px rgba(0, 0, 0, .35);
}

.banner::before{
    content:"";
    position:absolute;
    inset:0;
    background:url("https://images.unsplash.com/photo-1547347298-4074fc3086f0?q=80&w=1800&auto=format&fit=crop")
    center/cover;
    opacity:.18;
    transform:scale(1.1);
}

.banner::after{
    content:"";
    position:absolute;
    inset:0;
    background:
    linear-gradient(
      90deg,
      #050B14 0%,
      rgba(5,11,20,.95) 35%,
      rgba(5,11,20,.65) 65%,
      transparent 100%
    );
}

.content{
    position:relative;
    z-index:2;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:40px;
    padding:50px;
}

.left{
    max-width:550px;
}

.badge{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:10px 18px;
    border-radius:999px;
    border:1px solid rgba(255,255,255,.15);
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(10px);
    color:#fff;
    font-size:12px;
    letter-spacing:2px;
    text-transform:uppercase;
    font-weight:700;
}

.badge span{
    color:#f7d64a;
}

.title{
    margin-top:18px;
    color:#fff;
    font-size:58px;
    line-height:1;
    font-weight:900;
}

.title .highlight{
    display:block;
    background:linear-gradient(90deg,#ffe24b,#f5b700);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.desc{
    margin-top:18px;
    color:#d8d8d8;
    font-size:16px;
    line-height:1.7;
    max-width:520px;
}

.features{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-top:24px;
}

.feature{
    background:rgba(0,0,0,.55);
    border:1px solid rgba(255,255,255,.1);
    border-radius:12px;
    padding:10px 16px;
    color:#fff;
    font-size:13px;
    font-weight:600;
}

.actions{
    margin-top:26px;
    display:flex;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
}

.btn{
    border:none;
    cursor:pointer;
    border-radius:999px;
    padding:15px 32px;
    background:linear-gradient(90deg,#ffe437,#f5ba00);
    color:#000;
    font-size:14px;
    font-weight:800;
    letter-spacing:2px;
    text-transform:uppercase;
    transition:.3s;
}

.btn:hover{
    transform:translateY(-3px);
}

.secure{
    color:#d4d4d4;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.08);
    padding:10px 18px;
    border-radius:999px;
    font-size:13px;
}

.right{
    width:420px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

.cards{
    position:relative;
    width:340px;
    height:220px;
}

.card{
    position:absolute;
    width:140px;
    height:190px;
    overflow:hidden;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,.45);
}

.card img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.left-card{
    left:0;
    bottom:0;
    transform:rotate(-12deg);
}

.center-card{
    left:50%;
    top:0;
    transform:translateX(-50%);
    border:3px solid #00ffd5;
}

.right-card{
    right:0;
    bottom:0;
    transform:rotate(12deg);
}

.countdown{
    margin-top:30px;
    text-align:center;
    color:#fff;
}

.countdown h4{
    font-size:11px;
    letter-spacing:4px;
    margin-bottom:14px;
    text-transform:uppercase;
}

.timer{
    display:flex;
    align-items:flex-start;
    gap:8px;
}

.box{
    min-width:78px;
}

.number{
    background:rgba(0,0,0,.55);
    border-radius:12px;
    padding:12px;
    font-size:34px;
    font-weight:900;
}

.label{
    margin-top:8px;
    font-size:11px;
    letter-spacing:2px;
    text-transform:uppercase;
}

.separator{
    font-size:34px;
    font-weight:900;
    margin-top:8px;
}

.note{
    margin-top:14px;
    font-size:12px;
    color:#e6e6e6;
}

@media(max-width:900px){

    .content{
        flex-direction:column;
        text-align:center;
    }

    .left{
        max-width:100%;
    }

    .features{
        justify-content:center;
    }

    .actions{
        justify-content:center;
    }

    .title{
        font-size:42px;
    }

    .right{
        width:100%;
    }
}
</style>
<section class="king-social-proof-light">
    <div class="proof-container">
        <div class="proof-header">
            <span class="proof-badge">⭐ @lang('king.proof.badge')</span>
            <h2>@lang('king.proof.title')</h2>
            <p>@lang('king.proof.subtitle')</p>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-chart-line"></i>
                <h3>@lang('king.proof.stat1_num')</h3>
                <p>@lang('king.proof.stat1_title')</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-star"></i>
                <h3>@lang('king.proof.stat2_num')</h3>
                <p>@lang('king.proof.stat2_title')</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-sync-alt"></i>
                <h3>@lang('king.proof.stat3_num')</h3>
                <p>@lang('king.proof.stat3_title')</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-shield-alt"></i>
                <h3>@lang('king.proof.stat4_num')</h3>
                <p>@lang('king.proof.stat4_title')</p>
            </div>
        </div>

        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Amazing quality. No lag during major live sports events!"</p>
                <div class="user-info">
                    <div class="avatar">JD</div>
                    <div class="details"><span class="name">David P.</span><span class="location">London</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Great customer support. Helped me set up my Smart TV in under 5 minutes."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #10b981;">ML</div>
                    <div class="details"><span class="name">Marie L.</span><span class="location">New York</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Finally a stable streaming! No constant freezing. Highly recommended."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #f59e0b;">KK</div>
                    <div class="details"><span class="name">Kevin K.</span><span class="location">Toronto</span></div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Tested the 24h trial and bought a plan immediately. Best value for money."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #ec4899;">NA</div>
                    <div class="details"><span class="name">Nadia A.</span><span class="location">Chicago</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"The Catch-up/Replay feature is seamless. Interface is fast and intuitive."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #14b8a6;">OL</div>
                    <div class="details"><span class="name">Oliver L.</span><span class="location">Sydney</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Subscribed for 3 years now. Channels are always updated regularly."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #8b5cf6;">YM</div>
                    <div class="details"><span class="name">Sam M.</span><span class="location">Dubai</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Streams perfectly even with average internet speeds. App is very lightweight."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #f43f5e;">CL</div>
                    <div class="details"><span class="name">Claire V.</span><span class="location">Dublin</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Ultra-responsive WhatsApp support team. Answered my technical questions late at night."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #0ea5e9;">TG</div>
                    <div class="details"><span class="name">Thomas G.</span><span class="location">Los Angeles</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="quote">"Perfect for the whole family. Beautiful 4K picture quality with zero buffering."</p>
                <div class="user-info">
                    <div class="avatar" style="background: #4ade80;">FB</div>
                    <div class="details"><span class="name">Frank B.</span><span class="location">Miami</span></div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
/* Base Grid Settings */
.pricing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* Changed from 4 to 3 columns to perfectly fit your 3 plans */
    gap: 20px;
    padding: 20px 0;
    max-width: 1200px;
    margin: 0 auto; /* Centers the grid nicely on wider screens */
}

.trust-row {
    display: flex;
    justify-content: space-around;
    gap: 20px;
    margin-top: 40px;
    flex-wrap: wrap;
}

/* Responsive Breakpoints */
@media (max-width: 992px) {
    .pricing-grid {
        grid-template-columns: repeat(2, 1fr); /* Smooth transition to 2 columns on small tablets/landscape mobile */
    }
}

@media (max-width: 768px) {
    .pricing-grid {
        grid-template-columns: 1fr; /* 1 clean column layout for smartphones */
        padding: 10px;
    }

    .pricing-header h1 {
        font-size: 1.8rem;
    }

    .king-card {
        margin-bottom: 10px;
    }

    .active-glow {
        transform: scale(1.02); /* Less aggressive scale on mobile to prevent layout clipping */
    }

    .trust-row {
        flex-direction: column;
        align-items: flex-start;
        padding-left: 20px;
    }

    .trust-badge {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
}
</style>
<section id="faq" class="section-padding faq-section">
    <div class="container">
        <div class="text-center faq-header">
            <span class="badge-blue"><i class="fas fa-question-circle"></i> @lang('king.faq.badge')</span>
            <h2 class="section-title">@lang('king.faq.title')</h2>
            <p class="section-subtitle">@lang('king.faq.subtitle_1') <strong>@lang('king.faq.subtitle_bold')</strong>.</p>
        </div>

        <div class="faq-grid">
            <!-- 1. Purchase & Renewal -->
            <div class="faq-item">
                <button class="faq-question">
                    <span>@lang('king.faq.q1')</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>@lang('king.faq.a1_1') <a href="#pricing">@lang('king.faq.a1_link')</a> @lang('king.faq.a1_2')</p>
                </div>
            </div>

            <!-- 2. Delivery Time -->
            <div class="faq-item">
                <button class="faq-question">
                    <span>@lang('king.faq.q2')</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>@lang('king.faq.a2')</p>
                </div>
            </div>

            <!-- 3. Device Compatibility & Apps -->
            <div class="faq-item">
                <button class="faq-question">
                    <span>@lang('king.faq.q3')</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>@lang('king.faq.a3_1') <strong>@lang('king.faq.a3_bold')</strong> @lang('king.faq.a3_2')</p>
                </div>
            </div>

            <!-- 4. Multiple Screens -->
            <div class="faq-item">
                <button class="faq-question">
                    <span>@lang('king.faq.q4')</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>@lang('king.faq.a4_1') <strong>@lang('king.faq.a4_bold')</strong> @lang('king.faq.a4_2')</p>
                </div>
            </div>

            <!-- 5. Internet Requirements -->
            <div class="faq-item">
                <button class="faq-question">
                    <span>@lang('king.faq.q5')</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>@lang('king.faq.a5')</p>
                </div>
            </div>

            <!-- 6. VPN Support -->
            <div class="faq-item">
                <button class="faq-question">
                    <span>@lang('king.faq.q6')</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>@lang('king.faq.a6')</p>
                </div>
            </div>
        </div>
    </div>
</section>


    </main><footer class="main-footer">
    <div class="container footer-grid">
        <div class="footer-column brand-info">
            <div class="logo">Bobres<span>TV</span></div>
            <p>@lang('king.footer.brand_desc')</p>
            <div class="social-icons">
                <a href="#" aria-label="@lang('king.footer.social_tg')"><i class="fab fa-telegram"></i></a>
                <a href="#" aria-label="@lang('king.footer.social_x')"><i class="fab fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-column trust-section">
            <h4>@lang('king.footer.payment_title')</h4>
            <div class="payment-methods">
                <i class="fab fa-cc-visa" title="Visa"></i>
                <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                <i class="fab fa-cc-paypal" title="PayPal"></i>
                <i class="fab fa-bitcoin" title="Crypto"></i>
            </div>
            <div class="trust-badges">
                <div class="badge">
                    <i class="fas fa-user-shield"></i>
                    <span>@lang('king.footer.badge_ssl')</span>
                </div>
                <div class="badge">
                    <i class="fas fa-headset"></i>
                    <span>@lang('king.footer.badge_support')</span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container bottom-flex">
            <p>&copy; 2026 <strong>BobresTV</strong> @lang('king.footer.rights')</p>
            <div class="server-status">
                <span class="status-dot"></span> @lang('king.footer.server_status')
            </div>
        </div>
    </div>
</footer>
<script>
    function redirectToCheckout(targetDuration) {
    // Replace this logic with how you actually retrieve your user's email address
    // Example: document.getElementById('user-email-input').value;
    let targetEmail = "test@example.com";

    // Encode parameters to prevent issues with special characters in email addresses
    let encodedEmail = encodeURIComponent(targetEmail);
    let encodedDuration = encodeURIComponent(targetDuration);

    // Redirect the browser window
    window.location.href = `/?email=${encodedEmail}&duration=${encodedDuration}`;
}

</script>
</body>
</html>

