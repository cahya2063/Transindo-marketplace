<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan seluruh menu milik Merchant
    public function index()
    {
        $merchant = auth()->user()->merchant;

        $menus = $merchant->menus()->latest()->get();

        return view('merchant.menus.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('merchant.menus.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $merchant = auth()->user()->merchant;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('menus', 'public');
        }

        $merchant->menus()->create($validated);

        return redirect()
            ->route('merchant.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan form edit menu
    public function edit(string $id)
    {
        $merchant = auth()->user()->merchant;

        $menu = $merchant->menus()->findOrFail($id);

        return view('merchant.menus.edit', compact('menu'));
    }

    // Memperbarui menu
    public function update(Request $request, string $id)
    {
        $merchant = auth()->user()->merchant;

        $menu = $merchant->menus()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($menu->photo) {
                Storage::disk('public')->delete($menu->photo);
            }

            // Simpan foto baru
            $validated['photo'] = $request->file('photo')
                ->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()
            ->route('merchant.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu
    public function destroy(string $id)
    {
        $merchant = auth()->user()->merchant;

        $menu = $merchant->menus()->findOrFail($id);

        if ($menu->photo) {
            Storage::disk('public')->delete($menu->photo);
        }

        $menu->delete();

        return redirect()
            ->route('merchant.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
