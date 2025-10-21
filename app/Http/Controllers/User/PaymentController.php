<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\OrderMail;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
// use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\Facades\Image;
use Stripe\Invoice;

class PaymentController extends Controller
{

    // method untuk cod
    public function PaymentCash(Request $request)
    {
        Session::put('checkout_active', true);

        $id_user = Auth::id();
        $carts = Cart::where('id', $id_user)->with('product')->get();

        $carts = Cart::where('id_user', $id_user)->with('product')->get()->map(function ($cart) {
            $cart->cartSubtotal = $cart->price * $cart->qty; // Menambahkan subtotal per produk
            $cart->beratproduk = $cart->product->product_weight * $cart->qty;
            return $cart;
        });

        $cartSubtotal = $carts->sum('cartSubtotal'); // Total keseluruhan subtotal

        $ongkir = $request->ongkir;

        // Memeriksa apakah ada kupon yang aktif di sesi
        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $discountAmount = ($coupon['coupon_discount'] / 100) * $cartSubtotal; // Menghitung jumlah diskon
            $total_amount = $cartSubtotal + $ongkir - $discountAmount; // Total setelah diskon
        } else {
            $discountAmount = 0;
            $total_amount = $cartSubtotal + $ongkir;
        }

        // sintak inseert data ket tabelorder
        $order_id = Order::insertGetId([
            'user_id' => Auth::id(),
            'province_id' => $request->province_id,
            'city_id' => $request->city_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'poscode' => $request->poscode,
            'addres' => $request->addres,
            'courier' => $request->kurir,
            'ongkir' => $request->ongkir,
            'estimasi' => $request->estimasi,
            'weight' => $request->weight, 
            'service' => $request->service,  

            'payment_method' => 'Cash On Delivery',
            'amount' => $total_amount,

            'order_number' => mt_rand(10000000, 99999999),
            'invoice_number' => 'ESZ' . mt_rand(10000000, 99999999),
            'order_date' => Carbon::now()->format('d F Y'),
            'order_month' => Carbon::now()->format('F'),
            'order_year' => Carbon::now()->format('Y'),
            'shipping_status' => 'pending',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // insert data kke database order item
        // $carts = Cart::content();
        $idOrderProduk = [];

        foreach ($carts as $cart) {
            // Jika produk ini dipesan, masukkan ke dalam order item
            if ($cart->qty > 0) {
                OrderItem::insert([
                    'order_id' => $order_id,
                    'product_id' => $cart->id_product,
                    'color' => $cart->color,
                    'size' => $cart->size,
                    'qty' => $cart->qty,
                    'price' => $cart->price,
                    'created_at' => Carbon::now(),
                ]);

                // Tambahkan ID produk ke daftar produk yang dipesan
                $idOrderProduk[] = $cart->id_product;
            }
        }


        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        // hapus data yang dipesan dari keranjang
        Cart::where('id_user', $id_user)->whereIn('id_product', $idOrderProduk)->delete();


        // Mengupdate stok setelah pesanan dibuat
        foreach ($request->id_product as $key => $productId) {
            $product = Product::find($productId);
            if ($product) {
                $updatedQty = $product->product_qty - (int) $request->qty_barang[$key];
                $product->update(['product_qty' => $updatedQty]);
            }
        }


        // email notificaton
        $invoice = Order::findOrFail($order_id);
        $data = [
            'invoice_number' => $invoice->invoice_number,
            'amount' => $total_amount,
            'name' => $invoice->name,
            'email' => $invoice->email,
        ];

        Mail::to($request->email)->send(new OrderMail($data));

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        // Cart::destroy();

        $notification = array(
            'message' => 'Terima Kasih Pesanan Berhasil Dibuat !',
            'alert-type' => 'success',
        );

        return redirect()->route('dashboard')->with($notification);
    }


    // function pembayaran manual transfer midtrans
    public function PaymentManual(Request $request)
    {
        // dd($request->all());
        $id_user = Auth::id();
        $carts = Cart::where('id', $id_user)->with('product')->get();

        $carts = Cart::where('id_user', $id_user)->with('product')->get()->map(function ($cart) {
            $cart->cartSubtotal = $cart->price * $cart->qty; // Menambahkan subtotal per produk
            $cart->beratproduk = $cart->product->product_weight * $cart->qty;
            return $cart;
        });


        $cartSubtotal = $carts->sum('cartSubtotal');

        $ongkir = $request->ongkir;

        // Memeriksa apakah ada kupon yang aktif di sesi
        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $discountAmount = ($coupon['coupon_discount'] / 100) * $cartSubtotal; // Menghitung jumlah diskon
            $total_amount = $cartSubtotal + $ongkir - $discountAmount; // Total setelah diskon
        } else {
            $discountAmount = 0;
            $total_amount = $cartSubtotal + $ongkir;
        }


        // sintak inseert data ket tabelorder
        $order_id = Order::insertGetId([
            'user_id' => Auth::id(),
            'province_id' => $request->province_id,
            'city_id' => $request->city_id,
            
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'poscode' => $request->poscode,
            'addres' => $request->addres,
            'courier' => $request->kurir,
            'ongkir' => $request->ongkir,
            'estimasi' => $request->estimasi,
            'weight' => $request->weight,
            'service' => $request->service, 

            'payment_method' => 'Transfer',
            'statuspes' => 'Unpaid',
            'amount' => $total_amount,

            'order_number' => mt_rand(10000000, 99999999),
            'invoice_number' => 'ESZ' . mt_rand(10000000, 99999999),
            'order_date' => Carbon::now()->format('d F Y'),
            'order_month' => Carbon::now()->format('F'),
            'order_year' => Carbon::now()->format('Y'),
            'shipping_status' => 'pending',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // insert data kke database order item
        $idOrderProduk = [];

        foreach ($carts as $cart) {
            // Jika produk ini dipesan, masukkan ke dalam order item
            if ($cart->qty > 0) {
                OrderItem::insert([
                    'order_id' => $order_id,
                    'product_id' => $cart->id_product,
                    'color' => $cart->color,
                    'size' => $cart->size,
                    'qty' => $cart->qty,
                    'price' => $cart->price,
                    'created_at' => Carbon::now(),
                ]);

                // Tambahkan ID produk ke daftar produk yang dipesan
                $idOrderProduk[] = $cart->id_product;
            }
        }

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        // email notificaton
        $invoice = Order::findOrFail($order_id);
        $data = [
            'invoice_number' => $invoice->invoice_number,
            'amount' => $total_amount,
            'name' => $invoice->name,
            'email' => $invoice->email,
        ];

        Mail::to($request->email)->send(new OrderMail($data));

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        // hapus data yang dipesan dari keranjang
        Cart::where('id_user', $id_user)->whereIn('id_product', $idOrderProduk)->delete();


        // Mengupdate stok setelah pesanan dibuat
        foreach ($request->id_product as $key => $productId) {
            $product = Product::find($productId);
            if ($product) {
                $updatedQty = $product->product_qty - (int) $request->qty_barang[$key];
                $product->update(['product_qty' => $updatedQty]);
            }
        }

        $orders = Order::where('user_id', $id_user)->where('id', $order_id)->with('orderItem.product')->first();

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
                'order_id' => $orders->order_id . '-' . uniqid(), // Gunakan $order_id dari database
                'gross_amount' => $total_amount, // Total dari pesanan
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'last_name' => '', // Bisa ditambahkan jika diperlukan
                'email' => $request->email,
                'phone' => $request->phone,
            ],
        ];

        // dd($params);

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        // dd($snapToken);


        //SAMPLE REQUEST START HERE
        $notification = array(
            'message' => 'Pesanan Berhasil Dibuat,  Silahkan Lakukan Pembayaran!',
            'alert-type' => 'success',
        );

        // dd($order_id);

        return redirect()->route('pay.order', ['order_id' => $order_id])->with($notification);
    }


    public function callback(Request $request){
        $serverKey = config('midtrans.server_key');
        $hashed = hash('sha512', $request->order_id.$request->status_code.$request->gross_amount.$serverKey);
        if ($hashed == $request->signature_key) {
            if (($request->transaction_status == 'capture' && $request->payment_type == 'credit_card' && $request->fraud_status == 'accept') or $request->transaction_status == 'settlement') {
                $order = Order::find($request->order_id);
                $order->update(['statuspes' => 'Paid']);
            }
        }
    }

}
