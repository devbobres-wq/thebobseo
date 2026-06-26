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
	<h1>Setup Guide:  How to Install IPTV on Smart STB?</h1>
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


   <div class="elementor-widget-wrap" bis_skin_checked="1">
      <div class="elementor-element elementor-element-00e92f0 elementor-widget elementor-widget-heading" data-id="00e92f0" data-element_type="widget" data-widget_type="heading.default" bis_skin_checked="1">
      </div>
      <div class="elementor-element elementor-element-1483d91 elementor-widget elementor-widget-text-editor" data-id="1483d91" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
               <p><b>Step 1:</b>&nbsp; From the app market on your smart tv search, find, and install&nbsp;Smart STB&nbsp;App.</p>
               <p>After that, we can initiate the time for testing. To do that we first need to discover the Software MAC Address which is required for application activation on the Smart-STB site.</p>
               <p>To&nbsp;find the Software MAC address do as instructed below:</p>
               <p>Now select “System Settings”.</p>
               <p>Now select “Device Info”</p>
               <p>Here you will be presented with a few information about the device and the Mac addresses.</p>
               <p>Software MAC&nbsp;address which is required for app activation on Smart-STB website.</p>
               <p>Virtual MAC&nbsp;address which is required for IPTV service activation on your IPTV provider server.</p>
               <p><b>Step 2:</b>:&nbsp;Now that we understand the needed MAC address info, it is time to activate the app trial period. First, log onto the trial activation page of the Smart-STB website by opening this URL&nbsp;https://smart-stb.net/index.php?_url=/order/unlock-custom-portal-for-smart-tv.</p>
            </div>
         </div>
      </div>
                  <br>
      <div class="elementor-element elementor-element-989ff8a elementor-widget elementor-widget-image" data-id="989ff8a" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-image" bis_skin_checked="1"> 
               <img decoding="async" width="701" height="542" src="{{ asset('iptv-v2/images/blog/9475-smart-stb-iptv-guid5.webp') }}"  alt="How to Install IPTV on Smart STB? " title="How to Install IPTV on Smart STB? "
               class="attachment-large size-large wp-image-9619" alt="" loading="lazy" 
              >														
               <br> </div>
         </div>
      </div>
                  <br>
      <div class="elementor-element elementor-element-feb8101 elementor-widget elementor-widget-text-editor" data-id="feb8101" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
               <p>Opening the link provided above should show you the earlier picture.&nbsp;The green arrow shows the proper field for entering Software MAC Address. The red arrow shows the field in which we can enter the stalker portal URL of your IPTV provider. It can both be entered from here or later from the app on your TV. Remember to check the Terms of service box before finishing up. In the end, click on&nbsp;Order Now.</p>
               <p>If you implement the correct information and add the correct Mac address, the following message in the green text should show up.</p>
               <p><b>Step 3:</b> You require to register on their website eventually. So if you have not registered at the moment, we recommend that you do.&nbsp;https://smart-stb.net</p>
            </div>
         </div>
      </div>
      <div class="elementor-element elementor-element-24de48b elementor-widget elementor-widget-image" data-id="24de48b" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-image" bis_skin_checked="1">
               <img decoding="async" width="702" height="329" alt="How to Install IPTV on Smart STB? " title="How to Install IPTV on Smart STB? "
                src="{{ asset('iptv-v2/images/blog/8241-smart-stb-iptv-guid7.webp') }}" 
               class="attachment-large size-large wp-image-9620" alt="" loading="lazy"
               >														
                <br></div>
         </div>
      </div>
                  <br>
      <div class="elementor-element elementor-element-8546851 elementor-widget elementor-widget-text-editor" data-id="8546851" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
               <p>Now click on “CheckOut”</p>
               <p>Now as you can see, Order Status is set as&nbsp;Active&nbsp;meaning the trial period has started.</p>
               <p>Now if you head back to the “Device Details”&nbsp;page of the app on your TV where we previously visited, you`ll see the trial has started and an expiry date is indicated.</p>
               <h2 id="mcetoc_1ct7hic4v6">Activation of the paid licenses</h2>
               <p>Considering that Software&nbsp;MAC address and account registration on the Smart-STB side has already been done, upgrading to a paid license is very simple and easy.</p>
               <p><b>Step 4:</b> Log onto&nbsp;the smart-STB website and log into your account.</p>
            </div>
         </div>
      </div>
      <div class="elementor-element elementor-element-1305299 elementor-widget elementor-widget-image" data-id="1305299" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-image" bis_skin_checked="1">
               <img decoding="async" width="942" height="444" alt="How to Install IPTV on Smart STB? " title="How to Install IPTV on Smart STB? "
                src="{{ asset('iptv-v2/images/blog/9040-smart-stb-iptv-guid11.webp') }}" 
                class="attachment-large size-large wp-image-9621" alt="" loading="lazy"
                >
                  <br> </div>
         </div>
      </div>
                  <br>
      <div class="elementor-element elementor-element-02651aa elementor-widget elementor-widget-text-editor" data-id="02651aa" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
               <p><b>Step 5:</b>:&nbsp;From the left menu, click on “Services”. The free 7 days trial we activated earlier is listed. Now let`s add a paid license starting by clicking on “Order New Service”.</p>
               <p><b>Step 6:</b>&nbsp;These are the following paid monthly and yearly licenses to which you can subscribe.</p>
               <p>For example, if you subscribe to the lifetime package, the subscription status in device info page will change to&nbsp;Paid&nbsp;and expire to&nbsp;Never&nbsp;since it is a lifetime subscription.</p>
               <h3 id="mcetoc_1ct7hic4v7">Installation of IPTV&nbsp;Stalker Portal</h3>
               <p>Now that the app has is activated, we need to input an IPTV source from a provider of your choice. From the device info page of the app,&nbsp;find&nbsp;Virtual MAC address&nbsp;and send it to the IPTV provider. They should register&nbsp;the MAC address on their system and provide you with a stalker portal URL. Once the portal URL is received, follow these steps to input it into the app:</p>
            </div>
         </div>
      </div>
      <div class="elementor-element elementor-element-b4fcd5b elementor-widget elementor-widget-image" data-id="b4fcd5b" data-element_type="widget" data-widget_type="image.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-image" bis_skin_checked="1">
               <img decoding="async" width="1024" height="600" alt="How to Install IPTV on Smart STB? " title="How to Install IPTV on Smart STB? "
               src="{{ asset('iptv-v2/images/blog/9088-smart-stb-iptv-guid13.webp') }}" 
               class="attachment-large size-large wp-image-9622" alt="" loading="lazy" 
             >            <br></div>
         </div>
      </div>
                  <br>
      <div class="elementor-element elementor-element-c147457 elementor-widget elementor-widget-text-editor" data-id="c147457" data-element_type="widget" data-widget_type="text-editor.default" bis_skin_checked="1">
         <div class="elementor-widget-container" bis_skin_checked="1">
            <div class="elementor-text-editor elementor-clearfix" bis_skin_checked="1">
               <p>Just like the first time we did it above at the beginning of this tutorial, right after&nbsp;Loading Portal&nbsp;sign shows up, press enter. Then go to&nbsp;System Settings. Now choose&nbsp;Portal&nbsp;as we need to input the portal URL.&nbsp;You can ask for MAG portal from your IPTV provider.</p>
               <p>You should see the&nbsp;Portal Settings&nbsp;page like the earlier picture. In&nbsp;Portal 1 URL&nbsp;type the desired name for the main portal and in&nbsp;Portal URL&nbsp;input the URL you have been provided by the IPTV Provider you are subscribed to. Once done, press&nbsp;the Return&nbsp;button on the remote controller.&nbsp;Going back to the preceding page,&nbsp;Restart Portal&nbsp;must be selected. Next time you start the app, IPTV portal should&nbsp;load with bouquets and details&nbsp;of IPTV service ready to be used.</p>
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