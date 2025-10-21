<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use DateTime;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //function untuk menampilkan halaman report
    public function ReportView(){
        return view('backend.reports.report-view');
    }

    // functon untuk proses mencari report berdasarkan tanggal
    public function ReportByDate(Request $request){
        // return $request->all();
        $date = new DateTime($request->date);
        $formatDate = $date->format('d F Y');
        // return $formatDate;
        $orders = Order::where('order_date', $formatDate)->latest()->get();
        return view('backend.reports.report-show', compact('orders'));
    }

    // proses untuk pencarian berdasarkan bulan
    public function ReportByMonth(Request $request){
         // return $request->all();
        $orders = Order::where('order_month', $request->month)->where('order_year', $request->year_name)->latest()->get();
        return view('backend.reports.report-show', compact('orders'));
    }

    public function ReportByYear(Request $request){
        $orders = Order::where('order_year', $request->year)->latest()->get();
        return view('backend.reports.report-show', compact('orders'));
    }

    public function CetakLaporan(Request $request)
    {
        $orders = collect(); // Kosongkan awalnya
        $judul = '';

        if ($request->has('date')) {
            $date = new \DateTime($request->date);
            $formatDate = $date->format('d F Y');
            $orders = Order::with(['orderItem.product'])
                ->where('order_date', $formatDate)
                ->latest()->get();
            $judul = 'Laporan Pesanan Tanggal: ' . $formatDate;

        } elseif ($request->has('month') && $request->has('year_name')) {
            $orders = Order::with(['orderItem.product'])
                ->where('order_month', $request->month)
                ->where('order_year', $request->year_name)
                ->latest()->get();
            $judul = 'Laporan Pesanan Bulan: ' . $request->month . ' Tahun: ' . $request->year_name;

        } elseif ($request->has('year')) {
            $orders = Order::with(['orderItem.product'])
                ->where('order_year', $request->year)
                ->latest()->get();
            $judul = 'Laporan Pesanan Tahun: ' . $request->year;
        }

        return view('backend.reports.cetak-laporan', compact('orders', 'judul'));
    }


}
