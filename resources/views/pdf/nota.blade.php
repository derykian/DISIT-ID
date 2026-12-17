<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pemesanan - DISIT.ID</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; font-size: 13px; margin: 0; padding: 20px; }
        .container { max-width: 480px; margin: 0 auto; border: 1px solid #ddd; padding: 25px; border-radius: 8px; }
        .header { text-align: center; border-bottom: 1px dashed #ccc; padding-bottom: 15px; margin-bottom: 15px; }
        .brand { font-size: 22px; font-weight: bold; letter-spacing: 1px; margin: 0; }
        .sub-brand { font-size: 10px; color: #777; letter-spacing: 2px; margin: 2px 0 10px; }
        .title { font-weight: bold; font-size: 13px; margin: 5px 0 2px; }
        .meta { font-size: 11px; color: #666; margin: 0; }
        .section-title { font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 5px; margin: 15px 0 8px; text-transform: uppercase; }
        .info-text { font-size: 12px; line-height: 1.5; margin: 0; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 6px 0; font-size: 12px; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #ccc; margin: 12px 0; }
        .total-row td { font-size: 15px; font-weight: bold; color: #d32f2f; padding-top: 10px; }
        .footer { text-align: center; margin-top: 20px; font-size: 11px; color: #666; }
        .status-badge { color: #d97706; font-weight: bold; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="brand">DISIT.ID</h1>
            <p class="sub-brand">STREETWEAR MOVEMENT</p>
            <p class="title">NOTA PEMESANAN RESMI</p>
            <p class="meta">No: INV-{{ date('Ymd') }}-00{{ $order->id }}</p>
            <p class="meta">Tanggal: {{ $order->created_at->format('d M Y - H:i') }} WIB</p>
        </div>

        <p class="info-text">
            <strong>Tujuan Pengiriman:</strong><br>
            Nama: {{ $order->nama_pembeli }}<br>
            Alamat: Jl. Lowokwaru No. 45, Kota Malang, Jawa Timur
        </p>

        <div class="section-title">Rincian Barang</div>
        <table>
            <tr>
                <td>
                    <span class="bold">{{ strtoupper($order->produk) }}</span><br>
                    <span style="font-size: 11px; color: #777;">Ukuran: L / Warna: Hitam (1x)</span>
                </td>
                <td class="text-right bold">Rp {{ number_format((int)$order->total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table>
            <tr>
                <td style="color: #666;">Subtotal Produk</td>
                <td class="text-right">Rp {{ number_format((int)$order->total_bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="color: #666;">Ongkos Kirim</td>
                <td class="text-right" style="color: #16a34a;">Rp 0 (FREE)</td>
            </tr>
            <tr class="total-row">
                <td>TOTAL BAYAR</td>
                <td class="text-right">Rp {{ number_format((int)$order->total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="footer">
            Metode: Transfer Bank BCA<br>
            <div class="status-badge">Status: {{ $order->status_pesanan }}</div>
        </div>
    </div>
</body>
</html>
