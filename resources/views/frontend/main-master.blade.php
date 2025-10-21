<!DOCTYPE html>
<html lang="en">

@php
$seo = App\Models\Seo::find(1);
@endphp

<head>
    <!-- Meta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="description" content="{{ $seo->meta_description }}">
    <meta name="author" content="{{ $seo->meta_author }}">
    <meta name="keywords" content="{{ $seo->meta_keyword }}">
    <meta name="robots" content="all">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('frontend/assets/images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('frontend/assets/images/apple-touch-icon.png') }}">

    <!-- Open Graph Meta Tags (untuk social media sharing) -->
    <meta property="og:title" content="Ecommerce - {{ $seo->meta_title ?? 'Online Store' }}">
    <meta property="og:description" content="{{ $seo->meta_description }}">
    <meta property="og:image" content="{{ asset('frontend/assets/images/og-image.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ecommerce">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Ecommerce - {{ $seo->meta_title ?? 'Online Store' }}">
    <meta name="twitter:description" content="{{ $seo->meta_description }}">
    <meta name="twitter:image" content="{{ asset('frontend/assets/images/twitter-image.jpg') }}">

    <script>
        {{ $seo->google_analytics }}
    </script>

    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Ecommerce</title>

    <!-- Bootstrap Core CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">

    <!-- Customizable CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/main.css')}}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/blue.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.transitions.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/rateit.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap-select.min.css') }}">

    <!-- Icons/Glyphs -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/font-awesome.css') }}">
    <!-- Font Awesome versi terbaru -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Boxicons (alternative icon library) -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Toast notifications -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- SweetAlert2 untuk popup yang lebih menarik -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css">

    <!-- AOS (Animate On Scroll) untuk animasi scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Swiper untuk slider yang lebih smooth -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Magnific Popup untuk lightbox gambar -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

    <!-- Fonts -->
    <link href='https://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,400italic,600,600italic,700,700italic,800' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <!-- Google Fonts tambahan untuk variasi tipografi -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Stripe -->
    <script src="https://js.stripe.com/v3/"></script>

    <!-- Lazy Loading untuk gambar -->
    <script src="https://cdn.jsdelivr.net/npm/vanilla-lazyload@19.1.3/dist/lazyload.min.js"></script>

    <!-- Custom CSS untuk improvement -->
    <style>
        /* Loading spinner */
        .loading-spinner {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Hover effects */
        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Card hover effects */
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
    </style>

    <!-- Structured Data untuk SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Ecommerce",
        "url": "{{ url('/') }}",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ url('/search') }}?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>

</head>
<body class="cnt-home">

    {{-- header --}}
    @include('frontend.templates.header')

    {{--main content --}}
    @yield('content')

    {{-- footer --}}
    @include('frontend.templates.footer')

    <!-- Button trigger modal -->


    <!-- Modal produk-->
    <div class="modal fade" id="product-modal" tabindex="-1" role="dialog" aria-labelledby="productModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0 rounded-3">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="productModalLabel"><i class="fa fa-box-open"></i> <span
                            id="pname"></span></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="row">
                        <!-- Gambar Produk -->
                        <div class="col-md-4 text-center mb-3">
                            <img src="" id="pimage" alt="Product Image" class="img-fluid rounded shadow-sm"
                                style="max-height: 200px;">
                        </div>

                        <!-- Info Produk -->
                        <div class="col-md-4">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Kode Produk: <strong><span id="pcode"></span></strong></li>
                                <li class="list-group-item">Kategori: <strong><span id="pcategory"></span></strong></li>
                                {{-- <li class="list-group-item">Merek: <strong><span id="pbrand"></span></strong></li> --}}
                                <li class="list-group-item">
                                    Stok:
                                    <span id="aviable" class="badge badge-success d-none">Tersedia</span>
                                    <span id="stockout" class="badge badge-danger d-none">Habis</span>
                                </li>
                                <li class="list-group-item">
                                    <small class="text-muted"><del id="oldprice">Rp</del></small><br>
                                    <strong class="text-primary" style="font-size: 1.2rem;">Rp<span
                                            id="pprice"></span></strong>
                                </li>
                            </ul>
                        </div>

                        <!-- Opsi dan Tombol -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color">Pilih Warna</label>
                                <select name="color" id="color" class="form-control">
                                    <option value="">-- Pilih Warna --</option>
                                </select>
                            </div>
                            <div class="form-group" id="sizeArea">
                                <label for="size">Pilih Ukuran</label>
                                <select name="size" id="size" class="form-control">
                                    <option value="">-- Pilih Ukuran --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="qty">Jumlah</label>
                                <input type="number" id="qty" class="form-control" value="1" min="1">
                            </div>

                            <input type="hidden" id="product_id" class="id_product">

                            <button type="button" class="btn btn-primary w-100 mt-3" onclick="addToCart()">
                                <i class="fa fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <small class="text-muted">Terima kasih telah berbelanja di toko kami ❤️</small>
                </div>
            </div>
        </div>
    </div>


    <style>
        /* Warna Utama */
        :root {
            --primary-color: #ea4c89;
            --primary-dark: #c13b6e;
            --light-gray: #f9f9f9;
        }

        /* Modal Header */
        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-bottom: none;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }

        .modal-title i {
            margin-right: 8px;
        }

        /* Modal Content */
        .modal-content {
            border-radius: 0.7rem;
            border: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Gambar Produk */
        #pimage {
            max-height: 200px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #eee;
            padding: 6px;
            background: var(--light-gray);
        }

        /* Select dan Input */
        .form-control {
            border-radius: 0.5rem;
            border-color: #ccc;
            transition: 0.3s ease-in-out;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(234, 76, 137, 0.25);
        }

        /* Tombol Keranjang */
        #keranjang {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 0.5rem;
            font-weight: bold;
            transition: 0.3s ease-in-out;
            color: white;
        }

        #keranjang:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            transform: translateY(-1px);
        }

        /* Badge Stok */
        .badge-success {
            background-color: var(--primary-color) !important;
        }

        .badge-danger {
            background-color: #dc3545 !important;
        }

        /* Harga */
        #oldprice {
            font-size: 0.85rem;
            color: #999;
        }

        #pprice {
            font-size: 1.4rem;
            color: var(--primary-color);
            font-weight: bold;
        }

        /* Footer Modal */
        .modal-footer {
            background-color: #f1f1f1;
            border-bottom-left-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
            padding-top: 1rem;
            padding-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
            color: #888;
        }

        /* Animasi saat hover gambar */
        #pimage {
            max-height: 200px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #eee;
            padding: 6px;
            background: var(--light-gray);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #pimage:hover {
            transform: scale(1.05) rotate(1deg);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Responsive Gambar */
        @media (max-width: 768px) {
            #pimage {
                width: 100%;
                height: auto;
            }
        }
    </style>





    <!-- For demo purposes – can be removed on production -->

    <!-- For demo purposes – can be removed on production : End -->

    <!-- JavaScripts placed at the end of the document so the pages load faster -->
    <script src="{{ asset('frontend/assets/js/jquery-1.11.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-hover-dropdown.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/echo.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.easing-1.3.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-slider.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.rateit.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('frontend/assets/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/scripts.js') }}"></script>

    {{-- script toastr --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>




    {{-- filter harga --}}
    <script>
        $(document).ready(function() {
            let minRange = $("#min_price");
            let maxRange = $("#max_price");

            function updateLabels() {
                let minValue = parseInt(minRange.val());
                let maxValue = parseInt(maxRange.val());

                // Pastikan min_price tidak lebih besar dari max_price
                if (minValue >= maxValue) {
                    minValue = maxValue - 500; // Paksa minPrice agar lebih kecil dari maxPrice
                    minRange.val(minValue);
                }

                $("#min_price_label").text(minValue);
                $("#max_price_label").text(maxValue);
                $("#amount").val("Rp " + minValue + " - Rp " + maxValue);
            }

            // Update label saat slider digeser
            minRange.on("input", updateLabels);
            maxRange.on("input", updateLabels);

            // Event untuk tombol filter
            $("#filter-btn").click(function(e) {
                e.preventDefault();
                let minPrice = minRange.val();
                let maxPrice = maxRange.val();

                if (parseInt(minPrice) >= parseInt(maxPrice)) {
                    alert("Harga minimum harus lebih kecil dari harga maksimum!");
                    return;
                }

                window.location.href = "/filter-produk?min_price=" + minPrice + "&max_price=" + maxPrice;
            });

            // Inisialisasi harga awal
            updateLabels();
        });
    </script>



    {{-- notifikasi berhasil edit --}}
    <script>
        @if(Session::has('message'))
        var type = "{{ Session::get('alert-type', 'info') }}"
        switch (type) {
            case 'info':
                toastr.info("{{ Session::get('message') }}");
                break;

            case 'success':
                toastr.info("{{ Session::get('message') }}");
                break;

            case 'warning':
                toastr.info("{{ Session::get('message') }}");
                break;

            case 'error':
                toastr.info("{{ Session::get('message') }}");
                break;
        }
        @endif

    </script>

    {{-- script edit foto berubah --}}
    <script>
        $(document).ready(function() {
            $('#profileImage').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });
        });

    </script>

    {{-- notif add detail produk --}}
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500
        });
    </script>
    @endif

    @if(session('info'))
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Info!',
            text: "{{ session('info') }}",
            showConfirmButton: false,
            timer: 2500
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 2500
        });
    </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })

        function numberformat(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // menampilkan produk di modal
        function productView(id) {
        $.ajax({
            type: 'GET',
            url: '/product/view/modal/' + id,
            dataType: 'json',
            success: function(data) {
                $('#pname').text(data.product.product_name);
                $('#pprice').text(data.product.product_price);
                $('#pcode').text(data.product.product_code);
                $('#pcategory').text(data.product.category.category_name);
                
                $('#pimage').attr('src', '/' + data.product.product_thumbnail);
                $('#qty').val(1);
                $('#product_id').val(id);

                // product price
                if (data.product.product_discount == null) {
                    $('#pprice').text(data.product.product_price);
                    $('#oldprice').text('');
                } else {
                    $('#pprice').text(data.product.product_discount);
                    $('#oldprice').text(data.product.product_price);
                }

                // stok produk
                if (data.product.product_qty > 0) {
                    $('#aviable').text(data.product.product_qty);
                    $('#stockout').text('');
                    $('#keranjang').show();
                    $('#out-of-stock').hide();
                    $('#qty').attr('max', data.product.product_qty);  // batas jumlah qty sesuai stok
                } else {
                    $('#aviable').text('Tidak Tersedia');
                    $('#stockout').text('');
                    $('#keranjang').hide();
                    $('#out-of-stock').show();
                }

                // size
                $('select[name="size"]').empty();
                $.each(data.size, function(key, value) {
                    $('select[name="size"]').append('<option value="' + value + '">' + value + '</option>');
                });

                // color
                $('select[name="color"]').empty();
                $.each(data.color, function(key, value) {
                    $('select[name="color"]').append('<option value="' + value + '">' + value + '</option>');
                });
                if (data.color == "") {
                    $('#colorArea').hide();
                } else {
                    $('#colorArea').show();
                }
            }
        });
        }


        // menambhakn data produk ke keranjang
        function addToCart() {
        var id = $('#product_id').val();
        var color = $('#color option:selected').text();
        var size = $('#size option:selected').text();
        var quantity = parseInt($('#qty').val());
        var maxQty = parseInt($('#qty').attr('max'));  // Mendapatkan stok yang tersedia

        // Pastikan jumlah yang dipilih tidak melebihi stok yang tersedia
        if (quantity > maxQty) {
            // Kirim pesan kesalahan dengan format JSON
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                icon: 'error',
                showConfirmButton: false,
                timer: 3000
            });

            Toast.fire({
                type: 'error',
                title: 'Jumlah yang Anda pilih melebihi stok yang tersedia. Stok yang tersedia: ' + maxQty
            });

            $('#qty').val(maxQty);  // Reset jumlah ke stok maksimal
            return false;  // Mencegah penambahan produk jika jumlah melebihi stok
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'POST',
            dataType: 'json',
            data: {
                color: color,
                size: size,
                quantity: quantity,
            },
            url: '/cart/data/store/' + id,
            success: function(data) {
                miniCart();
                $('#closeModal').click();

                // Pemberitahuan menggunakan SweetAlert dengan response JSON
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    icon: data.error ? 'error' : 'success',  // Tentukan icon berdasarkan keberhasilan atau kesalahan
                    showConfirmButton: false,
                    timer: 3000
                });

                Toast.fire({
                    type: data.error ? 'error' : 'success',  // Menyesuaikan jenis pemberitahuan
                    title: data.error ? data.error : data.success
                });
            }
        });
    }


    </script>

    <script>
        function numberformat(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function miniCart() {
                $.ajax({
                    type: 'GET',
                    url: '/product/mini/cart',
                    dataType: 'json',
                    success: function(response) {
                        $('span[id="cartSubtotal"]').text(numberformat(response.cartSubtotal));
                        $('#cartQty').text(response.cartQty);
                        var miniCart = "";

                        $.each(response.carts, function(key, value) {
                            // Cek jika stok produk habis
                            var priceAndQty = value.product.product_qty > 0 ?
                                `<div class="price">
                                    <span>${value.qty} x </span>
                                    <span>Rp ${numberformat(value.price)}</span>
                                </div>` :
                                `<div class="price">
                                    <span>Stok Produk Habis</span>
                                </div>`;

                            miniCart += `<div class="cart-item product-summary">
                                            <div class="row">
                                                <div class="col-xs-4">
                                                    <div class="image">
                                                        <a href="detail.html">
                                                            <img src="/${value.product.product_thumbnail}" alt="foto">
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-xs-7">
                                                    <h3 class="name">
                                                        ${value.product.product_name}
                                                    </h3>
                                                    ${priceAndQty}
                                                </div>
                                                <div class="col-xs-1 action">
                                                    <button type="submit" id="${value.id}"
                                                    onclick="miniCartRemove(this.id)"><i class="fa fa-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.cart-item -->
                                        <div class="clearfix"></div>
                                        <hr>`;
                        });

                        $('#miniCart').html(miniCart);
                    }
                })
            }


            // memanggil function minicart agar data keranjangdapat ditampilkan
            miniCart();


            //function hapus produk diminicart
            function miniCartRemove(rowId) {
                $.ajax({
                    type: 'GET'
                    , url: '/minicart/product-remove/' + rowId
                    , dataType: 'json'
                    , success: function(data) {
                        miniCart();

                        //notif
                        const Toast = Swal.mixin({
                            toast: true
                            , position: 'top-end'
                            , icon: 'success'
                            , showConfirmButton: false
                            , timer: 3000
                        })
                        if ($.isEmptyObject(data.error)) {
                            Toast.fire({
                                type: 'success'
                                , title: data.success
                            })
                        } else {
                            Toast.fire({
                                type: 'error'
                                , title: data.error
                            })
                        }
                    }
                });
            }

    </script>

    <script type="text/javascript">
        function numberformat(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function cart() {
                $.ajax({
                    type: 'GET',
                    url: 'get/cart/product',
                    dataType: 'json',
                    success: function(response) {
                        var rows = "";
                        $.each(response.carts, function(key, value) {
                            var stockStatus = value.product.product_qty > 0 ?
                                                `<td class="col-md-3" style="padding: 0 1px">
                                                        ${value.qty > 1 ?
                                                            `<button type="submit" class="btn btn-danger btn-md"
                                                                id="${value.id}" onclick="cartDecrement(this.id)">-</button>` :
                                                            `<button type="submit" class="btn btn-danger btn-md" disabled>-</button>` }
                                                        <input type="text" value="${value.qty}" min="1" max="100" disabled="" style="width: 25px;">
                                                        <button type="submit" class="btn btn-success btn-md" id="${value.id}" onclick="cartIncrement(this.id)">+</button>
                                                </td>
                                                <td class="col-md-2">Rp${numberformat(value.cartSubtotal)}</td>` :
                                                `<td class="col-md-3" colspan="2" style="color: red;">
                                                        <strong>Stok Produk Habis</strong>
                                                </td>`;

                            rows += `<tr>
                                        <td class="col-md-3">
                                            <img src="/${value.product.product_thumbnail}" alt="img" style="width: 80px; height: 80px;">
                                        </td>
                                        <td class="col-md-3">
                                            <div class="product-name">
                                                <h5><a href="">${value.product.product_name}</a></h5>
                                            </div>
                                            <h5><strong>${value.color == null ? `<span>....</span>` : `<strong>${value.color} </strong>`} - ${value.size}</strong></h5>
                                            <div class="price"><h5>Rp${numberformat(value.price)}</h5></div>
                                        </td>
                                        ${stockStatus}
                                        <td class="col-md-1 close-btn">
                                            <button type="submit" title="hapus" id="${value.id}" onclick="cartRemove(this.id)"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>`;
                        });
                        $('#cartPage').html(rows);

                        // Menampilkan total subtotal
                        $('#cartSubtotal').text(`Rp${numberformat(response.cartSubtotal)}`);
                    }
                })
            }




            // panggil function cart yg telah dibuat
            cart();


            //function hapus produk halaman my cart
            function cartRemove(rowId) {
                $.ajax({
                    type: 'GET'
                    , url: 'user/cart-remove/' + rowId
                    , dataType: 'json'
                    , success: function(data) {
                        miniCart();
                        cart();
                        couponCalculation();

                        //notif
                        const Toast = Swal.mixin({
                            toast: true
                            , position: 'top-end'
                            , icon: 'success'
                            , showConfirmButton: false
                            , timer: 3000
                        })
                        if ($.isEmptyObject(data.error)) {
                            Toast.fire({
                                type: 'success'
                                , icon: 'success'
                                , title: data.success
                            })
                        } else {
                            Toast.fire({
                                type: 'error'
                                , icon: 'error'
                                , title: data.error
                            })
                        }
                    }
                });
            }

            //cart increment
            function cartIncrement(rowId) {
            $.ajax({
                type: 'GET',
                url: 'user/cart-increment/' + rowId,
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        // Tampilkan notifikasi jika ada pesan error (stok tidak mencukupi)
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: data.error,
                        });
                    } else {
                        // Jika berhasil, update tampilan keranjang
                        cart();
                        miniCart();
                        couponCalculation();
                    }
                },
                error: function(xhr) {
                    // Tangani jika ada kesalahan server
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.error || 'Terjadi kesalahan saat menambahkan produk.',
                    });
                }
            });
        }



        //cart decrement
        function cartDecrement(rowId) {
            $.ajax({
                type: 'GET'
                , url: 'user/cart-decrement/' + rowId
                , dataType: 'json'
                , success: function(data) {
                    cart();
                    miniCart();
                    couponCalculation();
                }
            });
        }

    </script>


    <script type="text/javascript">
        function applyCoupon() {
            // variabel copon name menampung data kupon yg di inputkn olek user
            var coupon_name = $('#coupon_name').val();
            $.ajax({
                type: 'POST'
                , dataType: 'json'
                , data: {
                    coupon_name: coupon_name
                }
                , url: "{{ url('/user/coupon-apply') }}"
                , success: function(data) {
                    couponCalculation();
                    if (data.validity == true) {
                        $('#couponField').hide();z
                    }

                    //notif
                    const Toast = Swal.mixin({
                        toast: true
                        , position: 'top-end'
                        , showConfirmButton: false
                        , timer: 3000
                    })
                    if ($.isEmptyObject(data.error)) {
                        Toast.fire({
                            type: 'success'
                            , icon: 'success'
                            , title: data.success
                        })
                    } else {
                        Toast.fire({
                            type: 'error'
                            , icon: 'error'
                            , title: data.error
                        })
                    }
                }
            })
        }

        function couponCalculation() {
            $.ajax({
                type: 'GET'
                , url: "{{ url('/user/coupon-calculation') }}"
                , dataType: 'json'
                , success: function(data) {
                    if (data.total) {
                        $('#couponCalField').html(
                            `<tr>
                                    <th>
                                        <div class="cart-sub-total">
                                            SubTotal <span class="inner-left-md" style="padding-left: 80px;">Rp${numberformat(data.total) }</span>
                                        </div>
                                        <div class="cart-grand-total">
                                            Total Bayar <span class="inner-left-md">Rp${ numberformat(data.total) }</span>
                                        </div>
                                    </th>
                                </tr>`
                        )
                    } else {
                        $('#couponCalField').html(
                            `<tr>
                                    <th>
                                        <div class="cart-sub-total">
                                            SubTotal <span class="inner-left-md" style="padding-left: 80px;">Rp${numberformat(data.subtotal)}</span>
                                        </div>
                                        <div class="cart-sub-total" >
                                            Kupon <span class="inner-left-md" style="margin-left: 40px;">${data.coupon_name}</span>
                                            <button type="submit" onclick="couponRemove()" <i class="fa fa-times"></i> </button>
                                        </div>
                                        <div class="cart-sub-total" style="color: green;">
                                            Diskon <span class="" style="padding-left: 95px;">Rp${numberformat(data.discount_amount)}</span>
                                        </div>
                                        <div class="cart-grand-total" style="color: green;">
                                            Total Bayar <span class="inner-left-md" style="padding-left: 65px;">Rp${numberformat(data.total_amount)}</span>
                                        </div>
                                    </th>
                                </tr>`
                        )
                    }
                }
            });
        }

        // punggil functionnya
        couponCalculation();


        // hapus kupon
        function couponRemove() {
            $.ajax({
                type: 'GET'
                , url: "{{ url('/user/coupon-remove') }}"
                , dataType: 'json'
                , success: function(data) {
                    couponCalculation();
                    $('#couponField').show();
                    $('#coupon_name').val('');

                    //notif
                    const Toast = Swal.mixin({
                        toast: true
                        , position: 'top-end'
                        , showConfirmButton: false
                        , timer: 3000
                    })
                    if ($.isEmptyObject(data.error)) {
                        Toast.fire({
                            type: 'success'
                            , icon: 'success'
                            , title: data.success
                        })
                    } else {
                        Toast.fire({
                            type: 'error'
                            , icon: 'error'
                            , title: data.error
                        })
                    }

                }
            });
        }

    </script>


    {{-- wishlist --}}
    <script type="text/javascript">
        function numberformat(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function addToWishList(product_id) {
        $.ajax({
            type: "POST",
            url: "/add-to-wishlist/" + product_id,
            data: {
                _token: "{{ csrf_token() }}" // Tambahkan CSRF token di sini
            },
            dataType: 'json',
            success: function(data) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                if ($.isEmptyObject(data.error)) {
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                }
            }
        });
    }



        //functon untuk menampilkan data produk di wishlist
        function wishlist() {
            $.ajax({
                type: 'GET'
                , url: '/user/get-wishlist-product'
                , dataType: 'json'
                , success: function(response) {


                    
                    var rows = ""

                    $.each(response, function(key, value) {
                        rows += `<tr>
                                        <td class="col-md-2"><img src="/${value.product.product_thumbnail}" alt="img"></td>
                                        <td class="col-md-7">
                                            <div class="product-name">
                                                <a href="">${value.product.product_name}
                                                </a>
                                            </div>
                                            <div class="price">
                                            ${value.product.product_discount == null ?
                                            `Rp${numberformat(value.product.product_price)}`:
                                            `Rp${numberformat(value.product.product_discount)}
                                            <span>Rp${numberformat(value.product.product_price)}</span>`
                                            }
                                            </div>
                                        </td>
                                        <td class="col-md-2">
                                            <button data-toggle="modal" data-target="#product-modal" class="btn btn-primary icon" title="Keranjang" type="button" id="${value.product_id}" onclick="productView(this.id)">Keranjang</button>
                                        </td>
                                        <td class="col-md-1 close-btn">
                                         <button type="submit" id="${value.id}" onclick="wishlistRemove(this.id)"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>`
                    });
                    $('#wishlist').html(rows);
                }
            })
        }

        // panggil functionnya
        wishlist();

        function wishlistRemove(id) {
            $.ajax({
                type: 'GET'
                , url: '/user/wishlist-remove/' + id
                , dataType: 'json'
                , success: function(data) {
                    wishlist();

                    //notif
                    const Toast = Swal.mixin({
                        toast: true
                        , position: 'top-end'
                        , showConfirmButton: false
                        , timer: 3000
                    })
                    if ($.isEmptyObject(data.error)) {
                        Toast.fire({
                            type: 'success'
                            , icon: 'success'
                            , title: data.success
                        })
                    } else {
                        Toast.fire({
                            type: 'error'
                            , icon: 'error'
                            , title: data.error
                        })
                    }
                }
            });
        }

    </script>







</body>

</html>
