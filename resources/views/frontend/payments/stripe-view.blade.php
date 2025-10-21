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
                <div class="col-md-6">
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
                                            <strong>SubTotal: </strong>Rp{{ number_format($cartTotal, 0, '', '.') }}
                                            <hr>

                                            <strong>Kupon: </strong>
                                            {{ session()->get('coupon')['coupon_name'] }}
                                            ({{ session()->get('coupon')['coupon_discount'] }} % )
                                            <hr>

                                            <strong>Diskon Kupon: </strong>
                                            Rp{{ number_format(session()->get('coupon')['discount_amount'], 0, '', '.') }}
                                            <hr>

                                            <strong>Total Bayar: </strong>
                                            Rp{{ number_format(session()->get('coupon')['total_amount'], 0, '', '.') }}
                                            <hr>

                                            <strong id="total-payment-diskon">Total Bayar Setelah Ongkir: Rp{{ number_format(session()->get('coupon')['total_amount'], 0, '', '.') }}</strong>

                                            @else
                                            {{-- jika tidak memasdukan diskon kupon maka --}}
                                            <strong>SubTotal: </strong>Rp{{ number_format($cartTotal, 0, '', '.') }}
                                            <hr>

                                            <strong>Total Bayar: </strong>Rp{{ number_format($cartTotal, 0, '', '.') }}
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

                <div class="col-md-6">
                    <div class="checkout-progress-sidebar">
                        <div class="panel-group">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="unicase-checkout-title">Metode Pembayaran</h4>
                                </div>

                                <form action="{{ route('pay.stripe') }}" method="post" id="payment-form">
                                    @csrf
                                    <div class="form-row">
                                        <label for="card-element">
                                            @foreach ($ongkir as $item)
                                                    <h5> <b>Nama Pengirim :</b> {{ $item['name'] }}</h5>
                                                @endforeach
                                                    <h6>Pilih Service Pengiriman</h6>
        
                                                    @foreach ($item['costs'] as $cost)
                                                    @foreach ($cost['cost'] as $harga)
                                                        <input type="radio" name="ongkir" class="ongkir-option" value="{{ $harga['value'] }}" required>
                                                        <label>{{ $cost['service'] }}</label><br>
                                                        <label for="">Rp{{ number_format($harga['value'], 0, '', '.') }} (estimasi: {{ $harga['etd'] }} Hari)</label><br>
                                                    @endforeach
                                                @endforeach  

                                                @foreach ($carts as $item)
                                                <input type="hidden" name="id_product[]" value="{{ $item->id_product }}">
                                                <input type="hidden" name="qty_barang[]" value="{{ $item->qty }}">
                                                @endforeach

                                            <input type="hidden" name="name" value="{{ $data['shipping_name'] }}">
                                            <input type="hidden" name="email" value="{{ $data['shipping_email'] }}">
                                            <input type="hidden" name="phone" value="{{ $data['shipping_phone'] }}">
                                            <input type="hidden" name="poscode" value="{{ $data['post_code'] }}">
                                            <input type="hidden" name="province_id" value="{{ $data['province_id'] }}">
                                            <input type="hidden" name="city_id" value="{{ $data['destination'] }}">
                                            {{-- <input type="hidden" name="district_id" value="{{ $data['district_id'] }}"> --}}
                                            <input type="hidden" name="addres" value="{{ $data['addres'] }}">
                                            {{-- <input type="text" name="id_product" value="{{ $data['id_product'] }}"> --}}
                                            {{-- <input type="text" name="qty_barang" value="{{ $data['qty_barang'] }}"> --}}
                                        </label>

                                        <div id="card-element">
                                            {{--  --}}
                                        </div>
                                        {{--  --}}
                                        <div id="card-errors" role="alert"></div>
                                    </div>
                                    <br>
                                    <button class="btn btn-primary">Buat Pesanan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    // create a stripe client
    var stripe = Stripe('pk_test_51M5mhBLdxOR71fsNSIaYpjQUULlmNtWXKDAsPBnvoqGDNjXsmjs31d8zXtZrNhsDLDWFc7F8uvbjOELSLGKT0ovs00vDhi36Ol');

    // create a istance elemen
    var elements = stripe.elements();

    // custom styling
    var style = {
        base: {
            color: '#32325d',
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            fontSmoothing: 'antialiased',
            fontSize: '16px', '::placeholoder': {
                color: '#aab7c4'
            } 
        },
        invalid: {
            color: '#fa755a',
            iconColor: '#fa755a'
        }
    };

    var card = elements.create('card', {
        style: style
    });

    // add instance
    card.mount('#card-element');
    // heandle
    card.on('change', function(event){
        var displayError = document.getElementById('card-errors');
        if(event.error){
            displayError.textContent = '';
        }
    });

    // hheandle
    var form = document.getElementById('payment-form');
    form.addEventListener('submit', function(event){
        event.preventDefault();
        stripe.createToken(card).then(function (result){
            if(result.error){
                // inform user
                var errorElement = document.getElementById('card-errors');
                errorElement.textContent = result.error.message;
            }else{
                // striped
                stripeTokenHandler(result.token);
            }
        });
    });

    // submit the form
    function stripeTokenHandler(token){
        // insert the token 
        var form = document.getElementById('payment-form');
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'stripeToken');
        hiddenInput.setAttribute('value', token.id);
        form.appendChild(hiddenInput);
        // submit the form
        form.submit();
    }
</script>


{{-- update total produk ketika memilih ongkir --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ongkirOptions = document.querySelectorAll('.ongkir-option');
        const totalPayment = document.getElementById('total-payment');
        const totalPaymentDiskon = document.getElementById('total-payment-diskon');

        let cartTotal = {{ $cartTotal }};
        let totalWithCoupon = {{ Session::has('coupon') ? session()->get('coupon')['total_amount'] : 0 }};

        ongkirOptions.forEach(option => {
            option.addEventListener('change', function () {
                let ongkir = parseInt(this.value); // Ambil nilai ongkir dari radio button yang dipilih
                if (!isNaN(ongkir)) {
                    if (totalWithCoupon > 0) {
                        // Jika ada diskon (kupon digunakan)
                        totalPaymentDiskon.style.display = 'block';
                        totalPaymentDiskon.innerHTML = `Total Bayar Setelah Ongkir: Rp${formatNumber(totalWithCoupon + ongkir)}`;

                        // Sembunyikan elemen total tanpa diskon
                        totalPayment.style.display = 'none';
                    } else {
                        // Jika tidak ada diskon
                        totalPayment.style.display = 'block';
                        totalPayment.innerHTML = `Total Bayar Setelah Ongkir: Rp${formatNumber(cartTotal + ongkir)}`;

                        // Sembunyikan elemen total dengan diskon
                        totalPaymentDiskon.style.display = 'none';
                    }
                }
            });
        });

        // Helper function untuk format angka
        function formatNumber(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    });
</script>

@endsection