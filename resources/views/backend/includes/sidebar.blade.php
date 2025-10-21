<style>
    /* Sidebar utama */
    .main-sidebar {
        position: fixed;
        height: 100vh;
        overflow: hidden;
        z-index: 1030;
    }

    /* Kontainer sidebar */
    .sidebar {
        height: calc(100vh - 50px);
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 50px;
    }

    /* Treeview menu */
    .treeview-menu {
        display: none;
        padding-left: 5px;
        position: relative;
    }

    .treeview.menu-open>.treeview-menu {
        display: block;
    }

    /* Scrollbar customization */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Icon styling */
    .sidebar-menu li a i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .sidebar-menu .header {
        padding: 10px 25px 10px 15px;
        font-size: 12px;
        font-weight: 600;
        color: #848484;
        text-transform: uppercase;
    }

    .sidebar-menu li {
        position: relative;
        margin: 0;
        padding: 0;
    }

    .sidebar-menu li > a {
        display: block;
        padding: 12px 15px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .sidebar-menu li.active > a,
    .sidebar-menu li:hover > a {
        background-color: #3c8dbc;
        color: #fff;
    }

    .pull-right-container {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }
</style>

<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar" style="height: calc(100vh - 50px); overflow-y: auto; overflow-x: hidden;">
        <div class="user-profile">
            <div class="ulogo">
                <a href="">
                    @php
                    $setting = App\Models\SiteSetting::find(1);
                    @endphp
                    <!-- logo for regular state and mobile devices -->
                    <div class="d-flex align-items-center justify-content-center">
                        <img src="{{ asset($setting->logo) }}" width="60" height="60" alt="">
                        <h3>{{ $setting->company_name }}</h3>
                    </div>
                </a>
            </div>
        </div>

        @php
        $prefix = Request::route()->getPrefix();
        $route = Route::current()->getName();
        @endphp

        @php
        $brand =(auth()->guard('admin')->user()->brand == 1);
        $category =(auth()->guard('admin')->user()->category == 1);
        $product =(auth()->guard('admin')->user()->product == 1);
        $slider =(auth()->guard('admin')->user()->slider == 1);
        $coupon =(auth()->guard('admin')->user()->coupon == 1);
        $shipping =(auth()->guard('admin')->user()->shipping == 1);
        $orders =(auth()->guard('admin')->user()->orders == 1);
        $cancel =(auth()->guard('admin')->user()->cancel == 1);
        $return =(auth()->guard('admin')->user()->return == 1);
        $review =(auth()->guard('admin')->user()->review == 1);
        $stock =(auth()->guard('admin')->user()->stock == 1);
        $reports =(auth()->guard('admin')->user()->reports == 1);
        $alluser =(auth()->guard('admin')->user()->alluser == 1);
        $adminrole =(auth()->guard('admin')->user()->adminrole == 1);
        $setting =(auth()->guard('admin')->user()->setting == 1);
        @endphp

        <!-- sidebar menu-->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="{{ ($route == 'dashboard') ? 'active': '' }}">
                <a href="{{ url('admin/dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="header nav-small-cap">Data Master</li>

           

            @if($category == true)
            <li class="treeview">
                <a href="#">
                    <i class="fas fa-layer-group"></i>
                    <span>Kategori</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'category.view')? 'active': '' }}">
                        <a href="{{ route('category.view') }}">
                            <i class="fas fa-list"></i>Kategori
                        </a>
                    </li>
                    <li class="{{ ($route == 'category.view')? 'active':'' }}">
                        <a href="{{ route('subcategory.view') }}">
                            <i class="fas fa-list-ul"></i>Sub Kategori
                        </a>
                    </li>
                    
                </ul>
            </li>
            @endif

            @if($product == true)
            <li class="treeview {{ ($prefix == '/product')? 'active': '' }}">
                <a href="#">
                    <i class="fas fa-box"></i>
                    <span>Produk</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'add.product')? 'active': '' }}">
                        <a href="{{ route('add.product') }}">
                            <i class="fas fa-plus"></i>Tambah Produk
                        </a>
                    </li>
                    <li class="{{ ($route == 'manage.product')? 'active': '' }}">
                        <a href="{{ route('manage.product') }}">
                            <i class="fas fa-edit"></i>Kelola Produk
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($slider == true)
            <li class="treeview {{ ($prefix == '/slider')? 'active':'' }}">
                <a href="#">
                    <i class="fas fa-images"></i>
                    <span>Slider</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'manage.slider')?'active':'' }}">
                        <a href="{{ route('manage.slider') }}">
                            <i class="fas fa-cog"></i>Kelola Slider
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($coupon == true)
            <li class="treeview {{ ($prefix == '/coupon')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Kupon</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'manage.coupon')?'active':'' }}">
                        <a href="{{ route('manage.coupon') }}">
                            <i class="fas fa-cog"></i>Kelola Kupon
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($orders == true)
            <li class="header nav-small-cap">Kelola Pesanan</li>
            <li class="treeview">
                <a href="#">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pesanan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'pending.orders')? 'active':'' }}">
                        <a href="{{ route('pending.orders') }}">
                            <i class="fas fa-clock"></i>Pesanan masuk
                        </a>
                    </li>
                    <li class="{{ ($route == 'picked.orders')?'active':'' }}">
                        <a href="{{ route('picked.orders') }}">
                            <i class="fas fa-box-open"></i>Pesanan DiKemas
                        </a>
                    </li>
                    <li class="{{ ($route == 'shipped.orders')?'active':'' }}">
                        <a href="{{ route('shipped.orders') }}">
                            <i class="fas fa-shipping-fast"></i>Pesanan Dikirim
                        </a>
                    </li>
                    <li class="{{ ($route == 'otw.orders')?'active':'' }}">
                        <a href="{{ route('otw.orders') }}">
                            <i class="fas fa-truck"></i>Pesanan Dalam Perjalanan
                        </a>
                    </li>
                    <li class="{{ ($route == 'delivered.orders')?'active':'' }}">
                        <a href="{{ route('delivered.orders') }}">
                            <i class="fas fa-check-circle"></i>Pesanan Selesai
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($cancel == true)
            <li class="treeview {{ ($prefix == '/cancel')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-ban"></i>
                    <span>Pembatalan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'cancel.request')?'active':'' }}">
                        <a href="{{ route('cancel.request') }}">
                            <i class="fas fa-exclamation-triangle"></i>Permintaan Pembatalan
                        </a>
                    </li>
                    <li class="{{ ($route == 'cancel.all.request')?'active':'' }}">
                        <a href="{{ route('cancel.all.request') }}">
                            <i class="fas fa-list-alt"></i>Data Pembatalan
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($return == true)
            <li class="treeview {{ ($prefix == '/return')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-undo"></i>
                    <span>Pengembalian</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'return.request')?'active':'' }}">
                        <a href="{{ route('return.request') }}">
                            <i class="fas fa-hand-point-left"></i>Permintaan Pengembalian
                        </a>
                    </li>
                    <li class="{{ ($route == 'return.all.request')?'active':'' }}">
                        <a href="{{ route('return.all.request') }}">
                            <i class="fas fa-list-alt"></i>Data Pengembalian
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($review == true)
            <li class="treeview {{ ($prefix == '/review')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-star"></i>
                    <span>Ulasan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'review.request')?'active':'' }}">
                        <a href="{{ route('review.request') }}">
                            <i class="fas fa-comment-alt"></i>Ulasan Masuk
                        </a>
                    </li>
                    <li class="{{ ($route == 'review.all.request')?'active':'' }}">
                        <a href="{{ route('review.all.request') }}">
                            <i class="fas fa-comments"></i>Data Ulasan
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($stock == true)
            <li class="treeview {{ ($prefix == '/stok')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-warehouse"></i>
                    <span>Stok Produk</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'product.stok')?'active':'' }}">
                        <a href="{{ route('product.stok') }}">
                            <i class="fas fa-cubes"></i>Stok
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($setting == true)
            <li class="header nav-small-cap">Pengaturan</li>
            <li class="treeview {{ ($prefix == '/alluser')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-users"></i>
                    <span>Data User</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'all.users')?'active':'' }}">
                        <a href="{{ route('all.users') }}">
                            <i class="fas fa-user"></i>User
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($adminrole == true)
            <li class="treeview {{ ($prefix == '/adminrole')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-user-shield"></i>
                    <span>Data Admin</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'admin.view')?'active':'' }}">
                        <a href="{{ route('admin.view') }}">
                            <i class="fas fa-user-tie"></i>Admin
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($reports == true)
            <li class="treeview">
                <a href="#">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu {{ ($prefix == '/report')?'active':'' }}">
                    <li class="{{ ($route == 'report.view')?'active':'' }}">
                        <a href="{{ route('report.view') }}">
                            <i class="fas fa-file-invoice-dollar"></i>Laporan Transaksi
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if($setting == true)
            <li class="treeview {{ ($prefix == '/setting')?'active':'' }}">
                <a href="#">
                    <i class="fas fa-cogs"></i>
                    <span>Pengaturan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ ($route == 'site.setting')?'active':'' }}">
                        <a href="{{ route('site.setting') }}">
                            <i class="fas fa-globe"></i>Website
                        </a>
                    </li>
                    <li class="{{ ($route == 'seo.setting')?'active':'' }}">
                        <a href="{{ route('seo.setting') }}">
                            <i class="fas fa-search"></i>SEO
                        </a>
                    </li>
                </ul>
            </li>
            @endif
        </ul>
    </section>

    <div class="sidebar-footer">
        <!-- item-->
        <a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Settings" aria-describedby="tooltip92529">
            <i class="fas fa-cog"></i>
        </a>
        <!-- item-->
        <a href="" class="link" data-toggle="tooltip" title="" data-original-title="Email">
            <i class="fas fa-envelope"></i>
        </a>
        <!-- item-->
        <a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Logout">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</aside>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi treeview dengan opsi yang tepat
        $('.sidebar-menu').tree({
            animationSpeed: 300,
            accordion: true
        });

        // Handle manual untuk mencegah penutupan otomatis
        $('.treeview a').on('click', function(e) {
            // Jika ini adalah link dropdown (memiliki treeview-menu)
            if ($(this).parent().hasClass('treeview')) {
                e.preventDefault();
                e.stopPropagation();

                var parent = $(this).parent();
                var wasOpen = parent.hasClass('menu-open');

                // Tutup semua menu lainnya
                $('.treeview').not(parent).removeClass('menu-open');
                $('.treeview-menu').not(parent.find('.treeview-menu')).slideUp();

                // Buka/tutup menu ini
                if (!wasOpen) {
                    parent.addClass('menu-open');
                    parent.find('.treeview-menu').slideDown();
                } else {
                    parent.removeClass('menu-open');
                    parent.find('.treeview-menu').slideUp();
                }
            }
            // Jika bukan link dropdown, biarkan href normal bekerja
        });
    });
</script>
