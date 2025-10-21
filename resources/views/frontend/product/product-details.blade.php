@extends('frontend.main-master')
@section('content')

<style>

    /* Efek zoom saat hover di gambar utama */
    .single-product-gallery-item img {
        transition: transform 0.3s ease-in-out;
    }

    .single-product-gallery-item img:hover {
        transform: scale(1.05); /* zoom in */
    }

    /* Efek zoom saat hover di thumbnail */
    .gallery-thumbs .item img {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease;
        border-radius: 5px;
    }

    .gallery-thumbs .item img:hover {
        transform: scale(1.1); /* zoom in */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Transisi perpindahan slide thumbnail (untuk Owl Carousel jika dipakai) */
    #owl-single-product-thumbnails .owl-item {
        transition: transform 0.5s ease, opacity 0.5s ease;
    }


    /* kunjungi produk kami */
    .visit-store-links img {
        transition: transform 0.3s ease-in-out;
    }

    .visit-store-links img:hover {
        transform: scale(1.1);
        animation: hoverWiggle 0.6s ease-in-out;
    }

    @keyframes hoverWiggle {
        0%   { transform: scale(1.1) rotate(0deg); }
        25%  { transform: scale(1.1) rotate(2deg); }
        50%  { transform: scale(1.1) rotate(-2deg); }
        75%  { transform: scale(1.1) rotate(2deg); }
        100% { transform: scale(1.1) rotate(0deg); }
    }

    /* Wishlist button warna pink */
    .favorite-button .btn-primary {
        background-color: #FF8AAA;
        border-color: #FF8AAA;
    }

    .favorite-button .btn-primary:hover {
        background-color: #e86494;
        border-color: #e86494;
    }

    select[name="color"],
    select[name="size"] {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    z-index: 9999 !important;
    position: relative !important;
}


    /* Warna select warna dan ukuran */
    select[name="color"],
    select[name="size"] {
        border: 2px solid #FF8AAA;
        color: #ea4c89;
    }

    select[name="color"]:focus,
    select[name="size"]:focus {
        border-color: #FF8AAA;
        box-shadow: 0 0 5px rgba(255, 138, 170, 0.6);
    }

    /* Quantity input style */
    .quant-input input {
        width: 60px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px;
    }

    /* Add to cart button pink highlight on hover */
    .btn.btn-primary.icon {
        background-color: #ea4c89;
        border: none;
        transition: 0.3s ease;
    }

    .btn.btn-primary.icon:hover {
        background-color: #FF8AAA;
        color: #fff;
    }
</style>

<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class='active'>Detail Produk</li>
            </ul>
        </div><!-- /.breadcrumb-inner -->
    </div><!-- /.container -->
</div><!-- /.breadcrumb -->

<div class="body-content outer-top-xs">
    <div class='container'>
        <div class='row single-product'>
            <div class='col-md-12'>
                <div class="detail-block">
                    <div class="row  wow fadeInUp">

                        <div class="col-xs-12 col-sm-6 col-md-5 gallery-holder">
                            <div class="product-item-holder size-big single-product-gallery small-gallery">
                                <div id="owl-single-product">
                                    @foreach ($product_galleries as $prodgal)

                                    <div class="single-product-gallery-item" id="slide{{ $prodgal->id }}">
                                        <a data-lightbox="image-1" data-title="Gallery"
                                            href="{{ asset($prodgal->photo_name) }}">
                                            <img class="img-responsive" alt="" src="{{ asset($prodgal->photo_name) }}"
                                                data-echo="{{ asset($prodgal->photo_name) }}" />
                                        </a>
                                    </div><!-- /.single-product-gallery-item -->
                                    @endforeach
                                </div><!-- /.single-product-gallery-slider -->
                                <div class="single-product-gallery-thumbs gallery-thumbs">
                                    <div id="owl-single-product-thumbnails">

                                        @foreach ($product_galleries as $prodgal)

                                        <div class="item">
                                            <a class="horizontal-thumb active" data-target="#owl-single-product"
                                                data-slide="1" href="#slide{{ $prodgal->id }}">
                                                <img class="img-responsive" width="85" alt=""
                                                    src="{{ asset($prodgal->photo_name) }}"
                                                    data-echo="{{ asset($prodgal->photo_name) }}" />
                                            </a>
                                        </div>
                                        @endforeach
                                    </div><!-- /#owl-single-product-thumbnails -->
                                </div><!-- /.gallery-thumbs -->
                            </div><!-- /.single-product-gallery -->
                        </div><!-- /.gallery-holder -->

                        <div class='col-sm-6 col-md-7 product-info-block'>
                            <div class="product-info">
                                <h1 class="name">{{ $products->product_name }}</h1>

                                <div class="rating-reviews m-t-20">
                                    <div class="row">
                                        <div class="col-sm-3">

                                            {{-- <div class="rating rateit-small"></div> --}}
                                            <div class="row">
                                                <div class="col-sm-8" style="">
                                                    @if ($start == 0)
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    @elseif ($start == 1)
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    @elseif ($start == 2)
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    @elseif ($start == 3)
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    @elseif ($start == 4)
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star"></span>
                                                    @elseif ($start == 5)
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    <span class="fa fa-star checked" style="color: yellow"></span>
                                                    @endif
                                                </div>
                                            </div>


                                        </div>
                                        <div class="col-sm-8">
                                            <div class="reviews">
                                                <p style="color: red;">{{ $reviewjumlah }}, Ulasan Pelanggan</p>
                                            </div>
                                        </div>
                                    </div><!-- /.row -->
                                </div><!-- /.rating-reviews -->

                                <div class="stock-container info-container m-t-10">
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <div class="stock-box">
                                                <span class="label">Stok Produk :</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-9">
                                            <div class="stock-box">
                                                <span class="value">{{ $products->product_qty }} (pcs)</span>
                                            </div>
                                        </div>
                                    </div><!-- /.row -->
                                </div><!-- /.stock-container -->

                                <div class="description-container m-t-20">
                                    {{ $products->product_short_desc }}
                                </div><!-- /.description-container -->

                                <form action="{{ route('detail.addtocart', $products->id) }}" method="POST">
                                    @csrf
                                    <!-- Price and Wishlist -->
                                    <div class="price-container info-container m-t-20">
                                        <div class="row align-items-center">
                                            <div class="col-sm-6">
                                                <div class="price-box">
                                                    @if($products->product_discount == NULL)
                                                    <span class="price">Rp{{ number_format($products->product_price, 0,
                                                        '', '.') }}</span>
                                                    @else
                                                    <span class="price">Rp{{ number_format($products->product_discount,
                                                        0, '', '.') }}</span>
                                                    <span class="price-strike">Rp{{
                                                        number_format($products->product_price, 0, '', '.') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-sm-6 text-right">
                                                <div class="favorite-button m-t-10">
                                                    <button type="button" class="btn btn-primary icon" title="Wishlist"
                                                        id="{{ $products->id }}" onclick="addToWishList(this.id)">
                                                        <i class="icon fa fa-heart"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Warna dan Ukuran -->
                                    <div class="row mt-3">
                                        @if($products->product_color != NULL)
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="info-title control-label">Pilih Warna</label>
                                                <select class="form-control" name="color" id="color">
                                                    <option selected disabled>--Pilih Warna--</option>
                                                    @foreach ($product_color as $color)
                                                    <option value="{{ $color }}">{{ ucwords($color) }}</option>
                                                    @endforeach
                                                </select>
                                                @error('color')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        @endif

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="info-title control-label">Pilih Ukuran</label>
                                                <select class="form-control" name="size" id="size">
                                                    <option selected disabled>--Pilih Ukuran--</option>
                                                    @foreach ($product_size as $size)
                                                    <option value="{{ $size }}">{{ ucwords($size) }}</option>
                                                    @endforeach
                                                </select>
                                                @error('size')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jumlah dan Keranjang -->
                                    <div class="quantity-container info-container mt-3">
                                        <div class="row align-items-center">
                                            <div class="col-sm-2">
                                                <label class="label">Jumlah:</label>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="quant-input">
                                                    <input type="number" name="qty" value="1" min="1">
                                                    @error('qty')
                                                    <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-7 text-right">
                                                <button type="submit" class="btn btn-primary icon" title="Keranjang">
                                                    <i class="fa fa-shopping-cart inner-right-vs"></i> Tambah ke
                                                    Keranjang
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hidden -->
                                    <input type="hidden" name="product_id" value="{{ $products->id }}">
                                    <input type="hidden" name="quantity" value="{{ $products->product_qty }}">
                                </form>

                            </div><!-- /.product-info -->


                            


                        </div><!-- /.col-sm-7 -->
                    </div><!-- /.row -->
                </div>

                <div class="product-tabs inner-bottom-xs  wow fadeInUp">
                    <div class="row">
                        <div class="col-sm-3">
                            <ul id="product-tabs" class="nav nav-tabs nav-tab-cell">
                                <li class="active"><a data-toggle="tab" href="#description">Deskripsi</a></li>
                                <li><a data-toggle="tab" href="#review">Penilaian Dan Ulasan</a></li>
                            </ul><!-- /.nav-tabs #product-tabs -->
                        </div>
                        <div class="col-sm-9">
                            <div class="tab-content">
                                <div id="description" class="tab-pane in active">
                                    <div class="product-tab">
                                        <p class="text">{!! $products->product_long_desc !!}</p>
                                    </div>
                                </div><!-- /.tab-pane -->

                                <div id="review" class="tab-pane">
                                    <div class="product-tab">
                                        <div class="product-reviews">
                                            <h4 class="title">Ulasan Pembeli</h4>
                                            @php
                                            $reviews = App\Models\Review::where('product_id',
                                            $products->id)->latest()->limit(5)->get();
                                            @endphp
                                            <div class="reviews">
                                                @foreach ($reviews as $review)
                                                {{-- jika statusnya 0 maka tdk di tampilkan --}}
                                                @if($review->status == 0)
                                                {{-- jika statusnya 1 maka tampilkan --}}
                                                @else
                                                <div class="review">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <img style="border-radius: 50%;"
                                                                src="{{ (!empty($review->user->profile_photo_path))? url('upload/user-images/'.$review->user->profile_photo_path):url('upload/no_image.jpg') }}"
                                                                alt="" width="40px" height="40px">
                                                            <b>{{ $review->user->name }}</b>

                                                            @if($review->rating == 0)

                                                            @elseif($review->rating == 1)
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star"></span>
                                                            <span class="fa fa-star"></span>
                                                            <span class="fa fa-star"></span>
                                                            <span class="fa fa-star"></span>

                                                            @elseif($review->rating == 2)
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star"></span>
                                                            <span class="fa fa-star"></span>
                                                            <span class="fa fa-star"></span>

                                                            @elseif($review->rating == 3)
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star"></span>
                                                            <span class="fa fa-star"></span>

                                                            @elseif($review->rating == 4)
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star"></span>

                                                            @elseif($review->rating == 5)
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            <span class="fa fa-star checked"
                                                                style="color: yellow;"></span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="review-title">
                                                        <span class="date">
                                                            <i class="fa fa-calendar"></i>
                                                            <span>{{
                                                                Carbon\Carbon::parse($review->created_at)->diffForHumans()
                                                                }}</span>
                                                        </span>
                                                    </div>
                                                    <div class="text">
                                                        "{{ $review->comment }}"
                                                    </div>
                                                </div>
                                                @endif
                                                @endforeach
                                            </div><!-- /.reviews -->
                                        </div><!-- /.product-reviews -->

                                        <div class="product-add-review">
                                            <h4 class="title">Beri Penilaian Dan Ulasan</h4>
                                            <div class="review-form">
                                                @guest
                                                <p><b>Untuk menambahkan ulasan, Anda harus login terlebih dahulu
                                                        <a href="{{ route('login') }}">Login disini</a></b>
                                                </p>
                                                @else
                                                <div class="form-container">
                                                    <form role="form" class="cnt-form" method="post"
                                                        action="{{ route('review.store') }}">
                                                        @csrf
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $products->id }}">
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="cell-label">&nbsp;</th>
                                                                        <th>1 star</th>
                                                                        <th>2 stars</th>
                                                                        <th>3 stars</th>
                                                                        <th>4 stars</th>
                                                                        <th>5 stars</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="cell-label">Quality</td>
                                                                        <td><input type="radio" name="quality"
                                                                                class="radio" value="1"></td>
                                                                        <td><input type="radio" name="quality"
                                                                                class="radio" value="2"></td>
                                                                        <td><input type="radio" name="quality"
                                                                                class="radio" value="3"></td>
                                                                        <td><input type="radio" name="quality"
                                                                                class="radio" value="4"></td>
                                                                        <td><input type="radio" name="quality"
                                                                                class="radio" value="5"></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table><!-- /.table .table-bordered -->
                                                        </div><!-- /.table-responsive -->

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="exampleInputReview">Tulis Ulasan <span
                                                                            class="astk">*</span></label>
                                                                    <textarea class="form-control txt txt-review"
                                                                        id="exampleInputReview" rows="4"
                                                                        placeholder="Bagaimana pengalaman anda setelah menggunakan produk ini"
                                                                        name="comment"></textarea>
                                                                </div><!-- /.form-group -->
                                                            </div>
                                                        </div><!-- /.row -->

                                                        <div class="action text-right">
                                                            <button class="btn btn-primary btn-upper">Kirim
                                                                Ulasan</button>
                                                        </div><!-- /.action -->
                                                    </form><!-- /.cnt-form -->
                                                </div><!-- /.form-container -->
                                                @endguest


                                            </div><!-- /.review-form -->
                                        </div><!-- /.product-add-review -->

                                    </div><!-- /.product-tab -->
                                </div><!-- /.tab-pane -->
                            </div><!-- /.tab-content -->
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.product-tabs -->
            </div><!-- /.col -->

            <div class='col-md-3 sidebar'>
                <div class="sidebar-module-container">

                    {{-- produk promo --}}
                    @include('frontend.templates.product-promo')

                </div>
            </div><!-- /.sidebar -->

            <div class="col-md-9">
                <!-- ============================================== UPSELL PRODUCTS ============================================== -->
                <section class="section featured-product wow fadeInUp">
                    <h3 class="section-title">Produk Terkait</h3>
                    <div class="owl-carousel home-owl-carousel upsell-product custom-carousel owl-theme outer-top-xs">
                        @forelse ($related_product as $product )
                        {{-- jika ada tampilkan sintakberikut --}}

                        <div class="item item-carousel">
                            <div class="products">
                                <div class="product">
                                    <div class="product-image">
                                        <div class="image">
                                            <a href="">
                                                <img src="{{ asset($product->product_thumbnail) }}" alt=""></a>
                                        </div><!-- /.image -->

                                        @php
                                        $amount = $product->product_price - $product->product_discount;
                                        $discount = ($amount/$product->product_price) * 100;
                                        @endphp

                                        @if($product->product_discount != NULL)
                                        <div class="tag hot"><span>{{ round($discount) }}%</span></div>
                                        @else
                                        @endif

                                    </div><!-- /.product-image -->

                                    {{-- harga --}}
                                    <div class="product-info text-left">
                                        <h3 class="name"><a href="detail.html">{{ $product->product_name }}</a></h3>
                                        <div class="rating rateit-small"></div>

                                        @if($product->product_discount == NULL)

                                        <div class="product-price">
                                            <span class="price">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }} </span>
                                            @else
                                            <div class="product-price">
                                                <span class="price">
                                                    Rp{{ number_format($product->product_discount, 0, '', '.') }}
                                                </span>
                                                <span class="price-before-discount">Rp{{
                                                    number_format($product->product_price, 0, '', '.') }}</span>
                                                @endif
                                            </div><!-- /.product-price -->

                                        </div><!-- /.product-info -->


                                        <div class="cart clearfix animate-effect">
                                            <div class="action">
                                                <ul class="list-unstyled">
                                                    <li class="add-cart-button btn-group">
                                                        <button data-toggle="modal" class="btn btn-primary icon"
                                                            type="button" title="Keranjang" data-target="#product-modal"
                                                            id="{{ $product->id }}" onclick="productView(this.id)">
                                                            <i class="fa fa-shopping-cart"></i>
                                                        </button>
                                                        <button class="btn btn-primary cart-btn"
                                                            type="button">Keranjang</button>
                                                    </li>
                                                    <button data-toggle="tooltip" class="btn btn-primary icon"
                                                        title="Wishlist" type="button" id="{{ $product->id }}"
                                                        onclick="addToWishList(this.id)">
                                                        <i class="icon fa fa-heart"></i>
                                                    </button>
                                                    <li class="lnk">
                                                        <a data-toggle="tooltip" class="add-to-cart"
                                                            href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}"
                                                            title="Detail Produk">
                                                            <i class="fa fa-eye" aria-hidden="true"></i> </a>
                                                    </li>
                                                </ul>
                                            </div><!-- /.action -->
                                        </div><!-- /.cart -->
                                    </div><!-- /.product -->

                                </div><!-- /.products -->
                            </div><!-- /.item -->
                            @empty
                            {{-- jika tidak ada tampilkan --}}
                            <h5 class="text-danger">Produk Tidak Ditemukan</h5>
                            @endforelse
                        </div><!-- /.home-owl-carousel -->
                </section><!-- /.section -->
                <!-- ============================================== UPSELL PRODUCTS : END ============================================== -->
            </div>
            <div class="clearfix"></div>
        </div><!-- /.row -->

        {{-- brand --}}
        @include('frontend.templates.brands')

    </div><!-- /container -->
</div><!-- /.bodycontent -->



@endsection