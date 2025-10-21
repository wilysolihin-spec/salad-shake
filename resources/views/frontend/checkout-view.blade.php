@extends('frontend.main-master')
@section('content')

<style>
    #city_results {
        position: absolute;
        z-index: 1000;
        width: 100%;
        background-color: white;
        border: 1px solid #ddd;
        max-height: 250px;
        overflow-y: auto;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 4px;
    }

    .city-item {
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
    }

    .city-item:hover {
        background-color: #f8f9fa;
    }

</style>


<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class='active'>Checkout</li>
            </ul>
        </div><!-- /.breadcrumb-inner -->
    </div><!-- /.container -->
</div><!-- /.breadcrumb -->

<div class="body-content">
    <div class="container">
        <div class="checkout-box">
            <div class="row">
                <div class="col-md-8">
                    <div class="panel-group checkout-steps" id="accordion">
                        <div class="panel panel-default checkout-step-01">
                            <div id="collapseOne" class="panel-collapse collapse in">

                                <div class="panel-body">
                                    <div class="row">
                                        <h4 class="checkout-subtitle" style="padding-right: 3px;"><b>Alamat Pengiriman</b></h4>
                                        <hr>
                                        <div class="col-md-6 col-sm-6 already-registered-login">
                                            <form action="{{ route('checkout.store') }}" method="post" class="register-form">
                                                @csrf

                                                <div class="form-group">
                                                    <label for="" class="info-title"><b>Nama</b><span>*</span></label>
                                                    <input type="text" name="shipping_name" class="form-control unicase-form-control text-input" placeholder="Nama" required="" value="{{ Auth::user()->name }}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="" class="info-title"><b>Email</b><span>*</span></label>
                                                    <input type="email" name="shipping_email" class="form-control unicase-form-control text-input" placeholder="Email" required="" value="{{ Auth::user()->email }}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="" class="info-title"><b>No Telepon</b><span>*</span></label>
                                                    <input type="number" name="shipping_phone" class="form-control unicase-form-control text-input" placeholder="Nomor Telepon" required="" value="{{ Auth::user()->phone }}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="" class="info-title"><b>Kode Pos</b><span>*</span></label>
                                                    <input type="number" name="post_code" class="form-control unicase-form-control text-input" placeholder="Kode Pos" required="">
                                                </div>

                                                <div class="form-group">
                                                    <h5><b>Pilih Pengirim</b> <span class="text-danger">*</span></h5>
                                                    <div class="controls">
                                                        <select class="form-control" name="courier" required="">
                                                            <option value="" selected="" disabled="">Pilih Pengirim</option>
                                                            <option value="jne">JNE</option>
                                                            {{-- <option value="pos">POS</option> --}}
                                                            <option value="tiki">TIKI</option>
                                                        </select>
                                                        @error('province_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group">

                                                    <input type="hidden" name="weight" value="{{ $beratproduk }}" class="form-control unicase-form-control text-input" placeholder="Pilih Pengirim" required="">
                                                </div>


                                        </div>

                                        <div class="col-md-6 col-sm-6 already-registered-login">



                                            <div class="form-group position-relative">
                                                <h5><b>Cari Kota Tujuan</b> <span class="text-danger">*</span></h5>
                                                <textarea id="search_city" class="form-control" placeholder="Misal: Bandung" autocomplete="off" rows="2"></textarea>
                                                <div id="city_results" class="list-group"></div>
                                            </div>

                                            <!-- Hidden input -->
                                            <input type="hidden" name="origin" id="" value="30">
                                            <input type="hidden" name="destination" id="destination_city_id">
                                            <input type="hidden" name="city_name" id="destination_city_name">
                                            <input type="hidden" name="province_id" id="destination_province_name">

                                            <div class="form-group">
                                                <label for="" class="info-title">Alamat <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="" cols="30" rows="5" name="addres" placeholder="Alamat" required="">{!! Auth::user()->address !!}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="col-md-4">
                    <div class="checkout-progress-sidebar">
                        <div class="panel-group">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="unicase-checkout-title">Ringkasan Pesanan</h4>
                                </div>
                                <div class="">
                                    <ul class="nav nav-checkout-progress list-unstyled">
                                        @foreach ($carts as $item)
                                        <li>
                                            <strong>Gambar: </strong>
                                            <img src="{{ asset($item->product->product_thumbnail) }}" alt="produk" style="height: 50px; width: 50px;">
                                        </li>
                                        <li>
                                            <strong>Kuantitas: </strong>
                                            ( {{ $item->qty }})

                                            <strong>Warna: </strong>
                                            ( {{ $item->color }})

                                            <strong>Size: </strong>
                                            ( {{ $item->size }})
                                        </li>
                                        @endforeach
                                        <hr>
                                        <li>
                                            <strong>SubTotal: </strong>Rp{{ number_format($cartSubtotal, 0, '', '.') }}
                                            <hr>

                                            @if(Session::has('coupon'))
                                            <strong>Kupon: </strong>{{ Session::get('coupon')['coupon_name'] }} ({{ Session::get('coupon')['coupon_discount'] }}%)
                                            <hr>

                                            <strong>Diskon: </strong>Rp{{ number_format($discountAmount, 0, '', '.') }}
                                            <hr>
                                            @endif

                                            <strong>Total Pembayaran: </strong>Rp{{ number_format($totalAfterDiscount, 0, '', '.') }}
                                            <hr>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="checkout-progress-sidebar">
                        <div class="panel-group">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="unicase-checkout-title">Pilih Metode Pembayaran</h4>
                                </div>
                                <div class="row">

                                    <div class="col-md-3">
                                        <label for="">COD</label>
                                        <input type="radio" name="payment_method" value="cash">
                                        <img src="{{ asset('frontend/assets/images/payments/cod.png') }}" alt="">
                                    </div>

                                    <div class="col-md-5">
                                        <label for="">Transfer</label>
                                        <input type="radio" name="payment_method" value="manual.bri">
                                        <img src="{{ asset('frontend/assets/images/payments/transferr.png') }}" alt="">
                                    </div>


                                </div>

                                <hr>
                                <button type="submit" class="btn-upper btn btn-primary checkout-page-button ">Lanjutkan Belanja</button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- url local --}}

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#search_city').on('input', function() {
            let keyword = $(this).val();

            if (keyword.length < 3) {
                $('#city_results').empty();
                return;
            }

            $.ajax({
                url: '/user/search/city'
                , type: 'GET'
                , data: {
                    search: keyword
                }
                , success: function(data) {
                    let html = '';
                    data.forEach(item => {
                        html += `<a href="#" class="list-group-item list-group-item-action city-item" 
                                    data-id="${item.id}" 
                                    data-province="${item.province_name}" 
                                    data-city="${item.city_name}" 
                                    data-district="${item.district_name}" 
                                    data-subdistrict="${item.subdistrict_name}" 
                                    data-zipcode="${item.zip_code}">
                                    ${item.label}
                                </a>`;
                    });
                    $('#city_results').html(html);
                }
                , error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        });

        $(document).on('click', '.city-item', function(e) {
            e.preventDefault();
            const cityId = $(this).data('id');
            const province = $(this).data('province');
            const city = $(this).data('city');
            const district = $(this).data('district');
            const subdistrict = $(this).data('subdistrict');
            const zip = $(this).data('zipcode');

            // Tampilkan string lengkap di input
            $('#search_city').val(`${subdistrict}, ${district}, ${city}, ${province}, ${zip}`);

            // Simpan ke hidden input
            $('#destination_city_id').val(cityId);
            $('#destination_city_name').val(city);
            $('#destination_province_name').val(province);
            $('#district_name').val(district);
            $('#subdistrict_name').val(subdistrict);
            $('#zip_code').val(zip);

            $('#city_results').empty();
        });
    });

</script>



@endsection
