<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;

class SettingController extends Controller
{
    public function adminPanelSetting()
    {
        return view('pages.admin-panel-setting');
    }

    public function systemSetting()
    {
        return view('pages.system-setting');
    }

    public function warehouseSetting()
    {
        return view('pages.warehouse');
    }

    public function brandSetting()
    {
        return view('pages.brand');
    }

    public function currencySetting()
    {
        return view('pages.currency');
    }

    public function unitSetting()
    {
        return view('pages.unit');
    }

    public function backupSetting()
    {
        return view('pages.backup');
    }

    public function Group()
    {
        return view('pages.group');
    }

    public function createGroup()
    {
        return view('pages.create-group');
    }

    public function createModule()
    {
        return view('pages.create-module');
    }

    public function Module()
    {
        return view('pages.module');
    }

    public function User()
    {
        return view('pages.user');
    }

    public function createUser()
    {
        return view('pages.create-user');
    }

    public function userProfileSetting()
    {
        return view('pages.user-profile-setting');
    }

    public function Setting()
    {
        return view('pages.setting');
    }

    public function EmailPlaceholder()
    {
        return view('pages.email-placeholder');
    }

    public function EmailTemplate()
    {
        return view('pages.email-template');
    }

    public function createBlog()
    {
        return view('pages.create-blog');
    }

    public function editBlog()
    {
        return view('pages.edit-blog');
    }

    public function Blog()
    {
        return view('pages.blog');
    }

    public function update(Request $request)
    {

        $user = User::find(auth()->id());

        if ($request->has('profileImg')) {

            $image = $request->file('profileImg');
            $path = public_path().'/images';
            $filename = rand(11111111, 99999999).$image->getClientOriginalName();

            $image_resize = Image::read($image->getRealPath());
            $image_resize->resize(80, 80);
            $image_resize->save(public_path('/images/'.$filename));
            $currentAvatar = auth()->user()->picture;
            $userPhoto = $path.'/'.$currentAvatar;
            if (file_exists($userPhoto)) {

                @unlink($userPhoto);
            }
            $user->picture = $filename;
        }

        if ($request->has('logo')) {

            $image = $request->file('logo');
            $path = public_path().'/images/';
            $filename = rand(11111111, 99999999).$image->getClientOriginalName();

            $image_resize = Image::read($image->getRealPath());
            $image_resize->resize(80, 80);
            $image_resize->save(public_path('/images/'.$filename));
            $currentAvatar = auth()->user()->logo;
            $logo = $path.'/'.$currentAvatar;
            if (file_exists($logo)) {

                @unlink($logo);
            }
            $user->logo = $filename;
        }

        if ($request->has('signature')) {

            $image = $request->file('signature');
            $path = public_path().'/images/';
            $filename = rand(11111111, 99999999).$image->getClientOriginalName();

            $image_resize = Image::read($image->getRealPath());
            $image_resize->resize(200, 80);
            $image_resize->save(public_path('/images/'.$filename));
            $currentSignature = auth()->user()->signature;
            $signature = $path.'/'.$currentSignature;
            if (file_exists($signature)) {

                @unlink($signature);
            }
            $user->signature = $filename;
        }

        $user->print_signature = $request->has('print_signature') ? 1 : 0;

        $current = $user->password;

        if ($request->password) {
            if (! Hash::check($request->password, $current)) {
                $pass = Hash::make($request->password);
            } else {
                $pass = $user->password;
            }
        } else {
            $pass = $user->password;
        }

        $user->business_email = $request->business_email ?? $user->business_email;
        $user->business_name = $request->business_name ?? $user->business_name;
        $user->address = $request->address ?? $user->address;
        $user->postal_code = $request->postal_code ?? $user->postal_code;
        $user->country = $request->country ?? $user->country;
        $user->business_phone = $request->business_phone ?? $user->business_phone;
        $user->invoice_template = $request->current_template ?? $user->invoice_template;
        $user->per_page = $request->per_page ?? $user->per_page;
        $user->password = $pass;
        $user->custom_note_heading = $request->custom_note_heading ?? $user->custom_note_heading ?? 'NOTICE:';
        $user->custom_note = $request->custom_note ?? $user->custom_note ?? 'A finance charge of 1.5% will be made on unpaid balances after 30 days.';
        $user->save();

        $request->session()->flash('success', 'Profile updated successfully.');

        return redirect()->route('user-profile-setting');
    }
}
