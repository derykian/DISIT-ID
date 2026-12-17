<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Bulanan Admin - DISIT.ID</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f5f7; margin: 0; color: #222; }
        nav { background-color: #111; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .brand { font-size: 22px; font-weight: bold; color: white; text-decoration: none; }
        .brand span { color: #ff4757; }
        .container { max-width: 1050px; margin: 35px auto; padding: 0 20px; }
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .filter-form { display: flex; gap: 10px; align-items: center; background: white; padding: 12px 18px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        select, button { padding: 8px 14px; border-radius: 5px; border: 1px solid #ccc; font-size: 14px; }
        .btn-filter { background-color: #111; color: white; border: none; cursor: pointer; font-weight: bold; }
        .btn-print { background-color: #dc2626; color: white; border: none; cursor: pointer; font-weight: bold; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); border-left: 4px solid #111; }
        .card.red { border-left-color: #dc2626; }
        .card h4 { margin: 0 0 8px; font-size: 13px; color: #666; text-transform: uppercase; }
        .card .value { font-size: 24px; font-weight: bold; color: #111; }
        .table-box { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #111; color: white; text-align: left; padding: 14px 16px; font-size: 13px; }
        td { padding: 14px 16px; border-bottom: 1px solid #eee; font-size: 14px; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; }
        .badge-pending { background: #fef3c7; color: #d97706; }
        .badge-proses { background: #dbeafe; color: #1d4ed8; }
        .badge-kirim { background: #f3e8ff; color: #7e22ce; }
        .badge-diterima { background: #dcfce7; color: #15803d; }

        /* Tombol Ubah Status */
        .btn-aksi { padding: 6px 12px; border: none; border-radius: 5px; font-size: 12px; font-weight: bold; color: white; cursor: pointer; }
        .btn-proses { background-color: #1d4ed8; }
        .btn-proses:hover { background-color: #1e40af; }
        .btn-kirim { background-color: #d97706; }
        .btn-kirim:hover { background-color: #b45309; }

        @media print { .filter-form, nav, .kolom-aksi { display: none; } }
    </style>
</head>
<body>

    <nav>
    <a href="/admin" class="nav-logo">
            <img src="{{ asset('logo.png') }}" alt="Logo DISIT ID" style="height: 40px; width: auto; object-fit: contain; display: block;">
            
        </a>

        <div class="nav-user" style="display: flex; align-items: center;">
            <!-- Nama Admin dengan Ikon Akun -->
            <div style="display: flex; align-items: center; margin-right: 20px;">
            </div>

           
        <a href="/admin" style="color: white; text-decoration: none; font-size: 13px; font-weight: bold;">← Kembali ke Dashboard</a>
    </nav>

    <div class="container">
        <div class="header-box">
            <div>
                <h2 style="margin: 0;">Laporan Rekap Bulanan</h2>
                <p style="margin: 4px 0 0; color: #666; font-size: 14px;">Ringkasan penjualan dan transaksi masuk toko DISIT.ID</p>
            </div>

            <!-- Form Filter Bulan & Tahun -->
            <form method="GET" action="{{ route('admin.rekap') }}" class="filter-form">
                <select name="bulan">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                        </option>
                    @endfor
                </select>

                <select name="tahun">
                    <option value="2025" {{ $tahun == 2025 ? 'selected' : '' }}>2025</option>
                    <option value="2026" {{ $tahun == 2026 ? 'selected' : '' }}>2026</option>
                </select>

                <button type="submit" class="btn-filter">Tampilkan</button>
                <button type="button" onclick="window.print()" class="btn-print">Cetak Laporan</button>
            </form>
        </div>

        <!-- Kartu Ringkasan Omzet -->
        <div class="summary-grid">
            <div class="card">
                <h4>Total Transaksi (Periode {{ $bulan }}/{{ $tahun }})</h4>
                <div class="value">{{ $transaksi->count() }} Pesanan</div>
            </div>
            <div class="card red">
                <h4>Total Pendapatan Bersih</h4>
                <div class="value" style="color: #dc2626;">Rp {{ number_format((int)$totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Tabel Rincian Transaksi -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Pembeli</th>
                        <th>Produk Dibeli</th>
                        <th>Status</th>
                        <th>Total Bayar</th>
                        <th class="kolom-aksi">Aksi Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>#{{ $item->id }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}</td>
                            <td><strong>{{ $item->nama_pembeli }}</strong></td>
                            <td>{{ $item->produk }}</td>
                            <td>
                                @php
                                    $badgeClass = match($item->status_pesanan) {
                                        'DIPROSES' => 'badge-proses',
                                        'DIKIRIM'  => 'badge-kirim',
                                        'DITERIMA' => 'badge-diterima',
                                        default    => 'badge-pending',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ $item->status_pesanan }}
                                </span>
                            </td>
                            <td><strong>Rp {{ number_format((int)$item->total_bayar, 0, ',', '.') }}</strong></td>
                            
                            <!-- KOLOM TOMBOL UBAH STATUS -->
                            <td class="kolom-aksi">
                                <form action="{{ url('/admin/orders/' . $item->id . '/status') }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')

                                    @if($item->status_pesanan == 'PENDING')
                                        <button type="submit" name="status_pesanan" value="DIPROSES" class="btn-aksi btn-proses">
                                            Terima & Proses
                                        </button>
                                    @elseif($item->status_pesanan == 'DIPROSES')
                                        <button type="submit" name="status_pesanan" value="DIKIRIM" class="btn-aksi btn-kirim">
                                            Kirim Pesanan
                                        </button>
                                    @elseif($item->status_pesanan == 'DIKIRIM')
                                        <span style="font-size: 12px; color: #7e22ce; font-weight: 600;">Menunggu Pembeli</span>
                                    @elseif($item->status_pesanan == 'DITERIMA')
                                        <span style="font-size: 12px; color: #15803d; font-weight: bold;">✓ Selesai Diterima</span>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #888;">
                                Belum ada data transaksi penjualan pada bulan dan tahun ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
