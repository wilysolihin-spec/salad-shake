@extends('backend.admin-master')

@section('content')

@php
use Carbon\Carbon;
$todayFormatted = Carbon::today()->format('d F Y');

// penjualan bulan ini
$month = date('F');
$month = App\Models\Order::where('order_month', $month)->sum('amount');

// penjualan tahun ini
$year = date('Y');
$year = App\Models\Order::where('order_year', $year)->sum('amount');

// penjualan hari ini
$today = App\Models\Order::where('order_date', $todayFormatted)->sum('amount');

// semua pesanan masuk
$pending = App\Models\Order::where('shipping_status', 'pending')->get();

// pesanan hari ini masuk
$todayTotal = App\Models\Order::where('order_date', $todayFormatted)->count();
@endphp

<div class="container-full">
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <!-- Penjualan Bulan Ini -->
            <div class="col-xl-4 col-6">
                <div class="box overflow-hidden pull-up">
                    <div class="box-body">
                        <div class="icon bg-warning-light rounded w-60 h-60">
                            <i class="text-warning mr-0 font-size-24 fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <p class="text-mute mt-20 mb-0 font-size-16">
                                <i class="fas fa-chart-line mr-2"></i>Penjualan Bulan Ini
                            </p>
                            <h3 class="text-white mb-0 font-weight-500">
                                <i class="fas fa-rupiah-sign mr-2"></i>Rp{{ number_format($month,0,'','.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penjualan Tahun Ini -->
            <div class="col-xl-4 col-6">
                <div class="box overflow-hidden pull-up">
                    <div class="box-body">
                        <div class="icon bg-success-light rounded w-60 h-60">
                            <i class="text-success mr-0 font-size-24 fas fa-chart-bar"></i>
                        </div>
                        <div>
                            <p class="text-mute mt-20 mb-0 font-size-16">
                                <i class="fas fa-trophy mr-2"></i>Penjualan Tahun Ini
                            </p>
                            <h3 class="text-white mb-0 font-weight-500">
                                <i class="fas fa-rupiah-sign mr-2"></i>Rp{{ number_format($year, 0,'','.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penjualan Hari Ini -->
            <div class="col-xl-4 col-6">
                <div class="box overflow-hidden pull-up">
                    <div class="box-body">
                        <div class="icon bg-primary-light rounded w-60 h-60">
                            <i class="text-primary mr-0 font-size-24 fas fa-coins"></i>
                        </div>
                        <div>
                            <p class="text-mute mt-20 mb-0 font-size-16">
                                <i class="fas fa-clock mr-2"></i>Penjualan Hari Ini
                            </p>
                            <h3 class="text-white mb-0 font-weight-500">
                                <i class="fas fa-rupiah-sign mr-2"></i>Rp{{ number_format($today, 0,'','.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pesanan Masuk -->
            <div class="col-xl-4 col-6">
                <div class="box overflow-hidden pull-up">
                    <div class="box-body">
                        <div class="icon bg-danger-light rounded w-60 h-60">
                            <i class="text-danger mr-0 font-size-24 fas fa-bell"></i>
                        </div>
                        <div>
                            <a href="{{ route('pending.orders') }}" class="text-decoration-none">
                                <p class="text-mute mt-20 mb-0 font-size-16">
                                    <i class="fas fa-shopping-cart mr-2"></i>Pesanan Masuk
                                </p>
                                <h3 class="text-white mb-0 font-weight-500">
                                    <i class="fas fa-box mr-2"></i>{{ count($pending) }}
                                </h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pesanan Hari Ini -->
            <div class="col-xl-4 col-6">
                <div class="box overflow-hidden pull-up">
                    <div class="box-body">
                        <div class="icon bg-info-light rounded w-60 h-60">
                            <i class="text-info mr-0 font-size-24 fas fa-shipping-fast"></i>
                        </div>
                        <div>
                            <a href="{{ route('pending.orders') }}" class="text-decoration-none">
                                <p class="text-mute mt-20 mb-0 font-size-16">
                                    <i class="fas fa-calendar-day mr-2"></i>Pesanan Hari Ini
                                </p>
                                <h3 class="text-white mb-0 font-weight-500">
                                    <i class="fas fa-list-ol mr-2"></i>{{ $todayTotal }}
                                </h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="col-xl-4 col-6">
                <div class="box overflow-hidden pull-up">
                    <div class="box-body">
                        <div class="icon bg-purple-light rounded w-60 h-60">
                            <i class="text-purple mr-0 font-size-24 fas fa-chart-pie"></i>
                        </div>
                        <div>
                            <p class="text-mute mt-20 mb-0 font-size-16">
                                <i class="fas fa-analytics mr-2"></i>Total Statistik
                            </p>
                            <h3 class="text-white mb-0 font-weight-500">
                                <i class="fas fa-eye mr-2"></i>Dashboard
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Pesanan -->
            <div class="col-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title align-items-start flex-column">
                            <i class="fas fa-list-alt mr-2 text-primary"></i>
                            Semua Pesanan Baru
                            <span class="badge badge-warning ml-2">{{ count($pending) }}</span>
                        </h4>
                        <div class="box-tools pull-right">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-refresh mr-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-hover no-border">
                                <thead>
                                    <tr class="text-uppercase bg-lightest">
                                        <th style="min-width: 150px">
                                            <span class="text-white">
                                                <i class="fas fa-calendar mr-2"></i>Tanggal
                                            </span>
                                        </th>
                                        <th style="min-width: 100px">
                                            <span class="text-fade">
                                                <i class="fas fa-file-invoice mr-2"></i>Invoice
                                            </span>
                                        </th>
                                        <th style="min-width: 200px">
                                            <span class="text-fade">
                                                <i class="fas fa-truck mr-2"></i>Jenis Pengiriman
                                            </span>
                                        </th>
                                        <th style="min-width: 100px">
                                            <span class="text-fade">
                                                <i class="fas fa-money-bill-wave mr-2"></i>Ongkos Pengiriman
                                            </span>
                                        </th>
                                        <th style="min-width: 100px">
                                            <span class="text-fade">
                                                <i class="fas fa-calculator mr-2"></i>Total Bayar
                                            </span>
                                        </th>
                                        <th style="min-width: 160px">
                                            <span class="text-fade">
                                                <i class="fas fa-credit-card mr-2"></i>Metode Pembayaran
                                            </span>
                                        </th>
                                        <th style="min-width: 110px">
                                            <span class="text-fade">
                                                <i class="fas fa-info-circle mr-2"></i>Status
                                            </span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $orders = App\Models\Order::where('shipping_status', 'pending')->orderBy('id', 'desc')->get();
                                    @endphp

                                    @foreach ($orders as $order)
                                    <tr class="hover-highlight">
                                        <td class="pl-0 py-8">
                                            <span class="text-white font-weight-600 d-block font-size-16">
                                                <i class="fas fa-calendar-alt mr-2 text-primary"></i>
                                                {{ $order->order_date }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-white font-weight-600 d-block font-size-16">
                                                <i class="fas fa-hashtag mr-2 text-info"></i>
                                                {{ $order->invoice_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-white font-weight-600 d-block font-size-16">
                                                <i class="fas fa-shipping-fast mr-2 text-success"></i>
                                                {{ $order->courier }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-white font-weight-600 d-block font-size-16">
                                                <i class="fas fa-coins mr-2 text-warning"></i>
                                                {{ $order->ongkir }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-fade font-weight-600 d-block font-size-16">
                                                <i class="fas fa-rupiah-sign mr-2 text-success"></i>
                                                Rp{{ number_format($order->amount, 0,'','.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-white font-weight-600 d-block font-size-16">
                                                <i class="fas fa-wallet mr-2 text-info"></i>
                                                {{ $order->payment_method }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary-light badge-lg">
                                                <i class="fas fa-clock mr-2"></i>
                                                {{ $order->shipping_status }}
                                            </span>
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
    </section>
    <!-- /.content -->
</div>

<!-- Custom CSS untuk Enhancement -->
<style>
.hover-highlight:hover {
    background-color: rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
}

.box {
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.box:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
}

.icon {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.icon:hover {
    transform: scale(1.1);
}

.badge {
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.text-purple {
    color: #6f42c1 !important;
}

.bg-purple-light {
    background-color: rgba(111, 66, 193, 0.1) !important;
}

.btn-sm {
    border-radius: 20px;
    padding: 5px 15px;
}

.box-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding-bottom: 15px;
}

.table th {
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}

.table td {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}
</style>

@endsection
