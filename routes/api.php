<?php
use Illuminate\Support\Facades\Route;

Route::get('/rentals', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Data penyewaan ditemukan',
        'data' => [
            'penyewaan_id' => 'PSW-0012',
            'nama' => 'Nisa',
            'baju_adat' => 'Baju Adat Bugis',
            'tanggal_sewa' => '2024-10-18',
            'durasi' => '3 hari',
            'total' => '150000',
            'status' => 'disewa'
        ]
    ]);
});