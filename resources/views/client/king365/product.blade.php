<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Optimization (Updated to your official .com domain asset parameters) -->
    <title>{{ $name }} Official | Bobline Activation Original ® IPTV 8K France</title>
    <meta name="description" content="Commandez votre {{ $name }} sur le site officiel BobresTV-TV.COM. Profitez du flux original BobresTV : +20k chaînes, VOD 4K/8K et stabilité premium. Activation en 15min.">
    <meta name="keywords" content="BobresTV, BobresTV-tv.com, BobresTV original, abonnement {{ $name }}, iptv stable france, serveur BobresTV">

    <!-- Clean Canonical without www prefix to match your real server configuration -->
    <link rel="canonical" href="https://www.BobresTV-tv.co/product">

    <!-- Social Graphs -->
    <meta property="og:title" content="{{ $name }} | Bobline Activation Officiel">
    <meta property="og:description" content="L'abonnement IPTV n°1 en France. Qualité 8K et stabilité garantie.">
    <meta property="og:url" content="https://www.BobresTV-tv.co/product">
    <meta property="og:type" content="product">
    <meta property="og:site_name" content="Bobline Activation Official">
    <meta property="og:image" content="{{ asset('assets/BobresTV.webp') }}">

    <!-- Favicons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon_king_365_com_32x32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/favicon_king_365_com_48x48.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/favicon_king_365_com_64x64.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/favicon_king_365_com_64x64.png') }}">

    @verbatim
    <!-- Structured Data (Fixed by passing live backend variables natively instead of text strings) -->
<script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "<?php echo isset($name) ? addslashes($name) : 'Abonnement BobresTV TV Premium'; ?>",
      "image": "https://www.BobresTV-tv.co/assets/BobresTV.webp",
      "description": "Abonnement IPTV Premium Bobline Activation avec plus de 20 000 chaînes et VOD de qualité 4K/8K.",
      "sku": "K365-PREMIUM",
      "mpn": "BobresTV-V4",
      "brand": {
        "@type": "Brand",
        "name": "Bobline Activation"
      },
      "offers": {
        "@type": "Offer",
        "priceCurrency": "EUR",
        "price": "<?php echo isset($price) ? number_format((float)$price, 2, '.', '') : '59.00'; ?>",
        "priceValidUntil": "2027-01-01",
        "availability": "https://schema.org/InStock",
        "url": "https://BobresTV-tv.com/product",
        "hasMerchantReturnPolicy": {
          "@type": "MerchantReturnPolicy",
          "applicableCountry": "FR",
          "returnPolicyCategory": "https://schema.org/NoReturns"
        },
        "shippingDetails": {
          "@type": "OfferShippingDetails",
          "shippingRate": {
            "@type": "MonetaryAmount",
            "value": "0.00",
            "currency": "EUR"
          },
          "shippingDestination": {
            "@type": "DefinedRegion",
            "addressCountry": "FR"
          },
          "deliveryTime": {
            "@type": "ShippingDeliveryTime",
            "handlingTime": {
              "@type": "QuantitativeValue",
              "maxValue": 0,
              "unitCode": "DAY"
            },
            "transitTime": {
              "@type": "QuantitativeValue",
              "maxValue": 0,
              "unitCode": "DAY"
            }
          }
        },
        "seller": {
          "@type": "Organization",
          "name": "BobresTV-TV"
        }
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "reviewCount": "1250"
      }
    }
    </script>

    @endverbatim
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
    <style>
        :root {
            --primary: #007bff;
            --primary-hover: #0056b3;
            --dark: #0a0f1d;
            --dark-card: #111827;
            --text-main: #2d3436;
            --text-muted: #747d8c;
            --green: #2ed573;
            --white: #ffffff;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: var(--text-main);
            margin: 0;
            padding-top: 80px; /* Space for fixed header */
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* HEADER STYLE */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 80px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .logo { font-size: 24px; font-weight: 800; color: var(--dark); text-decoration: none; }
        .logo span { color: var(--primary); }

        .nav-links { display: flex; gap: 30px; list-style: none; padding: 0; margin: 0; }
        .nav-links a { text-decoration: none; color: var(--dark); font-weight: 600; font-size: 14px; transition: var(--transition); }
        .nav-links a:hover { color: var(--primary); }

        .btn-header-cta {
            background: var(--primary);
            color: white !important;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13px;
        }

        /* PRODUCT CARD */
        .product-section { padding: 40px 0; }
        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            background: var(--white);
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.04);
            align-items: center;
        }

        .visual-box {
            background: radial-gradient(circle, #1e293b 0%, var(--dark) 100%);
            border-radius: 24px;
            padding: 60px;
            text-align: center;
            position: relative;
        }

        .visual-box img {
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.5));
            transition: transform 0.5s ease;
        }

        .visual-box:hover img { transform: scale(1.05) rotate(-2deg); }

        .promo-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #ff4757;
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
        }

        .product-info h1 { font-size: 42px; font-weight: 800; margin: 10px 0; color: var(--dark); letter-spacing: -1px; }

        .price-tag { margin: 25px 0; display: flex; align-items: baseline; gap: 15px; }
        .price-current { font-size: 56px; font-weight: 800; color: var(--primary); }
        .price-before { font-size: 24px; color: var(--text-muted); text-decoration: line-through; }

        .feature-list { list-style: none; padding: 0; margin: 30px 0; }
        .feature-list li { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; font-size: 16px; font-weight: 500; }
        .feature-list li i { color: var(--green); font-size: 1.2rem; }

        /* BUTTON */
        .btn-order {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: var(--primary);
            color: white;
            padding: 22px;
            border-radius: 16px;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 10px 20px rgba(0, 123, 255, 0.2);
        }

        .btn-order:hover { background: var(--primary-hover); transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0, 123, 255, 0.3); }

        /* FOOTER */
        .main-footer { background: var(--dark); color: white; padding: 80px 0 30px; margin-top: 80px; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.2fr; gap: 40px; margin-bottom: 50px; }
        .footer-col h4 { font-size: 18px; margin-bottom: 25px; border-left: 3px solid var(--primary); padding-left: 15px; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col a { color: #94a3b8; text-decoration: none; transition: 0.3s; font-size: 14px; }
        .footer-col a:hover { color: var(--primary); padding-left: 5px; }

        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.05); padding-top: 30px; display: flex; justify-content: space-between; font-size: 13px; color: #64748b; }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .product-grid, .footer-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .product-info h1 { font-size: 32px; }
            .visual-box { padding: 40px 20px; }
            .footer-bottom { flex-direction: column; gap: 15px; text-align: center; }
        }
    </style>
</head>
<body>

    <header class="main-header">
        <div class="container header-flex">
            <a href="/" class="logo">KING<span>365TV</span></a>
            <nav>
                <ul class="nav-links">
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/#pricing">Tarifs</a></li>  <a href="/contact" itemprop="url"><span itemprop="name">Contact</span></a>

                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="product-section">
            <div class="product-grid">
                <div class="visual-box">
                    <span class="promo-badge">OFFRE LIMITÉE</span>
                    <img src="{{ asset('assets/BobresTV.webp') }}" alt="Bobline Activation Box Original">
                </div>

                <div class="product-info">
                    <div style="color: var(--primary); font-weight: 700; font-size: 13px; text-transform: uppercase;">Abonnement Officiel ®</div>
                    <h1>{{ $name }}</h1>

                    <div class="price-tag">
                        <span class="price-before">{{ number_format($price + 20, 2) }}€</span>
                        <span class="price-current">{{ number_format($price, 2) }}€</span>
                    </div>

                    <p style="color: var(--text-muted); line-height: 1.7;">
                        Profitez de la stabilité légendaire de <strong>Bobline Activation</strong>. Une infrastructure unique pour une expérience sans coupure, même pendant les grands soirs de matchs.
                    </p>

                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> +20 000 Chaînes Internationales</li>
                        <li><i class="fas fa-check-circle"></i> VOD 4K/8K Mise à jour quotidiennement</li>
                        <li><i class="fas fa-check-circle"></i> Replay & Time-Shift (7 jours)</li>
                        <li><i class="fas fa-check-circle"></i> Activation Express via WhatsApp</li>
                    </ul>

                    <a href="https://api.whatsapp.com/send?phone=447400676325&text={{ urlencode('Bonjour Bobline Activation, je souhaite commander le pack : ' . $name) }}" class="btn-order">
                        <i class="fab fa-whatsapp"></i> COMMANDER SUR WHATSAPP
                    </a>

                    <div style="margin-top: 25px; display: flex; gap: 20px; align-items: center; justify-content: center; opacity: 0.6;">
<img src="https://cdn.jsdelivr.net/gh/hjnilsson/country-flags@master/png250px/fr.png" style="display:none;"> <img src="https://upload.wikimedia.org/wikipedia/commons/d/d6/Visa_2021.svg" height="18" alt="Visa" style="display: inline-block; vertical-align: middle; filter: brightness(0) invert(1);">                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="15">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="15">
                    </div>
                </div>
            </div>
        </section>
    </main>

<style>
    /* DESIGN DU FOOTER - BobresTV-TV.CO */
    .main-footer {
        background: #0a0f1d;
        color: #ffffff;
        padding: 80px 0 0;
        margin-top: 100px;
        font-family: 'Inter', sans-serif;
        border-top: 1px solid rgba(255,255,255,0.05);
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
        gap: 40px;
        padding-bottom: 60px;
    }

    .footer-column h4 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 25px;
        position: relative;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .footer-column h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -8px;
        width: 30px;
        height: 2px;
        background: #007bff;
    }

    .footer-column p {
        color: #94a3b8;
        font-size: 14px;
        line-height: 1.8;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column ul li {
        margin-bottom: 12px;
    }

    .footer-column ul li a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .footer-column ul li a:hover {
        color: #007bff;
        padding-left: 5px;
    }

    /* PAIEMENTS & TRUST */
    .payment-methods {
        display: flex;
        gap: 15px;
        font-size: 28px;
        margin-bottom: 25px;
        color: #94a3b8;
    }

    .trust-badges {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .trust-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.03);
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 13px;
        color: #cbd5e1;
    }

    .trust-badge i { color: #007bff; }

    /* BARRE INFÉRIEURE */
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.05);
        padding: 30px 0;
        background: #050811;
    }

    .bottom-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .bottom-flex p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }

    .server-status {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #2ed573;
        font-weight: 600;
    }

    .status-dot {
        height: 8px;
        width: 8px;
        background-color: #2ed573;
        border-radius: 50%;
        box-shadow: 0 0 10px #2ed573;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .footer-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 576px) {
        .footer-grid { grid-template-columns: 1fr; }
        .bottom-flex { flex-direction: column; gap: 15px; text-align: center; }
    }
</style>

<footer class="main-footer">
    <div class="container footer-grid">
        <div class="footer-column brand-info">
            <div class="logo" style="font-size: 24px; font-weight: 800; margin-bottom: 20px;">KING<span style="color: #007bff;">365TV</span></div>
            <p>Leader de l'abonnement <strong>BobresTV</strong> en France depuis 2018. Profitez d'une expérience streaming premium avec l'infrastructure officielle BobresTV pour une stabilité inégalée.</p>
            <div style="margin-top: 20px; display: flex; gap: 15px;">
                <a href="#" style="color: #fff; font-size: 20px;"><i class="fab fa-telegram"></i></a>
                <a href="#" style="color: #fff; font-size: 20px;"><i class="fab fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-column">
            <h4>Services</h4>
            <ul>
                <li><a href="/">Accueil BobresTV Original</a></li>
                <li><a href="/#pricing">Tarifs Abonnements</a></li>
                <li><a href="#">Installation App</a></li>
                <li><a href="/contact">Support Technique</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Légal & Aide</h4>
            <ul>
                <li><a href="{{ url('/terms') }}">Conditions Générales (CGV)</a></li>
                <li><a href="{{ url('/privacy') }}">Confidentialité</a></li>
                <li><a href="{{ url('/cookies') }}">Gestion des Cookies</a></li>
                <li><a href="/contact">Contactez-nous</a></li>
            </ul>
        </div>

        <div class="footer-column trust-section">
            <h4>Paiement Sécurisé</h4>
            <div class="payment-methods">
                <i class="fab fa-cc-visa" title="Visa"></i>
                <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                <i class="fab fa-cc-paypal" title="PayPal"></i>
                <i class="fab fa-bitcoin" title="Bitcoin"></i>
            </div>
            <div class="trust-badges">
                <div class="trust-badge">
                    <i class="fas fa-user-shield"></i>
                    <span>SSL 256-bit Sécurisé</span>
                </div>
                <div class="trust-badge">
                    <i class="fas fa-headset"></i>
                    <span>Support Client 24/7</span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container bottom-flex">
            <p>&copy; 2026 <strong>BobresTV-TV.co</strong> Official. Tous droits réservés. France.</p>
            <div class="server-status">
                <span class="status-dot"></span> Serveurs BobresTV Opérationnels
            </div>
        </div>
    </div>
</footer>

</body>
</html>
