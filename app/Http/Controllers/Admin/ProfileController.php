<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

/** Profil Perusahaan — khusus Editor (lihat + ubah), dijaga middleware role:editor di routes/web.php. */
class ProfileController extends Controller
{
    public function show()
    {
        return view('admin.profile', ['profile' => CompanyProfile::first()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'history_title' => ['required', 'string', 'max:255'],
            'history' => ['required', 'string', 'max:20000'],
            'purpose' => ['required', 'string', 'max:10000'],
            'vision' => ['required', 'string', 'max:10000'],
            'mission' => ['required', 'string', 'max:10000'],
        ]);
        CompanyProfile::firstOrNew()->fill($data)->save();

        return back()->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}
