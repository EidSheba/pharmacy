<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // الحصول على جميع الإعدادات
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    // الحصول على إعداد واحد
    public function show($key)
    {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'الإعداد غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $setting
        ]);
    }

    // تحديث إعداد
    public function update(Request $request, $key)
    {
        $validated = $request->validate([
            'value' => 'required|string'
        ]);

        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $validated['value']]
        );

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الإعداد',
            'data' => $setting
        ]);
    }

    // تحديث بيانات التواصل
    public function updateContact(Request $request)
    {
        $validated = $request->validate([
            'phone_1' => 'nullable|string|max:20',
            'phone_2' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'whatsapp' => 'nullable|string|max:20'
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات التواصل'
        ]);
    }

    // تحديث إعدادات العروض والتايمر
    public function updateOffers(Request $request)
    {
        $validated = $request->validate([
            'offer_active' => 'nullable|boolean',
            'offer_discount' => 'nullable|numeric|min:0|max:100',
            'offer_start_date' => 'nullable|date',
            'offer_end_date' => 'nullable|date',
            'free_shipping_amount' => 'nullable|numeric|min:0'
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث إعدادات العروض'
        ]);
    }

    // الحصول على بيانات التواصل
    public function getContact()
    {
        $keys = ['phone_1', 'phone_2', 'email', 'address', 'facebook', 'instagram', 'twitter', 'whatsapp'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key');

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    // الحصول على إعدادات العروض
    public function getOffers()
    {
        $keys = ['offer_active', 'offer_discount', 'offer_start_date', 'offer_end_date', 'free_shipping_amount'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key');

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }
}
