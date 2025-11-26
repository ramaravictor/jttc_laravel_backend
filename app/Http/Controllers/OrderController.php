<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan' => 'required|string',
            'nomor_wa' => 'required|string',
            'email' => 'required|email',
            'nama_produk' => 'required|string',
            'jumlah' => 'required|integer',
        ]);

        $order = Order::create($validated);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat!',
            'data' => $order
        ], 201);
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);
        $order->update($request->all());
        return redirect('/')->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'message' => 'Pesanan berhasil dihapus!'
            ], 200);
        }

        return redirect('/')->with('success', 'Pesanan berhasil dihapus.');
    }
}
