<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

/** Pengaturan Web — khusus Editor (role:editor di routes/web.php). */
class SettingController extends Controller
{
    use ManagesImages;

    /** Tampilkan form pengaturan. */
    public function edit()
    {
        return view('admin.settings', ['setting' => Setting::first() ?? new Setting(['company_name' => 'Simping Kaum Teh Ina'])]);
    }

    /** Simpan pengaturan website. */
    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'instagram' => ['nullable', 'url', 'max:2048'],
            'facebook' => ['nullable', 'url', 'max:2048'],
            'tiktok' => ['nullable', 'url', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->imageMessages('logo', 'Logo'));
        unset($data['logo']);
        // Nomor WhatsApp disimpan angka saja
        if (! empty($data['whatsapp'])) {
            $data['whatsapp'] = preg_replace('/\D+/', '', $data['whatsapp']);
        }

        $setting = Setting::firstOrNew();
        $data = $this->handleImageUpload($request, $data, 'logo', 'logo_path', 'branding', $setting->logo_path);
        $setting->fill($data)->save();

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
