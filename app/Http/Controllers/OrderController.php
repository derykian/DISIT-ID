<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // 1. Admin mengubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:PENDING,DIPROSES,DIKIRIM,DITERIMA',
        ]);

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status_pesanan' => $request->status_pesanan,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Status pesanan diubah menjadi ' . $request->status_pesanan);
    }

    // 2. Pembeli klik tombol "Pesanan Diterima"
    public function terimaPesanan($id)
    {
        $item = DB::table('orders')->where('id', $id)->first();

        if ($item && $item->status_pesanan === 'DIKIRIM') {
            DB::table('orders')
                ->where('id', $id)
                ->update([
                    'status_pesanan' => 'DITERIMA',
                    'updated_at' => now(),
                ]);
        }

        return back()->with('success', 'Terima kasih! Pesanan telah diterima.');
    }
}
