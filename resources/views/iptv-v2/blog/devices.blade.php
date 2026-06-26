@extends('iptv-v2.main')


@section('content')

 
	<nav class="mobile-menu">
		<div class="inner">
	
		<!-- end mobile-search --> 
    <!-- end button-account --> 
    <div class="site-menu">
    <ul>
      <li><a href="/support">HOME</a></li>
      <li><a href="/playlist">PLAYLIST</a></li> 
      <li><a href="/reseller">RESELLER</a></li>
      <li><a href="/devices">DEVICES</a></li>
      <li><a href="/tickets">TICKETS</a></li>
      <li><a href="/contact">CONTACT</a></li>
      <li><a href="/about">ABOUT US</a></li>
    </ul>
  </div>
  <!-- end site-menu -->
			</div>
		<!-- end inner -->
	</nav>
	<!-- end mobile-menu -->
<nav class="navbar">
  <div class="logo"> <a href="index.html"> <img src="{{ asset('iptv-v2/images/logo.png') }}" title="Image"> </a> </div>
  <!-- end logo -->
  <div class="site-menu">
    <ul>
      <li><a href="/support">HOME</a></li>
      <li><a href="/playlist">PLAYLIST</a></li> 
      <li><a href="/reseller">RESELLER</a></li>
      <li><a href="/devices">DEVICES</a></li>
      <li><a href="/tickets">TICKETS</a></li>
      <li><a href="/contact">CONTACT</a></li>
      <li><a href="/about">ABOUT US</a></li>
    </ul>
  </div>
  <!-- end site-menu -->
  <div class="hamburger-menu">
        <button class="hamburger">
        <svg width="45" height="45" viewBox="0 0 100 100">
          <path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058"></path>
          <path class="line line2" d="M 20,50 H 80"></path>
          <path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942"></path>
        </svg>
        </button>
      </div>
  <!-- end site-menu -->
  <div class="user-menu"> 
     
    <!-- end navbar-notify -->
    
    <!-- end navbar-account --> 
  </div>
    
      <!-- end hamburger-menu --> 
</nav>
<!-- end navbar -->
<section class="search-box">
  <div class="container">
    <h6>Type movie or tv show name to find it</h6>
   
    <ul>
      <li><a href="#">Pulp Function</a></li>
      <li><a href="#">Henry Porter</a></li>
      <li><a href="#">The Racer</a></li>
    </ul>
  </div>
  <!-- end container --> 
</section>
<header class="page-header" style="background:black !important	;">
	<div class="container">
	<h1>ALL APPs/DEVICEs ARE SUPPORTED</h1>
	</div>
	</header>
<!-- end page-header --> 


<main style="margin-top: 400px;">
   
<section class="content-section">
    <div class="container">
      <div class="row">
			 <div class="col-12">
          <div class="section-title text-center">

          <div class="btn-group" role="group" aria-label="Basic example" style="    width: 100%; margin: 0 0 25px;">
  <button style="background:#525252;" onclick=" window.location.href = '/support';" type="button" class="btn btn-dark btn-lg"><i class="fas fa-home"></i>  @lang('index.home')</button> 
  <button style="background:black;color:white;" onclick=" window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg"><i class="fas fa-money-check"></i>  @lang('index.offers')</button> 
</div>


			  <h6>PLATFORM SUPPORT</h6>
            <h2>Compatible Devices</h2>
			<p>Please note that the following list is not exhaustive and there are many other compatible devices that are not mentioned here. If your device supports IPTV, it is likely that you can use our service. If you are unsure about whether your device is compatible, please don't hesitate to contact us and we'll be happy to assist you.</p>
          </div>
          <!-- end section-title --> 
        </div>
        <!-- end col-12 -->


		 <!-- end col-6 -->
		 <div class="col-md-12">
		  	<div class="devices-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/devices04.png') }}" alt="Image">
				</figure>
				<h5 id="android-tv-boxes" class="main-heading">List of Top Android TV Boxes in 2023</h5>

				<p>Looking for an Android TV Box to enhance your TV viewing experience? Look no further! Our list features some of the top-rated Android TV Boxes available on the market today.</p>
				<ul>
					
				<li title="NVIDIA Shield TV">NVIDIA Shield TV</li>
<li title="Amazon Fire TV Cube">Amazon Fire TV Cube</li>
<li title="Xiaomi Mi Box S">Xiaomi Mi Box S</li>
<li title="T95Z Plus Android TV Box">T95Z Plus Android TV Box</li>
<li title="H96 Max Android TV Box">H96 Max Android TV Box</li>
<li title="TX3 Mini Android TV Box">TX3 Mini Android TV Box</li>
<li title="X96 Mini Android TV Box">X96 Mini Android TV Box</li>
<li title="A95X Max Android TV Box">A95X Max Android TV Box</li>
<li title="Beelink GT King Android TV Box">Beelink GT King Android TV Box</li>
<li title="MECOOL KM3 Android TV Box">MECOOL KM3 Android TV Box</li>
<li title="Formuler Z8 Pro">Formuler Z8 Pro</li>
<li title="BuzzTV XR4500">BuzzTV XR4500</li>
<li title="Dreamlink T3">Dreamlink T3</li>
<li title="MAG 322">MAG 322</li>
<li title="Infomir MAG424w3">Infomir MAG424w3</li>
<li title="MyGica ATV1960">MyGica ATV1960</li>
<li title="SkyStream Pro 8K">SkyStream Pro 8K</li>
<li title="X88 Pro 20 Android TV Box">X88 Pro 20 Android TV Box</li>
<li title="X96Q Max Android TV Box">X96Q Max Android TV Box</li>
<li title="T9 Android TV Box">T9 Android TV Box</li>
<li title="T95 Android TV Box">T95 Android TV Box</li>
<li title="MECOOL KM9 Pro">MECOOL KM9 Pro</li>
<li title="Pendoo X11 Pro">Pendoo X11 Pro</li>
<li title="A95X F3 Air Android TV Box">A95X F3 Air Android TV Box</li>
<li title="Tanix TX6S Android TV Box">Tanix TX6S Android TV Box</li>
<li title="H10 MAX Android TV Box">H10 MAX Android TV Box</li>
<li title="MECOOL KM1 Deluxe">MECOOL KM1 Deluxe</li>
<li title="HK1 MAX+ Android TV Box">HK1 MAX+ Android TV Box</li>
<li title="T95 MAX+ Android TV Box">T95 MAX+ Android TV Box</li>
<li title="Vontar X3 Android TV Box">Vontar X3 Android TV Box</li>
<li title="Ugoos AM6 Pro Android TV Box">Ugoos AM6 Pro Android TV Box</li>

<li title="Bqeel Y8 Max Android TV Box">Bqeel Y8 Max Android TV Box</li>
  <li title="TANIX TX3 S905X3 Android TV Box">TANIX TX3 S905X3 Android TV Box</li>
  <li title="X88 Pro 10 Android TV Box">X88 Pro 10 Android TV Box</li>
  <li title="VANKYO MatrixBox X95 Plus Android TV Box">VANKYO MatrixBox X95 Plus Android TV Box</li>
  <li title="A5X Max Android TV Box">A5X Max Android TV Box</li>
  <li title="QPLOVE Q4 Max Android TV Box">QPLOVE Q4 Max Android TV Box</li>
  <li title="WeChip H96 Max Android TV Box">WeChip H96 Max Android TV Box</li>
  <li title="X96S Android TV Stick">X96S Android TV Stick</li>
  <li title="X96H Android TV Box">X96H Android TV Box</li>
  <li title="X88 King Android TV Box">X88 King Android TV Box</li>
  <li title="T95H Android TV Box">T95H Android TV Box</li>
  <li title="T95P Android TV Box">T95P Android TV Box</li>
  <li title="A95X R5 Android TV Box">A95X R5 Android TV Box</li>
  <li title="Beelink GT1 Ultimate Android TV Box">Beelink GT1 Ultimate Android TV Box</li>
  <li title="Tanix TX6 Android TV Box">Tanix TX6 Android TV Box</li>
  <li title="Zidoo X9S Android TV Box">Zidoo X9S Android TV Box</li>
  <li title="VANKYO X95 Android TV Box">VANKYO X95 Android TV Box</li>
  <li title="H96 Mini V8 Android TV Box">H96 Mini V8 Android TV Box</li>
  <li title="G-Box Q3 Plus Android TV Box">G-Box Q3 Plus Android TV Box</li>
  <li title="Amazon Fire TV Cube">Amazon Fire TV Cube</li>
  <li title="Xiaomi Mi Box S">Xiaomi Mi Box S</li>
  <li title="T95Z Plus Android TV Box">T95Z Plus Android TV Box</li>
  <li title="H96 Max Android TV Box">H96 Max Android TV Box</li>
  <li title="TX3 Mini Android TV Box">TX3 Mini Android TV Box</li>
  <li title="X96 Mini Android TV Box">X96 Mini Android TV Box</li>
  <li title="A95X Max Android TV Box">A95X Max Android TV Box</li>
  <li title="Beelink GT King Android TV Box">Beelink GT King Android TV Box</li>
  <li title="MECOOL KM3 Android TV Box">MECOOL KM3 Android TV Box</li>
  <li title="Formuler Z8 Pro">Formuler Z8 Pro</li>
  <li title="BuzzTV XR4500">BuzzTV XR4500</li>
  <li title="Dreamlink T3">Dreamlink T3</li>
  <li title="MAG 322">MAG 322</li>
  <li title="Infomir MAG">Infomir MAG424w3</li>
  <li title="MyGica ATV1960">MyGica ATV1960</li>
  <li title="SkyStream Pro 8K">SkyStream Pro 8K</li>
  <li title="X88 Pro 20 Android TV Box">X88 Pro 20 Android TV Box</li>
  <li title="X96Q Max Android TV Box">X96Q Max Android TV Box</li>
  <li title="T9 Android TV Box">T9 Android TV Box</li>
  <li title="T95 Android TV Box">T95 Android TV Box</li>
  <li title="MECOOL KM9 Pro">MECOOL KM9 Pro</li>
  <li title="Pendoo X11 Pro">Pendoo X11 Pro</li>
  <li title="A95X F3 Air Android TV Box">A95X F3 Air Android TV Box</li>
  <li title="Tanix TX6S Android TV Box">Tanix TX6S Android TV Box</li>
  <li title="H10 MAX Android TV Box">H10 MAX Android TV Box</li>
  <li title="MECOOL KM1 Deluxe">MECOOL KM1 Deluxe</li>
  <li title="HK1 MAX+ Android TV Box">HK1 MAX+ Android TV Box</li>
  <li title="T95 MAX+ Android TV Box">T95 MAX+ Android TV Box</li>
  <li title="Vontar X3 Android TV Box">Vontar X3 Android TV Box</li>
  <li title="Ugoos AM6 Pro Android TV Box">Ugoos AM6 Pro Android TV Box</li>
  <li title="Bqeel Y8 Max Android TV Box">Bqeel Y8 Max Android TV Box</li>
  <li title="TANIX TX3 S905X3 Android TV Box">TANIX TX3 S905X3 Android TV Box</li>
  <li title="X88 Pro 10 Android TV Box">X88 Pro 10 Android TV Box</li>
  <li title="VANKYO MatrixBox X95 Plus Android TV Box">VANKYO MatrixBox X95 Plus Android TV Box</li>
  <li title="A5X Max Android TV Box">A5X Max Android TV Box</li>
  <li title="QPLOVE Q4 Max Android TV Box">QPLOVE Q4 Max Android TV Box</li>
  <li title="WeChip H96 Max Android TV Box">WeChip H96 Max Android TV Box</li>
  <li title="X96S Android TV Stick">X96S Android TV Stick</li>
  <li title="X96H Android TV Box">X96H Android TV Box</li>
  <li title="X88 King Android TV Box">X88 King Android TV Box</li>
  <li title="T95H Android TV Box">T95H Android TV Box</li>
  <li title="T95P Android TV Box">T95P Android TV Box</li>
  <li title="A95X R5 Android TV Box">A95X R5 Android TV Box</li>
  <li title="Beelink GT1 Ultimate Android TV Box">Beelink GT1 Ultimate Android TV Box</li>
  <li title="Tanix TX6 Android TV Box">Tanix TX6 Android TV Box</li>
  <li title="Zidoo X9S Android TV Box">Zidoo X9S Android TV Box</li>
  <li title="VANKYO X95 Android TV Box">VANKYO X95 Android TV Box</li>
  <li title="H96 Mini V8 Android TV Box">H96 Mini V8 Android TV Box</li>
  <li title="G-Box Q3 Plus Android TV Box">G-Box Q3 Plus Android TV Box</li>
				<li title="">....</li>
				</ul>
			  </div>
			  <!-- end devices-box -->
		  </div>



		  <div class="col-md-6">
		  	<div class="devices-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/devices01.png') }}" alt="Image">
				</figure>
				<h5>SMART PHONES & TABLET </h5>
				<p>You can transform your phone/tablet into your own personal television</p>
				<ul>
				<li  title="Apple">APPLE PHONE/TABLET</li>
				<li  title="Android">ANDROID PHONE/TABLET</li> 
				<li  title="Microsoft">WINDOWS PHONE/TABLET</li> 
				<li  title="Linux">ALL SMART DEVICES ARE SUPPORTED </li>  
				</ul>
			  </div>
			  <!-- end devices-box -->
		  </div>

		  <div class="col-md-6">
		  	<div class="devices-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/devices04.png') }}" alt="Image">
				</figure>
				<h5>APPLE/MICROSOFT/GAME CONSOLE</h5>
				<p>Setting up IPTV on your MACBOOK/WINDOWS/LINUX requires knowledge of the protocol. </p>
				<ul>
				<li  title="Apple">ALL APPLE DEVICES</li>
				<li  title="Microsoft">ALL MICROSOFT DEVICES</li>
				<li  title="linux">ALL LINUX DEVICES</li> 
				<li  title="Playstation">Playstation/X-BOX</li> 
				</ul>
			  </div>
			  <!-- end devices-box -->
		  </div>

		  <div class="col-md-12">
		  	<div class="devices-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/devices04.png') }}" alt="Image">
				</figure>
				<h5>ALL PLAYERS ARE SUPPORTED</h5>
				<p>Setting up IPTV on your MACBOOK/WINDOWS/LINUX requires knowledge of the protocol. </p>
				<ul>
				<li title="VLC Media Player">VLC Media Player</li>
  <li title="Kodi">Kodi</li>
  <li title="Perfect Player">Perfect Player</li>
  <li title="GSE Smart IPTV">GSE Smart IPTV</li>
  <li title="IPTV Smarters">IPTV Smarters</li>
  <li title="MyIPTV Player">MyIPTV Player</li>
  <li title="TiviMate IPTV Player">TiviMate IPTV Player</li>
  <li title="OTT Navigator IPTV">OTT Navigator IPTV</li>
  <li title="IPTV Extreme">IPTV Extreme</li>
  <li title="Simple IPTV Player">Simple IPTV Player</li>
  <li title="ProgTV">ProgTV</li>
  <li title="Lazy IPTV">Lazy IPTV</li>
  <li title="IPTV Player Latino">IPTV Player Latino</li>
  <li title="Smart IPTV">Smart IPTV</li>
  <li title="Flex IPTV">Flex IPTV</li>
  <li title="STB Emulator">STB Emulator</li>
  <li title="IPTV Player">IPTV Player</li>
  <li title="IPTV Shqip">IPTV Shqip</li>
  <li title="IPTV Core">IPTV Core</li>
  <li title="IPTV Stream Player">IPTV Stream Player</li>
  <li title="IPTV Player Pro">IPTV Player Pro</li>
  <li title="IP Television">IP Television</li>
  <li title="Perfect Cast IPTV">Perfect Cast IPTV</li>
  <li title="XCIPTV Player">XCIPTV Player</li>
  <li title="Live NetTV">Live NetTV</li>
  <li title="Wiseplay">Wiseplay</li>
  <li title="Fluxus IPTV">Fluxus IPTV</li>
  <li title="ZalTV Player">ZalTV Player</li>
  <li title="IPTV Pro">IPTV Pro</li>
  <li title="IPTV Checker">IPTV Checker</li>
  <li title="IPTV Viewer">IPTV Viewer</li>
  <li title="IPTV Recorder">IPTV Recorder</li>

  <li title="TVirl">TVirl</li>
  <li title="iPlayTV">iPlayTV</li>
  <li title="IPTV Watcher">IPTV Watcher</li>
  <li title="IPTV Player Newplay">IPTV Player Newplay</li>
  <li title="OTTPlay">OTTPlay</li>
  <li title="MX Player">MX Player</li>
  <li title="Ace Stream Media">Ace Stream Media</li>
  <li title="GoGo IPTV">GoGo IPTV</li>
  <li title="Stream Player">Stream Player</li>
  <li title="HDTV IPTV">HDTV IPTV</li>
  <li title="IPTV Extreme Pro">IPTV Extreme Pro</li>
  <li title="IPTV Smarters Pro">IPTV Smarters Pro</li>
  <li title="IPTV Fast">IPTV Fast</li>
  <li title="IPTV Brazil">IPTV Brazil</li>
  <li title="IPTV Deluxe Pro">IPTV Deluxe Pro</li>
  <li title="IPTV Echoo">IPTV Echoo</li>
  <li title="Redbox TV">Redbox TV</li>
  <li title="Rocketstreams">Rocketstreams</li>
  <li title="FreeIPTV">FreeIPTV</li>
  <li title="PVR IPTV Simple Client">PVR IPTV Simple Client</li>
  <li title="Free TV Player">Free TV Player</li>
  <li title="OttPlayer">OttPlayer</li>
  <li title="Wiseplay">Wiseplay</li>
  <li title="Fluxus TV">Fluxus TV</li>
  <li title="Web Video Caster">Web Video Caster</li>
  <li title="SS IPTV">SS IPTV</li>
  <li title="IPTV Player SimpleTV">IPTV Player SimpleTV</li>
  <li title="IPTV Player by Telebreeze">IPTV Player by Telebreeze</li>
  <li title="IPTV Sensation">IPTV Sensation</li>
  <li title="IPTV Box Pro">IPTV Box Pro</li>
  <li title="Nova IPTV Player">Nova IPTV Player</li>
  <li title="Crystal TV">Crystal TV</li>
  <li title="MediaBox HD">MediaBox HD</li>
  <li title="FlixTV">FlixTV</li>
  <li title="UKTVNow">UKTVNow</li>
  <li title="EDoctor IPTV App">EDoctor IPTV App</li>
  <li title="Shadowplay Player">Shadowplay Player</li>
  <li title="GatoTV">GatoTV</li>
  <li title="V-SAT IPTV">V-SAT IPTV</li>
  <li title="GSE IPTV">GSE IPTV</li>
  <li title="Perfect IPTV Player">Perfect IPTV Player</li>
  <li title="Net IPTV">Net IPTV</li>
  <li title="Simple TV Player">Simple TV Player</li>
  <li title="HD Streamz">HD Streamz</li>
  <li title="IPTV Stream">IPTV Stream</li>
  <li title="Duplex IPTV">Duplex IPTV</li>
  <li title="Snappy Streamz">Snappy Streamz</li>
  <li title="Ultra IPTV">Ultra IPTV</li>
  <li title="Smart STB">Smart STB</li>
  <li title="The Players Klub IPTV">The Players Klub IPTV</li>
  <li title="Mega IPTV">Mega IPTV</li>
  <li title="IPTV Player Plus">IPTV Player Plus</li>
  <li title="IPTV Streamer Pro">IPTV Streamer Pro</li>
  <li title="BlueStacks">BlueStacks</li>
  <li title="IPTV Premium">IPTV Premium</li>
  <li title="IPTV Core Helper">IPTV Core Helper</li>
  <li title="Lazyman">Lazyman</li>
  <li title="LeonFlix">LeonFlix</li>
  <li title="Fire TV">Fire TV</li>
  <li title="Thunder TV">Thunder TV</li>
  <li title="Cobra IPTV">Cobra IPTV</li>
  <li title="Infinity TV">Infinity TV</li>
  <li title="Royal IPTV">Royal IPTV</li>
  <li title="Gears TV">Gears TV</li>
  <li title="Nitro TV">Nitro TV</li>
  <li title="Helix IPTV">Helix IPTV</li>
  <li title="Area 51 IPTV">Area 51 IPTV</li>
  <li title="Beast TV">Beast TV</li>
				</ul>
			  </div>
			  <!-- end devices-box -->
		  </div>

		  <!-- end col-6 -->
		  <div class="col-md-6">
		  	<div class="devices-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/devices02.png') }}" alt="Image">
				</figure>
				<h5>SMART TV</h5>
				<p>IPTV is the future of television, and Smart TVs are the future of watching television. </p>
				<ul> 
				<li title="Apple Smart TV">Apple</li>
				<li title="LG Smart TV">LG</li>
				<li title="Sony Smart TV">Sony</li>  
				<li title="Xiaomi Mi TV">Xiaomi</li> 
				<li title="Vison Mi TV">Vison</li> 
				<li title="Vizio Smart TV">Vizio</li>
				<li title="TCL Smart TV">TCL</li>
				<li title="Hisense Smart TV">Hisense</li>
				<li title="Sharp Smart TV">Sharp</li>
				<li title="Philips Smart TV">Philips</li>
				<li title="Panasonic Smart TV">Panasonic</li>
				<li title="JVC Smart TV">JVC</li>
				<li title="Element Smart TV">Element</li>
				<li title="Westinghouse Smart TV">Westinghouse</li>
				<li title="Insignia Smart TV">Insignia</li>
				<li title="Sceptre Smart TV">Sceptre</li>
				<li title="Roku Smart TV">Roku</li>
				<li title="Amazon Fire TV">Amazon Fire TV</li>
				<li title="Apple TV">Apple TV</li>
				<li title="Android TV">Android TV</li>
				<li title="Google TV">Google TV</li>
				<li title="Nvidia Shield TV">Nvidia Shield TV</li>
				<li title="Xiaomi Mi TV">Xiaomi Mi TV</li>
				<li title="Skyworth Smart TV">Skyworth</li>
				<li title="Sanyo Smart TV">Sanyo</li>
				<li title="Magnavox Smart TV">Magnavox</li>
				<li title="Hitachi Smart TV">Hitachi</li>
				<li title="RCA Smart TV">RCA</li>
				<li title="Haier Smart TV">Haier</li>
				<li title="Akai Smart TV">Akai</li>
				<li title="Dynex Smart TV">Dynex</li>
				<li title="">....</li>
				</ul>
			  </div>
			  <!-- end devices-box -->
		  </div>
		  <!-- end col-6 -->
		  <div class="col-md-6">
		  	<div class="devices-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/devices03.png') }}" alt="Image">
				</figure>
				<h5>MAG & Vu & Formuler DEVICES</h5>
				<p>Using a MAG set-top box is one of the best ways to watch IPTV content. </p>
				<ul>
				
				<li title="MAG 254">MAG 254</li>
				<li title="MAG 256">MAG 256</li>
				<li title="MAG 322">MAG 322</li>
				<li title="MAG 324">MAG 324</li>
				<li title="MAG 349">MAG 349</li>
				<li title="MAG 351">MAG 351</li>
				<li title="MAG 352">MAG 352</li>
				<li title="MAG 410">MAG 410</li>
				<li title="MAG 420">MAG 420</li>
				<li title="MAG 424">MAG 424</li>
				 <li title="VU">VU/VU+</li>
				<li title="VU+ Solo">VU+ Solo</li>
				<li title="VU+ Solo 2">VU+ Solo 2</li>
				<li title="VU+ Solo SE">VU+ Solo SE</li>
				<li title="VU+ Solo SE V2">VU+ Solo SE V2</li>
				<li title="VU+ Duo">VU+ Duo</li>
				<li title="VU+ Duo 2">VU+ Duo 2</li>
				<li title="VU+ Duo 4K">VU+ Duo 4K</li>
				<li title="VU+ Duo 4K SE">VU+ Duo 4K SE</li>
				<li title="VU+ Uno">VU+ Uno</li>
				<li title="VU+ Uno 4K">VU+ Uno 4K</li>
				<li title="VU+ Uno 4K SE">VU+ Uno 4K SE</li>
				<li title="VU+ Ultimo">VU+ Ultimo</li>
				<li title="VU+ Ultimo 4K">VU+ Ultimo 4K</li>
				<li title="VU+ Zero">VU+ Zero</li>
				<li title="VU+ Zero 4K">VU+ Zero 4K</li>
				
				<li><a href="#" title="Formuler Z7+">Formuler Z7+</a></li>
				<li><a href="#" title="Formuler Z8">Formuler Z8</a></li>
				<li><a href="#" title="Formuler Z8 Pro">Formuler Z8 Pro</a></li>
				<li><a href="#" title="Formuler Z Alpha">Formuler Z Alpha</a></li>
				<li><a href="#" title="Formuler CC">Formuler CC</a></li>
				<li title="Dreambox DM920 UHD">Dreambox DM920 UHD</li>
				<li title="Dreambox DM900 UHD">Dreambox DM900 UHD</li>
				<li title="VU+ Uno 4K SE">VU+ Uno 4K SE</li>
				<li title="VU+ Duo 4K SE">VU+ Duo 4K SE</li>
				<li title="VU+ Ultimo 4K">VU+ Ultimo 4K</li>
				<li title="VU+ Zero 4K">VU+ Zero 4K</li>
				<li title="Octagon SF8008">Octagon SF8008</li>
				<li title="Xtrend ET10000">Xtrend ET10000</li>
				<li title="Gigablue Quad Plus">Gigablue Quad Plus</li>
				<li title="Formuler F1">Formuler F1</li>
				<li title="Formuler F3">Formuler F3</li>
				<li title="Formuler F4">Formuler F4</li>
				<li title="Formuler F4 Turbo">Formuler F4 Turbo</li>
				<li title="Formuler F4 Turbo Combo">Formuler F4 Turbo Combo</li>
				<li title="Formuler F5">Formuler F5</li>
				<li title="Formuler F7">Formuler F7</li>
				<li title="Formuler F7+">Formuler F7+</li>
				<li title="Formuler S Turbo">Formuler S Turbo</li>
				<li title="Formuler S Mini">Formuler S Mini</li>
				<li title="Formuler S Mini 4K">Formuler S Mini 4K</li>
				<li title="Formuler S Turbo 4K">Formuler S Turbo 4K</li>
				<li title="Formuler Z7+">Formuler Z7+</li>
				<li title="Formuler Z8">Formuler Z8</li>
				<li title="Formuler Z8 Pro">Formuler Z8 Pro</li>
				<li title="Formuler Z Alpha">Formuler Z Alpha</li>
				<li title="Formuler CC">Formuler CC</li>
				<li title="Maxytec Multibox 4K UHD">Maxytec Multibox 4K UHD</li>
				<li title="Edision OS Mio 4K">Edision OS Mio 4K</li>
				<li title="Edision OS Mini">Edision OS Mini</li>
				<li title="Edision OS Nino Pro">Edision OS Nino Pro</li>
				<li title="Edision OS Nino Plus">Edision OS Nino Plus</li>
				<li title="Edision OS Nino S Plus">Edision OS Nino S Plus</li>
				<li title="Gigablue UHD Quad 4K">Gigablue UHD Quad 4K</li>
				<li title="Gigablue UHD UE 4K">Gigablue UHD UE 4K</li>
				<li title="Gigablue X3.H">Gigablue X3.H</li>
				<li title="">....</li>
				</ul>
			  </div>
			  <!-- end devices-box -->
		  </div>
		  <!-- end col-6 -->


	 

		   
		  
		  <!-- end col-6 -->
		</div>   
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>

@endsection