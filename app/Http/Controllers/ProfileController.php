<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $user = Auth::user();

        // إنشاء بروفايل إذا غير موجود
        if (!$user->profile()->exists()) {
            $user->profile()->create([
                'province' => 'Kirkuk',
                'gender'   => 'Male',
                'bio'      => 'Hello World',
                'facebook' => '',
                'phone'    => '',
            ]);
        }

        return view('users.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',

            // المستخدم يدخل 10 أرقام فقط تبدأ بـ7
            'phone_raw' => ['required', 'regex:/^7[0-9]{9}$/'],

            'facebook'  => 'nullable|url',
            'gender'    => 'required',
            'province'  => 'required',
            'bio'       => 'nullable|string|max:500',

            'password'  => 'nullable|min:6',
            'confirm_password' => 'same:password',
        ], [
            'phone_raw.regex' => 'رقم الهاتف يجب أن يكون 10 أرقام ويبدأ بالرقم 7.',
        ]);

        $user = Auth::user();

        // تحديث بيانات المستخدم
        $user->name = $request->name;

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // حفظ +964 تلقائياً
        $fullPhone = '+964' . $request->phone_raw;

        // تحديث بيانات البروفايل
        $user->profile->update([
            'phone'    => $fullPhone,
            'facebook' => $request->facebook,
            'gender'   => $request->gender,
            'province' => $request->province,
            'bio'      => $request->bio,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }
}
