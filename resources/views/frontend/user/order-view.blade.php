@extends('frontend.main-master')
@section('content')

<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class='active'>Data Transaksi</li>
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
                        <table class="table table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="15%"><i class="fa fa-shopping-bag"></i> Tanggal Belanja</th>
                                    <th width="10%">No. Invoice</th>
                                    <th width="10%">Metode Pembayaran</th>
                                    <th width="10%">Total</th>
                                    <th width="20%">Status Pengiriman</th>
                                    <th width="15%">Status Pembayaran</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                <tr class="align-middle">
                                    <td>{{ $order->order_date }}</td>
                                    <td>{{ $order->invoice_number }}</td>
                                    <td>{{ $order->payment_method }}</td>
                                    <td><strong>Rp{{ number_format($order->amount, 2, ',', '.') }}</strong></td>
                                    
                                    <td>
                                        @switch($order->shipping_status)
                                            @case('pending')
                                                <span class="badge" style="background: #800080; padding: 8px 12px;">Ditunda</span>
                                                @break
                                            @case('Di Konfirmasi')
                                                <span class="badge" style="background: #0000ff; padding: 8px 12px;">DiKonfirmasi</span>
                                                @break
                                            @case('Dikemas')
                                                <span class="badge" style="background: #ffa500; padding: 8px 12px;">Dikemas</span>
                                                @break
                                            @case('Dikirim')
                                                <span class="badge" style="background: #808000; padding: 8px 12px;">Dalam Pengiriman</span>
                                                @break
                                            @case('Dalam Perjalanan')
                                                <span class="badge" style="background: #0000ff; padding: 8px 12px;">Dalam Perjalanan</span>
                                                @break
                                            @case('Selesai')
                                                <span class="badge" style="background: #008000; padding: 8px 12px;">Selesai</span>
                                                @break
                                        @endswitch
                                        
                                        @if($order->cancel_order == 1)
                                        <div class="mt-2">
                                            <span class="badge" style="background: red; padding: 8px 12px;">Permintaan Pembatalan</span>
                                        </div>
                                        @endif

                                        @if($order->cancel_order == 2)
                                        <div class="mt-2">
                                            <span class="badge" style="background: red; padding: 8px 12px;">Pesanan Dibatalkan</span>
                                        </div>
                                        @endif
                                        
                                        @if($order->return_order == 1)
                                        <div class="mt-2">
                                            <span class="badge" style="background: red; padding: 8px 12px;">Permintaan Pengembalian</span>
                                        </div>
                                        @endif
                                        
                                        @if($order->return_order == 2)
                                        <div class="mt-2">
                                            <span class="badge" style="background: red; padding: 8px 12px;">Pesanan Dikembalikan</span>
                                        </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($order->statuspes == 'Unpaid')
                                        <span class="badge" style="background: red; padding: 8px 12px;">Belum Bayar</span>
                                        @elseif($order->statuspes == 'Paid')
                                        <span class="badge" style="background: #0000ff; padding: 8px 12px;">Lunas</span>
                                        @elseif($order->statuspes == NULL)
                                        <span class="badge" style="background: #0000ff; padding: 8px 12px;">COD</span>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        @if($order->statuspes === 'Paid' || $order->payment_method === 'Cash On Delivery')
                                        <a href="{{ url('user/order-details/' . $order->id) }}" 
                                           class="btn btn-sm btn-primary" 
                                           style="padding: 8px 15px;">
                                            <i class="fa fa-eye"></i> Detail
                                        </a>
                                        @elseif($order->statuspes == 'Unpaid')
                                        <a href="{{ url('user/pay-order-details/' . $order->id) }}" 
                                           class="btn btn-sm btn-success" 
                                           style="padding: 8px 15px;">
                                            <i class="fa fa-credit-card"></i> Bayar
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection