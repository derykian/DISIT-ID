<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DISIT.ID</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f5f7; color: #000000; }

        /* 1. HEADER HITAM KONSISTEN (SESUAI HALAMAN UTAMA & <x-navbar />) */
        nav { 
            background-color: #16161a; 
            padding: 15px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #24242b; 
            height: 70px; 
            box-sizing: border-box;
        }
        .nav-logo { display: flex; align-items: center; text-decoration: none; }
        .nav-logo span { color: #ff4757; }
        .nav-user { display: flex; align-items: center; gap: 0; }
        .user-name { font-weight: 600; color: #a4b0be; font-size: 14px; }
        .btn-auth { display: inline-block; padding: 6px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px; cursor: pointer; transition: 0.3s; }
        .btn-logout { background-color: #ff4757; color: #ffffff; border: none; }
        .btn-logout:hover { background-color: #ff6b81; }
        .btn-login { background-color: transparent; color: #ffffff; border: 1px solid #ffffff; }
        .btn-login:hover { background-color: #ffffff; color: #16161a; }
        .btn-register { background-color: #ff4757; color: #ffffff; border: 1px solid #ff4757; }
        .btn-register:hover { background-color: #ff6b81; }

        /* 2. KONTEN DASHBOARD ADMIN */
        .container { max-width: 1150px; margin: 35px auto; padding: 0 20px; }
        .admin-nav-bar { display: flex; gap: 15px; margin-bottom: 25px; border-bottom: 2px solid #e1e8ed; padding-bottom: 12px; }
        .admin-tab { text-decoration: none; font-weight: 700; font-size: 14px; padding: 8px 16px; border-radius: 5px; color: #57606f; transition: 0.2s; }
        .admin-tab.active { background-color: #16161a; color: #ffffff; }
        .admin-tab:hover:not(.active) { background-color: #e1e8ed; color: #000000; }

        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .btn-rekap { background-color: #ff4757; color: white; padding: 10px 18px; border-radius: 5px; text-decoration: none; font-size: 13px; font-weight: bold; transition: 0.2s; }
        .btn-rekap:hover { background-color: #ff6b81; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 22px; border-radius: 6px; border: 1px solid #e1e8ed; border-top: 4px solid #16161a; }
        .stat-card.red { border-top-color: #ff4757; }
        .stat-card.amber { border-top-color: #ffa502; }
        .stat-card h4 { margin: 0 0 8px; font-size: 12px; color: #747d8c; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card .number { font-size: 26px; font-weight: 800; color: #16161a; }

        .table-box { background: white; border-radius: 6px; overflow: hidden; border: 1px solid #e1e8ed; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #16161a; color: white; text-align: left; padding: 14px 16px; font-size: 13px; text-transform: uppercase; }
        td { padding: 14px 16px; border-bottom: 1px solid #f1f2f6; font-size: 14px; }
        .badge { padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .badge-pending { background: #fef3c7; color: #d97706; }
        .badge-proses { background: #dbeafe; color: #1d4ed8; }
        .badge-kirim { background: #dcfce7; color: #15803d; }
        .badge-diterima { background: #16a34a; color: #ffffff; }
.btn-aksi { padding: 6px 12px; border: none; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; cursor: pointer; transition: 0.2s; }
.btn-proses { background-color: #1d4ed8; }
.btn-proses:hover { background-color: #1e40af; }
.btn-kirim { background-color: #d97706; }
.btn-kirim:hover { background-color: #b45309; }

    </style>
</head>
<body>

    <!-- MEMANGGIL COMPONENT NAVBAR UNIVERSAL ANDA -->
        <!-- HEADER KHUSUS ADMIN (TANPA KERANJANG BELANJA) -->
        <nav>
        <a href="/admin" class="nav-logo">
            <img src="{{ asset('logo.png') }}" alt="Logo DISIT ID" style="height: 40px; width: auto; object-fit: contain; display: block;">
            
        </a>

        <div class="nav-user" style="display: flex; align-items: center;">
            <!-- Nama Admin dengan Ikon Akun -->
            <div style="display: flex; align-items: center; margin-right: 20px;">
                <img src="{{ asset('akun.png') }}" alt="Admin" style="height: 20px; width: auto; object-fit: contain; filter: brightness(0) invert(1); margin-right: 8px;">
                <span style="color: #ffffff; font-size: 14px; font-weight: 600;">{{ Auth::user()->name }}</span>
            </div>

            <!-- Tombol Keluar Merah Konsisten -->
            <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0;">
                @csrf
                <button type="submit" class="btn-auth btn-logout">Keluar</button>
            </form>
        </div>
    </nav>


    <div class="container">
        <!-- Sub-Menu Navigasi Khusus Admin -->
        <div class="admin-nav-bar">
            <a href="/admin" class="admin-tab active">Dashboard Utama</a>
            <a href="/admin/rekap-bulanan" class="admin-tab">Laporan Rekap Bulanan</a>
        </div>

        <div class="section-header">
            <div>
                <h2 style="font-size: 22px; font-weight: 800;">Ringkasan Operasional Toko</h2>
                <p style="margin-top: 4px; color: #57606f; font-size: 14px;">Panel Kontrol Administrator DISIT.ID</p>
           

        <!-- 4 Kartu Statistik Utama -->
        <div class="stats-grid">
            <div class="stat-card red">
                <h4>Total Pendapatan</h4>
                <div class="number" style="color: #ff4757;">Rp {{ number_format((int)$totalPendapatan, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <h4>Total Semua Pesanan</h4>
                <div class="number">{{ $totalPesanan }} Order</div>
            </div>
            <div class="stat-card amber">
                <h4>Menunggu Verifikasi</h4>
                <div class="number" style="color: #ffa502;">{{ $pesananPending }} Pending</div>
            </div>
            <div class="stat-card">
                <h4>Total Katalog Produk</h4>
                <div class="number">{{ $totalProduk }} Item</div>
            </div>
        </div>

        <!-- Tabel 5 Transaksi Terbaru -->
        <h3 style="margin-bottom: 14px; font-size: 16px; text-transform: uppercase;">Transaksi Masuk Terbaru</h3>
        <div class="table-box">
        <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Waktu</th>
            <th>Nama Pembeli</th>
            <th>Produk</th>
            <th>Status</th>
            <th>Total Bayar</th>
            <th>Aksi Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pesananTerbaru as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</td>
                <td><strong>{{ $order->nama_pembeli }}</strong></td>
                <td>{{ $order->produk }}</td>
                <td>
                    @php
                        $badgeClass = match($order->status_pesanan) {
                            'DIPROSES' => 'badge-proses',
                            'DIKIRIM'  => 'badge-kirim',
                            'DITERIMA' => 'badge-diterima',
                            default    => 'badge-pending',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $order->status_pesanan }}
                    </span>
                </td>
                <td><strong>Rp {{ number_format((int)$order->total_bayar, 0, ',', '.') }}</strong></td>
                
                <!-- TOMBOL UBAH STATUS BERTAHAP -->
                              <!-- FORM UPDATE STATUS, RESI & LOKASI PAKET -->
                              <td>
                    <form action="{{ route('admin.update.tracking', $order->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 6px; min-width: 210px; margin: 0;">
                        @csrf
                        <select name="status_pesanan" style="padding: 6px; font-size: 12px; border: 1px solid #ced6e0; border-radius: 4px; font-weight: 600;">
                            <option value="PENDING" {{ $order->status_pesanan == 'PENDING' ? 'selected' : '' }}>1. PENDING (Menunggu)</option>
                            <option value="DIPROSES" {{ $order->status_pesanan == 'DIPROSES' ? 'selected' : '' }}>2. DIPROSES (Dikemas)</option>
                            <option value="DIKIRIM" {{ $order->status_pesanan == 'DIKIRIM' ? 'selected' : '' }}>3. DIKIRIM (Dalam Perjalanan)</option>
                            <option value="DITERIMA" {{ $order->status_pesanan == 'DITERIMA' ? 'selected' : '' }}>4. DITERIMA (Sampai Tujuan)</option>
                            <option value="DITOLAK" {{ $order->status_pesanan == 'DITOLAK' ? 'selected' : '' }}>DITOLAK</option>
                        </select>

                        <input type="text" name="nomor_resi" value="{{ $order->nomor_resi }}" placeholder="No. Resi (cth: JNT-882910)" style="padding: 6px; font-size: 12px; border: 1px solid #ced6e0; border-radius: 4px;">

                        <input type="text" name="lokasi_terkini" value="{{ $order->lokasi_terkini }}" placeholder="Lokasi paket (cth: Hub Malang)" style="padding: 6px; font-size: 12px; border: 1px solid #ced6e0; border-radius: 4px;">

                        <button type="submit" style="background: #16161a; color: #ffffff; border: none; padding: 7px 10px; font-size: 11px; font-weight: bold; border-radius: 4px; cursor: pointer;">
                            Update Status & Lokasi
                        </button>
                    </form>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 25px; color: #747d8c;">Belum ada pesanan masuk.</td>
            </tr>
        @endforelse
    </tbody>
</table>

        </div>
    </div>

</body>
</html>
