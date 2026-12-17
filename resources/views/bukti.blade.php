<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran - DISIT ID</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #ffffff; color: #000000; }
        
        /* HEADER HITAM UTAMA KONSISTEN */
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
        .nav-logo { 
            display: flex;
            align-items: center;
            text-decoration: none; 
        }
        .nav-logo span { color: #ff4757; }
        .nav-user { 
            display: flex; 
            align-items: center; 
            gap: 0; 
        }
        .user-name { font-weight: 600; color: #a4b0be; font-size: 14px; }

        /* CONTAINER UTAMA */
        .upload-container { max-width: 650px; margin: 60px auto; padding: 40px; border: 1px solid #ced6e0; border-radius: 8px; background-color: #ffffff; }
        .upload-main-title { font-size: 22px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 25px; text-align: center; border-bottom: 2px solid #000000; padding-bottom: 15px; }
        
        /* Box Instruksi Rekening / QRIS */
        .bank-instruction-box { background-color: #f8f9fa; border: 1px dashed #000000; border-radius: 6px; padding: 25px; margin-bottom: 30px; text-align: center; }
        .bank-badge { display: inline-block; background-color: #000000; color: #ffffff; padding: 5px 12px; font-size: 11px; font-weight: bold; border-radius: 4px; text-transform: uppercase; margin-bottom: 12px; }
        .account-number { font-size: 24px; font-weight: 900; color: #ff4757; letter-spacing: 1px; margin: 8px 0; }
        .total-amount-bold { font-size: 18px; font-weight: 800; color: #000000; margin-top: 10px; }
        
        /* Form Area Upload */
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #2f3542; margin-bottom: 10px; }
        .file-input-wrapper { border: 2px dashed #ced6e0; border-radius: 6px; padding: 30px; text-align: center; cursor: pointer; transition: 0.2s; position: relative; }
        .file-input-wrapper:hover { border-color: #000000; background-color: #f8f9fa; }
        .file-input-real { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .upload-icon { font-size: 32px; margin-bottom: 8px; display: block; }
        
        .btn-finish-transaksi { display: block; width: 100%; background-color: #000000; color: #ffffff; text-align: center; padding: 15px; border-radius: 4px; border: none; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: 0.3s; }
        .btn-finish-transaksi:hover { background-color: #ff4757; }
        
        .qris-placeholder-img { width: 180px; height: 180px; margin: 15px auto; display: block; border: 1px solid #ced6e0; padding: 5px; border-radius: 4px; background: #fff; }
    </style>
</head>
<body>

@php
        $persenDiskon = (date('d') == date('m')) ? 0.20 : ((date('m') == '12') ? 0.15 : 0);
        $subtotal = 0;
        $totalPotongan = 0;

        foreach($keranjang as $item) {
            $hargaItem = $item['harga'] * $item['jumlah'];
            $subtotal += $hargaItem;

            $namaLower = strtolower($item['nama']);
            if ($persenDiskon > 0 && (
                str_contains($namaLower, 'oversized t-shirt') ||
                str_contains($namaLower, 'flannel cyber') ||
                str_contains($namaLower, 'industrial longsleeves') ||
                str_contains($namaLower, 'denim loose fit')
            )) {
                $totalPotongan += $hargaItem * $persenDiskon;
            }
        }

        $totalAkhir = $subtotal - $totalPotongan;
    @endphp


    <!-- HEADER KONSISTEN -->
    <!-- NAVBAR KUNCI STATIS (KONSISTEN DIAM DI TEMPAT & TOMBOL LOGOUT MERAH) -->
<nav>
    <!-- Sisi Kiri: Logo Brand -->
    <a href="/" class="nav-logo">
        <img src="{{ asset('logo.png') }}" alt="Logo DISIT ID" style="height: 40px; width: auto; object-fit: contain; display: block;">
    </a>

    <!-- Sisi Kanan: Menu Navigasi Berurutan Sesuai Halaman Lain -->
    <div class="nav-user" style="display: flex; align-items: center;">
        @if (Route::has('login'))
            @auth
                <!-- 1. Menu HOME -->
                <a href="/" style="color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; margin-right: 25px; line-height: 1;">HOME</a>

                <!-- 2. Ikon KERANJANG Belanja -->
                <a href="{{ route('keranjang') }}" style="text-decoration: none; display: flex; align-items: center; gap: 8px; margin-right: 25px; line-height: 1;">
                    <img src="{{ asset('cart.png') }}" alt="Cart" style="height: 20px; width: auto; object-fit: contain; filter: brightness(0) invert(1); display: block;">
                    <span style="color: #a4b0be; font-size: 14px; font-weight: 600;">({{ count(session()->get('cart', [])) }})</span>
                </a>

                <!-- 3. Ikon AKUN (Mengarah ke Halaman Akun Terpadu) -->
                <a href="{{ route('akun') }}" style="text-decoration: none; display: flex; align-items: center; margin-right: 8px; line-height: 1;">
                    <img src="{{ asset('akun.png') }}" alt="Akun" style="height: 20px; width: auto; object-fit: contain; filter: brightness(0) invert(1); display: block;">
                </a>
                
                <!-- 4. Tampilan Nama Pengguna & Tombol Keluar Merah Konsisten -->
                <span class="user-name" style="margin-right: 15px; color: #ffffff; font-size: 14px; font-weight: 600; line-height: 1; display: flex; align-items: center;">{{ Auth::user()->name }}</span>
                
                <form method="POST" action="{{ route('logout') }}" style="display: flex; align-items: center; margin: 0; padding: 0;">
                    @csrf
                    <button type="submit" style="background-color: #ff4757; color: #ffffff; border: none; padding: 8px 16px; font-size: 12px; font-weight: bold; border-radius: 4px; cursor: pointer; line-height: 1; height: 32px; display: flex; align-items: center; justify-content: center; box-sizing: border-box; transition: 0.2s;" onmouseover="this.style.backgroundColor='#ff6b81';" onmouseout="this.style.backgroundColor='#ff4757';">Keluar</button>
                </form>
            @else
                <!-- Tampilan Jika Belum Login -->
                <a href="{{ route('login') }}" style="color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; margin-right: 10px; line-height: 1;">Login Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" style="background-color: #ff4757; color: #ffffff; text-decoration: none; padding: 8px 16px; font-size: 12px; font-weight: bold; border-radius: 4px; line-height: 1;">Daftar Akun</a>
                @endif
            @endauth
        @endif
    </div>
</nav>


<main class="upload-container">
        <h1 class="upload-main-title">Pembayaran Virtual Account</h1>

        @php
            $kodeBank = ($metodeTerpilih == 'BCA') ? '12608' : (($metodeTerpilih == 'BNI') ? '8808' : '9001');
            $nomorVA  = $kodeBank . str_pad(Auth::id() ?? 1, 4, '0', STR_PAD_LEFT) . rand(100000, 999999);
        @endphp

        <!-- STATUS MENUNGGU PEMBAYARAN -->
        <div id="box-menunggu">
            <div style="display: flex; justify-content: space-between; align-items: center; background: #fff3cd; border: 1px solid #ffeeba; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;">
                <span style="font-size: 13px; font-weight: 700; color: #856404;">Selesaikan pembayaran dalam</span>
                <span id="countdown-timer" style="font-size: 15px; font-weight: 900; color: #ff4757;">23:59:59</span>
            </div>

            <div class="bank-instruction-box">
                <span class="bank-badge">{{ $metodeTerpilih }} Virtual Account</span>

                @if($metodeTerpilih == 'BCA' || $metodeTerpilih == 'BNI')
                    <p style="font-size: 13px; color: #57606f; margin-top: 8px;">No. Virtual Account (Otomatis Dicek):</p>
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin: 10px 0;">
                        <div class="account-number" style="margin: 0; font-size: 22px;">{{ $nomorVA }}</div>
                        <button type="button" onclick="salinTeks('{{ $nomorVA }}', this)" style="background: #16161a; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer;">
                            SALIN
                        </button>
                    </div>
                    <p style="font-size: 12px; color: #747d8c;">Nama Virtual Account: <strong>DISIT ID / {{ strtoupper(Auth::user()->name ?? 'PELANGGAN') }}</strong></p>
                @else
                    <p style="font-size: 13px; color: #57606f; margin-top: 8px;">Scan QRIS (GoPay / OVO / DANA / ShopeePay):</p>
                    <img src="https://qrserver.com{{ $nomorVA }}-RP{{ $totalAkhir }}" alt="QRIS DISIT ID" class="qris-placeholder-img">
                @endif

                <div class="total-amount-bold" style="margin-top: 15px; padding-top: 12px; border-top: 1px dashed #ced6e0;">
                    Total Pembayaran: <span style="color: #ff4757;">Rp {{ number_format($totalAkhir, 0, ',', '.') }}</span>
                    <button type="button" onclick="salinTeks('{{ $totalAkhir }}', this)" style="margin-left: 8px; background: #e1e8ed; color: #16161a; border: none; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; cursor: pointer;">
                        Salin Nominal
                    </button>
                </div>
            </div>

            <!-- PETUNJUK SINGKAT ALA SHOPEE -->
            <div style="background: #f8f9fa; border: 1px solid #e1e8ed; border-radius: 6px; padding: 15px; margin-bottom: 20px; font-size: 13px; color: #2f3542; line-height: 1.6;">
                <strong>Cara Bayar Cepat:</strong><br>
                1. Klik <strong>SALIN</strong> pada nomor Virtual Account di atas.<br>
                2. Buka m-Banking / e-Wallet Anda, pilih menu <strong>Virtual Account</strong>, lalu tempel nomor VA.<br>
                3. Nominal tagihan muncul otomatis. Setelah transfer berhasil, sistem otomatis menyelesaikan pesanan Anda.
            </div>

            <!-- FORM TERSEMBUNYI UNTUK SUBMIT OTOMATIS -->
            <form id="form-va-otomatis" action="{{ route('transaksi.selesai') }}" method="POST">
                @csrf
                <input type="hidden" name="metode_pembayaran" value="{{ $metodeTerpilih }} Virtual Account ({{ $nomorVA }})">
                <button type="button" onclick="simulasiBayarSukses()" class="btn-finish-transaksi">
                    Cek Status Pembayaran (Simulasi Sudah Transfer)
                </button>
            </form>
        </div>

        <!-- POPUP / TAMPILAN SUKSES OTOMATIS ALA SHOPEE -->
        <div id="box-sukses" style="display: none; text-align: center; padding: 30px 10px;">
            <div style="width: 70px; height: 70px; background: #2ed573; color: #fff; font-size: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                ✓
            </div>
            <h2 style="font-size: 20px; font-weight: 800; color: #16161a; margin-bottom: 8px;">Pembayaran Berhasil Diverifikasi!</h2>
            <p style="font-size: 14px; color: #57606f; margin-bottom: 20px;">
                Transaksi Anda sebesar <strong>Rp {{ number_format($totalAkhir, 0, ',', '.') }}</strong> telah diterima otomatis oleh sistem.<br>
                Mengalihkan ke halaman rincian pesanan...
            </p>
        </div>
    </main>

    <script>
        function salinTeks(teks, tombol) {
            navigator.clipboard.writeText(teks);
            const teksAsli = tombol.innerText;
            tombol.innerText = "TERSALIN ✓";
            tombol.style.background = "#2ed573";
            tombol.style.color = "#fff";
            setTimeout(() => {
                tombol.innerText = teksAsli;
                tombol.style.background = "";
                tombol.style.color = "";
            }, 2000);
        }

        function simulasiBayarSukses() {
            document.getElementById('box-menunggu').style.display = 'none';
            document.getElementById('box-sukses').style.display = 'block';
            setTimeout(() => {
                document.getElementById('form-va-otomatis').submit();
            }, 1800);
        }

        // Hitung mundur 24 jam
        let sisaDetik = 86399;
        setInterval(() => {
            if (sisaDetik <= 0) return;
            sisaDetik--;
            const jam = String(Math.floor(sisaDetik / 3600)).padStart(2, '0');
            const mnt = String(Math.floor((sisaDetik % 3600) / 60)).padStart(2, '0');
            const dtk = String(sisaDetik % 60).padStart(2, '0');
            document.getElementById('countdown-timer').innerText = `${jam}:${mnt}:${dtk}`;
        }, 1000);
    </script>

</body>
</html>
