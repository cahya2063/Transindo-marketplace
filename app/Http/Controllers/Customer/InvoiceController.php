<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Menampilkan daftar invoice Customer.
     */
    public function index()
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Profil Customer tidak ditemukan.');
        }

        $orders = $customer->orders()
            ->with(['merchant', 'invoice'])
            ->whereHas('invoice')
            ->latest()
            ->paginate(10);

        return view('customer.invoices.index', compact('orders'));
    }

    /**
     * Menampilkan detail invoice Customer.
     */
    public function show(string $orderId)
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Profil Customer tidak ditemukan.');
        }

        $order = $customer->orders()
            ->with(['merchant', 'items', 'invoice'])
            ->whereHas('invoice')
            ->findOrFail($orderId);

        return view('customer.invoices.show', compact('order'));
    }
}
