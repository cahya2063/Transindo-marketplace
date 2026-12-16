<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan seluruh riwayat pesanan Customer.
     */
    public function index()
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Profil Customer tidak ditemukan.');
        }

        $orders = $customer->orders()
            ->with(['merchant', 'invoice'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan Customer.
     */
    public function show(string $id)
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Profil Customer tidak ditemukan.');
        }

        // Hanya mengambil pesanan milik Customer yang sedang login.
        $order = $customer->orders()
            ->with(['merchant', 'items', 'invoice'])
            ->findOrFail($id);

        return view('customer.orders.show', compact('order'));
    }
}
