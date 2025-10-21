<style>
    /* Animasi zoom untuk item best seller */
    .product:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }

    /* Tambahan: untuk membuat animasi terasa lebih halus */
    .product {
        transition: transform 0.3s ease;

    }

</style>

<div class="sidebar-widget outer-bottom-small wow fadeInUp">
    <h3 class="section-title">Special Offer</h3>
    <div class="sidebar-widget-body outer-top-xs">
        <div class="owl-carousel sidebar-carousel special-offer custom-carousel owl-theme outer-top-xs">

            @foreach ($best_seller as $product)
            <div class="item">
                <div class="products special-product">
                    <div class="product">
                        <div class="product-micro">
                            <div class="row product-micro-row">
                                <div class="col col-xs-5">
                                    <div class="product-image">
                                        <div class="image">
                                            <a href="#">
                                                <img src="{{ asset($product->product_thumbnail) }}" alt=""> </a>
                                        </div>
                                        <!-- /.image -->

                                    </div>
                                    <!-- /.product-image -->
                                </div>
                                <!-- /.col -->
                                <div class="col col-xs-7">
                                    <div class="product-info">
                                        <h3 class="name">
                                            <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">{{ $product->product_name }}</a>
                                        </h3>


                                        <div class="rating-stars">
                                            @php
                                            $reviews = App\Models\Review::where('product_id', $product->id)->max('rating');
                                            @endphp

                                            @for ($i = 1; $i <= 5; $i++) @if ($i <=$reviews) <span class="fa fa-star checked"></span>
                                                @else
                                                <span class="fa fa-star"></span>
                                                @endif
                                                @endfor
                                        </div>


                                        @php
                                        $amount = $product->product_price - $product->product_discount;
                                        $discount = ($amount/$product->product_price) * 100;
                                        @endphp

                                        @if($product->product_discount == NULL)
                                        {{-- Tampilkan harga normal --}}
                                        <div class="product-price">
                                            <span class="price">
                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                            </span>
                                        </div>
                                        @else
                                        {{-- Tampilkan harga diskon --}}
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
                                        @endif
                                        <!-- /.product-price -->

                                    </div>
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.product-micro-row -->
                        </div>
                        <!-- /.product-micro -->

                    </div>
                </div>
            </div>
            @endforeach



        </div>
    </div>
    <!-- /.sidebar-widget-body -->
</div>
