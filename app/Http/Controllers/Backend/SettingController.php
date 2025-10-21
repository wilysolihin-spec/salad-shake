<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Seo;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Intervention\Image\Facades\Image;

class SettingController extends Controller
{
    //untuk menampilkan halaman kelola website
    public function SiteSetting()
    {
        $setting = SiteSetting::find(1);
        return view('backend.setting.setting-site', compact('setting'));
    }

    // function untuk prses halaman setting website agar bisa di edit
    public function SiteSettingUpdate(Request $request)
    {
        $setting_id = $request->id; 
        // $old_image = $request->old_image;

        if ($request->file('logo')) {
            // @unlink($old_image);
            $image = $request->file('logo');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::make($image)->save('upload/logo/' . $name_gen);
            $save_url = 'upload/logo/' . $name_gen;

            SiteSetting::findOrFail($setting_id)->update([
                'description' => $request->description,
                'phone_one' => $request->phone_one,
                'phone_two' => $request->phone_two,
                'email' => $request->email,
                'company_name' => $request->company_name,
                'company_address' => $request->company_address,
                'updated_at' => Carbon::now(),
                'logo' => $save_url,
            ]);

            $notif = array(
                'message' => 'Data Website Berhasil Diedit',
                'alert-type' => 'success'
            );

            return redirect()->back()->with($notif);
        } else {
            SiteSetting::findOrFail($setting_id)->update([
                'description' => $request->description,
                'phone_one' => $request->phone_one,
                'phone_two' => $request->phone_two,
                'email' => $request->email,
                'company_name' => $request->company_name,
                'company_address' => $request->company_address,
                'updated_at' => Carbon::now(),
            ]);

            $notif = array(
                'message' => 'Data Website Berhasil Diedit',
                'alert-type' => 'info'
            );

            return redirect()->back()->with($notif);
        }
    }

    public function SeoSetting()
    {
        $seo = Seo::find(1);
        return view('backend.setting.seo', compact('seo'));
    }

    public function SeoSettingUpdate(Request $request)
    {
        $seo_id = $request->id;

        Seo::findOrFail($seo_id)->update([
            'meta_title' => $request->meta_title,
            'meta_author' => $request->meta_author,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'google_analytics' => $request->google_analytics,
        ]);

        $notif = array(
            'message' => 'Data Seo Berhasil Diedit',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notif);
    }
}
