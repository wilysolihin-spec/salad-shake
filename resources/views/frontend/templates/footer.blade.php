<!-- ============================= FOOTER =========================================== -->
<footer id="footer" class="footer color-bg">
    @php
    $setting = App\Models\SiteSetting::find(1);
    @endphp
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="module-heading">
                        <h4 class="module-title">
                            <i class="fa fa-building" aria-hidden="true"></i>
                            {{ $setting->company_name }}
                        </h4>
                    </div>
                    <!-- /.module-heading -->

                    <div class="module-body">
                        <p style="color: #fff;">
                            <i class="fa fa-info-circle" aria-hidden="true"></i>
                            {{ $setting->description }}
                        </p>
                    </div>
                    <!-- /.module-body -->
                </div>
                <!-- /.col -->

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="module-heading">
                        <h4 class="module-title">
                            <i class="fa fa-link" aria-hidden="true"></i>
                            Link
                        </h4>
                    </div>
                    <!-- /.module-heading -->

                    <div class="module-body">
                        <ul class='list-unstyled'>
                            <li class="first">
                                <a href="#" title="Your Account">
                                    <i class="fa fa-users" aria-hidden="true"></i>
                                    Tentang Kami
                                </a>
                            </li>
                            <li>
                                <a href="#" title="Information">
                                    <i class="fa fa-headphones" aria-hidden="true"></i>
                                    Pelayanan Pelanggan
                                </a>
                            </li>
                            <li>
                                <a href="#" title="Information">
                                    <i class="fa fa-tags" aria-hidden="true"></i>
                                    Brand
                                </a>
                            </li>
                            <li>
                                <a href="#" title="Address">
                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                    Kontak
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- /.module-body -->
                </div>
                <!-- /.col -->

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="module-heading">
                        <h4 class="module-title">
                            <i class="fa fa-support" aria-hidden="true"></i>
                            Pelayanan Pelanggan
                        </h4>
                    </div>
                    <!-- /.module-heading -->

                    <div class="module-body">
                        <ul class='list-unstyled'>
                            <li class="first">
                                <a title="Contact Us" href="#">
                                    <i class="fa fa-user-circle" aria-hidden="true"></i>
                                    Akun Saya
                                </a>
                            </li>
                            <li>
                                <a title="faq" href="#">
                                    <i class="fa fa-question-circle" aria-hidden="true"></i>
                                    FAQ
                                </a>
                            </li>
                            <li>
                                <a title="Popular Searches" href="#">
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    Promo
                                </a>
                            </li>
                            <li class="last">
                                <a title="Where is my order?" href="#">
                                    <i class="fa fa-life-ring" aria-hidden="true"></i>
                                    Bantuan
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- /.module-body -->
                </div>
                <!-- /.col -->

                <div class="col-xs-12 col-sm-6 col-md-3">
                    <div class="module-heading">
                        <h4 class="module-title">
                            <i class="fa fa-comments" aria-hidden="true"></i>
                            Hubungi Kami
                        </h4>
                    </div>
                    <!-- /.module-heading -->

                    <div class="module-body">
                        <ul class="toggle-footer" style="">
                            <li class="media">
                                <div class="pull-left">
                                    <span class="icon fa-stack fa-lg">
                                        <i class="fa fa-circle fa-stack-2x"></i>
                                        <i class="fa fa-map-marker fa-stack-1x fa-inverse"></i>
                                    </span>
                                </div>
                                <div class="media-body">
                                    <p>{{ $setting->company_address }}</p>
                                </div>
                            </li>

                            <li class="media">
                                <div class="pull-left">
                                    <span class="icon fa-stack fa-lg">
                                        <i class="fa fa-circle fa-stack-2x"></i>
                                        <i class="fa fa-whatsapp fa-stack-1x fa-inverse"></i>
                                    </span>
                                </div>
                                <div class="media-body">
                                    <p>{{ $setting->phone_one }} <br>
                                        {{ $setting->phone_two }}</p>
                                </div>
                            </li>

                            <li class="media">
                                <div class="pull-left">
                                    <span class="icon fa-stack fa-lg">
                                        <i class="fa fa-circle fa-stack-2x"></i>
                                        <i class="fa fa-envelope fa-stack-1x fa-inverse"></i>
                                    </span>
                                </div>
                                <div class="media-body">
                                    <span><a href="#">{{ $setting->email }}</a></span>
                                </div>
                            </li>

                        </ul>
                    </div>
                    <!-- /.module-body -->
                </div>
            </div>
        </div>
    </div>

    <div class="copyright-bar">
        <div class="container">
            <div class="col-xs-12 col-sm-12 no-padding social">
                <p class="text-center" style="color: #fff;">
                    <i class="fa fa-copyright" aria-hidden="true"></i>
                    2023 {{ $setting->company_name }}. All Rights Reserved
                </p>
            </div>
        </div>
    </div>

</footer>
<!-- ============================================================= FOOTER : END============================================================= -->
