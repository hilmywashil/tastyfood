<footer>
    <div class="footer-content">
        <div class="left">
            <h1>TASTY FOOD</h1>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Dicta, facilis, laborum blanditiis, velit
                consectetur qui consequuntur dignissimos eaque officia quaerat nobis totam porro eveniet odit vitae
                repellat pariatur doloribus cum?</p>
            <div class="social-icons">
                <a href=""><img src="{{ asset('images/facebook.png') }}" alt="Facebook"></a>
                <a href=""><img src="{{ asset('images/twitter.png') }}" alt="Twitter"></a>
            </div>
        </div>
        <div class="right">
            <div class="links">
                <h2>Useful Links</h2>
                <div class="child">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('tentang') }}">Tentang</a>
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                </div>
            </div>
            <div class="links">
                <h2>Privacy</h2>
                <div class="child">
                    <a href="{{ route('home') }}">Accessibility</a>
                    <a href="{{ route('tentang') }}"> Terms of Service</a>
                    <a href="{{ route('home') }}">Privacy Policy</a>
                </div>
            </div>
            <div class="links">
                <h2>Contact Info</h2>
                <div class="child">
                    <a href="mailto:hilmywashil@gmail.com" target="blank"><i class="fa fa-envelope"></i>
                        admin@tastyfood.com</a>
                    <a href="https://wa.me/6283853371584" target="blank"><i class="fa fa-phone"></i> +62
                        812-3456-7890</a>
                    <a href="https://maps.app.goo.gl/ud1T36yGpQz3Nzeg9" target="blank"><i class="fa fa-map-marker"></i>
                        CyberLabs, Kota Bandung</a>
                </div>
            </div>

        </div>
    </div>
</footer>
<div class="copyright">
    <p>Copyright © {{ date('Y') }} - Tasty Food. All rights reserved.</p>
</div>