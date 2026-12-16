<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan Merchant
    public function index()
    {
        $merchant = auth()->user()->merchant;

        $orders = $merchant->orders()
            ->with(['customer', 'items'])
            ->latest()
            ->paginate(10);

        return view('merchant.orders.index', compact('orders'));
    }

    // Menampilkan detail pesanan
    public function show(string $id)
    {
        $merchant = auth()->user()->merchant;

        // Hanya mengambil pesanan milik Merchant yang login
        $order = $merchant->orders()
            ->with(['customer', 'items'])
            ->findOrFail($id);

        return view('merchant.orders.show', compact('order'));
    }

    // Memperbarui status pesanan
    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,processing,completed,cancelled',
        ]);

        $merchant = auth()->user()->merchant;

        $order = $merchant->orders()->findOrFail($id);

        // Aturan perpindahan status
        $allowedTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['processing', 'cancelled'],
            'processing' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        $currentStatus = $order->status;
        $newStatus = $validated['status'];

        // Pastikan perpindahan status diperbolehkan
        if (!in_array(
            $newStatus,
            $allowedTransitions[$currentStatus] ?? [],
            true
        )) {
            return back()->with(
                'error',
                'Perubahan status pesanan tidak diperbolehkan.'
            );
        }

        $order->update([
            'status' => $newStatus,
        ]);

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }
}
