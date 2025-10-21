<style>


.price-range-holder {
    display: flex;
    flex-direction: column;
    gap: 3px; 
}

.min-max {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px; 
}


#min_price {
    margin-bottom: 5px;
}

#amount {
    margin-top: 3px;
    padding: 3px;
}

input[type=range] {
    -webkit-appearance: none; 
    width: 100%;
    margin: 10px 0;
    background: transparent;
    margin-top: 10px;
}

input[type=range]:focus {
    outline: none;
}

/* Track style */
input[type=range]::-webkit-slider-runnable-track {
    width: 100%;
    height: 5px;
    cursor: pointer;
    background: #FF8AAA;
    border-radius: 5px;
}

input[type=range]::-moz-range-track {
    width: 100%;
    height: 5px;
    cursor: pointer;
    background: #FF8AAA;
    border-radius: 5px;
}

/* Thumb style */
input[type=range]::-webkit-slider-thumb {
    -webkit-appearance: none;
    height: 15px;
    width: 15px;
    border-radius: 50%;
    background: #FF8AAA;
    cursor: pointer;
    margin-top: -5px;
    box-shadow: 0 0 2px rgba(0,0,0,0.2);
}

input[type=range]::-moz-range-thumb {
    height: 15px;
    width: 15px;
    border-radius: 50%;
    background: #FF8AAA;
    cursor: pointer;
    box-shadow: 0 0 2px rgba(0,0,0,0.2);
}
</style>


<!-- ================================== TOP NAVIGATION ================================== -->
<div class="side-menu animate-dropdown outer-bottom-xs">
    <div class="head"><i class="icon fa fa-align-justify fa-fw"></i> Kategori</div>
    <nav class="yamm megamenu-horizontal">
        <ul class="nav">
            {{-- mengambil data kateory --}}
            @php
            $categories = App\Models\Category::orderBy('category_name', 'ASC')->get();
            @endphp

            @foreach ($categories as $category )
            <li class="dropdown menu-item">
                <a href="detail.html" class="dropdown-toggle" data-toggle="dropdown">
                    <i class="{{ $category->category_icon }}" aria-hidden="true"></i>{{ $category->category_name }}</a>
                <ul class="dropdown-menu mega-menu">
                    <li class="yamm-content">
                        <div class="row">
                            {{-- mengambil data subcategory --}}
                            @php
                            $subcategories = App\Models\SubCategory::where('category_id', $category->id)->orderBy('subcategory_name', 'ASC')->get();
                            @endphp
                            
                            @foreach ($subcategories as $subcat )
                            <div class="col-sm-12 col-md-3">
                                <ul class="links list-unstyled">
                                    <a href="{{ url('subcategory/product/'.$subcat->id.'/'.$subcat->subcategory_slug) }}">
                                        <h2 class="title">{{ $subcat->subcategory_name }}</h2>
                                    </a>
                                    {{-- mengambl data subsub category --}}
                                    @php
                                    $subsubcategories = App\Models\SubSubCategory::where('subcategory_id', $subcat->id)->orderBy('subsubcategory_name', 'ASC')->get();
                                    @endphp

                                    @foreach ($subsubcategories as $subsubcat )
                                    <li>
                                        <a href="{{ url('subsubcategory/product/'.$subsubcat->id.'/'.$subsubcat->subsubcategory_slug) }}">
                                            {{ $subsubcat->subsubcategory_name }}
                                        </a>
                                        
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach
                            <!-- /.col -->

                            <!-- /.col -->

                            <!-- /.col -->

                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </li>
                    <!-- /.yamm-content -->
                </ul>
                <!-- /.dropdown-menu -->
            </li>
            <!-- /.menu-item -->
            @endforeach


        </ul>
        <!-- /.nav -->
    </nav>
    <!-- /.megamenu-horizontal -->
</div>
<!-- /.side-menu -->

<div class="sidebar-module-container">
    <div class="sidebar-filter">
        <!-- ============================================== SIDEBAR CATEGORY ============================================== -->
        <div class="sidebar-widget wow fadeInUp">
            <h3 class="section-title">Filter</h3>
            <div class="widget-header">
                <h4 class="widget-title">Kategori</h4>
            </div>
            <div class="sidebar-widget-body">
                <div class="accordion">
                    @foreach ($categories as $category)
                    <div class="accordion-group">
                        <div class="accordion-heading">
                            <a href="#collapse{{ $category->id }}" data-toggle="collapse" class="accordion-toggle collapsed"> {{ $category->category_name }} </a> </div>
                        <!-- /.accordion-heading -->
                        <div class="accordion-body collapse" id="collapse{{ $category->id }}" style="height: 0px;">
                            <div class="accordion-inner">
                                @php
                                $subcategories = App\Models\Subcategory::where('category_id', $category->id)->orderBy('subcategory_name', 'ASC')->get();
                                @endphp

                                
                                @foreach ($subcategories as $subcategory)

                                <ul>
                                    <li><a href="{{ url('subcategory/product/'.$subcat->id.'/'.$subcat->subcategory_slug) }}">
                                            {{ $subcategory->subcategory_name }}
                                        </a>
                                    </li>
                                </ul>

                                @endforeach
                            </div>
                            <!-- /.accordion-inner -->
                        </div>
                        <!-- /.accordion-body -->
                    </div>
                    <!-- /.accordion-group -->
                    @endforeach
                </div>
                <!-- /.accordion -->
            </div>
            <!-- /.sidebar-widget-body -->
        </div>
        <!-- /.sidebar-widget -->
        <!-- ============================================== SIDEBAR CATEGORY : END ============================================== -->

        <!-- ============================================== PRICE SILDER============================================== -->
        <div class="sidebar-widget wow fadeInUp">
            <div class="widget-header">
                <h4 class="widget-title">Kisaran Harga Produk</h4>
            </div>
            <div class="sidebar-widget-body m-t-10">
                <div class="price-range-holder">
                    <span class="min-max">
                        <span class="pull-left">Rp <span id="min_price_label">1000</span></span>
                        <span class="pull-right">Rp <span id="max_price_label">10000</span></span>
                    </span>
                    
                    <input type="range" id="min_price" min="1000" max="100000" step="500" value="1000">
                    <input type="range" id="max_price" min="10000" max="100000" step="5000" value="2000">
                    <input type="text" id="amount" style="border:0; color:#666666; font-weight:bold; text-align:center;" readonly>
                </div>
                <a href="#" id="filter-btn" class="lnk btn btn-primary w-100">Cari Produk</a>
            </div>
        </div>
        
        <!-- /.sidebar-widget -->
        <!-- ============================================== PRICE SILDER : END ============================================== -->

        <!-- ============================================== PRODUCT TAGS ============================================== -->
        @include('frontend.templates.product-tags')

        <!-- /.sidebar-widget -->
        <!----------- Testimonials------------->
        {{-- @include('frontend.templates.testimonials') --}}



        <!-- ============================================== Testimonials: END ============================================== -->

    </div>
    <!-- /.sidebar-filter -->
</div>
<!-- ================================== TOP NAVIGATION : END ================================== -->
