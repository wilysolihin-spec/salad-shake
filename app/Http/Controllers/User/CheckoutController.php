<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\District;
use App\Models\Province;
use App\Models\City;
use App\Models\Product;
// use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    // function untuk menampilkan halaman chekoiut
    public function CheckoutCreate()
    {
        Session::put('checkout_active', true);

        // $response = Http::withHeaders([
        //     'key' => config('services.rajaongkir.key')
        // ])->get('https://rajaongkir.komerce.id/api/v1/destination/domestic-destination', [
        //     'search' => 'jakarta',
        //     'limit' => 20,
        //     'offset' => 0
        // ]);

        // dd($response->json());

        $id_user = Auth::id();
        $carts = Cart::where('id_user', $id_user)->with('product')->get()->map(function ($cart) {
            $cart->cartSubtotal = $cart->price * $cart->qty;
            $cart->beratproduk = $cart->product->product_weight * $cart->qty;
            return $cart;
        });

        $cartQty = $carts->sum('qty');
        $beratproduk = $carts->sum('beratproduk');
        $cartSubtotal = $carts->sum('cartSubtotal');

        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $discountAmount = ($coupon['coupon_discount'] / 100) * $cartSubtotal;
            $totalAfterDiscount = $cartSubtotal - $discountAmount;
        } else {
            $discountAmount = 0;
            $totalAfterDiscount = $cartSubtotal;
        }

        if ($carts->count() > 0) {
            return view('frontend.checkout-view', compact(
                'carts',
                'cartQty',
                'cartSubtotal',
                'discountAmount',
                'totalAfterDiscount',
                'beratproduk'
            ));
        } else {
            $notification = array(
                'message' => 'Belanja Minimal Satu Produk',
                'alert-type' => 'error'
            );

            return redirect()->back()->with($notification);
        }
    }

    public function SearchCity(Request $request)
    {
        $search = $request->input('search');
        if (!$search) return response()->json([]);

        $response = Http::withHeaders([
            'key' => config('services.rajaongkir.key')
        ])->get('https://rajaongkir.komerce.id/api/v1/destination/domestic-destination', [
            'search' => $search,
        ]);

        if (!$response->successful()) {
            return response()->json([
                'error' => 'Gagal mengambil data dari API RajaOngkir.',
                'status' => $response->status(),
                'body' => $response->body()
            ], 500);
        }

        $data = $response['data'] ?? [];

        $result = collect($data)->map(function ($item) {
            return [
                'id' => $item['id'],
                'label' => $item['label'],
                'province_name' => $item['province_name'],
                'city_name' => $item['city_name'],
                'district_name' => $item['district_name'],
                'subdistrict_name' => $item['subdistrict_name'],
                'zip_code' => $item['zip_code'],
            ];
        });

        return response()->json($result);
    }

    public function CheckoutStore(Request $request)
    {
        Session::put('checkout_active', true);

        $id_user = Auth::id();
        $carts = Cart::where('id_user', $id_user)->with('product')->get();

        $data = array();
        $data['shipping_name'] = $request->shipping_name;
        $data['shipping_email'] = $request->shipping_email;
        $data['shipping_phone'] = $request->shipping_phone;
        $data['post_code'] = $request->post_code;
        $data['province_id'] = $request->province_id;
        $data['city_name'] = $request->city_name;
        $data['destination'] = $request->destination;
        $data['weight'] = $request->weight;
        $data['addres'] = $request->addres;

        $id_user = Auth::id();

        $cartItem = Cart::where('id_user', $id_user)->get();

        // hitung diskon di halaman pas mau order
        $cartQty = $cartItem->sum('qty');
        $beratproduk = $cartItem->sum('beratproduk');
        $cartSubtotal = $cartItem->sum('cartSubtotal'); // Total keseluruhan subtotal

        // Memeriksa apakah ada kupon yang aktif di sesi
        $coupon = Session::has('coupon') ? Session::get('coupon') : null;

        // Inisialisasi variabel diskon
        $discountAmount = 0;
        $totalAfterDiscount = 0;

        // Jika kupon ada, hitung diskon
        if ($coupon) {
            $discountAmount = ($coupon['coupon_discount'] / 100) * $cartSubtotal; // Menghitung jumlah diskon
            $totalAfterDiscount = $cartSubtotal - $discountAmount; // Total setelah diskon
        } else {
            $totalAfterDiscount = $cartSubtotal; // Jika tidak ada kupon, total setelah diskon = subtotal
        }


        $total = 0;

        foreach ($cartItem as $item) {
            $subtotal = $item->price * $item->qty;
            $total += $subtotal;
        }
        $cartTotal = $total;

        $apiKey = config('services.rajaongkir.key');

        // dd([
        //     'origin' => 30,
        //     'destination' => $request->destination,
        //     'weight' => $request->weight,
        //     'courier' => $request->courier
        // ]);

        // 19337 diambil dr id kota jambi dari rajaongkir

        $response = Http::withHeaders([
            'key' => $apiKey
        ])->asForm()->post('https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
            'origin' => 19337,
            'destination' => $request->destination,
            'weight' => $request->weight,
            'courier' => $request->courier
        ]);

        // dd($response->json());

        $ongkir = $response['data'];





        // jika metode bayar yg dipilih stripe/tf
        if ($request->payment_method == 'stripe') {
            // hampilkan halaman stripe dan parsing data carttotal
            return view('frontend.payments.stripe-view', ['ongkir' => $ongkir], compact('data', 'cartTotal', 'totalAfterDiscount', 'carts'));

            // jika pembayaran cash jalankan perintah
        } elseif ($request->payment_method == 'cash') {
            // tampikn halaman cash
            return view('frontend.payments.cod-view', ['ongkir' => $ongkir], compact('data', 'cartTotal', 'totalAfterDiscount', 'carts'));
        } elseif ($request->payment_method == 'manual.bri') {
            // tampilan halaman manusal
            return view('frontend.payments.manual-view', ['ongkir' => $ongkir], compact('data', 'cartTotal', 'totalAfterDiscount', 'carts'));
        }

    }


}
