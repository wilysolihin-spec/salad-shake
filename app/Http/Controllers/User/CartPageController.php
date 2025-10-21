<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
// use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Session;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CartPageController extends Controller
{
    //menampilkan halaman keranjang 
    public function MyCart(){
        return view('frontend.mycart-view');
    }


    public function GetCartProduct()
{
    $id_user = Auth::id();
    
    // Ambil semua data keranjang untuk user
    $carts = Cart::where('id_user', $id_user)->with('product')->get();

    $carts = $carts->map(function($cart) {
        // Cek apakah stok produk ada lebih dari 0
        if ($cart->product->product_qty > 0) {
            // Jika stok masih ada, hitung subtotal
            $cart->cartSubtotal = $cart->price * $cart->qty;
        } else {
            // Jika stok habis, set cartSubtotal menjadi 0 dan qty menjadi 0
            $cart->cartSubtotal = 0;
            $cart->qty = 0;
            // Opsional: Hapus produk dari keranjang jika stoknya 0
            $cart->delete();  // Menghapus produk dari keranjang
        }
        return $cart;
    });

    // Hitung total kuantitas dan subtotal hanya untuk produk yang qty lebih dari 0
    $cartQty = $carts->where('qty', '>', 0)->sum('qty');
    $cartSubtotal = $carts->where('qty', '>', 0)->sum('cartSubtotal');

    return response()->json([
        'carts' => $carts,
        'cartQty' => $cartQty,
        'cartSubtotal' => round($cartSubtotal),
    ]);
}

    

    public function RemoveCartProduct($rowId){
        // Cart::remove($rowId);
        $cartdelete = Cart::where('id', $rowId)->where('id_user', Auth::id())->first();
        if($cartdelete){
            $cartdelete->delete();
            return response()->json(['success' => 'Produk dihapus dari keranjang']);
        }else{
            return response()->json(['error' => 'Produk dihapus dari keranjang']);
        }

        
    }

    // function increment
    public function CartIncrement($rowId){

        $id_user = Auth::id();
        $carts = Cart::where('id', $rowId)->where('id_user', $id_user)->first();
        // $row = Cart::get($rowId);
        // Cart::update($rowId, $row->qty + 1);

        if ($carts) {
            $product = Product::find($carts->id_product);

            if ($product && $carts->qty < $product->product_qty) {
                $carts->update([
                    'qty' => $carts->qty + 1,
                ]);
            }else{
                return response()->json(['error' => 'Stok produk tidak mencukupi'], 400);
            }
        }


        $total = 0;
        $itemcarts = Cart::where('id_user', $id_user)->get();
        foreach ($itemcarts as $item) {
            $subtotal = $item->price * $item->qty;
            $total += $subtotal;
        }

        if(Session::has('coupon')){
            $coupon_name = Session::get('coupon')['coupon_name'];
            $coupon = Coupon::where('coupon_name',$coupon_name)->first();

            Session::put('coupon', [
                'coupon_name' => $coupon->coupon_name,
                'coupon_discount' => $coupon->coupon_discount,
                'discount_amount' => round($total * $coupon->coupon_discount/100),
                'total_amount' => round($total - $total * $coupon->coupon_discount/100)
            ]);
        }

        return response()->json(['increment']);
    }

    // function decrement
    public function CartDecrement($rowId){
        $id_user = Auth::id();
        $carts = Cart::where('id', $rowId)->where('id_user', $id_user)->first();
        

        if ($carts) {
            // Cek jika qty kurang dari atau sama dengan 1 dan konfirmasi penghapusan
            if ($carts->qty <= 1) {
                return response()->json(['status' => 'confirm_deletion']);
            }
                $carts->update([
                    'qty' => $carts->qty - 1
                ]);
            
                
        }

        $carts = Cart::where('id_user', $id_user)->get();
        $total =  0;
        foreach($carts as $cart){
            $subtotal = $cart->price * $cart->qty;
            $total += $subtotal;
        }


        if(Session::has('coupon')){
            $coupon_name = Session::get('coupon')['coupon_name'];
            $coupon = Coupon::where('coupon_name',$coupon_name)->first();

            // hitung ulang berdasarkan harga baru
            $discount_amount = round($total * $coupon->coupon_discount / 100);
            $setdahdiskon = round($total - $discount_amount);

            Session::put('coupon', [
                'coupon_name' => $coupon->coupon_name,
                'coupon_discount' => $coupon->coupon_discount,
                'discount_amount' => $discount_amount,
                'total_amount' => $setdahdiskon
            ]);
        }

        return response()->json(['decrement']);
    }


    // function untuk kupon
    public function CouponApply(Request $request){
        $id_user = Auth::id();

        $cartItem = Cart::where('id_user', $id_user)->get();

        $total = 0;

        foreach ($cartItem as $item) {
            $subtotal = $item->price * $item->qty;
            $total += $subtotal;
        }


        // variabel kupon berisikan data kupon dngn validity cupon  atau tanggalya leb dr atau sama gngtanggal skrng
        $cupon = Coupon::where('coupon_name', $request->coupon_name)->where('coupon_validity', '>=', Carbon::now()->format('Y-m-d'))->first();

        // jika kupon name valid maka
        if($cupon){
            // jalankan perintah ini
            Session::put('coupon', [
                'coupon_name' => $cupon->coupon_name,
                'coupon_discount' => $cupon->coupon_discount,
                'discount_amount' => round($total * $cupon->coupon_discount/100),
                'total_amount' => round($total - $total * $cupon->coupon_discount/100)
            ]);

            return response()->json(array(
                'validity' => true,
                'success' => 'Kupon Berhasil Digunakan'
            ));
        }else{
            // jika kupon invalid jalankan ini
            return response()->json(['error' => 'Kupon Kadaluarsa']);
        }
    }


    // function untuk menghtung diskon
    public function CouponCalculation() {
        $id_user = Auth::id();
        $cartItem = Cart::where('id_user', $id_user)->get();
    
        $total = 0;
    
        foreach ($cartItem as $item) {
            $subtotal = $item->price * $item->qty;
            $total += $subtotal;
        }
    
        if (Session::has('coupon')) {
            return response()->json(array(
                'subtotal' => $total,
                'coupon_name' => session()->get('coupon')['coupon_name'],
                'coupon_discount' => session()->get('coupon')['coupon_discount'],
                'discount_amount' => session()->get('coupon')['discount_amount'],
                'total_amount' => session()->get('coupon')['total_amount'],
            ));
        } else {
            return response()->json(array(
                'total' => $total,
            ));
        }
    }
    

    // method untuk menghapus kupon
    public function CouponRemove(){
        Session::forget('coupon');
        return response()->json(['success' => 'Kupon Berhasil Dihapus']);
    }
}
