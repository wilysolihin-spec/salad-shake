<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Carbon\Carbon;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    //
    public function AllAdminRole()
    {
        // ambil data admin dimana kolom berisi type 2
        $adminrole = Admin::where('type', 2)->latest()->get();
        return view('backend.role.admin-view', compact('adminrole'));
    }

    // menampilkan halaman tambah admin
    public function AddAdminRole()
    {
        return view('backend.role.add-admin');
    }

    public function StoreAdminRole(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'profile_photo_path' => 'required|image|mimes:jpg,jpeg,png'
        ]);

        $save_url = null;

        $image = $request->file('profile_photo_path');
        $nama_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        Image::make($image)->resize(255, 255)->save('upload/admin-images/' . $nama_gen);
        $save_url = $nama_gen;

        Admin::insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,

            'brand' => $request->brand,
            'category' => $request->category,
            'product' => $request->product,
            'slider' => $request->slider,
            'coupon' => $request->coupon,
            'shipping' => $request->shipping,
            'orders' => $request->orders,
            'cancel' => $request->cancel,
            'return' => $request->return,
            'review' => $request->review,
            'stock' => $request->stock,
            'reports' => $request->reports,
            'alluser' => $request->alluser,
            'adminrole' => $request->adminrole,
            'setting' => $request->setting,

            'type' => 2,
            'profile_photo_path' => $save_url,
            'created_at' => Carbon::now(),
        ]);

        $notif = array(
            'message' => 'Admin Berhasil ditambahkan',
            'alert-type' => 'success',
        );

        return redirect()->route('admin.view')->with($notif);
    }

    // functin untukmenampilkan halaman edit
    public function EditAdminRole($id)
    {
        $adminuser = Admin::findOrFail($id);
        return view('backend.role.edit-admin', compact('adminuser'));
    }

    // proses edit admin
    public function UpdateAdminRole(Request $request)
    {
        $id = $request->id;
        $old_image = $request->old_image;

        if ($request->file('profile_photo_path')) {
            @unlink(public_path('upload/admin-images/' . $old_image));
            $image = $request->file('profile_photo_path');
            $nama_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::make($image)->resize(255, 255)->save('upload/admin-images/' . $nama_gen);
            $save_url = $nama_gen;

            Admin::findOrFail($id)->update([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,

                'brand' => $request->brand,
                'category' => $request->category,
                'product' => $request->product,
                'slider' => $request->slider,
                'coupon' => $request->coupon,
                'shipping' => $request->shipping,
                'orders' => $request->orders,
                'cancel' => $request->cancel,
                'return' => $request->return,
                'review' => $request->review,
                'stock' => $request->stock,
                'reports' => $request->reports,
                'alluser' => $request->alluser,
                'adminrole' => $request->adminrole,
                'setting' => $request->setting,

                'type' => 2,
                'profile_photo_path' => $save_url,
                'created_at' => Carbon::now(),
            ]);

            $notif = array(
                'message' => ' Data Admin Berhasil Diedit',
                'alert-type' => 'success',
            );

            return redirect()->route('admin.view')->with($notif);
        } else {
            Admin::findOrFail($id)->update([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,

                'brand' => $request->brand,
                'category' => $request->category,
                'product' => $request->product,
                'slider' => $request->slider,
                'coupon' => $request->coupon,
                'shipping' => $request->shipping,
                'orders' => $request->orders,
                'cancel' => $request->cancel,
                'return' => $request->return,
                'review' => $request->review,
                'stock' => $request->stock,
                'reports' => $request->reports,
                'alluser' => $request->alluser,
                'adminrole' => $request->adminrole,
                'setting' => $request->setting,

                'type' => 2,
                'created_at' => Carbon::now(),
            ]);

            $notif = array(
                'message' => ' Data Admin Berhasil Diedit',
                'alert-type' => 'success',
            );

            return redirect()->route('admin.view')->with($notif);
        }
    }

    // function proses hapus
    public function DeleteAdminRole($id)
    {
        $adminimg = Admin::findOrFail($id);
        $img = $adminimg->profile_photo_path;
        @unlink(public_path('upload/admin-images/' . $img));

        Admin::findOrFail($id)->delete();
        $notif = array(
            'message' => ' Data Admin Berhasil Dihapus',
            'alert-type' => 'success',
        );

        return redirect()->back()->with($notif);
    }
}
