<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    //function untuk memasukanproses ulasan
    public function ReviewStore(Request $request)
    {
        $products = $request->product_id;

        $request->validate(['comment' => 'required']);

        Review::insert([
            'product_id' => $products,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'rating' => $request->quality,
            'created_at' => Carbon::now(),
        ]);

        $notif = array(
            'message' => 'Ulasan berhasil dikirim',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notif);
    }

    // function untuk menampilkan halaman ulasan masuk
    public function ReviewRequest(){
        $review = Review::where('status', 0)->orderBy('id', 'desc')->get();
        return view('backend.reviews.review-request', compact('review'));
    }

    // function untuk komentar agar bisa di proses upload
    public function ReviewApprove($id){
        Review::where('id', $id)->update(['status' => 1]);

        $notif = array(
            'message' => 'Ulasan Berhasil Di Upload',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notif);
    }

    public function PublishReview(){
        $review = Review::where('status', 1)->orderBy('id', 'desc')->get();
        return view('backend.reviews.review-all-request', compact('review'));
    }

    // funtion untuk proses  menghapus review
    public function DeleteReview($id){
        Review::findOrFail($id)->delete();
        $notif = array(
            'message' => 'Review Berhasil Dihapus',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notif);
    } 
}
