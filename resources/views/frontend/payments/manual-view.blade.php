@extends('frontend.main-master')
@section('content')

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

                <div class="col-md-4">
                    <div class="checkout-progress-sidebar">
                        <div class="panel-group">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="unicase-checkout-title">Metode Pembayaran</h4>
                                </div>
                                <div class="">
                                    <img class="img-fluid" style="width: 150px" src="{{ asset('frontend/assets/images/payments/transfer3.png') }}" alt="">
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
                                    <h4 class="unicase-checkout-title">Total Pembayaran</h4>
                                </div>
                                <div class="">
                                    <ul class="nav nav-checkout-progress list-unstyled">
                                        <li>
                                            {{-- jika memasukan kupon di halaman chekcout --}}
                                            @if(Session::has('coupon'))
                                            {{-- tampilkan sintak berikut --}}
                                            <span>SubTotal: </span>Rp{{ number_format($cartTotal, 0, '', '.') }}
                                            <hr>

                                            <span>Kupon: </span>
                                            {{ session()->get('coupon')['coupon_name'] }}
                                            ({{ session()->get('coupon')['coupon_discount'] }} % )
                                            <hr>

                                            <span>Diskon Kupon: </span>
                                            Rp{{ number_format(session()->get('coupon')['discount_amount'], 0, '', '.') }}
                                            <hr>

                                            <span>Total Bayar: </span>
                                            Rp{{ number_format(session()->get('coupon')['total_amount'], 0, '', '.') }}
                                            <hr>

                                            <strong id="total-payment-diskon">Total Bayar Setelah Ongkir: Rp{{ number_format(session()->get('coupon')['total_amount'], 0, '', '.') }}</strong>
                                            @else
                                            {{-- jika tidak memasdukan diskon kupon maka --}}
                                            <span>SubTotal: </span>Rp{{ number_format($cartTotal, 0, '', '.') }}
                                            <hr>

                                            <span>Total Bayar Sebelum Ongkir: </span>Rp{{ number_format($cartTotal, 0, '', '.') }}
                                            <hr>

                                            
                                            <strong id="total-payment">Total Bayar Setelah Ongkir: Rp{{ number_format($cartTotal, 0, '', '.') }}</strong>

                                            @endif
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
                                    <h4 class="unicase-checkout-title">Pilih Ongkos Pengiriman</h4>
                                </div>

                                <form action="{{ route('pay.manual') }}" method="post" id="payment-form">
                                    @csrf
                                    <div class="form-row">
                                    
                                        <label for="card-element">
                                                @foreach ($ongkir as $item)
                                                    <h5><b>Kurir:</b> {{ $item['name'] }}</h5>
                                                    <h6>Pilih Service Pengiriman</h6>

                                                    <input type="radio" name="ongkir" class="ongkir-option"
                                                        value="{{ $item['cost'] }}"
                                                        data-service="{{ $item['service'] }}"
                                                        data-estimation="{{ $item['etd'] }}" required>
                                                    <label>{{ $item['service'] }}</label><br>
                                                    <label>Rp{{ number_format($item['cost'], 0, '', '.') }} (estimasi: {{ $item['etd'] }})</label><br>

                                                    {{-- Hidden input kurir --}}
                                                    <input type="hidden" name="kurir" value="{{ $item['name'] }}">
                                                    @endforeach  
                                                
                                                {{-- input service --}}
                                                <input type="hidden" name="service" id="shipping_service">
                                                <input type="hidden" name="estimasi" id="shipping_estimation">

                                                @foreach ($carts as $item)
                                                <input type="hidden" name="id_product[]" value="{{ $item->id_product }}">
                                                <input type="hidden" name="qty_barang[]" value="{{ $item->qty }}">
                                                @endforeach
                                               
        
                                            
                                            <input type="hidden" name="name" value="{{ $data['shipping_name'] }}">
                                            <input type="hidden" name="email" value="{{ $data['shipping_email'] }}">
                                            <input type="hidden" name="phone" value="{{ $data['shipping_phone'] }}">
                                            <input type="hidden" name="poscode" value="{{ $data['post_code'] }}">
                                            <input type="hidden" name="province_id" value="{{ $data['province_id'] }}">
                                            <input type="hidden" name="city_id" value="{{ $data['city_name'] }}">
                                            
                                            <input type="hidden" name="addres" value="{{ $data['addres'] }}">
                                            <input type="hidden" name="weight" value="{{ $data['weight'] }}">
            
                                        </label>
                                        </div>
                                    <br>
                                    <button class="btn btn-primary" id="btnPesanan" style="display: none;">Buat Pesanan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


{{-- update total produk ketika memilih ongkir --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ongkirOptions = document.querySelectorAll('.ongkir-option');
        const totalPayment = document.getElementById('total-payment');
        const totalPaymentDiskon = document.getElementById('total-payment-diskon');
        const shippingService = document.getElementById('shipping_service');
        const shippingEstimation = document.getElementById('shipping_estimation');
        const btnPesanan = document.getElementById('btnPesanan');

        let cartTotal = {{ $cartTotal }};
        let totalWithCoupon = {{ Session::has('coupon') ? session()->get('coupon')['total_amount'] : 0 }};

        ongkirOptions.forEach(option => {
            option.addEventListener('change', function () {
                let ongkir = parseInt(this.value);
                let service = this.dataset.service;
                let estimation = this.dataset.estimation;

                // Set input hidden
                shippingService.value = service;
                shippingEstimation.value = estimation;

                // Tampilkan tombol buat pesanan
                btnPesanan.style.display = 'block';

                // Update total bayar
                if (!isNaN(ongkir)) {
                    if (totalWithCoupon > 0) {
                        totalPaymentDiskon.style.display = 'block';
                        totalPaymentDiskon.innerHTML = `Total Bayar Setelah Ongkir: Rp${formatNumber(totalWithCoupon + ongkir)}`;
                        totalPayment.style.display = 'none';
                    } else {
                        totalPayment.style.display = 'block';
                        totalPayment.innerHTML = `Total Bayar Setelah Ongkir: Rp${formatNumber(cartTotal + ongkir)}`;
                        totalPaymentDiskon.style.display = 'none';
                    }
                }
            });
        });

        function formatNumber(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    });
</script>



<script>
    document.querySelectorAll('.ongkir-option').forEach(option => {
        option.addEventListener('change', function () {
            document.getElementById('shipping_service').value = this.dataset.service;
            document.getElementById('shipping_estimation').value = this.dataset.estimation;
        });
    });
</script>


		

@endsection