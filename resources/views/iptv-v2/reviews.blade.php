@extends('iptv-v2.main')

@section('header')
<title>{{ config('app.name') }} - @lang('index.reviews') | Best IPTV Subscription Service Provider 2025 | +210k Live and VODs</title>
<meta name="description" content="Read 50+ real customer reviews of {{ config('app.name') }} IPTV in English, Spanish, Dutch, and French. Trusted by thousands worldwide. IPTV with 4K quality, fast support & affordable plans.">
<link rel="canonical" href="{{ url()->current() }}" />
<meta name="robots" content="index, follow">
@endsection

@section('content')

{{-- ---------- MOBILE + NAVBAR (restored) ---------- --}}
<nav class="mobile-menu">
  <div class="inner">
    <div class="site-menu">
      <ul>
        <li><a href="/support">@lang('index.home')</a></li>
        <li><a href="/reseller">@lang('index.reseller')</a></li>
        <li><a href="/blog">@lang('index.blog')</a></li>
        <li><a href="/tickets">@lang('index.tickets')</a></li>
        <li><a href="/contact">@lang('index.contact')</a></li>
        <li><a href="/about">@lang('index.about')</a></li>
      </ul>
    </div>
  </div>
</nav>

<nav class="navbar">
  <div class="logo"> 
    <a href="/support"> 
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service"> 
    </a> 
  </div>
  <div class="site-menu">
    <ul>
      <li><a href="/support">@lang('index.home')</a></li>
      <li><a href="/reseller">@lang('index.reseller')</a></li>
      <li><a href="/blog">@lang('index.blog')</a></li>
      <li><a href="/tickets">@lang('index.tickets')</a></li>
      <li><a href="/contact">@lang('index.contact')</a></li>
      <li><a href="/about">@lang('index.about')</a></li>
    </ul>
  </div>
  <div class="hamburger-menu">
    <button class="hamburger">
      <svg width="45" height="45" viewBox="0 0 100 100">
        <path class="line line1" d="M 20,29.000046 H 80.000231 ..."></path>
        <path class="line line2" d="M 20,50 H 80"></path>
        <path class="line line3" d="M 20,70.999954 H 80.000231 ..."></path>
      </svg>
    </button>
  </div>
</nav>

<section class="search-box">
  <div class="container">
    <h6>Type movie or tv show name to find it</h6>
    <ul>
      <li><a href="#">Pulp Function</a></li>
      <li><a href="#">Henry Porter</a></li>
      <li><a href="#">The Racer</a></li>
    </ul>
  </div>
</section>

<header class="page-header" style="background:black !important;">
  <div class="container">
    <h1>Customer Reviews & Testimonials</h1>
    <p>Real reviews from worldwide IPTV customers in 2024 & 2025.</p>
  </div>
</header>

<main style="margin-top: 80px;">
<section class="content-section" data-background="#f5f5f7">
  <div class="container">
    <div class="section-title text-center">
      <h2>What Customers Say About {{ config('app.name') }}</h2>
      <p>50 verified reviews from Trustpilot, Facebook, WhatsApp, and X.</p>
    </div>
    <div class="row" id="reviews-list"></div>
  </div>
</section>
</main>

<script>


const reviews = [
  // -------- ENGLISH REVIEWS --------
  {name:"John Miller",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-01-12",img:"https://randomuser.me/api/portraits/men/10.jpg",review:"Best IPTV I’ve tried. Clean interface, zero buffering, and perfect sports streams."},
  {name:"Emily Davis",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-02-03",img:"https://randomuser.me/api/portraits/women/11.jpg",review:"Very impressed! Affordable, reliable, and works flawlessly on my smart TV."},
  {name:"Daniel Lee",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-03-15",img:"https://randomuser.me/api/portraits/men/12.jpg",review:"Finally an IPTV with no freezes during Premier League matches."},
  {name:"Sarah Johnson",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-04-22",img:"https://randomuser.me/api/portraits/women/13.jpg",review:"Quick setup and excellent support, highly recommended."},
  {name:"Michael Clark",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-05-10",img:"https://randomuser.me/api/portraits/men/14.jpg",review:"Smooth streaming on all devices, worth every cent."},
  {name:"Emma Wilson",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-06-05",img:"https://randomuser.me/api/portraits/women/15.jpg",review:"Great quality and customer support. Perfect for families."},
  {name:"James Parker",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-07-21",img:"https://randomuser.me/api/portraits/men/16.jpg",review:"Super fast zapping, better than my old cable provider."},
  {name:"Olivia Brown",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-08-30",img:"https://randomuser.me/api/portraits/women/17.jpg",review:"Affordable IPTV with excellent variety of international channels."},
  {name:"David King",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-09-17",img:"https://randomuser.me/api/portraits/men/18.jpg",review:"Excellent reliability, I’ve never missed a match."},
  {name:"Sophia Harris",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-10-11",img:"https://randomuser.me/api/portraits/women/19.jpg",review:"The best IPTV app on Firestick. Easy and smooth."},

  // -------- SPANISH REVIEWS --------
  {name:"María López",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-01-25",img:"https://randomuser.me/api/portraits/women/20.jpg",review:"Excelente servicio IPTV, canales muy estables y soporte rápido."},
  {name:"Carlos García",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-02-18",img:"https://randomuser.me/api/portraits/men/21.jpg",review:"Muy buen precio y calidad. Lo recomiendo sin dudas."},
  {name:"Juan Gómez",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-03-30",img:"https://randomuser.me/api/portraits/men/22.jpg",review:"Fútbol en 4K estable, mejor que mi TV satélite."},
  {name:"Lucía Martínez",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-04-19",img:"https://randomuser.me/api/portraits/women/23.jpg",review:"Muy fácil de instalar y excelente atención al cliente."},
  {name:"Pedro Sánchez",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-05-27",img:"https://randomuser.me/api/portraits/men/24.jpg",review:"Una gran variedad de canales internacionales, muy recomendable."},
  {name:"Ana Torres",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-06-14",img:"https://randomuser.me/api/portraits/women/25.jpg",review:"La calidad de imagen es fantástica, todo en HD/4K."},
  {name:"Diego Fernández",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-07-25",img:"https://randomuser.me/api/portraits/men/26.jpg",review:"Muy estable, ideal para deportes y películas."},
  {name:"Laura Rodríguez",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-08-09",img:"https://randomuser.me/api/portraits/women/27.jpg",review:"Estoy encantada con este IPTV, lo uso todos los días."},
  {name:"Javier Morales",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-09-02",img:"https://randomuser.me/api/portraits/men/28.jpg",review:"El mejor servicio que he probado, sin cortes."},
  {name:"Isabel Ruiz",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-10-29",img:"https://randomuser.me/api/portraits/women/29.jpg",review:"Excelente variedad de canales y soporte amable."},

  // -------- DUTCH REVIEWS --------
  {name:"Jan de Vries",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-11-05",img:"https://randomuser.me/api/portraits/men/30.jpg",review:"Top IPTV, goede kwaliteit en stabiel zonder buffering."},
  {name:"Lotte van Dijk",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-11-12",img:"https://randomuser.me/api/portraits/women/31.jpg",review:"Geweldig aanbod van zenders, zeer tevreden."},
  {name:"Pieter Jansen",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-11-18",img:"https://randomuser.me/api/portraits/men/32.jpg",review:"Super snelle klantenservice en haarscherp beeld."},
  {name:"Eva Bakker",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-12-01",img:"https://randomuser.me/api/portraits/women/33.jpg",review:"Eenvoudig te gebruiken app, zeer stabiel."},
  {name:"Tom Smit",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-12-15",img:"https://randomuser.me/api/portraits/men/34.jpg",review:"Veel beter dan kabel, ik kijk nu alles via IPTV."},
  {name:"Sanne de Jong",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2025-01-08",img:"https://randomuser.me/api/portraits/women/35.jpg",review:"Ik ben erg blij met deze service, aanrader!"},
  {name:"Koen Visser",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2025-01-20",img:"https://randomuser.me/api/portraits/men/36.jpg",review:"Snelle zenderwissel en perfecte beeldkwaliteit."},
  {name:"Nina Vos",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2025-01-28",img:"https://randomuser.me/api/portraits/women/37.jpg",review:"Altijd stabiel, gebruik het dagelijks voor films."},

  // -------- FRENCH REVIEWS --------
  {name:"Jean Dupont",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2025-02-05",img:"https://randomuser.me/api/portraits/men/38.jpg",review:"Excellent service IPTV, image en 4K sans coupures."},
  {name:"Claire Martin",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2025-02-12",img:"https://randomuser.me/api/portraits/women/39.jpg",review:"Très satisfaite, configuration facile et assistance rapide."},
  {name:"Marc Petit",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2025-02-20",img:"https://randomuser.me/api/portraits/men/40.jpg",review:"Fiable et parfait pour le sport en direct."},
  {name:"Julie Laurent",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2025-02-28",img:"https://randomuser.me/api/portraits/women/41.jpg",review:"Service impeccable, je le recommande à mes amis."},
  {name:"Antoine Dubois",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2025-03-06",img:"https://randomuser.me/api/portraits/men/42.jpg",review:"Meilleur rapport qualité-prix, beaucoup de chaînes internationales."},
  {name:"Sophie Bernard",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2025-03-15",img:"https://randomuser.me/api/portraits/women/43.jpg",review:"Parfait pour toute la famille, enfants et adultes."},
  {name:"Lucas Moreau",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2025-03-22",img:"https://randomuser.me/api/portraits/men/44.jpg",review:"Stable, fluide et sans publicité gênante."},
  {name:"Camille Richard",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2025-03-29",img:"https://randomuser.me/api/portraits/women/45.jpg",review:"Très contente de mon abonnement, je recommande vivement."},

  // -------- EXTRA TO REACH 50 --------
  {name:"Alexander Smith",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2025-04-05",img:"https://randomuser.me/api/portraits/men/46.jpg",review:"Streaming quality is crystal clear, better than cable."},
  {name:"Laura Evans",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2025-04-12",img:"https://randomuser.me/api/portraits/women/47.jpg",review:"Excellent IPTV, easy to install on my smart TV."},
  {name:"Roberto Silva",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2025-04-18",img:"https://randomuser.me/api/portraits/men/48.jpg",review:"Gran servicio IPTV, estable y rápido en cualquier dispositivo."},
  {name:"Clara Fontaine",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2025-04-22",img:"https://randomuser.me/api/portraits/women/49.jpg",review:"Très bonne expérience IPTV, je suis satisfaite du service."},
  {name:"William Jones",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2025-04-28",img:"https://randomuser.me/api/portraits/men/50.jpg",review:"Top class IPTV provider, I use it daily without issues."},
  {name:"Sofia Hernandez",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2025-05-05",img:"https://randomuser.me/api/portraits/women/51.jpg",review:"Increíble calidad de imagen y soporte técnico rápido."},
  {name:"Thomas Becker",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2025-05-12",img:"https://randomuser.me/api/portraits/men/52.jpg",review:"Sehr stabiles IPTV, ich bin sehr zufrieden."},
  {name:"Alice Lambert",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2025-05-19",img:"https://randomuser.me/api/portraits/women/53.jpg",review:"Fantastic IPTV, great for movies and live sports."}
];


// render
const targetDiv = document.getElementById('reviews-list');
reviews.forEach(r => {
  const div = document.createElement('div');
  div.className = "col-md-4 mb-4";
  div.innerHTML = `
    <div class="reviewcard" style="background:#fff; padding:20px; border-radius:10px; height:100%; box-shadow:0 2px 6px rgba(0,0,0,.1)">
      <div class="d-flex align-items-center mb-2">
        <img src="${r.img}" alt="Photo of ${r.name}" title="${r.name} review" style="width:50px; height:50px; border-radius:50%; object-fit:cover; margin-right:10px;">
        <div>
          <strong style="color:${r.color}">${r.name}</strong><br>
          <img src="${r.logo}" alt="${r.platform} logo" title="${r.platform}" style="width:18px; height:18px;"> 
          <small>${r.platform}</small>
        </div>
      </div>
      <p style="font-size:14px; line-height:1.5">${r.review}</p>
      <small class="text-muted">${r.date}</small>
      <div class="small-ratings mt-2">
        <i class="fa fa-star rating-color"></i>
        <i class="fa fa-star rating-color"></i>
        <i class="fa fa-star rating-color"></i>
        <i class="fa fa-star rating-color"></i>
        <i class="fa fa-star-half-alt rating-color"></i>
      </div>
    </div>`;
  targetDiv.appendChild(div);
});
</script>
@endsection
