<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
// use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    //method proses menambhakna produk ke keranajng
    public function addToCart(Request $request, $id)
    {
        // return $request;
        // menmambhakna data produk berdasarkan id
        $product = Product::findOrFail($id);

        $quantity = $request->input('quantity');

        // Validasi stok produk
        if ($quantity > $product->product_qty) {
            return response()->json(['error' => 'Jumlah yang Anda pesan melebihi stok yang tersedia']);
        }

    if (Auth::check()) {

        $cekproduk = Cart::where('id_product', $id)->where('id_user', Auth::id())->first();

        if ($cekproduk) {
            $cekproduk->qty += $request->quantity;
            $cekproduk->save();
            // Jika produk sudah ada di dalam cart
            return response()->json(['success' => 'Produk berhasil ditambahkan lagi']);
        }

            // jika data produk diskon bernilai null atau tidal ada
            if ($product->product_discount == NULL) {
                // jalankan berikut ini'
                Cart::insert([
                    'id_product' => $id,
                    'id_user' => Auth::id(),
                    // 'name' => $request->product_name,
                    'qty' => $request->quantity,
                    'price' => $product->product_price,
                    // 'weight' => 1,

                    // 'image' => $product->product_thumbnail,
                    'color' => $request->color,
                    'size' => $request->size,

                ]);
                // tampilkan notif
                return response()->json(['success' => 'Produk Berhasil Di Tambahkan Ke Keranjang']);
            } else {
                // jika produk diskon ada maka tampilka
                Cart::insert([
                    'id_product' => $id,
                    'id_user' => Auth::id(),
                    'qty' => $request->quantity,
                    'price' => $product->product_discount,
                    // 'weight' => 1,
                    // 'image' => $product->product_thumbnail,
                    'color' => $request->color,
                    'size' => $request->size,

                ]);
                // tampilkan notuif
                return response()->json(['success' => 'Produk Berhasil Di Tambahkan Ke Keranjang']);
            }

            // cek apakah stok item masih tersedia atau tidak
            if ($product->stock < 1) {
                return response()->json(['error' => 'Produk Habis']);
            }
        } else {
            return response()->json(['error' => 'Login Terlebih Dahulu']);
        }
    }

    public function DetailAddToCart(Request $request, $id){
        // validasi pilih ukuran,color
        $request->validate([
            'qty' => 'required',
            'color' => 'required',
            'size' => 'required',
        ], [
            'qty.required' => 'Pilih Jumlah Terlebih Dahulu',
            'color.required' => 'Pilih Warna Terlebih Dahulu',
            'size.required' => 'Pilih Ukuran Terlebih Dahulu',
        ]);
    
        $product = Product::findOrFail($id);

        // validasi jika stok habis
        if ($product->product_qty < 1) {
            return redirect()->back()->with('info', 'Stok Produk Habis');
        }

        // validasi jika produk memasukan lebih dr stok
        $quantity = $request->qty;
    
        if ($quantity > $product->product_qty) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok');
        }

        
    
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu');
        }
    
        $cekproduk = Cart::where('id_product', $id)->where('id_user', Auth::id())->first();
    
        if ($cekproduk) {
            return redirect()->back()->with('info', 'Produk sudah ada di keranjang');
        }
    
        $harga = $product->product_discount ?? $product->product_price;
    
        Cart::insert([
            'id_product' => $id,
            'id_user' => Auth::id(),
            'qty' => $request->qty,
            'price' => $harga,
            'color' => $request->color,
            'size' => $request->size,
        ]);
    
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }
    


    // method proses minicart
    public function AddMiniCart()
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
                $cart->qty = 0;  // Jangan tampilkan produk ini dalam perhitungan
            }
            return $cart;
        });
    
        // Hitung total kuantitas dan subtotal hanya untuk produk yang qty lebih dari 0
        $cartQty = $carts->where('qty', '>', 0)->sum('qty');
        $cartSubtotal = $carts->where('qty', '>', 0)->sum('cartSubtotal');
    
        // Kembalikan response dalam format JSON
        return response()->json(array(
            'carts' => $carts,
            'cartQty' => $cartQty,
            'cartSubtotal' => round($cartSubtotal),
        ));
    }
    

    // functiom hapus mini cart keranjang
    public function RemoveMiniCart($rowId)
    {
        $cartdelete = Cart::where('id', $rowId)->where('id_user', Auth::id())->first();

        if($cartdelete){
            $cartdelete->delete();
            return response()->json(['success' => 'Produk Dihapus Dari Keranjang']);
        }else{
            return response()->json(['error' => 'Produk gagal Dihapus Dari Keranjang']); 
        }

        
    }
}
