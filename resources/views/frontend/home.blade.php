@extends('frontend.main-master')
@section('content')

<style>
    /* Animasi untuk info boxes */
    .info-box {
        transition: all 0.3s ease;
        padding: 10px;
        border-radius: 8px;
        position: relative;
        overflow: hidden;
    }

    .info-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        background: linear-gradient(135deg, rgba(254, 242, 102, 0.1) 0%, rgba(184, 167, 167, 0.8) 100%);
    }

    .info-box:hover i {
        animation: bounce 0.5s ease;
    }

    .info-box:hover .info-box-heading {
        color: #333;
    }

    .info-box:hover .text {
        transform: translateX(5px);
    }

    .info-box .text {
        transition: all 0.3s ease;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-5px);
        }
    }

    /* Efek border bottom animasi */
    .info-box::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 3px;
        background-color: #FEF266;
        transition: width 0.3s ease;
    }

    .info-box:hover::after {
        width: 100%;
    }

    /* Animasi icon */
    .info-box i {
        transition: all 0.3s ease;
    }

    .info-box:hover i {
        transform: scale(1.2);
        text-shadow: 0 0 10px rgba(254, 242, 102, 0.5);
    }

</style>

<style>
    /* Tambahkan CSS animasi */
    .banner-image {
        transition: all 0.5s ease;
    }

    .banner-image:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .new-label .text {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .wide-banner {
        position: relative;
        overflow: hidden;
    }

    .wide-banner::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: none;
    }

    .wide-banner:hover::after {
        left: 100%;
        transition: all 0.7s ease;
    }

</style>

<div class="body-content outer-top-xs" id="top-banner-and-menu">
    <div class="container">
        <div class="row">
            <!-- ============================================== SIDEBAR ============================================== -->
            <div class="col-xs-12 col-sm-12 col-md-3 sidebar">

                {{-- vertical menu --}}
                @include('frontend.templates.vertical-menu')

                {{-- product promo --}}
                @include('frontend.templates.product-promo')

                <!-- ============================================== SPECIAL OFFER ============================================== -->
                {{-- product best seller --}}
                @include('frontend.templates.product-best-seller')



                {{-- produk tag --}}
                @include('frontend.templates.product-tags')

                <!-- ============================================== NEWSLETTER ============================================== -->

                <!-- ============================================== NEWSLETTER: END ============================================== -->

                {{-- @include('frontend.templates.testimonials') --}}


            </div>
            <!-- /.sidemenu-holder -->
            <!-- ============================================== SIDEBAR : END ============================================== -->

            <!-- ============================================== CONTENT ============================================== -->
            <div class="col-xs-12 col-sm-12 col-md-9 homebanner-holder">
                <!-- ========================================== SECTION – HERO ========================================= -->

                <div id="hero">
                    <div id="owl-main" class="owl-carousel owl-inner-nav owl-ui-sm">
                        @foreach ($sliders as $slider)
                        <div class="item" style="background-image: url({{ asset($slider->slider_img) }});">
                            @if ($slider->title != null)
                            <div class="container-fluid">
                                <div class="caption bg-color vertical-center text-left">
                                    <div class="big-text fadeInDown-1">{{ $slider->description }}</div>
                                    <div class="slider-header fadeInDown-1">{{ $slider->title }}</div>
                                    <div class="button-holder fadeInDown-3"> <a href="index.php?page=single-product" class="btn-lg btn btn-uppercase btn-primary shop-now-button">Beli
                                            Sekarang</a> </div>
                                </div>
                                <!-- /.caption -->
                            </div>
                            @else
                            {{-- jika judul sama dengan null atau tidakada maka akan kosong tidak akan ada yg
                            ditampilkan --}}
                            @endif
                            <!-- /.container-fluid -->
                        </div>
                        <!-- /.item -->
                        @endforeach

                    </div>
                    <!-- /.owl-carousel -->
                </div>

                <!-- ========================================= SECTION – HERO : END ========================================= -->

                <!-- ============================================== INFO BOXES ============================================== -->
                <div class="info-boxes wow fadeInUp" style="margin-top: 20px">
                    <div class="info-boxes-inner">
                        <div class="row">
                            <div class="col-md-6 col-sm-4 col-lg-4">
                                <div class="info-box">
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <i class="fa fa-truck" style="color: #FEF266; font-size: 20px;" aria-hidden="true"></i>
                                            <h6 class="info-box-heading green">Pengiriman Cepat</h6>
                                        </div>
                                    </div>
                                    <h6 class="text">Kurir Pengiriman Handal</h6>
                                </div>
                            </div>
                            <!-- .col -->

                            <div class="hidden-md col-sm-4 col-lg-4">
                                <div class="info-box">
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <i class="fa fa-check" style="color: #FEF266; font-size: 20px;" aria-hidden="true"></i>
                                            <h6 class="info-box-heading green">Kualitas Terjamin</h6>
                                        </div>
                                    </div>
                                    <h6 class="text">Tiga Bulan Garansi Produk</h6>
                                </div>
                            </div>
                            <!-- .col -->

                            <div class="col-md-6 col-sm-4 col-lg-4">
                                <div class="info-box">
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <i class="fa fa-money" style="color: #FEF266; font-size: 20px;" aria-hidden="true"></i>
                                            <h6 class="info-box-heading green">Pembayaran Mudah</h6>
                                        </div>
                                    </div>
                                    <h6 class="text">Bisa Cash On Delivery </h6>
                                </div>
                            </div>
                            <!-- .col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.info-boxes-inner -->

                </div>
                <!-- /.info-boxes -->
                <!-- ============================================== INFO BOXES : END ============================================== -->

                {{-- produk kami --}}
                <div id="product-tabs-slider" class="scroll-tabs outer-top-vs wow fadeInUp">
                    <div class="more-info-tab clearfix">
                        <h3 class="new-product-title pull-left">Produk Kami</h3>
                        <ul class="nav nav-tabs nav-tab-line pull-right" id="new-products-1">
                            <li class="active">
                                <a data-transition-type="backSlide" href="#all" data-toggle="tab">Semua</a>
                            </li>
                            @foreach ($categories as $category )
                            <li>
                                <a data-transition-type="backSlide" href="#category{{ $category->id }}" data-toggle="tab">{{ $category->category_name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        {{-- nav tabs --}}
                    </div>

                    <div class="tab-content outer-top-xs">
                        <div class="tab-pane in active" id="all">
                            <div class="product-slider">
                                <div class="owl-carousel home-owl-carousel custom-carousel owl-theme" data-item="4">


                                    @foreach($products as $product)
                                    <div class="item item-carousel">
                                        <div class="products">
                                            <div class="product">
                                                <div class="product-image">
                                                    <div class="image">
                                                        <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">
                                                            <img src="{{ asset($product->product_thumbnail)}}" alt="">
                                                        </a>
                                                    </div>
                                                    <!-- /.image -->

                                                    @php
                                                    $amount = $product->product_price - $product->product_discount;
                                                    $discount = ($amount/$product->product_price) * 100;
                                                    @endphp
                                                    @if($product->product_discount != NULL)
                                                    <div class="tag hot">
                                                        <span>{{ round($discount) }} %</span>
                                                    </div>
                                                    @endif
                                                </div>
                                                <!-- /.product-image -->

                                                <div class="product-info text-left">
                                                    <h3 class="name">
                                                        <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">
                                                            {{ $product->product_name }}
                                                        </a>
                                                    </h3>

                                                    {{-- <div class="rating rateit-small"></div> --}}

                                                    <div class="row">
                                                        <div clas="ms-10">
                                                            @php
                                                            $reviews = App\Models\Review::where('product_id',
                                                            $product->id)->max('rating');
                                                            @endphp
                                                            <div class="col-sm-8" style="">
                                                                @if ($reviews == 0)
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 1)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 2)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 3)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 4)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 5)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="product-price">
                                                        @if($product->product_discount)
                                                        <span class="price">
                                                            Rp{{ number_format($product->product_discount, 0, '', '.') }}
                                                        </span>
                                                        <span class="price-before-discount">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                        @else
                                                        <span class="price">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                        <span class="price-before-discount" style="visibility: hidden">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                        @endif
                                                    </div>

                                                    <!-- /.product-price -->
                                                </div>


                                                <!-- /.product-info -->
                                                <div class="cart clearfix animate-effect">
                                                    <div class="action">
                                                        <ul class="list-unstyled">
                                                            <li class="add-cart-button btn-group">
                                                                <button data-toggle="modal" class="btn btn-primary icon" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">
                                                                    <i class="fa fa-shopping-cart"></i>
                                                                </button>
                                                                <button class="btn btn-primary cart-btn" type="button">Keranjang</button>
                                                            </li>

                                                            <button data-toggle="tooltip" class="btn btn-primary icon" title="Wishlist" type="button" id="{{ $product->id }}" onclick="addToWishList(this.id)">
                                                                <i class="icon fa fa-heart"></i>
                                                            </button>

                                                            <li class="lnk">
                                                                <a data-toggle="tooltip" class="add-to-cart" href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}" title="Detail Produk">
                                                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <!-- /.action -->
                                                </div>
                                                <!-- /.cart -->
                                            </div>
                                            <!-- /.product -->

                                        </div>
                                        <!-- /.products -->
                                    </div>
                                    @endforeach
                                    <!-- /.item -->


                                    <!-- /.item -->
                                </div>
                                <!-- /.home-owl-carousel -->
                            </div>
                            <!-- /.product-slider -->
                        </div>
                        <!-- /.tab-pane -->


                        @foreach($categories as $category)
                        <div class="tab-pane" id="category{{ $category->id }}">
                            <div class="product-slider">
                                <div class="owl-carousel home-owl-carousel custom-carousel owl-theme">

                                    @php
                                    $products = App\Models\Product::where('category_id',
                                    $category->id)->orderBy('id', 'DESC')->get();
                                    @endphp

                                    @foreach($products as $product)
                                    <div class="item item-carousel">
                                        <div class="products">
                                            <div class="product">
                                                <div class="product-image">
                                                    <div class="image">
                                                        <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">
                                                            <img src="{{ asset($product->product_thumbnail)}}" alt="">
                                                        </a>
                                                    </div>
                                                    <!-- /.image -->

                                                    @php
                                                    $amount = $product->product_price - $product->product_discount;
                                                    $discount = ($amount/$product->product_price) * 100;
                                                    @endphp
                                                    @if($product->product_discount != NULL)
                                                    <div class="tag hot">
                                                        <span>{{ round($discount) }} %</span>
                                                    </div>
                                                    @endif
                                                </div>
                                                <!-- /.product-image -->

                                                <div class="product-info text-left">
                                                    <h3 class="name">
                                                        <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">
                                                            {{ $product->product_name }}
                                                        </a>
                                                    </h3>

                                                    {{-- <div class="rating rateit-small"></div> --}}

                                                    <div class="row">
                                                        <div clas="ms-10">
                                                            @php
                                                            $reviews = App\Models\Review::where('product_id',
                                                            $product->id)->max('rating');
                                                            @endphp
                                                            <div class="col-sm-8" style="">
                                                                @if ($reviews == 0)
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 1)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 2)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 3)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 4)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star"></span>
                                                                @elseif ($reviews == 5)
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="product-price">
                                                        @if($product->product_discount)
                                                        <span class="price">
                                                            Rp{{ number_format($product->product_discount, 0, '', '.') }}
                                                        </span>
                                                        <span class="price-before-discount">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                        @else
                                                        <span class="price">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                        <span class="price-before-discount" style="visibility: hidden">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                        @endif
                                                    </div>

                                                    <!-- /.product-price -->
                                                </div>


                                                <!-- /.product-info -->
                                                <div class="cart clearfix animate-effect">
                                                    <div class="action">
                                                        <ul class="list-unstyled">
                                                            <li class="add-cart-button btn-group">
                                                                <button data-toggle="modal" class="btn btn-primary icon" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">
                                                                    <i class="fa fa-shopping-cart"></i>
                                                                </button>
                                                                <button class="btn btn-primary cart-btn" type="button">Keranjang</button>
                                                            </li>

                                                            <button data-toggle="tooltip" class="btn btn-primary icon" title="Wishlist" type="button" id="{{ $product->id }}" onclick="addToWishList(this.id)">
                                                                <i class="icon fa fa-heart"></i>
                                                            </button>

                                                            <li class="lnk">
                                                                <a data-toggle="tooltip" class="add-to-cart" href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}" title="Detail Produk">
                                                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <!-- /.action -->
                                                </div>
                                                <!-- /.cart -->
                                            </div>
                                            <!-- /.product -->

                                        </div>
                                        <!-- /.products -->
                                    </div>
                                    @endforeach
                                    <!-- /.item -->


                                    <!-- /.item -->
                                </div>
                                <!-- /.home-owl-carousel -->
                            </div>
                            <!-- /.product-slider -->
                        </div>
                        @endforeach
                        <!-- /.tab-pane -->

                    </div>
                    <!-- /.tab-content -->
                </div>

                {{-- slider 2 tengah --}}
                <div class="wide-banners wow fadeInUp outer-bottom-xs">
                    <div class="row">
                        <div class="col-md-7 col-sm-7">
                            <div class="wide-banner cnt-strip">
                                <div class="image"> <img class="img-responsive" src="{{ asset('frontend/assets/images/banners/home-banner-4.png') }}" alt=""> </div>
                            </div>
                            <!-- /.wide-banner -->
                        </div>
                        <!-- /.col -->
                        <div class="col-md-5 col-sm-5">
                            <div class="wide-banner cnt-strip">
                                <div class="image"> <img class="img-responsive" src="{{ asset('frontend/assets/images/banners/home-banner2.jpg') }}" alt=""> </div>
                            </div>
                            <!-- /.wide-banner -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>

                {{-- produk terbaru --}}
                <section class="section wow fadeInUp new-arriavls">
                    <h3 class="section-title">Produk Terbaru</h3>
                    <div class="owl-carousel home-owl-carousel custom-carousel owl-theme outer-top-xs">

                        @foreach ($new_product as $product)
                        <div class="item item-carousel">
                            <div class="products">
                                <div class="product">
                                    <div class="product-image">
                                        <div class="image">
                                            <a href="{{ url('product/details/' .$product->id . '/' .$product->product_slug) }}"><img src="{{ asset($product->product_thumbnail) }}" alt="">
                                            </a>
                                        </div>
                                        <!-- /.image -->

                                        @php
                                        $amount = $product->product_price - $product->product_discount;
                                        $discount = ($amount/$product->product_price) * 100;
                                        @endphp

                                        @if($product->product_discount != NULL)
                                        {{-- tampilkan diskon dlm bentuk persen --}}
                                        <div class="tag hot">
                                            <span>{{ round($discount) }} %</span>
                                        </div>
                                        @else
                                        @endif

                                    </div>
                                    <!-- /.product-image -->

                                    <div class="product-info text-left">
                                        <h3 class="name">
                                            <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">{{
                                                            $product->product_name }}
                                            </a>
                                        </h3>

                                        <div class="row">
                                            {{-- <div class="ms-10"> --}}
                                            @php
                                            $reviews = App\Models\Review::where('product_id',
                                            $product->id)->max('rating');
                                            @endphp
                                            <div class="col-sm-8" style="">
                                                @if ($reviews == 0)
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 1)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 2)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 3)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 4)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 5)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                @endif
                                            </div>
                                        </div>



                                        <div class="product-price">
                                            @if($product->product_discount)
                                            <span class="price">
                                                Rp{{ number_format($product->product_discount, 0, '', '.') }}
                                            </span>
                                            <span class="price-before-discount">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                            @else
                                            <span class="price">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                            <span class="price-before-discount" style="visibility: hidden">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                            @endif
                                        </div>
                                        <!-- /.product-price -->

                                    </div>

                                    <!-- /.product-info -->
                                    <div class="cart clearfix animate-effect">
                                        <div class="action">
                                            <ul class="list-unstyled">
                                                <li class="add-cart-button btn-group">
                                                    <button data-toggle="modal" class="btn btn-primary icon" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">
                                                        <i class="fa fa-shopping-cart"></i>
                                                    </button>
                                                    <button class="btn btn-primary cart-btn" type="button">Keranjang</button>
                                                </li>

                                                <button data-toggle="tooltip" class="btn btn-primary icon" title="Wishlist" type="button" id="{{ $product->id }}" onclick="addToWishList(this.id)">
                                                    <i class="icon fa fa-heart"></i>
                                                </button>

                                                <li class="lnk">
                                                    <a data-toggle="tooltip" class="add-to-cart" href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}" title="Detail Produk">
                                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- /.action -->
                                    </div>
                                    <!-- /.cart -->

                                </div>
                                <!-- /.product -->

                            </div>
                            <!-- /.products -->
                        </div>
                        @endforeach
                        <!-- /.item -->


                        <!-- /.item -->


                        <!-- /.item -->
                    </div>
                    <!-- /.home-owl-carousel -->
                </section>

                {{-- slider gipromo bawah --}}
                <div class=" wide-banners wow fadeInUp outer-bottom-xs">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="wide-banner cnt-strip">
                                <div class="image"> <img class="img-responsive" src="{{ asset('frontend/assets/images/banners/banner-diskon.png') }}" alt=""> </div>
                                <div class="strip strip-text">

                                </div>
                                <div class="new-label">
                                    <div class="text">Baru</div>
                                </div>
                                <!-- /.new-label -->
                            </div>
                            <!-- /.wide-banner -->
                        </div>
                        <!-- /.col -->

                    </div>
                    <!-- /.row -->
                </div>


                {{-- produk arrival --}}
                <section class="section wow fadeInUp new-arriavls">
                    <h3 class="section-title">Produk Arival Terbaru</h3>
                    <div class="owl-carousel home-owl-carousel custom-carousel owl-theme outer-top-xs">

                        @foreach ($new_arrival as $product)
                        <div class="item item-carousel">
                            <div class="products">
                                <div class="product">
                                    <div class="product-image">
                                        <div class="image">
                                            <a href="{{ url('product/details/' .$product->id . '/' .$product->product_slug) }}"><img src="{{ asset($product->product_thumbnail) }}" alt="">
                                            </a>
                                        </div>
                                        <!-- /.image -->

                                        @php
                                        $amount = $product->product_price - $product->product_discount;
                                        $discount = ($amount/$product->product_price) * 100;
                                        @endphp

                                        @if($product->product_discount != NULL)
                                        {{-- tampilkan diskon dlm bentuk persen --}}
                                        <div class="tag hot">
                                            <span>{{ round($discount) }} %</span>
                                        </div>
                                        @else
                                        @endif

                                    </div>
                                    <!-- /.product-image -->

                                    <div class="product-info text-left">
                                        <h3 class="name">
                                            <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">{{
                                                            $product->product_name }}
                                            </a>
                                        </h3>

                                        <div class="row">
                                            {{-- <div class="ms-10"> --}}
                                            @php
                                            $reviews = App\Models\Review::where('product_id',
                                            $product->id)->max('rating');
                                            @endphp
                                            <div class="col-sm-8" style="">
                                                @if ($reviews == 0)
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 1)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 2)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 3)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 4)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star"></span>
                                                @elseif ($reviews == 5)
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                <span class="fa fa-star checked" style="color: yellow"></span>
                                                @endif
                                            </div>
                                        </div>



                                        <div class="product-price">
                                            @if($product->product_discount)
                                            <span class="price">
                                                Rp{{ number_format($product->product_discount, 0, '', '.') }}
                                            </span>
                                            <span class="price-before-discount">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                            @else
                                            <span class="price">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                            <span class="price-before-discount" style="visibility: hidden">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                            @endif
                                        </div>
                                        <!-- /.product-price -->

                                    </div>

                                    <!-- /.product-info -->
                                    <div class="cart clearfix animate-effect">
                                        <div class="action">
                                            <ul class="list-unstyled">
                                                <li class="add-cart-button btn-group">
                                                    <button data-toggle="modal" class="btn btn-primary icon" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">
                                                        <i class="fa fa-shopping-cart"></i>
                                                    </button>
                                                    <button class="btn btn-primary cart-btn" type="button">Keranjang</button>
                                                </li>

                                                <button data-toggle="tooltip" class="btn btn-primary icon" title="Wishlist" type="button" id="{{ $product->id }}" onclick="addToWishList(this.id)">
                                                    <i class="icon fa fa-heart"></i>
                                                </button>

                                                <li class="lnk">
                                                    <a data-toggle="tooltip" class="add-to-cart" href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}" title="Detail Produk">
                                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- /.action -->
                                    </div>
                                    <!-- /.cart -->

                                </div>
                                <!-- /.product -->

                            </div>
                            <!-- /.products -->
                        </div>
                        @endforeach
                        <!-- /.item -->


                        <!-- /.item -->


                        <!-- /.item -->
                    </div>
                    <!-- /.home-owl-carousel -->
                </section>






            </div>
        </div>
        <!-- /.row -->

        {{-- brands --}}
        @include('frontend.templates.brands')

    </div>
    <!-- /.container -->
</div>

<!-- /#top-banner-and-menu -->


@endsection
