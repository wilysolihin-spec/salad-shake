<!-- ============================================== HEADER ============================================== -->
<header class="header-style-1">

    <!-- ============================================== TOP MENU ============================================== -->
    <div class="top-bar animate-dropdown">
        <div class="container">
            <div class="header-top-inner">
                <div class="cnt-account">
                    <ul class="list-unstyled">

                        <li><a href="{{ route('wishlist') }}"><i class="icon fa fa-heart"></i>Wishlist</a></li>
                        <li>
                            <a type="button" data-toggle="modal" data-target="#ordertracking">
                                <i class="icon fa fa-truck"></i>Order Tracking
                            </a>
                        </li>
                        @auth
                        {{-- jika login berhasil tampilkan ini di header --}}
                        <li><a href="{{ route('dashboard') }}"><i class="icon fa fa-user-circle"></i>Akun Saya</a></li>
                        @else
                        {{-- jika belom tampilkan ini --}}
                        <li><a href="{{ route('login') }}"><i class="icon fa fa-sign-in"></i>Masuk / Daftar</a>
                            @endauth
                        </li>
                    </ul>
                </div>
                <!-- /.cnt-account -->
            </div>
            <!-- /.header-top-inner -->
        </div>
        <!-- /.container -->
    </div>
    <!-- /.header-top -->
    <!--  TOP MENU : END  -->
    <div class="main-header">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-3 logo-holder" style="margin-bottom: 20px">

                    @php
                    $setting = App\Models\SiteSetting::find(1);
                    @endphp
                    <!-- ==================== LOGO ========================================== -->
                    <div class="" style="height: 90px; ">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset($setting->logo) }}" alt="{{ $setting->company_name }}"
                                 style="max-height: 128px; width: auto; object-fit: contain; filter: brightness(1.1) contrast(1.1);">
                        </a>
                    </div>
                    <!-- /.logo -->
                    <!-- =============== LOGO : END =========================== -->
                </div>
                <!-- /.logo-holder -->

                <div class="col-xs-12 col-sm-12 col-md-7 top-search-holder" style="margin-top: 30px">
                    <!-- /.contact-row -->
                    <!-- ================= SEARCH AREA ====================================== -->
                    <div class="search-area">
                        <form method="post" action="{{ route('search.view') }}">
                            @csrf
                            <div class="control-group">
                                <ul class="categories-filter animate-dropdown">
                                    <li class="dropdown"> <a class="dropdown-toggle" data-toggle="dropdown"
                                            href="category.html">
                                            <i class="fa fa-list" aria-hidden="true"></i>
                                            Kategori <b class="caret"></b>
                                        </a>
                                        <ul class="dropdown-menu" role="menu">
                                            @php
                                            $categories = App\Models\Category::orderBy('category_name', 'ASC')->get();
                                            @endphp
                                            @foreach ($categories as $category)
                                            <li role="presentation">
                                                <a role="menuitem" tabindex="-1"
                                                    href="{{ route('categori.tag', $category->id) }}">
                                                    <i class="fa fa-tag" aria-hidden="true"></i>
                                                    {{ $category->category_name }}
                                                </a>
                                            </li>
                                            @endforeach

                                        </ul>
                                    </li>
                                </ul>
                                <input class="search-field" name="search" placeholder="🔍 Cari Produk Disini..." />
                                
                            </div>
                        </form>
                    </div>
                    <!-- /.search-area -->
                    <!-- ================ SEARCH AREA : END ================================= -->
                </div>
                <!-- /.top-search-holder -->

                <div class="col-xs-12 col-sm-12 col-md-2 animate-dropdown top-cart-row" style="margin-top: 30px">
                    <!-- ========================== SHOPPING CART DROPDOWN ============================== -->


                    <div class="dropdown dropdown-cart"> <a href="#" class="dropdown-toggle lnk-cart"
                            data-toggle="dropdown">
                            <div class="items-cart-inner">
                                <div class="basket">
                                    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                </div>

                                <div class="basket-item-count"><span class="count" id="cartQty"
                                        style="display: block;"></span></div>

                                <div class="total-price-basket">
                                    <span class="total-price">
                                        <span class="sign">💰 Rp</span>
                                        <span class="value" id="cartSubtotal"></span>
                                    </span>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                {{-- mini cart --}}
                                <div id="miniCart">

                                </div>
                                <div class="clearfix cart-total">
                                    <div class="pull-right">
                                        <span class="text">💰 Sub Total :</span>
                                        <span class='price' id="cartSubtotal"></span>
                                    </div>

                                    <div class="clearfix"></div>
                                    <a href="{{ route('mycart') }}"
                                        class="btn btn-upper btn-primary btn-block m-t-20">
                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                        Keranjang
                                    </a>
                                    <a href="{{ route('my.orders') }}"
                                        class="btn btn-upper btn-primary btn-block m-t-20">
                                        <i class="fa fa-history" aria-hidden="true"></i>
                                        Transaksi
                                    </a>
                                    <a href="{{ route('view.pembayaran') }}"
                                        class="btn btn-upper btn-primary btn-block m-t-20">
                                        <i class="fa fa-credit-card" aria-hidden="true"></i>
                                        Pembayaran
                                    </a>
                                </div>
                                <!-- /.cart-total-->

                            </li>
                        </ul>
                        <!-- /.dropdown-menu-->
                    </div>

                    <!-- /.dropdown-cart -->

                    <!-- ====== SHOPPING CART DROPDOWN : END====================== -->
                </div>
                <!-- /.top-cart-row -->
            </div>
            <!-- /.row -->

        </div>
        <!-- /.container -->

    </div>
    <!-- /.main-header -->

    <!--  NAVBAR  -->
    <div class="header-nav animate-dropdown">
        <div class="container">
            <div class="yamm navbar navbar-default" role="navigation">
                <div class="navbar-header">
                    <button data-target="#mc-horizontal-menu-collapse" data-toggle="collapse"
                        class="navbar-toggle collapsed" type="button">
                        <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span>
                        <span class="icon-bar"></span> <span class="icon-bar"></span>
                    </button>
                </div>
                <div class="nav-bg-class">
                    <div class="navbar-collapse collapse" id="mc-horizontal-menu-collapse">
                        <div class="nav-outer">
                            <ul class="nav navbar-nav">
                                <li class="active dropdown yamm-fw">
                                    <a href="{{ url('/') }}">
                                        <i class="fa fa-home" aria-hidden="true"></i>
                                        Beranda
                                    </a>
                                </li>

                                @php
                                $categories = App\Models\Category::orderBy('category_name', 'ASC')->get();
                                @endphp

                                @foreach ($categories as $category )
                                <li class="dropdown yamm mega-menu">
                                    <a data-hover="dropdown" class="dropdown-toggle" data-toggle="dropdown">
                                        <i class="fa fa-th-large" aria-hidden="true"></i>
                                        {{ $category->category_name }}
                                    </a>
                                    <ul class="dropdown-menu container">
                                        <li>
                                            <div class="yamm-content ">
                                                <div class="row">
                                                    {{-- mengambil data sub category --}}
                                                    @php
                                                    $subcategories = App\Models\SubCategory::where('category_id',
                                                    $category->id)->orderBy('subcategory_name', 'ASC')->get();
                                                    @endphp

                                                    @foreach ($subcategories as $subcat)
                                                    <div class="col-xs-12 col-sm-6 col-md-2 col-menu">
                                                        <a
                                                            href="{{ url('subcategory/product/'.$subcat->id.'/'.$subcat->subcategory_slug) }}">
                                                            <h2 class="title">
                                                                <i class="fa fa-angle-right" aria-hidden="true"></i>
                                                                {{ $subcat->subcategory_name }}
                                                            </h2>
                                                        </a>
                                                        {{-- mengambil data subsubcategory --}}
                                                        @php
                                                        $subsubcategories =
                                                        App\Models\SubSubCategory::where('subcategory_id',
                                                        $subcat->id)->orderBy('subsubcategory_name', 'ASC')->get();
                                                        @endphp

                                                        @foreach ($subsubcategories as $subsubcat )
                                                        <ul class="links">
                                                            <li>
                                                                <a
                                                                    href="{{ url('subsubcategory/product/'.$subsubcat->id.'/'.$subsubcat->subsubcategory_slug) }}">
                                                                    <i class="fa fa-caret-right" aria-hidden="true"></i>
                                                                    {{ $subsubcat->subsubcategory_name }}
                                                                </a>
                                                            </li>
                                                        </ul>
                                                        @endforeach
                                                    </div>
                                                    <!-- /.col -->
                                                    @endforeach

                                                    
                                                    <!-- /.yamm-content -->
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                @endforeach
                                {{-- <li class="dropdown mega-menu">
                                    <a href="category.html" data-hover="dropdown" class="dropdown-toggle"
                                        data-toggle="dropdown">Koleksi
                                    </a>
                                    <ul class="dropdown-menu container">
                                        <li>
                                            <div class="yamm-content">
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-2 col-menu">
                                                        <h2 class="title">Laptops</h2>
                                                        <ul class="links">
                                                            <li><a href="#">Gaming</a></li>
                                                            <li><a href="#">Laptop Skins</a></li>
                                                            <li><a href="#">Apple</a></li>
                                                            <li><a href="#">Dell</a></li>
                                                            <li><a href="#">Lenovo</a></li>
                                                            <li><a href="#">Microsoft</a></li>
                                                            <li><a href="#">Asus</a></li>
                                                            <li><a href="#">Adapters</a></li>
                                                            <li><a href="#">Batteries</a></li>
                                                            <li><a href="#">Cooling Pads</a></li>
                                                        </ul>
                                                    </div>
                                                    <!-- /.col -->

                                                    <div class="col-xs-12 col-sm-6 col-md-4 col-menu banner-image">
                                                        <a href="#">
                                                            <img class="image-responsive" alt=""
                                                                src="{{ asset('frontend/assets/images/banners/top-menu-banner.png') }}">
                                                        </a>
                                                    </div>
                                                </div>
                                                <!-- /.row -->
                                            </div>
                                            <!-- /.yamm-content -->
                                        </li>
                                    </ul>
                                </li>
                                <li> <a href="#">Belanja</a> </li>
                                <li> <a href="#">Tentang</a> </li>
                                <li> <a href="#">Kontak</a> </li> --}}

                                {{-- <li class="dropdown  navbar-right special-menu"> <a href="#">Promo</a> </li> --}}
                            </ul>
                            <!-- /.navbar-nav -->
                            <div class="clearfix"></div>
                        </div>
                        <!-- /.nav-outer -->
                    </div>
                    <!-- /.navbar-collapse -->

                </div>
                <!-- /.nav-bg-class -->
            </div>
            <!-- /.navbar-default -->
        </div>
        <!-- /.container-class -->

    </div>
    <!-- /.header-nav -->
    <!-- ============================================== NAVBAR : END ============================================== -->

    <!-- Modal -->
    <!-- Modal -->
    <div class="modal fade" id="ordertracking" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        Lacak Pesanan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('order.tracking') }}">
                        @csrf
                        <div class="modal-body">
                            <label>
                                <i class="fa fa-file-text-o" aria-hidden="true"></i>
                                Kode Invoice
                            </label>
                            <input type="text" name="invoice_number" required class="form-control"
                                placeholder="📋 Masukan Kode Invoice">
                        </div>
                        <button type="submit" class="btn btn-danger" style="margin-left: 17px">
                            <i class="fa fa-search" aria-hidden="true"></i>
                            Cari
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('checkout_active'))
            document.getElementById("cartQty").style.display = "none";
            document.getElementById("cartSubtotal").style.display = "none";
            document.getElementById("miniCart").style.display = "none";
        @endif
    });
</script>
