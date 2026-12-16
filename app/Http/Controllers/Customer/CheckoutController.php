<?php

namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function create(Request $request, string $merchantId)
    {
        $merchant = Merchant::findOrFail($merchantId);

        $request->validate([
            'menu_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1|max:100',
        ]);

        // Pastikan menu berasal dari Merchant yang dipilih
        $menu = $merchant->menus()
            ->findOrFail($request->menu_id);

        $quantity = (int) $request->input('quantity', 1);

        $subtotal = $menu->price * $quantity;

        return view('customer.checkout.create', compact(
            'merchant',
            'menu',
            'quantity',
            'subtotal'
        ));
    }

    // Memproses checkout
    public function store(Request $request, string $merchantId)
    {
        $validated = $request->validate([
            'menu_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:100',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_address' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Profil Customer tidak ditemukan.');
        }

        $merchant = Merchant::findOrFail($merchantId);

        // Pastikan menu benar-benar milik Merchant tujuan
        $menu = $merchant->menus()
            ->findOrFail($validated['menu_id']);

        // Harga diambil dari database, bukan dari input browser
        $price = $menu->price;
        $quantity = $validated['quantity'];
        $subtotal = $price * $quantity;

        // Semua data transaksi disimpan dalam satu database transaction
        $order = DB::transaction(function () use (
            $customer,
            $merchant,
            $menu,
            $validated,
            $price,
            $quantity,
            $subtotal,
        ) {
            $order = $merchant->orders()->create([
                'order_number' => 'ORD-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'customer_id' => $customer->id,
                'delivery_date' => $validated['delivery_date'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $subtotal,
                'status' => 'pending',
            ]);

            $order->items()->create([
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            $order->invoice()->create([
                'invoice_number' => 'INV-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'issued_at' => now()->toDateString(),
                'total_amount' => $subtotal,
                'status' => 'unpaid',
            ]);

            return $order;
        });

        return redirect()
            ->route('customer.marketplace.index')
            ->with(
                'success',
                'Pesanan berhasil dibuat. Nomor pesanan: '
                . $order->order_number
            );
    }
}
