<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Menampilkan profil merchant
    public function show()
    {
        $merchant = auth()->user()->merchant;

        return view('merchant.profile.show', compact('merchant'));
    }

    // Menampilkan halaman edit profil
    public function edit()
    {
        $merchant = auth()->user()->merchant;

        return view('merchant.profile.edit', compact('merchant'));
    }

    // Memproses perubahan profil
    public function update(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string',
        ]);

        $merchant = auth()->user()->merchant;

        // Update data profil
        $merchant->update($validated);

        return redirect()
            ->route('merchant.profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
