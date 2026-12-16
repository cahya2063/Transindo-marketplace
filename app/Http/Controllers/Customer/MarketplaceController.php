<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    // Menampilkan katalog Merchant dan fitur pencarian
    public function index(Request $request)
    {
        $merchants = Merchant::query()
            ->with(['menus' => function ($query) {
                $query->whereNotNull('category');
            }])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('company_name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhereHas('menus', function ($menuQuery) use ($search) {
                            $menuQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('category', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('location'), function ($query) use ($request) {
                $query->where(
                    'address',
                    'like',
                    '%' . $request->location . '%'
                );
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('menus', function ($menuQuery) use ($request) {
                    $menuQuery->where('category', $request->category);
                });
            })
            ->whereHas('menus')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.marketplace.index', compact('merchants'));
    }

    // Menampilkan detail Merchant beserta menu yang tersedia
    public function show(string $id)
    {
        $merchant = Merchant::with('menus')
            ->findOrFail($id);

        return view('customer.marketplace.show', compact('merchant'));
    }
}
