@extends('iptv-v2.main')


@section('content')

 
	<nav class="mobile-menu">
		<div class="inner">
	
		<!-- end mobile-search --> 
    <!-- end button-account --> 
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
  <!-- end site-menu -->
			</div>
		<!-- end inner -->
	</nav>
	<!-- end mobile-menu -->
<nav class="navbar">
  <div class="logo"> <a href="/support"> <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service"> </a> </div>
  <!-- end logo -->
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
    <!-- end navbar-search --> 
   
    <!-- end navbar-notify --> 
    <!-- end navbar-account --> 
  </div>
  <!-- end user-menu --> 
     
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
	<h1>Setup Guide: How to Install IPTV on Enigma2 ?</h1>
	</div>
	</header>
<!-- end page-header --> 


<main style="margin-top: 400px;">
 
<section class="content-section">
  <div class="container">
    <div class="row">
    <div class="col-lg-12">
<div class="news-box">
  
    
<div class="btn-group" role="group" aria-label="Basic example" style="    width: 100%; margin: 0 0 25px;">
  <button style="background:#525252;" onclick=" window.location.href = '/support';" type="button" class="btn btn-dark btn-lg"><i class="fas fa-home"></i>  @lang('index.home')</button> 
  <button style="background:black;color:white;" onclick=" window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg"><i class="fas fa-money-check"></i>  @lang('index.offers')</button> 
</div>


   <div class="elementor-container elementor-column-gap-default" bis_skin_checked="1">
							<div class="elementor-row" bis_skin_checked="1">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-c0ea869" data-id="c0ea869" data-element_type="column" bis_skin_checked="1">
			<div class="elementor-column-wrap elementor-element-populated" bis_skin_checked="1">
							<div class="elementor-widget-wrap" bis_skin_checked="1">
						<div class="elementor-element elementor-element-8092eea elementor-widget elementor-widget-heading" data-id="8092eea" data-element_type="widget" data-widget_type="heading.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1"> 
				</div>
				<div class="elementor-element elementor-element-9cea7f3 elementor-widget elementor-widget-text-editor" data-id="9cea7f3" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
				<p><strong>Step 1:</strong></p><p>Start by downloading the necessary items.&nbsp;Download the XtreamTV Plugins&nbsp;and&nbsp;DCC_E2 (Dreambox Control Center for Enigma2), extract both of the files and open&nbsp;DCC_E2. After opening the&nbsp;DCC_E2, enter your&nbsp;Enigma 2&nbsp;IP address&nbsp;and in the login section, you can use the word “Root” for both username and password. Now click on “reconnect“.</p><p><strong>Note:</strong>&nbsp;You can find the IP address of your device under Menu&gt;Information&gt;Network.</p>					</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-577ad2f elementor-widget elementor-widget-image" data-id="577ad2f" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-image" bis_skin_checked="1">
												<img decoding="async" width="820"  alt="How to Install IPTV on ENIGMA2"  title="How to Install IPTV on ENIGMA2" height="619" src="{{ asset('iptv-v2/images/blog/7287-enigma2-guide1.webp') }}" class="attachment-large size-large wp-image-9667" alt="" loading="lazy" >														</div>
						</div>
				</div><br>
				<div class="elementor-element elementor-element-6eb991c elementor-widget elementor-widget-text-editor" data-id="6eb991c" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
				<p><strong>Step 2:</strong></p><p>After connecting to your box successfully go to the “FTP” section and proceed to this path “/var/temp/”. In the right side navigate to where you have saved the XtreamTV Plugins and move it in the temp folder.&nbsp;</p><p>Information about which&nbsp;XtreamTV Plugin&nbsp;version you need to install in your box:</p><ul><li>Mips32el&nbsp;is applied to the most boxes. For example VU zero, Vu+ Duo, Zgemma and often above openpli 4 boxes or new images.</li><li>Mipsel&nbsp;is applied to old boxes such as DM800 clones with old openpli 2.1.</li><li>Sh4&nbsp;is applied to boxes similar to spark.</li><li>Armv7a&nbsp;is applied to new boxes like Vu+ 4k and gigablue sf4008.</li></ul>					</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-5a439e5 elementor-widget elementor-widget-image" data-id="5a439e5" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-image" bis_skin_checked="1">
												<img decoding="async" width="820"  alt="How to Install IPTV on ENIGMA2"  title="How to Install IPTV on ENIGMA2" height="619" src="{{ asset('iptv-v2/images/blog/7287-enigma2-guide1-1.webp') }}" class="attachment-large size-large wp-image-9668" alt="" loading="lazy"  >														</div>
						</div>
				</div><br>
				<div class="elementor-element elementor-element-1ba3845 elementor-widget elementor-widget-text-editor" data-id="1ba3845" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
				<p><strong>Step 3:</strong>&nbsp;Now proceed to “Telnet” section and paste the following scripts and press “Enter“.</p><ul><li>opkg install /tmp/XtreamTV_0.0.1_armv7a.ipk</li><li>opkg install /tmp/XtreamTV_0.0.1_mips32el.ipk</li><li>opkg install /tmp/XtreamTV_0.0.1_mipsel.ipk</li><li>opkg install /tmp/XtreamTV_0.0.1_sh4.ipk</li></ul><p><strong>Step 3:</strong>&nbsp;Now proceed to “Telnet” section and paste the following scripts and press “Enter“.</p><ul><li>opkg install /tmp/XtreamTV_0.0.1_armv7a.ipk</li><li>opkg install /tmp/XtreamTV_0.0.1_mips32el.ipk</li><li>opkg install /tmp/XtreamTV_0.0.1_mipsel.ipk</li><li>opkg install /tmp/XtreamTV_0.0.1_sh4.ipk</li></ul>					</div>
						</div>
				</div><br>
				<div class="elementor-element elementor-element-70f4315 elementor-widget elementor-widget-image" data-id="70f4315" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-image" bis_skin_checked="1">
												<img decoding="async" width="820"  alt="How to Install IPTV on ENIGMA2"  title="How to Install IPTV on ENIGMA2" height="617" src="{{ asset('iptv-v2/images/blog/6642-enigma2-guide3-1.webp') }}" class="attachment-large size-large wp-image-9669" alt="" loading="lazy" >														</div>
						</div>
				</div><br>
				<div class="elementor-element elementor-element-781e7f3 elementor-widget elementor-widget-text-editor" data-id="781e7f3" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
				<div class="elementor-widget-container" bis_skin_checked="1">
								<div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
				<p><strong>Step 4:</strong></p><p>After installing the plugin as the final step, you must provide your&nbsp;XtreamTV&nbsp;Plugin&nbsp;ID(Mac address) to your IPTV distributor or add it yourself to your Dashboard.</p><p><strong>Note:</strong>&nbsp;You can find the&nbsp;XtreamTV Plugin&nbsp;ID after you entered the plugin with your Enigma2 device under “Device Details“.</p>					</div>
						</div>
				</div>
						</div>
					</div>
		</div>
								</div>
					</div>


         </div>
      </div>
   </div>
</div>
   <!-- end pagination --> 
</div>
		<!-- end col-8 -->
	 
		<!-- end col-4 -->
	  </div>
    <!-- end row --> 
  </div>
  <!-- end container --> 
</section>
 
@endsection