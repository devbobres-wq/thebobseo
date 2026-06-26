<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">

            <div class="col-md-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="{{ asset('assets/client/img/logo/cloakinghouse.png') }}"
                         alt="Cloaking House logo"
                         class="logo-mark" />
                    <span class="footer-brand">Cloaking House</span>
                </div>
                <p class="footer-text">
                    Smart traffic filtering and cloaking for media buyers, affiliates and agencies.
                </p>
            </div>

            <div class="col-6 col-md-2">
                <h3 class="footer-title">Product</h3>
                <ul class="footer-links">
                    <li><a href="#how-it-works">How it works</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                </ul>
            </div>

            <div class="col-md-2">
                <h3 class="footer-title">Legal</h3>
                <ul class="footer-links">
                    <li><a href="{{ url('/terms') }}">Terms of Service</a></li>
                    <li><a href="{{ url('/privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ url('/cookies') }}">Cookies</a></li>
                </ul>

            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2022–2025 Cloaking House. All rights reserved.</p>
        </div>
    </div>
</footer>
