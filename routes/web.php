<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\AdminOrderController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;


// ==========================================================
// 1. HALAMAN PUBLIK (BISA DIAKSES TANPA LOGIN)
// ==========================================================

// Halaman Utama Distro & Katalog Utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Pilih Varian / Detail Produk secara Dinamis (Mendukung Stok Real-Time)
Route::get('/detail/{produk}', function ($produk) {
    $stokAwal = [
        'kaos' => ['total' => 150, 'terjual' => 84],
        'hoodie' => ['total' => 85,  'terjual' => 85],
        'tas' => ['total' => 50,  'terjual' => 19],
        'flanel-cyber-punk-shirt' => ['total' => 85, 'terjual' => 60],
        'minimalist-street-polo' => ['total' => 45, 'terjual' => 15],
        'industrial-longsleeves-tee' => ['total' => 58, 'terjual' => 40],
        'cargo-short-pants-utility' => ['total' => 77, 'terjual' => 55],
        'denim-loose-fit-long-pants' => ['total' => 43, 'terjual' => 29],
        'tactical-urban-backpack' => ['total' => 42, 'terjual' => 33],
        'street-movement-waistbag' => ['total' => 128, 'terjual' => 88],
        'canvas-raw-urban-totebag' => ['total' => 162, 'terjual' => 112],
    ];

    $dataStok = $stokAwal[$produk] ?? $stokAwal['kaos'];

    $keranjang = session()->get('cart', []);
    $jumlahDiKeranjang = 0;
    
    foreach ($keranjang as $key => $item) {
        if (str_starts_with($key, 'item-' . $produk)) {
            $jumlahDiKeranjang += $item['jumlah'];
        }
    }

    $stokSisa = $dataStok['total'] - $dataStok['terjual'] - $jumlahDiKeranjang;
    $stokTerjual = $dataStok['terjual'];

    return view('detail', [
        'produk' => $produk,
        'stokSisa' => max(0, $stokSisa),
        'stokTerjual' => $stokTerjual,
    ]);
})->name('detail');

// ==========================================================
// 2. LOGIKA KERANJANG, CHECKOUT & ADMIN (TERPROTEKSI AUTH)
// ==========================================================

Route::middleware(['auth'])->group(function () {

    // Halaman Dashboard Utama Admin
    Route::get('/admin', function () {
        $totalPendapatan = Order::where('status_pesanan', '!=', 'DITOLAK')->sum('total_bayar');
        $totalPesanan    = Order::count();
        $pesananPending  = Order::where('status_pesanan', 'PENDING')->count();
        $totalProduk     = 11;
        $pesananTerbaru  = Order::orderBy('created_at', 'desc')->take(5)->get();
    
        return view('admin.dashboard', compact(
            'totalPendapatan', 
            'totalPesanan', 
            'pesananPending', 
            'totalProduk', 
            'pesananTerbaru'
        ));
    })->name('admin.dashboard');

    // Halaman Laporan Rekap Bulanan Admin
    Route::get('/admin/rekap-bulanan', function (Request $request) {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
    
        $transaksi = Order::whereMonth('created_at', $bulan)
                          ->whereYear('created_at', $tahun)
                          ->orderBy('created_at', 'desc')
                          ->get();
    
        $totalPendapatan = Order::whereMonth('created_at', $bulan)
                                ->whereYear('created_at', $tahun)
                                ->where('status_pesanan', '!=', 'DITOLAK')
                                ->sum('total_bayar');
    
        return view('admin.rekap_bulanan', compact('transaksi', 'totalPendapatan', 'bulan', 'tahun'));
    })->name('admin.rekap');

    
    Route::post('/admin/update-tracking/{id}', function (\Illuminate\Http\Request $request, $id) {
        \Illuminate\Support\Facades\DB::table('orders')
            ->where('id', $id)
            ->update([
                'status_pesanan' => $request->status_pesanan,
                'nomor_resi'     => $request->nomor_resi,
                'lokasi_terkini' => $request->lokasi_terkini,
                'updated_at'     => now(),
            ]);

        return back()->with('success', 'Status & lokasi pengiriman berhasil diperbarui!');
    })->name('admin.update.tracking')->middleware('auth');

    
    // Tampilan Halaman Keranjang Belanja Dinamis
    Route::get('/keranjang', function () {
        $keranjang = session()->get('cart', []);
        return view('keranjang', compact('keranjang'));
    })->name('keranjang');

    // Aksi Tambah Barang ke Keranjang
    Route::post('/keranjang/tambah/{produk}', function ($produk) {
        $keranjang = session()->get('cart', []);

        $daftarProduk = [
            'kaos' => ['nama' => 'Oversized T-Shirt Black', 'harga' => 149000, 'gambar' => 'produk-kaos.png'],
            'hoodie' => ['nama' => 'HEAVYWEIGHT STREET HOODIE', 'harga' => 299000, 'gambar' => 'produk-hoodie.png'],
            'tas' => ['nama' => 'EXCLUSIVE SLING BAG', 'harga' => 125000, 'gambar' => 'produk-tas.png'],
            'flanel-cyber-punk-shirt' => ['nama' => 'Flannel Cyber Punk Shirt', 'harga' => 189000, 'gambar' => 'Flanel cyber punk shirt/Flanel Cyberpunk Shirt hitam.jpg.jpeg'],
            'minimalist-street-polo' => ['nama' => 'Minimalist Street Polo', 'harga' => 135000, 'gambar' => 'Minimalist street polo/Minimalist Street Polo hitam.jpg.jpeg'],
            'industrial-longsleeves-tee' => ['nama' => 'Industrial Longsleeves Tee', 'harga' => 169000, 'gambar' => 'Industrial longsleeves tee/Industrial Long sleeves Tee hitam.jpg.jpeg'],
            'cargo-short-pants-utility' => ['nama' => 'Cargo Short Pants Utility', 'harga' => 155000, 'gambar' => 'cargo short pants utility/cargo short pants utility hitam.jpg'],
            'denim-loose-fit-long-pants' => ['nama' => 'Denim Loose Fit Long Pants', 'harga' => 279000, 'gambar' => 'denim loose fit long pants/Denim Loose Fit Long Pants hitam.jpg.jpeg'],
            'tactical-urban-backpack' => ['nama' => 'Tactical Urban Backpack', 'harga' => 349000, 'gambar' => 'tactical urban backpack/Tactical Urban Backpack hitam.jpg.jpeg'],
            'street-movement-waistbag' => ['nama' => 'Street Movement Waistbag', 'harga' => 115000, 'gambar' => 'street movement waistbag/Street Movement Waistbag hitam.jpg.jpeg'],
            'canvas-raw-urban-totebag' => ['nama' => 'Canvas Raw Urban Totebag', 'harga' => 99000, 'gambar' => 'canvas raw urban totebag/Canvas Raw Urban Tote Bag hitam.jpg.jpeg'],
        ];

        $item = $daftarProduk[$produk] ?? $daftarProduk['kaos'];
        $warnaTerpilih = request('warna', 'Hitam');
        $ukuranTerpilih = request('ukuran', 'L');

        $idBarang = 'item-' . $produk . '-' . strtolower($warnaTerpilih) . '-' . strtolower($ukuranTerpilih);

        $keranjang[$idBarang] = [
            'nama' => $item['nama'],
            'harga' => $item['harga'],
            'gambar' => $item['gambar'],
            'ukuran' => $ukuranTerpilih,
            'warna' => $warnaTerpilih,
            'jumlah' => ($keranjang[$idBarang]['jumlah'] ?? 0) + 1,
        ];

        session()->put('cart', $keranjang);

        return redirect()->route('home')->with('success', 'Produk berhasil dimasukkan ke keranjang!');
    })->name('keranjang.tambah');

    // Aksi Hapus Barang dari Keranjang
    Route::post('/keranjang/hapus/{id}', function ($id) {
        $keranjang = session()->get('cart', []);

        if (isset($keranjang[$id])) {
            unset($keranjang[$id]);
            session()->put('cart', $keranjang);
        }

        return redirect()->route('keranjang')->with('success', 'Produk berhasil dihapus permanen!');
    })->name('keranjang.hapus');

    // Halaman Pengisian Formulir Alamat Pengiriman
    Route::get('/formulir', function () {
        $keranjang = session()->get('cart', []);
        if (empty($keranjang)) {
            return redirect()->route('home')->with('error', 'Keranjang Anda masih kosong!');
        }
        return view('formulir', compact('keranjang'));
    })->name('formulir');

    // Halaman Pilihan Metode Pembayaran
    Route::post('/pembayaran', function () {
        $keranjang = session()->get('cart', []);
        if (empty($keranjang)) {
            return redirect()->route('home');
        }
        return view('pembayaran', compact('keranjang'));
    })->name('pembayaran');

    // Halaman Form Upload Bukti Pembayaran Dinamis
    Route::post('/bukti-pembayaran', function () {
        $keranjang = session()->get('cart', []);
        if (empty($keranjang)) {
            return redirect()->route('home');
        }
        $metodeTerpilih = request('payment_method', 'BCA');
        return view('bukti', compact('keranjang', 'metodeTerpilih'));
    })->name('bukti.proses');
    // Halaman Sukses Transaksi Berhasil & Simpan ke Database
    Route::post('/transaksi-selesai', function (Request $request) {
        $keranjang = session()->get('cart', []);
        if (empty($keranjang)) {
            return redirect()->route('home');
        }

        $noInvoice = 'INV/' . date('Ymd') . '/' . rand(100, 999);
        
        $totalBayar = 0;
        $daftarNamaProduk = [];
        foreach ($keranjang as $item) {
            $totalBayar += $item['harga'] * $item['jumlah'];
            $daftarNamaProduk[] = $item['nama'] . ' (' . $item['ukuran'] . ' / ' . $item['warna'] . ' x' . $item['jumlah'] . ')';
        }

        // LOGIKA DISKON OTOMATIS (TANGGAL KEMBAR BULANAN & AKHIR TAHUN)
        if (date('d') == date('m')) {
            // Diskon 20% setiap tanggal kembar (contoh: 10.10, 11.11, 12.12)
            $totalBayar = $totalBayar * 0.80;
            $daftarNamaProduk[] = '[Promo Tanggal Kembar ' . date('d.m') . ' - Diskon 20%]';
        } elseif (date('m') == '12') {
            // Diskon 15% sepanjang bulan Desember (Promo Akhir Tahun)
            $totalBayar = $totalBayar * 0.85;
            $daftarNamaProduk[] = '[Promo Akhir Tahun Desember - Diskon 15%]';
        }

        // Simpan file foto bukti transfer jika diunggah
        $pathBukti = 'default.jpg';
        if ($request->hasFile('bukti_foto')) {
            $pathBukti = $request->file('bukti_foto')->store('bukti-transfer', 'public');
        }

        Order::create([
            'nama_pembeli'   => auth()->user()->name,
            'produk'         => implode(', ', $daftarNamaProduk),
            'total_bayar'    => round($totalBayar),
            'bukti_transfer' => $pathBukti,
            'status_pesanan' => 'PENDING',
        ]);

        session()->forget('cart');

        return view('transaksi-sukses', compact('noInvoice'));
    })->name('transaksi.selesai');

    // ==========================================================
    // 3. RUTE DASHBOARD AKUN TERPADU & UBAH STATUS PESANAN
    // ==========================================================

    Route::get('/akun/orders/{id}/nota', [AdminOrderController::class, 'downloadNota'])->name('nota.download');
    Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::patch('/akun/orders/{id}/terima', [OrderController::class, 'terimaPesanan'])->name('akun.orders.terima');

    Route::get('/akun', function () {
        $orders = Order::where('nama_pembeli', auth()->user()->name)
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('akun', compact('orders'));
    })->name('akun');

    Route::post('/akun/update-profil', [ProfileController::class, 'update'])->name('akun.update_profil');
}); // <-- PENUTUP GROUP MIDDLEWARE AUTH YANG TADI HILANG

// ==========================================================
// 4. ALUR AUTENTIKASI AKUN (LARAVEL BREEZE)
// ==========================================================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
