<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('motor')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create($motorId)
    {
        $motor = Motor::findOrFail($motorId);
        return view('orders.create', compact('motor'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'jumlah' => 'required|integer|min:1',
            'nama_pembeli' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string'
        ]);

        $motor = Motor::findOrFail($validated['motor_id']);

        if ($motor->stok < $validated['jumlah']) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $validated['user_id'] = Auth::id() ?? 1; // Default user ID jika belum login
        $validated['total_harga'] = $motor->harga * $validated['jumlah'];
        $validated['status'] = 'pending';

        Order::create($validated);

        // Kurangi stok motor
        $motor->decrement('stok', $validated['jumlah']);

        return redirect()->route('orders.success')
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function show($id)
    {
        $order = Order::with('motor')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,dikonfirmasi,diproses,selesai,dibatalkan'
        ]);

        // Jika dibatalkan, kembalikan stok
        if ($validated['status'] === 'dibatalkan' && $order->status !== 'dibatalkan') {
            $order->motor->increment('stok', $order->jumlah);
        }

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diupdate!');
    }

    public function success()
    {
        return view('orders.success');
    }
}
