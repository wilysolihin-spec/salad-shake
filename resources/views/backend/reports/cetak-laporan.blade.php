<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
        }
        .header-container {
            display: flex;
            margin-bottom: 20px;
            align-items: center;
        }
        .logo {
            width: 150px;
            height: 150px;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .header-text {
            flex: 1;
            text-align: center;
        }
        .header-text h5 {
            font-size: large;
            font-weight: bold;
            margin: 0;
            line-height: 1.2;
        }
        .alamat {
            text-align: center;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .header-line {
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
        }
        .judul-laporan {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
            text-decoration: underline;
            font-size: 16px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        .table th {
            text-align: center;
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .ttd {
            float: right;
            text-align: center;
            margin-top: 30px;
            width: 300px;
        }
        .ttd p {
            margin: 0;
        }
        .ttd-space {
            height: 60px;
        }
        .container {
            width: 29.7cm;
            height: 21cm;
            margin: 0 auto;
            padding: 1cm;
        }
        @page {
            size: landscape;
            margin: 0;
        }
        @media print {
            body {
                width: 29.7cm;
                height: 21cm;
            }
            .container {
                width: 100%;
                height: 100%;
                padding: 1cm;
            }
            .table th {
                background-color: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

@php
    $setting = App\Models\SiteSetting::find(1);
@endphp
<body onload="window.print()">
    <div class="container">
        <div class="header-container">
            <div class="logo">
                <img src="{{ asset($setting->logo) }}" alt="logo">
            </div>
            <div class="header-text">
                <h5>{{ $setting->company_name }}</h5>
                <h5>DEVISI E-COMMERCE</h5>
                <div class="alamat">
                    Alamat : {{ $setting->company_address }}<br>
                    Email : {{ $setting->email }} | WhatsApp : {{ $setting->phone_one }}
                </div>
            </div>
        </div>

        <div class="header-line"></div>

        <div class="judul-laporan">
            <strong>{{ $judul }}</strong>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Gambar</th>
                    <th>Invoice</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total Bayar</th>
                    <th>Metode Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach ($orders as $order)
                    @foreach ($order->orderItem as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $order->order_date }}</td>
                            <td>
                                 <img src="{{ asset($item->product->product_thumbnail) }}" alt="gambar" width="50" height="50">
                            </td>
                            <td>{{ $order->invoice_number }}</td>
                            <td>{{ $item->product->product_name ?? '-' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                            <td>{{ $order->payment_method }}</td>
                            <td>{{ $order->shipping_status }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        <div class="ttd">
            <p><strong>Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</strong></p>
            <p><strong>Mengetahui</strong></p>
            <p><strong>Owner</strong></p>
            <div class="ttd-space"></div>
            <p><strong>{{ $setting->company_name }}</strong></p>
        </div>
    </div>
</body>
</html>
