@extends('backend.admin-master')
@section('content')

<div class="container-full">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Stok Produk
                            <span class="badge badge-pill badge-primary">{{ count($products) }}</span>
                        </h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Gambar</th>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Kuantitas</th>
                                        <th>Diskon</th>
                                        <th>Status</th>
                                </thead>
                                <tbody>
                                    @foreach ($products as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1  }}</td>
                                        <td>
                                            <img src="{{ asset($item->product_thumbnail) }}" style="width: 60px; height: 50px" alt="">
                                        </td>
                                        <td>{{ $item->product_name }}</td>
                                        <td>Rp {{ number_format($item->product_price,0, '', '.') }}</td>
                                        <td>{{ $item->product_qty }} pcs</td>
                                        <td>
                                            @if($item->product_discount == NULL)
                                            <span class="badge badge-pill badge-danger">Tidak ada diskon</span>
                                            @else
                                            @php
                                            $amount = $item->product_price - $item->product_discount;
                                            $discount = ($amount/$item->product_price) * 100;    
                                            @endphp
                                            <span class="badge badge-pill badge-danger">{{ round($discount) }} %</span>
                                            @endif

                                            <td>
                                                @if($item->status == 1)
                                            <span class="badge badge-pill badge-success">Aktif</span>
                                            @else
                                            <span class="badge badge-pill badge-danger">Nonaktif</span>
                                            </td>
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
    </section>
</div>

@endsection
