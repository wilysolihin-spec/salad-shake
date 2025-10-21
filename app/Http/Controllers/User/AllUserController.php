<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
// use PDF;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class AllUserController extends Controller
{
    //functionuntuk menampilkan halaman transasi di order
    public function MyOrders()
    {
        $orders =   Order::where('user_id', Auth::id())->orderBy('id', 'desc')->get();
        return view('frontend.user.order-view', compact('orders'));
    }

    // menampilkan halaman detail transaksi
    public function OrderDetails($order_id)
    {
        
        $orders = Order::with('province', 'city', 'district', 'user',)->where('id', $order_id)->where('user_id', Auth::id())->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'desc')->get();



        return view('frontend.user.order-details', compact('orders', 'orderItem'));
    }

    public function PayOrderDetails($order_id)
    {
        // dd($order_id);
        $orders = Order::with('province', 'city', 'district', 'user',)->where('id', $order_id)->where('user_id', Auth::id())->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'desc')->get();

        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orders->id . '-' . uniqid(), // Gunakan $order_id dari database
                'gross_amount' => $orders->amount, // Total dari pesanan
            ],
            'customer_details' => [
                'first_name' => $orders->user->name,
                'last_name' => '', // Bisa ditambahkan jika diperlukan
                'email' => $orders->user->email,
                'phone' => $orders->user->phone,
            ],
        ];

        // dd($params);

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        // dd($snapToken);

        return view('frontend.user.pay-order-details', compact('orders', 'orderItem', 'snapToken'));
    }

    public function viewPembayaran(){
        $orders = Order::where('user_id', Auth::id())->where('statuspes', '=', 'Unpaid')->orderBy('id', 'desc')->get();

        return view('frontend.user.view-pembayaran', compact('orders'));
    }



    // function untuk mendownload pdf
    public function InvoiceDownload($order_id)
    {
        $order = Order::with('user')->where('id', $order_id)->where('user_id', Auth::id())->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'desc')->get();
       

        $pdf = PDF::loadView('frontend.user.order-invoice', compact('order', 'orderItem'))->setPaper('a4')->setOptions([
            'tempDir' => public_path(),
            'chroot' => public_path(),
        ]);

        return $pdf->download('invoice.pdf');
    }

    public function CancelOrder(Request $request, $order_id)
    {

        $order = Order::findOrFail($order_id);

        // Validasi sederhana
        $request->validate([
            'cancel_reason' => 'required|string',
            'bukti_pengembalian' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buktiPath = $order->bukti_pengembalian;
        if ($request->hasFile('bukti_pengembalian')) {
            $file = $request->file('bukti_pengembalian');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/bukti_pembatalan/'), $filename);
            $buktiPath = 'upload/bukti_pembatalan/' . $filename;
        }

        $order->update([
            'cancel_date'        => Carbon::now()->format('d F Y'),
            'cancel_reason'      => $request->cancel_reason,
            'cancel_order'       => 1,
            'bukti_pengembalian' => $buktiPath,
        ]);

        $notification = array(
            'message' => 'Permintaan Pembatalan Berhasil Dikirim',
            'alert-type' => 'success'
        );

        return redirect()->route('my.orders')->with($notification);
    }

    // function untukmenampilkanhalaman batal pesnan
    public function CancelOrderList()
    {
        $orders = Order::where('user_id', Auth::id())->where('cancel_reason', '!=', NULL)->orderBy('id', 'DESC')->get();
        return view('frontend.user.cancel-order-view', compact('orders'));
    }

    // function untuk proses pengembalian
    public function ReturnOrder(Request $request, $order_id)
    {

        // return $request;
        $order = Order::findOrFail($order_id);

        // Validasi sederhana
        $request->validate([
            'return_reason' => 'required|string',
            'bukti_pengembalian' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buktiPath = $order->bukti_pengembalian;
        if ($request->hasFile('bukti_pengembalian')) {
            $file = $request->file('bukti_pengembalian');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/bukti_pembatalan/'), $filename);
            $buktiPath = 'upload/bukti_pembatalan/' . $filename;
        }

        $order->update([
            'return_date'        => Carbon::now()->format('d F Y'),
            'return_reason'      => $request->return_reason,
            'return_order'       => 1,
            'bukti_pengembalian' => $buktiPath,
        ]);

        $notification = array(
            'message' => 'Permintaan Pengembalian Berhasil Dikirim',
            'alert-type' => 'success'
        );

        return redirect()->route('my.orders')->with($notification);
    }

    // function untuk mencari order traking berdasarkan nomber invoice
    public function OrderTracking(Request $request){
        $invoice = $request->invoice_number;
        $track = Order::where('invoice_number', $invoice)->first();
        if($track){
            // echo "<pref>";
            // print_r($track);
            return view('frontend.tracking', compact('track'));
        }else{
            $notification = array(
                'message' => 'Kode Invoice Tidak Benar',
                'alert-type' => 'error'
            );
    
            return redirect()->back()->with($notification);
        }
    }

    // function untuk menampilkan halaman pengembalian di user
    public function ReturnOrderList(){
        $orders = Order::where('user_id',Auth::id())->where('return_reason', '!=', NULL)->orderBy('id', 'desc')->get();
        return view('frontend.user.return-order-view', compact('orders'));
    }

   
}
