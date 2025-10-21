@extends('frontend.main-master')
@section('content')


{{-- notifikasi berhasil pesan --}}
{{-- @if(session('message'))
    <script>
        Swal.fire({
            icon: "{{ session('alert-type') }}",
            title: "{{ session('message') }}",
            showConfirmButton: false,
            timer: 3000
        });
    </script>
@endif --}}


<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class='active'>Data Pesanan</li>
            </ul>
        </div><!-- /.breadcrumb-inner -->
    </div><!-- /.container -->
</div><!-- /.breadcrumb -->

<div class="body-content">
    <div class="container">
        <div class="row">

            @include('frontend.templates.user-sidebar')
            <div class="col-md-10">
                <div class="sign-in-page">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center"><i class="fa fa-shopping-bag"></i>Belanja</th>
                                    <th class="text-center">Invoice</th>
                                    <th class="text-center">Pembayaran</th>
                                    <th class="text-center">Total Belanja</th>
                                    <th class="text-center">Status</th>
                                    <th width="16%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                <tr class="border-bottom">
                                    <td>
                                        {{ $order->order_date }} <br>
                                    </td>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->payment_method }}</td>
                                    <td><strong>Rp{{ number_format($order->amount, 2, ',', '.' )  }}</strong></td>
                                    <td>
                                        @if($order->statuspes == 'Unpaid')
                                        <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Belum Dibayar</span>

                                        @elseif($order->statuspes == 'Paid')
                                        <span class="badge badge-pill badge-warning" style="background: green; padding: 10px;">Lunas</span>

                                        
                                        
                                        @endif

                                        @if($order->cancel_order == 1)
                                        <div class="" style="margin-top: 10px;">
                                            <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Permintaan <br> Pembatalan</span>
                                        </div>
                                        @endif
                                        @if($order->return_order == 1)
                                        <div class="" style="margin-top: 10px;">
                                            <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Permintaan <br> Pengembalian</span>
                                        </div>
                                        @endif

                                        {{-- @if($order->return_order == 1)
                                        <div class="mt-3">
                                            <span class="badge badge-pill badge-warning" style="background: red; padding: 10px;">Batal</span>
                                        </div>
                                        @endif --}}
                                        {{-- @endif --}}
                                    </td>
                                    <td align="right">
                                        <a href="{{ url('user/pay-order-details/' . $order->id) }}" class="btn btn-sm btn-default" style="padding: 10px 20px;"><i class="fa fa-print"></i>Bayar Pesanan
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
