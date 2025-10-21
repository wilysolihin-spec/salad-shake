<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    //method unntuk menampilkan halaman transaksi yg ditunda
    public function PendingOrders()
    {
        $orders = Order::where('shipping_status', 'pending')->orderBy('id', 'desc')->get();
        return view('backend.orders.pending-orders', compact('orders'));
    }

    // method ntuk menampilkan halaman lihat detail transaksi yang ditunda
    public function PendingOrdersDetails($order_id)
    {
        $apiKey = config('services.rajaongkir.key');

        $order = Order::with('province', 'city', 'user')->where('id', $order_id)->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'desc')->get();

        
        return view('backend.orders.pending-orders-details', compact('order', 'orderItem'));
    }

    // method untuk proses menampilkan konfirmassi pesanan
    public function ConfirmedOrders()
    {
        $orders = Order::where('shipping_status', 'di konfirmasi')->orderBy('id', 'desc')->get();
        return view('backend.orders.confirmed-orders', compact('orders'));
    }

    // function untuk pesanan aga bisa dikemass
    public function PendingToConfirm($order_id)
    {
        Order::findOrFail($order_id)->update(['shipping_status' => 'Dikemas']);

        $notif = array(
            'message' => 'Pesanan Berhasil Di Kemas',
            'alert-type' => 'success'
        );

        return redirect()->route('pending.orders')->with($notif);
    }

    // function utuk menampilkan halaman picked proses pesanan
    public function PickedOrders()
    {
        $orders = Order::where('shipping_status', 'Dikemas')->orderBy('id', 'desc')->get();
        return view('backend.orders.picked-orders', compact('orders'));
    }

    // function untuk proses pesanan agar bisa di kemas
    public function ConfirmToPicked($order_id)
    {
        Order::findOrFail($order_id)->update(['shipping_status' => 'Dikemas']);

        $notif = array(
            'message' => 'Pesanan Berhasil DiKemas',
            'alert-type' => 'success'
        );

        return redirect()->route('picked.orders')->with($notif);
    }

    // proses untuk menampilkan halaman pesanan dikirim
    public function ShippedOrders()
    {
        $orders = Order::where('shipping_status', 'Dikirim')->orderBy('id', 'desc')->get();
        return view('backend.orders.shipped-orders', compact('orders'));
    }

    public function PickedToShipped($order_id)
    {
        Order::findOrFail($order_id)->update(['shipping_status' => 'Dikirim']);

        $notif = array(
            'message' => 'Pesanan Berhasil DiKirim',
            'alert-type' => 'success'
        );

        return redirect()->route('picked.orders')->with($notif);
    }

    // function untuk menampilkan halaman pesanan dalam perjalanan
    public function OtwOrders()
    {
        $orders = Order::where('shipping_status', 'Dalam Perjalanan')->orderBy('id', 'desc')->get();
        return view('backend.orders.otw-orders', compact('orders'));
    }

    // function untuk proses pesanan dikirim di jalan
    public function ShippedOtw($order_id)
    {
        Order::findOrFail($order_id)->update(['shipping_status' => 'Dalam Perjalanan']);

        $notif = array(
            'message' => 'Pesanan Berhasil Dalam Perjalanan',
            'alert-type' => 'success'
        );

        return redirect()->route('shipped.orders')->with($notif);
    }

    // function untukmenamilkan halaman selesai
    public function DeliveredOrders()
    {
        $orders = Order::where('shipping_status', 'Selesai')->orderBy('id', 'desc')->get();
        return view('backend.orders.delivered-orders', compact('orders'));
    }

    // function untuk proses pesanan selesai
    public function OtwToDelivered($order_id)
    {
        

        Order::findOrFail($order_id)->update(['shipping_status' => 'Selesai']);
        $notif = array(
            'message' => 'Pesanan Berhasil Dalam Perjalanan',
            'alert-type' => 'success'
        );

        return redirect()->route('otw.orders')->with($notif);
    }

    // function untuk menamppikan halaman pembatalan pesanan
    public function CancelRequest()
    {
        $orders = Order::where('cancel_order', 1)->orderBy('id', 'desc')->get();
        return view('backend.orders.cancel-request', compact('orders'));
    }

    // functionuntuk proses agar pesanan bisa di konfirmasi batl/tidak oleh admin
    public function CancelRequestApprove($order_id)
    {
        // $orders = Order::where('id', $order_id)->update(['cancel_order' => 2]);

        $order = Order::with('orderItem')->findOrFail($order_id);

        // balikin stok produk
        foreach ($order->orderItem as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->product_qty += $item->qty;
                $product->save();
            }
        }

        // update status pembatalan
        $order->update([
            'cancel_order' => 2,
            'shipping_status' => 'batal'
        ]);

        $notif = array(
            'message' => 'Pembatalan Berhasil Dikonfirmasi',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notif);
    }

    // function untuk menampilkan halaman konfirmasi pembatalan
    public function CancelAllRequest()
    {
        $orders = Order::where('cancel_order', 2)->orderBy('id', 'desc')->get();
        return view('backend.orders.cancel-all-request', compact('orders'));
    }

    // function untuk menampilkan pengembalian masuk
    public function ReturnRequest(){
        $orders = Order::where('return_order', 1)->orderBy('id', 'desc')->get();
        return view('backend.orders.return-request', compact('orders'));
    }

    // function untuk proses pengembalian
    public function ReturnRequestApprove($order_id){
        Order::where('id', $order_id)->update([
            'return_order' => 2,
            'shipping_status' => 'dikembalikan'
        ]);
        $notif = array(
            'message' => 'Pengembalian berhasil dikonfirmasi',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notif);
    }

    // function untuk menampilkan halaman data pengembalian
    public function ReturnAllRequest(){
        $orders = Order::where('return_order', 2)->orderBy('id', 'desc')->get();
        return view('backend.orders.return-all-request', compact('orders'));
    }


    // function untuk mendownload pdf
    public function InvoiceDownloadAdmin($order_id)
    {
        $apiKey = config('services.rajaongkir.key');
        $order = Order::with('user')->where('id', $order_id)->first();
        $orderItem = OrderItem::with('product')->where('order_id', $order_id)->orderBy('id', 'desc')->get();
        

        $pdf = PDF::loadView('frontend.user.order-invoice', compact('order', 'orderItem'))->setPaper('a4')->setOptions([
            'tempDir' => public_path(),
            'chroot' => public_path(),
        ]);

        return $pdf->download('invoice.pdf');
    }
}
