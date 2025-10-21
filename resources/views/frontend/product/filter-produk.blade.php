@extends('frontend.main-master')
@section('content')


<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>

                @foreach ($categories as $item)
                <li class="active">
                    {{ $item->category_name }}
                </li>
                @endforeach

                {{-- @foreach ($breadsubsubcat as $item)
                <li class="active">
                    {{ $item->subcategory->subcategory_name }}
                </li>
                @endforeach --}}

                {{-- @foreach ($breadsubsubcat as $item)
                <li class="active">
                    {{ $item->subsubcategory_name }}
                </li>
                @endforeach --}}
            </ul>
        </div>
        <!-- /.breadcrumb-inner -->
    </div>
    <!-- /.container -->
</div>
<!-- /.breadcrumb -->
<div class="body-content outer-top-xs">
    <div class='container'>
        <div class='row'>
            <div class='col-md-3 sidebar'>
                <!-- ================================== TOP NAVIGATION ================================== -->
                @include('frontend.templates.vertical-menu')
                <!-- /.side-menu -->
                <!-- ================================== TOP NAVIGATION : END ================================== -->

                <!-- /.sidebar-module-container -->
            </div>
            <!-- /.sidebar -->
            <div class='col-md-9'>
                <!-- ========================================== SECTION – HERO ========================================= -->

                <div id="category" class="category-carousel hidden-xs">
                    <div class="item">
                        <div class="image"> <img src="{{ asset('frontend/assets/images/banners/home-banner3.png') }}" alt="" class="img-responsive">
                        </div>
                        <!-- /.container-fluid -->
                    </div>
                </div>

                <h4>
                    <b>Total Pencarian</b>
                    {{-- tampilkan jumlah produk yg memiliki tag yg sama yg dimiliki sebelmnya --}}
                    <span class="badge badge-danger" style="background: #FF0000;">{{ count($products) }}</span>Items
                </h4>

                <div class="clearfix filters-container m-t-10">
                    <div class="row">
                        <div class="col col-sm-6 col-md-2">
                            <div class="filter-tabs">
                                <ul id="filter-tabs" class="nav nav-tabs nav-tab-box nav-tab-fa-icon">
                                    <li class="active"> <a data-toggle="tab" href="#grid-container"><i class="icon fa fa-th-large"></i>Grid</a> </li>
                                    <li><a data-toggle="tab" href="#list-container"><i class="icon fa fa-th-list"></i>List</a></li>
                                </ul>
                            </div>
                            <!-- /.filter-tabs -->
                        </div>
                        <!-- /.col -->
                        <!-- /.col -->
                    </div>
                    <!-- /.col -->

                    <!-- /.row -->
                </div>

                <div class="search-result-container ">
                    <div id="myTabContent" class="tab-content category-list">
                        <div class="tab-pane active " id="grid-container">
                            <div class="category-product">
                                <div class="row">

                                    {{-- menampilkan data produk dalam mode grid --}}
                                    @foreach ($products as $product)
                                    <div class="col-sm-6 col-md-4 wow fadeInUp">
                                        <div class="products">
                                            <div class="product">
                                                <div class="product-image">
                                                    <div class="image">
                                                        <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">
                                                            <img src="{{ asset($product->product_thumbnail) }}" alt="">
                                                        </a>
                                                    </div>
                                                    <!-- /.image -->

                                                    {{-- sintak untyuk menghitung diskon --}}
                                                    @php
                                                    $amount = $product->product_price - $product->product_discount;
                                                    $discount = ($amount/$product->product_price) * 100;
                                                    @endphp

                                                    {{-- jika produk disko tidak sama dgn null atau ada --}}
                                                    @if($product->product_discount != NULL)
                                                    {{-- tampilkan diskon dlm bentuk persen --}}
                                                    <div class="tag hot">
                                                        <span>{{ round($discount) }}%</span>
                                                    </div>
                                                    @else
                                                    @endif
                                                </div>
                                                <!-- /.product-image -->

                                                <div class="product-info text-left">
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
                                                    </div>
                                                    @else
                                                    <div class="product-price">
                                                        <span class="price">
                                                            Rp{{ number_format($product->product_discount, 0, '', '.') }}
                                                        </span>
                                                        <span class="price-before-discount">
                                                            Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                        </span>
                                                    </div>
                                                    <!-- /.product-price -->
                                                    @endif
                                                </div>
                                                <!-- /.product-price -->

                                                <div class="cart clearfix animate-effect">
                                                    <div class="action">
                                                        <ul class="list-unstyled">
                                                            <li class="add-cart-button btn-group">
                                                                <button data-toggle="modal" class="btn btn-primary icon" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">
                                                                    <i class="fa fa-shopping-cart"></i>
                                                                </button>
                                                                <button data-toggle="modal" class="btn btn-primary cart-btn" type="button" title="Keranjang" data-target="#product-modal" id="{{ $product->id }}" onclick="productView(this.id)">Keranjang</button>
                                                            </li>

                                                            <button data-toggle="tooltip" class="btn btn-primary icon" title="Wishlist" type="button" id="{{ $product->id }}" onclick="addToWishList(this.id)">
                                                            <i class="icon fa fa-heart"></i>
                                                            </button>

                                                            <li class="lnk">
                                                                <a data-toggle="tooltip" class="add-to-cart" href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}" title="Detail Produk">
                                                                    <i class="fa fa-eye" aria-hidden="true"></i> </a> </li>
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
                                    <!-- /.item -->
                                    @endforeach

                                </div>
                                <!-- /.row -->
                            </div>
                            <!-- /.category-product -->

                        </div>
                        <!-- /.tab-pane -->

                        <div class="tab-pane " id="list-container">
                            <div class="category-product">

                                {{-- menampilkan data produk dalam mode list --}}
                                @foreach ($products as $product)
                                <div class="category-product-inner wow fadeInUp">
                                    <div class="products">
                                        <div class="product-list product">
                                            <div class="row product-list-row">
                                                <div class="col col-sm-4 col-lg-4">
                                                    <div class="product-image">
                                                        <div class="image">
                                                            <img src="{{ asset($product->product_thumbnail) }}" alt="">
                                                        </div>
                                                    </div>
                                                    <!-- /.product-image -->
                                                </div>
                                                <!-- /.col -->
                                                <div class="col col-sm-8 col-lg-8">
                                                    <div class="product-info">
                                                        <h3 class="name">
                                                            <a href="{{ url('product/details/'.$product->id.'/'.$product->product_slug) }}">{{ $product->product_name }}
                                                            </a>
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

                                                        @if($product->product_discount == NULL)
                                                        <div class="product-price">
                                                            <span class="price">
                                                                Rp{{ number_format($product->product_price, 0, '', '.') }}
                                                            </span>
                                                            <div>
                                                                @else
                                                                <div class="product-price">
                                                                    <span class="price">Rp. {{ number_format($product->product_discount, 0, '.', '') }} </span>
                                                                    <span class="price-before-discount">{{ number_format($product->product_price, 0, '.', '') }}
                                                                    </span>
                                                                </div>
                                                                @endif
                                                                <!-- /.product-price -->
                                                                <div class="description m-t-10">{{ $product->product_short_desc }}</div>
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
                                                                                    <i class="fa fa-eye" aria-hidden="true"></i> </a> </li>
                                                                        </ul>
                                                                    </div>
                                                                    <!-- /.action -->
                                                                </div>
                                                                <!-- /.cart -->

                                                            </div>
                                                            <!-- /.product-info -->
                                                        </div>
                                                        <!-- /.col -->
                                                    </div>
                                                    {{-- sintak untyuk menghitung diskon --}}
                                                    @php
                                                    $amount = $product->product_price - $product->product_discount;
                                                    $discount = ($amount/$product->product_price) * 100;
                                                    @endphp
                                                    {{-- jika produk disko tidak sama dgn null atau ada --}}
                                                    @if($product->product_discount != NULL)
                                                    {{-- tampilkan diskon dlm bentuk persen --}}
                                                    <div class="tag hot">
                                                        <span>{{ round($discount) }} %</span>
                                                    </div>
                                                    @else
                                                    @endif

                                                </div>
                                                <!-- /.product-list -->
                                            </div>
                                            <!-- /.products -->
                                        </div>
                                        <!-- /.category-product-inner -->
                                        @endforeach

                                    </div>
                                    <!-- /.category-product -->
                                </div>
                                <!-- /.tab-pane #list-container -->
                            </div>
                            <!-- /.tab-content -->


                            <div class="clearfix filters-container">
                                <div class="text-right">
                                    <div class="pagination-container">
                                        <ul class="list-inline list-unstyled">
                                            {{ $products->links() }}
                                        </ul>
                                        <!-- /.list-inline -->
                                    </div>
                                    <!-- /.pagination-container -->
                                </div>
                                <!-- /.text-right -->

                            </div>
                            <!-- /.filters-container -->

                        </div>
                        <!-- /.search-result-container -->

                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
                <!-- ============================================== BRANDS CAROUSEL ============================================== -->
                @include('frontend.templates.brands')
                <!-- /.logo-slider -->
                <!-- ============================================== BRANDS CAROUSEL : END ============================================== -->
            </div>
            <!-- /.container -->

        </div>
        <!-- /.body-content -->

        


        @endsection
