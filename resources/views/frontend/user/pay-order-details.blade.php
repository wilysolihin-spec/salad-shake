@extends('frontend.main-master')
@section('content')

<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ route('dashboard') }}">Profil</a></li>
                <li class='active'>Detail Transaksi</li>
            </ul>
        </div><!-- /.breadcrumb-inner -->
    </div><!-- /.container -->
</div><!-- /.breadcrumb -->

<div class="body-content">
    <div class="container">
        <div class="sign-in-page" style="margin: 30px 0;">
            <div class="row">
                <div class="col-md-7">
                    <h4>Rincian Produk</h4>
                    <hr>
                    @foreach ($orderItem as $item)
                    <div class="media product-cart">
                        <a href="" class="pull-left">
                            <img src="{{ asset($item->product->product_thumbnail) }}" style=" width: 150px;" alt="Image">
                        </a>
                        <div class="media-body">
                            <h4 style="font-size: 16px; font-weight: 500" class="media-heading">
                                {{ $item->product->product_name }}
                            </h4>

                            @if($orders->statuspes == 'Paid')
                               <span style="float: right;">
                                <button style="padding: 6px 40px;" class="btn btn-primary">Produk
                                </button>
                            </span>
                            @else
                            <span style="float: right;">
                                <button id="pay-button" style="padding: 6px 40px;" class="btn btn-primary">Bayar
                                </button>
                            </span>
                            @endif
                            

                            <p class=""> {{ $item->size }} - {{ $item->color }}</p>
                            <p>{{ $item->product->product_code }}</p>
                            <span style="float: right;">
                                <a href="{{ url('product/details/'.$item->product_id.'/'.$item->product->product_slug) }}" style="padding: 10px 25px;">
                                    Beri Ulasan</a>
                            </span>
                            <p style="font-size: 14px">{{ $item->qty }}
                                produk x Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                            <p style="font-size: 14px">{{ $item->product->product_weight }}
                                gram x {{ $item->qty }} produk
                            </p>
                        </div>
                    </div>
                    @endforeach

                    {{-- menampilka data pengiriman --}}
                    <h4 style="padding-top: 30px;">Info Pengiriman</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <p>Nama</p>
                            <p>No Telepon</p>
                            <p>Email</p>
                            <p>Alamat</p>
                        </div>
                        <div class="col-md-8">
                            <p style="margin-bottom: 10px">
                                <span style="margin-right: 10px">:</span>
                                {{ $orders->name }}
                            </p>
                            <p style="margin-bottom: 10px">
                                <span style="margin-right: 10px">:</span>
                                {{ $orders->phone }}
                            </p>
                            <p style="margin-bottom: 10px">
                                <span style="margin-right: 10px">:</span>
                                {{ $orders->email }}
                            </p>
                            <p style="margin-bottom: -20px">
                                <span style="margin-right: 10px">:</span>
                                <div style="padding: 0 20px;">
                                    {{ $orders->addres }} <br>
                                    {{ $orders->city_id }}, <br>
                                    {{ $orders->province_id }}, {{ $orders->poscode }}
                                </div>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <h4>Rincian Pembayaran</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <p style="margin-bottom: 20px;">Status Pesanan</p>
                            <p>Invoice</p>
                            <p>Tanggal Pembelian</p>
                            <p>Metode Pembayaran</p>
                            <p>Jenis Pengirim</p>
                            <p>Service Pengiriman</p>
                            <p>Estimasi Pengiriman</p>
                            <p>Ongkos Pengiriman</p>
                        </div>
                        <div class="col-md-8">
                            <p style="margin-bottom: 10px">
                                @if($orders->shipping_status == 'pending')
                                @if($orders->statuspes == 'Unpaid')
                                @if($orders->cancel_order == 2)
                                <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Batal</span>
                                @else
                                <span class="badge badge-pill badge-warning" style="background: #800080; padding: 10px;">Ditunda</span>
                                @endif
                                <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Belum Dibayar</span>
                                @elseif($orders->statuspes == 'Paid')
                                <span class="badge badge-pill badge-warning" style="background: greem; padding: 10px;">Lunas</span>
                                @endif

                                @elseif($orders->shipping_status == 'Di Konfirmasi')
                                
                                @if($orders->cancel_order == 2)
                                <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Batal</span>
                                @else
                                <span class="badge badge-pill badge-warning" style="background: #0000ff; padding: 10px;">DiKonfirmasi</span>
                                @endif

                                @elseif($orders->shipping_status == 'Dikemas')
                                @if($orders->cancel_order == 1)
                                <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Batal</span>
                                @else
                                <span class="badge badge-pill badge-warning" style="background: #ffa500; padding: 10px;">Dikemas</span>
                                @endif

                                @elseif($orders->shipping_status == 'Dikirim')
                                <span class="badge badge-pill badge-warning" style="background: #808000; padding: 10px;">Dalam Pengiriman</span>

                                @elseif($orders->shipping_status == 'Dalam Perjalanan')
                                <span class="badge badge-pill badge-warning" style="background: #0000ff; padding: 10px;">Dalam Perjalanan</span>

                                @elseif($orders->shipping_status == 'Selesai')
                                <span class="badge badge-pill badge-warning" style="background: #0000ff; padding: 10px;">Selesai</span>

                                @if($orders->return_order == 1)
                                <div class="mt-3">
                                    <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Permintaan <br> Pengembalian</span>
                                </div>
                                @endif

                                @if($orders->cancel_order == 1)
                                <div class="mt-3">
                                    <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Batal</span>
                                </div>
                                @endif
                                @endif
                            </p>
                            <p style="margin-bottom: 10px;">
                                @if($orders->shipping_status == 'Selesai')

                                <a href="{{ url('user/invoice-download/'. $orders->id) }}" target="_blank" class="text-success"><i class="fa fa-print"></i>
                                    {{ $orders->invoice_number }}
                                </a>
                                @else
                                <span><i class="fa fa-print"></i>{{ $orders->invoice_number }}</span>
                                @endif
                            </p>
                            <p style="margin-bottom: 10px;">
                                <span style="margin-bottom: 10px;">{{ $orders->order_date }}</span>
                            </p>
                            <p style="margin-bottom: 10px;">
                                <span class="">{{ $orders->payment_method }}</span>
                            </p>
                           
                            <p style="margin-bottom: 10px;">
                                <span class="">{{ $orders->courier }}</span>
                            </p>

                            <p style="margin-bottom: 10px;">
                                <span class="">{{ $orders->service }}</span>
                            </p>

                            <p style="margin-bottom: 10px;">
                                <span class="">{{ $orders->estimasi }} (Hari)</span>
                            </p>

                            <p style="margin-bottom: 10px;">
                                <span class="">{{ $orders->ongkir }}</span>
                            </p>

                            <p style="margin: 15px 0;">
                                <span class="">
                                    <strong style="font-size: 16px;">Total Belanja</strong>
                                </span>
                                <span class="">
                                    <strong style="font-size: 16px;">
                                        Rp {{ number_format($orders->amount, 0, ',', '.') }}
                                    </strong>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- pengembalian --}}
            <div class="row">
                <div class="col-md-12">
                    @if($orders->shipping_status === 'Selesai')
                    @php
                    // ambil data orders berdasarkan id dng kolom return orders yg nilainya null
                    $order_return = app\Models\Order::where('id', $orders->id)->where('return_order', '=', NULL)->first();

                    // ambil data orders berdasarkan id dengan kolom cancel_order yg nilainya 1
                    $return = app\Models\Order::where('id', $orders->id)->where('return_order', '=', 1)->first();
                    @endphp

                    {{-- jika ada niali orders yg nialinya null maka sesuai $cancel_order jalankan  --}}

                    @if($order_return)
                    <h4 style="padding-top: 30px;">Pengembalian Pesanan</h4>
                    <hr>
                    <form action="{{ route('return.order', $orders->id) }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="label ">Alasan Pengembalian Pesanan :</label>
                            <textarea name="return_reason" class="form-control" id="" cols="30" rows="05">Tulis Alasan</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger">Kirim</button>
                    </form>
                    {{-- jika ada data yg sesuai dgn $cancel maka jalankan --}}
                    @elseif($return)
                    <span class="badge badge-pill badge-danger" style="background: red; padding: 10px;">Anda telah mengirim permintaan pengembalian pada produk ini</span>
                    @else
                    @endif
                    @endif
                </div>
            </div>

            {{-- pembatalan --}}
            <div class="row">
                <div class="col-md-12">
                    @if($orders->shipping_status === 'pending' || $orders->shipping_status === 'Di Konfirmasi' || $orders->shipping_status === 'Dikemas')
                    @php
                    // ambil data orders berdasarkan id dng kolom return orders yg nilainya null
                    $cancel_order = app\Models\Order::where('id', $orders->id)->where('cancel_order', '=', NULL)->first();

                    // ambil data orders berdasarkan id dengan kolom cancel_order yg nilainya 1
                    $cancel = app\Models\Order::where('id', $orders->id)->where('cancel_order', '=', 1)->first();
                    @endphp

                    {{-- jika ada niali orders yg nialinya null maka sesuai $cancel_order jalankan  --}}
                    @if($cancel_order)
                    <h4 style="padding-top: 30px;">Pembatalan Pesanan</h4>
                    <hr>
                    <form action="{{ route('cancel.order', $orders->id) }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="label ">Alasan Pembatalan Pesanan :</label>
                            <textarea name="cancel_reason" class="form-control" id="" cols="30" rows="05">Tulis Alasan</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger">Kirim</button>
                    </form>
                    {{-- jika ada data yg sesuai dgn $cancel maka jalankan --}}
                    @elseif($cancel)
                    <span class="badge badge-pill badge-danger" style="background: red; padding: 10px;">Anda telah mengirim pembatalan pada produk ini</span>
                    @else
                    @endif
                    @endif
                </div>
            </div>



        </div>
    </div>
</div>


<script type="text/javascript"
		src="{{ config('midtrans.url_key') }}"
    data-client-key="{{ config('midtrans.client_key') }}"></script>


{{-- midtrans --}}
<script type="text/javascript">
    // For example trigger on button clicked, or any time you need
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
      // Trigger snap popup. @TODO: Replace TRANSACTION_TOKEN_HERE with your transaction token.
      // Also, use the embedId that you defined in the div above, here.
      window.snap.pay('{{ $snapToken }}', {
        // embedId: 'snap-container',  
        onSuccess: function (result) {
          /* You may add your own implementation here */
        //   alert("payment success!");
        window.location.href = "{{ route('dashboard') }}";
           console.log(result);
        },
        onPending: function (result) {
          /* You may add your own implementation here */
          Swal.fire({
          icon: 'warning',
          title: 'Menunggu Pembayaran!',
          text: 'Silakan selesaikan pembayaran Anda.',
          timer: 3000,
          showConfirmButton: false
        });
          console.log(result);
        },
        onError: function (result) {
          /* You may add your own implementation here */
          Swal.fire({
          icon: 'error',
          title: 'Pembayaran Gagal!',
          text: 'Silakan coba lagi.',
        });
          console.log(result);
        },
        onClose: function () {
          /* You may add your own implementation here */
          Swal.fire({
          icon: 'info',
          title: 'Transaksi Dibatalkan',
          text: 'Anda menutup pembayaran sebelum menyelesaikannya.',
        });
        }
      });
    });
</script>
@endsection
