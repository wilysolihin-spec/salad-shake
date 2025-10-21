@php
$product_promo = App\Models\Product::where('product_promo', 1)->where('product_discount', '!=', NULL)->orderBy('id', 'DESC')->limit(3)->get();
@endphp

<style>
    .sale-offer-tag {
        width: 60px;
        height: 60px;
        background: #ff4040;
        /* Warna tetap merah atau sesuai warna kamu */
        border-radius: 50%;
        color: white;
        font-weight: bold;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: bounceTag 1.2s ease-in-out infinite;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 10;
    }

    .sale-offer-tag {
        animation: bounceTag 1.2s ease-in-out infinite;
        display: inline-block;
        transform-origin: center;
    }

    @keyframes bounceTag {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-6px);
        }
    }


    .hot-deal-wrapper .image img {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 10px;
    }

    .hot-deal-wrapper .image:hover img {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        cursor: pointer;
    }

    /* Klik animasi menggunakan class tambahan */
    .img-clicked {
        animation: zoomClick 0.2s ease-in-out;
    }

    @keyframes zoomClick {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(0.9);
        }

        100% {
            transform: scale(1);
        }
    }

</style>

<!-- ============================================== HOT DEALS ============================================== -->
<div class="sidebar-widget hot-deals wow fadeInUp outer-bottom-xs">
    <h3 class="section-title">🔥 Produk Promo</h3>
    <div class="owl-carousel sidebar-carousel custom-carousel owl-theme outer-top-ss">
        @foreach ($product_promo as $product)
        <div class="item">
            <div class="products">
                <div class="hot-deal-wrapper">
                    <div class="image">
                        <img src="{{ asset($product->product_thumbnail) }}" alt="Gambar {{ $product->product_name }}">
                    </div>

                    {{-- sintak untuk menghitung diskon --}}
                    @php
                    $amount = $product->product_price - $product->product_discount;
                    $discount = ($amount/$product->product_price) * 100;
                    @endphp

                    <div class="sale-offer-tag">
                        <span>{{ round($discount) }} %</span>
                    </div>

                </div>
                <!-- /.hot-deal-wrapper -->

                <div class="product-info text-left m-t-20">
                    <h3 class="name">
                        <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">{{ $product->product_name }}</a>
                    </h3>
                    {{-- <div class="rating rateit-small"></div> --}}

                    <div class="row">
                        <div clas="ms-10">
                            @php
                            $reviews = App\Models\Review::where('product_id', $product->id)->max('rating');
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

                    {{-- jika produk diuskon sama dng null atau tdk ada --}}
                    @if($product->product_discount == NULL)
                    <div class="product-price">
                        <span class="price">
                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                        </span>
                        @else
                        <div class="product-price">
                            <span class="price">
                                Rp{{ number_format($product->product_discount, 0, '', '.') }}
                            </span>
                            <span class="price-before-discount">
                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                            </span>
                            <br>
                            <span class="you-save" style="color: green; font-weight: bold;">
                                Hemat Rp{{ number_format($amount, 0, '', '.') }}
                            </span>
                        </div>
                        <!-- /.product-price -->
                        @endif

                    </div>
                    <!-- /.product-info -->

                    <div class="cart clearfix animate-effect">
                        <div class="action">
                            <div class="add-cart-button btn-group">
                                <button data-toggle="modal" class="btn btn-primary w-50" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">
                                    <i class="fa fa-shopping-cart"></i> Keranjang
                                </button>
                            </div>
                        </div>
                        <!-- /.action -->
                    </div>

                    <!-- /.cart -->
                </div>
            </div>
            @endforeach
        </div>
        <!-- /.sidebar-widget -->
    </div>
    <!-- ============================================== HOT DEALS: END ============================================== -->

    <script>
        document.querySelectorAll('.hot-deal-wrapper .image img').forEach(function(img) {
            img.addEventListener('click', function() {
                img.classList.add('img-clicked');
                setTimeout(() => {
                    img.classList.remove('img-clicked');
                }, 200);
            });
        });

    </script>
