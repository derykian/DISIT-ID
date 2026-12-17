@php
    // Data Default (Kaos Oversize Utama)
    $namaProduk = "Oversized T-Shirt Black";
    $hargaProduk = 149000;
    $gambarProduk = "produk-kaos.png";
    $deskripsiProduk = "Kaos oversize premium dengan potongan rileks khas urban streetwear. Menggunakan bahan 100% Cotton Combed 24s heavy-weight yang tebal namun tetap adem.";
    
    // Inisialisasi default variabel stok agar tidak error undefine
    $stokSisa = 66;
    $stokTerjual = 84;

    if ($produk == 'hoodie') {
        $namaProduk = "HEAVYWEIGHT STREET HOODIE";
        $hargaProduk = 299000;
        $gambarProduk = "produk-hoodie.png";
        $deskripsiProduk = "Hoodie streetwear esensial dengan potongan drop-shoulder yang tebal dan nyaman menggunakan material Cotton Fleece 330gsm.";
        $stokSisa = 0; // Mengikuti efek sold out
        $stokTerjual = 150;
    } elseif ($produk == 'tas') {
        $namaProduk = "EXCLUSIVE SLING BAG";
        $hargaProduk = 125000;
        $gambarProduk = "produk-tas.png";
        $deskripsiProduk = "Tas selempang taktis minimalis menggunakan material Cordura anti-air berkualitas tinggi.";
        $stokSisa = 12;
        $stokTerjual = 45;
    } elseif ($produk == 'flanel-cyber-punk-shirt') {
        // KUNCI UTAMA: COCOK DENGAN SLUG UTAMA BERANDA
        $namaProduk = "Flannel Cyber Punk Shirt";
        $hargaProduk = 189000;
        $gambarProduk = "Flanel cyber punk shirt/Flanel Cyberpunk Shirt hitam.jpg.jpeg"; 
        $deskripsiProduk = "Kemeja flanel premium dengan kombinasi motif kotak urban cyber punk eksklusif dengan material akrilik wol tebal.";
        $stokSisa = 25;
        $stokTerjual = 60;
        
        // Data Varian Gambar untuk tombol interaktif Shopee
        $varianWarna = [
            'hitam' => 'Flanel cyber punk shirt/Flanel Cyberpunk Shirt hitam.jpg.jpeg',
            'merah' => 'Flanel cyber punk shirt/Flanel Cyberpunk Shirt merah.jpg.jpeg',
            'putih' => 'Flanel cyber punk shirt/Flanel Cyberpunk Shirt putih.jpg.jpeg',
        ];
    } elseif ($produk == 'minimalist-street-polo') {
        $namaProduk = "Minimalist Street Polo";
        $hargaProduk = 135000;
        
        // Gambar default pertama kali masuk halaman detail (Warna Hitam)
        $gambarProduk = "Minimalist street polo/Minimalist Street Polo hitam.jpg.jpeg"; 
        
        $deskripsiProduk = "Kaos polo modern berkerah rapi dengan material premium pique cotton knit. Memiliki potongan regular fit yang pas di badan, memberikan kesan semi-formal namun tetap kasual khas urban minimalis.";
        $stokSisa = 30;
        $stokTerjual = 15;

        // PENTING: Mendaftarkan 3 gambar varian warna polo dari folder Anda
        $varianWarna = [
            'hitam' => 'Minimalist street polo/Minimalist Street Polo hitam.jpg.jpeg',
            'merah' => 'Minimalist street polo/Minimalist Street Polo merah.jpg.jpeg',
            'putih' => 'Minimalist street polo/Minimalist Street Polo putih.jpg.jpeg',
        ];
    } elseif ($produk == 'industrial-longsleeves-tee') {
        $namaProduk = "Industrial Longsleeves Tee";
        $hargaProduk = 169000;
        
        // Gambar default saat pertama kali masuk (Warna Hitam)
        $gambarProduk = "Industrial longsleeves tee/Industrial Long sleeves Tee hitam.jpg.jpeg"; 
        
        $deskripsiProduk = "Kaos lengan panjang bertema industrial streetwear dengan rib rajut tebal di ujung pergelangan tangan. Terbuat dari material premium cotton combed yang nyaman dipakai sepanjang hari.";
        $stokSisa = 18;
        $stokTerjual = 40;

        // PENTING: Mendaftarkan 3 jalur gambar varian warna longsleeves sesuai nama filenya
        $varianWarna = [
            'hitam' => 'Industrial longsleeves tee/Industrial Long sleeves Tee hitam.jpg.jpeg', // Spasi di 'Long sleeves'
            'merah' => 'Industrial longsleeves tee/Industrial Longsleeves Tee merah.jpg.jpeg',
            'putih' => 'Industrial longsleeves tee/Industrial Longsleeves Tee putih.jpg.jpeg',
        ];
    } elseif ($produk == 'cargo-short-pants-utility') {
        $namaProduk = "Cargo Short Pants Utility";
        $hargaProduk = 155000;
        
        // Gambar default saat pertama kali masuk halaman detail (Warna Hitam)
        $gambarProduk = "cargo short pants utility/cargo short pants utility hitam.jpg"; 
        
        $deskripsiProduk = "Celana pendek kargo taktis dengan kantong multi-saku serbaguna. Menggunakan material kain drill/twill katun yang kokoh, jepitan jahitan bar-tack anti-robek, sangat pas untuk melengkapi outfit streetwear bawah Anda.";
        $stokSisa = 22;
        $stokTerjual = 55;

        // Mendaftarkan 3 gambar varian warna celana pendek kargo dari folder Anda
        $varianWarna = [
            'hitam' => 'cargo short pants utility/cargo short pants utility hitam.jpg',
            'merah' => 'cargo short pants utility/cargo short pants utility merah.jpg',
            'putih' => 'cargo short pants utility/cargo short pants utility putih.jpg',
        ];
    } elseif ($produk == 'denim-loose-fit-long-pants') {
        $namaProduk = "Denim Loose Fit Long Pants";
        $hargaProduk = 279000;
        
        // Gambar default saat pertama kali masuk (Warna Hitam)
        $gambarProduk = "denim loose fit long pants/Denim Loose Fit Long Pants hitam.jpg.jpeg"; 
        
        $deskripsiProduk = "Celana jeans denim panjang berpotongan longgar (loose fit style) ala era 90-an skateboard culture. Menggunakan bahan denim non-stretch 13.5oz tebal berkualitas tinggi dengan efek washed yang natural.";
        $stokSisa = 14;
        $stokTerjual = 29;

        // Mendaftarkan 3 gambar varian warna jeans panjang dari folder Anda
        $varianWarna = [
            'hitam' => 'denim loose fit long pants/Denim Loose Fit Long Pants hitam.jpg.jpeg',
            'merah' => 'denim loose fit long pants/Denim Loose Fit Long Pants merah.jpg.jpeg',
            'putih' => 'denim loose fit long pants/Denim Loose Fit Long Pants putih.jpg.jpeg',
        ];
    } elseif ($produk == 'tactical-urban-backpack') {
        $namaProduk = "Tactical Urban Backpack";
        $hargaProduk = 349000;
        
        // Gambar default saat pertama kali masuk (Warna Hitam)
        $gambarProduk = "tactical urban backpack/Tactical Urban Backpack hitam.jpg.jpeg"; 
        
        $deskripsiProduk = "Tas ransel komuter berkapasitas besar yang dilengkapi dengan slot laptop khusus berbusa tebal dan sistem tali Molle taktis. Menggunakan nilon cordura waterproof jaminan kekuatan maksimal.";
        $stokSisa = 9;
        $stokTerjual = 33;

        // Mendaftarkan 3 gambar varian warna tas ransel dari folder Anda
        $varianWarna = [
            'hitam' => 'tactical urban backpack/Tactical Urban Backpack hitam.jpg.jpeg',
            'merah' => 'tactical urban backpack/Tactical Urban Backpack merah.jpg.jpeg',
            'putih' => 'tactical urban backpack/Tactical Urban Backpack putih.jpg.jpeg',
        ];
    } elseif ($produk == 'street-movement-waistbag') {
        $namaProduk = "Street Movement Waistbag";
        $hargaProduk = 115000;
        
        // Gambar default saat pertama kali masuk (Warna Hitam)
        $gambarProduk = "street movement waistbag/Street Movement Waistbag hitam.jpg.jpeg"; 
        
        $deskripsiProduk = "Tas pinggang praktis berdesain compact untuk pergerakan dinamis di perkotaan. Sangat pas untuk menyimpan smartphone, dompet, kunci, dan aksesoris kecil secara ringkas.";
        $stokSisa = 40;
        $stokTerjual = 88;

        // Mendaftarkan 3 gambar varian warna waistbag dari folder Anda
        $varianWarna = [
            'hitam' => 'street movement waistbag/Street Movement Waistbag hitam.jpg.jpeg',
            'merah' => 'street movement waistbag/Street Movement Waistbag merah.jpg.jpeg',
            'putih' => 'street movement waistbag/Street Movement Waistbag putih.jpg.jpeg',
        ];
    } elseif ($produk == 'canvas-raw-urban-totebag') {
        $namaProduk = "Canvas Raw Urban Totebag";
        $hargaProduk = 99000;
        
        // Gambar default saat pertama kali masuk (Warna Hitam)
        $gambarProduk = "canvas raw urban totebag/Canvas Raw Urban Tote Bag hitam.jpg.jpeg"; 
        
        $deskripsiProduk = "Tas jinjing totebag berbahan kain kanvas katun mentah (raw canvas) tebal alami dengan sablon grafis DISIT.ID berdaya tahan tinggi. Cocok untuk belanja maupun kuliah santai.";
        $stokSisa = 50;
        $stokTerjual = 112;

        // Mendaftarkan 3 jalur gambar varian warna totebag sesuai nama filenya di folder
        $varianWarna = [
            'hitam' => 'canvas raw urban totebag/Canvas Raw Urban Tote Bag hitam.jpg.jpeg',
            'merah' => 'canvas raw urban totebag/baju Canvas Raw Urban Tote Bag merah.jpg.jpeg', // Ada kata 'baju' di awal
            'putih' => 'canvas raw urban totebag/Canvas Raw Urban Tote Bag putih.jpg.jpeg',
        ];
    }
    // LOGIKA DISKON OTOMATIS UNTUK PRODUK PROMO
    $persenDiskon = (date('d') == date('m')) ? 0.20 : ((date('m') == '12') ? 0.15 : 0);
    $namaLower    = strtolower($namaProduk);
    $isPromo      = $persenDiskon > 0 && (
        str_contains($namaLower, 'oversized t-shirt') ||
        str_contains($namaLower, 'flannel cyber') ||
        str_contains($namaLower, 'industrial longsleeves') ||
        str_contains($namaLower, 'denim loose fit')
    );
    $hargaPromo   = $isPromo ? ($hargaProduk * (1 - $persenDiskon)) : $hargaProduk;


@endphp



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Varian - DISIT ID</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #ffffff; color: #000000; }
        
        /* HEADER HITAM UTAMA */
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
        
        .btn-auth { display: inline-block; padding: 6px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px; cursor: pointer; transition: 0.3s; }
        .btn-logout { background-color: #ff4757; color: #ffffff; border: none; }
        .btn-logout:hover { background-color: #ff6b81; }

        /* KONTEN DETAIL PRODUK */
        .detail-container { max-width: 1200px; margin: 50px auto; padding: 0 40px; display: flex; gap: 50px; }
        .product-image-large { width: 50%; height: 500px; background-color: #f5f6fa; border: 1px solid #e1e8ed; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .product-image-large img { width: 100%; height: 100%; object-fit: contain; }
        
        .product-selection-info { width: 50%; display: flex; flex-direction: column; gap: 20px; }
        .product-brand { font-size: 12px; font-weight: bold; letter-spacing: 2px; color: #747d8c; text-transform: uppercase; }
        .product-title { font-size: 2.2rem; font-weight: 800; color: #000000; line-height: 1.2; }
        .product-price { font-size: 1.5rem; font-weight: bold; color: #ff4757; }
        
        .variant-section { margin-top: 10px; }
        .variant-section h4 { font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #2f3542; margin-bottom: 10px; font-weight: 700; }
        .variant-options { display: flex; gap: 10px; }
        
        .box-option { border: 1px solid #ced6e0; padding: 10px 18px; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; transition: 0.2s; background: #ffffff; text-transform: uppercase; }
        .box-option:hover, .box-option.selected { border-color: #000000; background-color: #000000; color: #ffffff; }
        
        .btn-add-cart { display: block; width: 100%; max-width: 300px; background-color: #ff4757; color: white; border: none; padding: 15px; border-radius: 4px; font-size: 15px; font-weight: bold; cursor: pointer; text-align: center; text-decoration: none; transition: 0.3s; margin-top: 20px; box-shadow: 0 4px 15px rgba(255, 71, 87, 0.2); }
        .btn-add-cart:hover { background-color: #ff6b81; transform: translateY(-2px); }
        
        .btn-back { display: inline-block; color: #747d8c; text-decoration: none; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .btn-back:hover { color: #000000; }
                /* 3. KOMPONEN ULASAN / REVIEW PRODUK */
                .reviews-wrapper { max-width: 1200px; margin: 30px auto 50px auto; padding: 0 40px; border-top: 1px solid #e1e8ed; padding-top: 40px; }
        .reviews-heading { font-size: 20px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .reviews-heading span { font-size: 14px; color: #747d8c; font-weight: 600; }
        
        .review-card { padding: 20px 0; border-bottom: 1px solid #f1f2f6; display: flex; flex-direction: column; gap: 8px; }
        .review-header { display: flex; justify-content: space-between; align-items: center; }
        .review-user-info { display: flex; align-items: center; gap: 10px; }
        .review-avatar { width: 32px; height: 32px; background-color: #f5f6fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px; color: #2f3542; border: 1px solid #ced6e0; }
        .review-name { font-size: 14px; font-weight: 700; color: #2f3542; }
        .review-date { font-size: 12px; color: #a4b0be; }
        
        .stars-container { color: #ffa502; font-size: 14px; }
        .review-text { font-size: 14px; color: #57606f; line-height: 1.5; padding-left: 42px; }
        .review-variant-badge { font-size: 11px; font-weight: bold; background-color: #f1f2f6; color: #747d8c; padding: 3px 8px; border-radius: 3px; margin-left: 42px; width: fit-content; text-transform: uppercase; }

                /* 4. FORM INPUT ULASAN MODEREN STYLE SHOPEE */
                .add-review-box { background-color: #f8f9fa; border: 1px solid #e1e8ed; border-radius: 8px; padding: 25px; margin-bottom: 35px; }
        .add-review-title { font-size: 14px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 15px; color: #16161a; }
        .rating-select-group { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .rating-stars-input { display: flex; flex-direction: row-reverse; gap: 5px; }
        .rating-stars-input input { display: none; }
        .rating-stars-input label { font-size: 22px; color: #ced6e0; cursor: pointer; transition: 0.2s; }
        .rating-stars-input input:checked ~ label, .rating-stars-input label:hover, .rating-stars-input label:hover ~ label { color: #ffa502; }
        .review-textarea { width: 100%; height: 90px; padding: 12px; border: 1px solid #ced6e0; border-radius: 4px; font-size: 13px; outline: none; resize: none; margin-bottom: 15px; font-family: inherit; }
        .review-textarea:focus { border-color: #000000; }
        .upload-photo-btn { display: inline-flex; align-items: center; gap: 8px; background-color: #ffffff; border: 1px dashed #ced6e0; padding: 8px 15px; border-radius: 4px; font-size: 12px; font-weight: bold; color: #57606f; cursor: pointer; transition: 0.2s; }
        .upload-photo-btn:hover { border-color: #ff4757; color: #ff4757; }
        .btn-submit-review { background-color: #16161a; color: #ffffff; border: none; padding: 10px 20px; font-size: 12px; font-weight: bold; border-radius: 4px; cursor: pointer; text-transform: uppercase; float: right; transition: 0.2s; }
        .btn-submit-review:hover { background-color: #ff4757; }
        
        /* Thumbnail Foto di Review List */
        .review-attached-photo { width: 70px; height: 70px; border-radius: 4px; object-fit: cover; margin-top: 8px; margin-left: 42px; border: 1px solid #e1e8ed; cursor: pointer; }

    </style>
</head>
<body>

    <!-- NAVBAR KUNCI STATIS DIAM DI TEMPAT -->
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

    <!-- KONTEN HALAMAN UTAMA DETAIL PRODUK -->
    <div class="detail-container">
        
        <!-- Sisi Kiri: Gambar Baju -->
        <div class="product-image-large">
    <img id="main-product-image" src="{{ asset($gambarProduk) }}" alt="{{ $namaProduk }}">
</div>

        
        <!-- Sisi Kanan: Panel Form Varian & Stok -->
        <!-- Sisi Kanan: Panel Form Varian & Stok -->
        <div class="product-selection-info">
            <a href="/" class="btn-back">← Kembali ke HOME</a>
            
            <span class="product-brand">DISIT ID</span>
            <h1 class="product-title">{{ $namaProduk }}</h1>

            @if($isPromo)
                <div style="display: flex; align-items: center; gap: 12px; margin: 10px 0 20px;">
                    <span style="font-size: 26px; font-weight: 800; color: #ff4757;">
                        Rp {{ number_format($hargaPromo, 0, ',', '.') }}
                    </span>
                    <span style="font-size: 16px; color: #a4b0be; text-decoration: line-through;">
                        Rp {{ number_format($hargaProduk, 0, ',', '.') }}
                    </span>
                    <span style="background-color: #ff4757; color: #ffffff; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 4px;">
                        {{ date('d') == date('m') ? 'DISKON 20%' : 'DISKON 15%' }}
                    </span>
                </div>
            @else
                <div style="font-size: 26px; font-weight: 800; color: #ff4757; margin: 10px 0 20px;">
                    Rp {{ number_format($hargaProduk, 0, ',', '.') }}
                </div>
            @endif
            <!-- =================================================== -->
            <!-- TAMBAHAN: KOMPONEN PILIHAN VARIAN WARNA INTERAKTIF  -->
            <!-- =================================================== -->
            

            <!-- KOTAK MONITORING STOK DINAMIS -->
            <div style="margin: 15px 0; padding: 15px; background-color: #f8f9fa; border: 1px solid #ced6e0; border-radius: 6px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                    <span style="color: #57606f; font-weight: 600;">STATUS KETERSEDIAAN:</span>
                    @if($stokSisa > 0)
                        <span style="color: #2ed573; font-weight: bold; text-transform: uppercase;">Tersedia</span>
                    @else
                        <span style="color: #ff4757; font-weight: bold; text-transform: uppercase;">Stok Habis</span>
                    @endif
                </div>
                
                <!-- Informasi Baris Detail Stok Real-Time -->
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px;">
                    <div style="color: #2f3542;">
                        Sisa Stok: <strong style="color: #000000; font-size: 16px;">{{ $stokSisa }}</strong> Pcs
                    </div>
                    <div style="color: #747d8c; font-size: 12px; font-weight: 600;">
                        Sudah Terjual: <strong>{{ $stokTerjual }}</strong> Pcs
                    </div>
                </div>
            </div>


           <!-- Notifikasi Sukses / Error -->
@if(session('success'))
    <div style="background: #2ed573; color: white; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-size: 13px; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background: #ff4757; color: white; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-size: 13px; font-weight: bold;">
        Terjadi kesalahan input. Silakan periksa kembali pilihan varian Anda.
    </div>
@endif


  
            @csrf
                
                <!-- Pemilihan Ukuran -->
                <div class="variant-section">
                    <h4>Ukuran</h4>
                    <div class="variant-options">
                        <label><input type="radio" name="ukuran" value="S" style="display:none;"><span class="box-option">S</span></label>
                        <label><input type="radio" name="ukuran" value="M" style="display:none;"><span class="box-option">M</span></label>
                        <label><input type="radio" name="ukuran" value="L" style="display:none;" checked><span class="box-option selected">L</span></label>
                        <label><input type="radio" name="ukuran" value="XL" style="display:none;"><span class="box-option">XL</span></label>
                        <label><input type="radio" name="ukuran" value="XXL" style="display:none;"><span class="box-option">XXL</span></label>
                    </div>
                </div>

                            <!-- KOTAK KETERANGAN DESKRIPSI PRODUK (BARU) -->
            <div class="product-description-box" style="margin-top: 15px; border-top: 1px dashed #e1e8ed; padding-top: 15px;">
                <h4 style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #2f3542; margin-bottom: 8px; font-weight: 700;">INFORMASI & SPESIFIKASI</h4>
                <p style="font-size: 13px; color: #57606f; line-height: 1.6; text-align: justify;">
                    {{ $deskripsiProduk }}
                </p>
                <ul style="list-style: none; font-size: 12px; color: #747d8c; margin-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                    <li>• Model: UNISEX (Bisa dipakai Pria & Wanita)</li>
                    <li>• Standar Kualitas Distro Independent Premium</li>
                </ul>
            </div>

                
                <!-- Pemilihan Warna -->
                <!-- Area Varian Warna Bawaan Yang Asli & Dinamis -->
                <div class="variant-section" style="margin: 15px 0;">
    <h4>WARNA</h4>
    <div class="variant-options">
        @if(isset($varianWarna))
            @foreach($varianWarna as $warna => $pathGambar)
                <label onclick="pilihWarna('{{ asset($pathGambar) }}')">
                    <input type="radio" name="warna" value="{{ $warna }}" style="display:none;" {{ $loop->first ? 'checked' : '' }}>
                    <span class="box-option {{ $loop->first ? 'selected' : '' }}">{{ strtoupper($warna) }}</span>
                </label>
            @endforeach
        @else
            @foreach(['hitam','putih','biru','merah'] as $warna)
                <label>
                    <input type="radio" name="warna" value="{{ $warna }}" style="display:none;" {{ $loop->first ? 'checked' : '' }}>
                    <span class="box-option {{ $loop->first ? 'selected' : '' }}">{{ strtoupper($warna) }}</span>
                </label>
            @endforeach
        @endif
    </div>
</div>

<!-- SATU FORM UTUH PROSES TAMBAH KERANJANG -->
<form action="{{ route('keranjang.tambah', $produk) }}" method="POST" onsubmit="setLoading()">
    @csrf
    
    <!-- Input tersembunyi untuk menyimpan warna terpilih -->
    <input type="hidden" name="warna" id="input-warna" value="Hitam">

    <!-- Proteksi Tombol Berdasarkan Sisa Stok -->
    @if($stokSisa > 0)
        <button type="submit" id="btn-cart" class="btn-add-cart">+ Tambah ke Keranjang</button>
    @else
        <button type="button" class="btn-add-cart" style="background-color: #747d8c; cursor: not-allowed; box-shadow: none;" disabled>Stok Habis</button>
    @endif
</form>
            </form>
            
        </div>
        </form>
            
            </div>
        </div>
    
        <!-- KOMPONEN ULASAN KONSISTEN DENGAN PRODUK DISTRO -->
        <div class="reviews-wrapper">
            <div class="reviews-heading">
                ULASAN PEMBELI <span>(3 Penilaian)</span>
            </div>
                <!-- FORM MASUKAN ULASAN BARU (INTERAKTIF & BISA UNGGAH FOTO) -->
                @auth
        <div class="add-review-box">
            <div class="add-review-title">Tulis Ulasan Produk Anda</div>
            <form action="#" method="POST" enctype="multipart/form-data" style="overflow: hidden;">
                @csrf
                <!-- Pilih Rating Bintang -->
                <div class="rating-select-group">
                    <span style="font-size: 13px; font-weight: bold; color: #57606f;">Rating Kualitas:</span>
                    <div class="rating-stars-input">
                        <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                    </div>
                </div>
                

                <!-- Isi Teks Ulasan -->
                <textarea class="review-textarea" name="comment" placeholder="Bagikan penilaian Anda mengenai kualitas bahan, jahitan, atau ukuran produk DISIT.ID untuk membantu pembeli lain..."></textarea>

                <!-- Unggah Foto Produk -->
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <label class="upload-photo-btn">
                        📷 Tambah Foto Produk
                        <input type="file" name="review_photo" accept="image/*" style="display: none;" onchange="document.getElementById('file-chosen').textContent = this.files[0].name">
                    </label>
                    <span id="file-chosen" style="font-size: 12px; color: #747d8c; margin-left: 10px;">Belum ada foto terpilih</span>
                    
                    <button type="button" class="btn-submit-review" onclick="alert('Ulasan Anda berhasil dikirim! Menunggu persetujuan sistem.')">Kirim Ulasan</button>
                </div>
            </form>
        </div>
        @else
        <div style="background-color: #f1f2f6; text-align: center; padding: 15px; border-radius: 6px; font-size: 13px; font-weight: bold; color: #747d8c; margin-bottom: 35px;">
            Silakan <a href="{{ route('login') }}" style="color: #ff4757; text-decoration: none;">Login Masuk</a> terlebih dahulu untuk memberikan ulasan pada produk ini.
        </div>
        @endauth

            <!-- Ulasan 1 -->
            <div class="review-card">
                <div class="review-header">
                    <div class="review-user-info">
                        <div class="review-avatar">M</div>
                        <div>
                            <div class="review-name">Muhammad Arif</div>
                            <div class="stars-container">★★★★★ <span style="color:#747d8c; font-size:12px;">(5/5)</span></div>
                        </div>
                    </div>
                    <div class="review-date">10 Okt 2026</div>
                </div>
                <div class="review-variant-badge">Varian: L / Hitam</div>
                <div class="review-text">Bahannya tebal banget, sablonannya rapi sesuai standar distro premium. Pas dipake fitting-nya oversized-nya mantap!</div>
                <!-- Contoh penyisipan foto produk di review list bawah -->

<img src="{{ asset('produk-kaos.png') }}" class="review-attached-photo" alt="Bukti Foto Produk" onclick="alert('Membuka foto ukuran penuh!')">

            </div>
    
            <!-- Ulasan 2 -->
            <div class="review-card">
                <div class="review-header">
                    <div class="review-user-info">
                        <div class="review-avatar">A</div>
                        <div>
                            <div class="review-name">Frans</div>
                            <div class="stars-container">★★★★★ <span style="color:#747d8c; font-size:12px;">(5/5)</span></div>
                        </div>
                    </div>
                    <div class="review-date">08 Okt 2026</div>
                </div>
                <div class="review-variant-badge">Varian: XL / Hitam</div>
                <div class="review-text">Pengiriman cepat, packing aman pakai kemasan ziplock rapi. Next bakal order lagi warna lainnya di DISIT ID.</div>
            </div>
    
            <!-- Ulasan 3 -->
            <div class="review-card">
                <div class="review-header">
                    <div class="review-user-info">
                        <div class="review-avatar">R</div>
                        <div>
                            <div class="review-name">Jokowi dodo</div>
                            <div class="stars-container">★★★★☆ <span style="color:#747d8c; font-size:12px;">(4/5)</span></div>
                        </div>
                    </div>
                    <div class="review-date">05 Okt 2026</div>
                </div>
                <div class="review-variant-badge">Varian: M / Putih</div>
                <div class="review-text">Bahan adem kain katunnya berkelas, cuman agak sedikit longgar karena emang model potongan kaosnya tee mono oversize. Overall oke banget kawan.</div>
            </div>
        </div>
    
    </div>

    <!-- Script JavaScript untuk Interaksi Klik Varian Box -->
        <!-- Script JavaScript untuk Interaksi Varian Warna, Ukuran, & Loading UX -->
        <script>
        // 1. Interaksi Klik Varian Ukuran (menggunakan tag <label>)
        document.querySelectorAll('.variant-options').forEach(group => {
            group.querySelectorAll('label').forEach(label => {
                label.addEventListener('click', function() {
                    group.querySelectorAll('.box-option').forEach(box => box.classList.remove('selected'));
                    const boxOption = this.querySelector('.box-option');
                    if (boxOption) {
                        boxOption.classList.add('selected');
                    }
                });
            });
        });

        // 2. Interaksi Klik Varian Warna (Ganti Gambar Utama + Efek Active + Update Input Form)
        function pilihWarna(urlGambarBaru, elemenTombol) {
            // Ubah gambar utama produk
            const img = document.getElementById('main-product-image');
            if (img) {
                img.src = urlGambarBaru;
            }

            // Pindahkan status 'selected' ke tombol warna yang diklik
            if (elemenTombol) {
                elemenTombol.parentElement.querySelectorAll('.box-option').forEach(btn => {
                    btn.classList.remove('selected');
                });
                elemenTombol.classList.add('selected');

                // Simpan nama warna ke input form tersembunyi agar ikut terkirim ke keranjang
                const inputWarna = document.getElementById('input-warna');
                if (inputWarna) {
                    inputWarna.value = elemenTombol.innerText.trim();
                }
            }
        }

        // 3. Loading UX saat Form Tambah Keranjang Dikirim
        function setLoading(elemen) {
            const btn = elemen && elemen.tagName === 'BUTTON' ? elemen : document.getElementById('btn-cart');
            if (btn) {
                btn.innerText = 'Memproses...';
                btn.style.opacity = '0.7';
                btn.style.pointerEvents = 'none';
            }
        }
    </script>



</body>
</html>

