<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Menampilkan daftar invoice milik Merchant
    public function index()
    {
        $merchant = auth()->user()->merchant;

        $invoices = $merchant->orders()
            ->with('invoice')
            ->whereHas('invoice')// whereHas: karena tidak semua pesanan punya invoice
            ->latest()
            ->paginate(10);

        return view('merchant.invoices.index', compact('invoices'));
    }

    // Menampilkan detail invoice
    public function show(string $id) // id pesanan
    {
        $merchant = auth()->user()->merchant;

        // invoice berasal dari pesanan Merchant yang login
        $invoice = $merchant->orders()
            ->with(['customer', 'items', 'invoice'])
            ->whereHas('invoice')
            ->findOrFail($id)
            ->invoice;

        return view('merchant.invoices.show', compact('invoice'));
    }
}
