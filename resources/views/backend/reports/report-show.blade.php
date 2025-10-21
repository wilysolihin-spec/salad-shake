@extends('backend.admin-master')
@section('content')

<div class="container-full">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        @php
                            $printParams = request()->only(['date', 'month', 'year_name', 'year']);
                        @endphp

                        <h3 class="box-title">
                            Laporan Pesanan
                            <a href="{{ route('cetak.laporan', $printParams) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fa fa-print"></i> Cetak
                            </a>
                        </h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Tanggal</th>
                                        <th>Invoice</th>
                                        <th>Total Bayar</th>
                                        <th>Metode Bayar</th>
                                        <th>Status</th>
                                        <th width="15%">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1  }}</td>
                                        <td>{{ $item->order_date }}</td>
                                        <td>{{ $item->invoice_number }}</td>
                                        <td>Rp {{ number_format($item->amount, 0, '', '.') }}</td>
                                        <td>{{ $item->payment_method }}</td>
                                        <td>
                                            <span class="badge badge-pill badge-primary">{{ $item->shipping_status }}</span>
                                        </td>
                                        <td width="15%">
                                            <a href="{{ route('pending.order.details', $item->id) }}" class="btn btn-info" title="lihat transaksi"><i class="fa fa-eye"></i>
                                            </a>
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
</div>

@endsection
