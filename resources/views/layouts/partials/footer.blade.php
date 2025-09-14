<!-- Footer Section Begin -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="footer__about">
                    <div class="footer__logo">
                        <a href="{{ url('/') }}"><img src="{{ asset('img/footer-logo.png') }}" alt=""></a>
                    </div>
                    <p>Your trusted partner for buying and selling cars. Find the perfect vehicle for your needs.</p>
                    <div class="footer__social">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-google"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6">
                <div class="footer__widget">
                    <h6>Quick Links</h6>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('cars.all') }}">All Cars</a></li>
                        <li><a href="{{ route('car-types.index') }}">Car Types</a></li>
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6">
                <div class="footer__widget">
                    <h6>Services</h6>
                    <ul>
                        <li><a href="#">Buy Cars</a></li>
                        <li><a href="#">Sell Cars</a></li>
                        <li><a href="#">Car Financing</a></li>
                        <li><a href="#">Car Insurance</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="footer__widget">
                    <h6>Contact Info</h6>
                    <ul>
                        <li><i class="fa fa-phone"></i> +1 234 567 8900</li>
                        <li><i class="fa fa-envelope"></i> info@carmarketplace.com</li>
                        <li><i class="fa fa-map-marker"></i> 123 Car Street, Auto City</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__copyright">
                    <div class="footer__copyright__text">
                        <p>Copyright &copy; {{ date('Y') }} Car Marketplace. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer Section End -->
