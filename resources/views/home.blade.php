

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DISIT ID - Pemesanan Pakaian Distro</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
            body { background-color: #ffffff; color: #000000; }
            
            /* 1. HEADER HITAM KONSISTEN */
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
            
            .product-desc {
    font-size: 12px;
    color: #747d8c;
    margin: 5px 0 10px 0;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* Maksimal 2 baris agar tinggi kartu seragam */
    -webkit-box-orient: vertical;
    overflow: hidden;
}

            /* Gaya Tombol di Header */
            .btn-auth { display: inline-block; padding: 6px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px; cursor: pointer; transition: 0.3s; }
            .btn-logout { background-color: #ff4757; color: #ffffff; border: none; }
            .btn-logout:hover { background-color: #ff6b81; }
            .btn-login { background-color: transparent; color: #ffffff; border: 1px solid #ffffff; }
            .btn-login:hover { background-color: #ffffff; color: #16161a; }
            .btn-register { background-color: #ff4757; color: #ffffff; border: 1px solid #ff4757; }
            .btn-register:hover { background-color: #ff6b81; }

            /* 2. KONTEN PUTIH MINIMALIS */
            .hero-banner { width: 100%; height: 400px; background-color: #f1f2f6; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
            .hero-placeholder { text-align: center; }
            .hero-placeholder h2 { font-size: 3.5rem; font-weight: 900; letter-spacing: 4px; color: #000000; }
            .hero-placeholder h2 span { color: #ff4757; }
            .hero-placeholder p { font-size: 14px; letter-spacing: 6px; text-transform: uppercase; margin-top: 10px; color: #747d8c; }

            .main-content { display: flex; max-width: 1400px; margin: 40px auto; padding: 0 40px; gap: 40px; }
            
            /* Panel Filter Kiri */
.filter-sidebar { width: 260px; flex-shrink: 0; }
.filter-title { font-size: 21px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 25px; border-bottom: 3px solid #ff4757; padding-bottom: 8px; color: #16161a; }
.filter-group { margin-bottom: 28px; }
.filter-group h4 { font-size: 15px; text-transform: uppercase; letter-spacing: 1px; color: #ff4757; margin-bottom: 12px; font-weight: 800; }
.filter-group ul { list-style: none; }
.filter-group ul li { font-size: 16px; font-weight: 600; color: #2f3542; margin-bottom: 10px; cursor: pointer; transition: 0.2s; }
.filter-group ul li:hover { color: #ff4757; padding-left: 5px; }


            /* Panel Kisi Produk Kanan */
            .products-grid { 
                flex-grow: 1; 
                display: grid; 
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
                gap: 30px; 
            }
            
            .product-card { 
    position: relative; /* Kunci utama agar posisi SALE absolut tidak keluar kotak */
    background-color: #ffffff; 
    border: 1px solid #e1e8ed; 
    border-radius: 6px; 
    padding: 12px;
    display: flex;
    flex-direction: column;
}
            .product-card:hover { 
                transform: translateY(-5px); 
                border-color: #ff4757; 
                box-shadow: 0 6px 15px rgba(0,0,0,0.05); 
            }
            
            .product-image-slot { 
                width: 100%; 
                background-color: #f5f6fa; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                position: relative; 
                border-radius: 4px; 
                overflow: hidden; 
                padding: 15px; 
            }
            .product-image-slot img { width: 100%; height: auto; object-fit: contain; display: block; }

            /* CSS EFEK KHUSUS UNTUK PRODUK SOLD OUT */
            .product-card.sold-out-card {
                position: relative;
            }
            .product-card.sold-out-card .product-image-slot,
            .product-card.sold-out-card .product-info-area {
                filter: blur(4px);
                opacity: 0.6;
                pointer-events: none;
            }
            .sold-out-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10;
                background-color: rgba(255, 255, 255, 0.1);
                border-radius: 6px;
            }
            .sold-out-badge-circle {
                width: 100px;
                height: 100px;
                background-color: #16161a;
                color: #ffffff;
                border-radius: 50%;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: 800;
                letter-spacing: 1px;
                text-transform: uppercase;
                text-align: center;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
                border: 2px solid #ff4757;
                padding: 5px;
                line-height: 1.3;
            }
        </style>
    </head>
    <body>
   
    
 
    <x-navbar />
    
    <!-- BANNER HERO GAMBAR ASLI DISTRO -->
    <div class="hero-banner" style="width: 40%; height: auto; margin: 30px auto 0 auto; background-color: #ffffff; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; border-radius: 6px;">
        <img src="{{ asset('hero-banner.png') }}" alt="DISIT.ID Banner" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>

    <!-- TEMPEL BANNER PROMO DISKON OTOMATIS DI SINI -->
    @if(date('d') == date('m') || date('m') == '12')
        <div style="max-width: 1320px; margin: 25px auto 0; padding: 14px 20px; background-color: #16161a; color: #ffffff; border-left: 5px solid #ff4757; border-radius: 6px; text-align: center; font-size: 15px; font-weight: bold;">
            @if(date('d') == date('m'))
                PROMO TANGGAL KEMBAR {{ date('d.m') }} AKTIF! Nikmati <span style="color: #ff4757;">DISKON OTOMATIS 20%</span> untuk semua produk saat checkout!
            @else
                PROMO AKHIR TAHUN DESEMBER AKTIF! Nikmati <span style="color: #ff4757;">DISKON OTOMATIS 15%</span> untuk produk promo pilihan saat checkout!
            @endif
        </div>
    @endif

    <!-- MAIN CONTENT AREA -->
    <div class="main-content">
    
        
        <!-- SIDEBAR FILTER KIRI -->
        <div class="filter-sidebar">
            <h3 class="filter-title">DISIT.ID INVENTORY</h3>
            
            <div class="filter-group">
                <ul style="margin-bottom: 15px;">
                    <li class="filter-btn active" data-filter="all" style="font-weight: bold; color: #ff4757;">ALL PRODUCTS</li>
                </ul>
            </div>

            <div class="filter-group">
                <h4>TOP</h4>
                <ul>
                    <li class="filter-btn" data-filter="t-shirt">T-SHIRT</li>
                    <li class="filter-btn" data-filter="shirt">SHIRT</li>
                    <li class="filter-btn" data-filter="polo">POLO</li>
                    <li class="filter-btn" data-filter="hoodie">HOODIE</li>
                    <li class="filter-btn" data-filter="longsleeves">LONGSLEEVES</li>
                </ul>
            </div>
            <div class="filter-group">
                <h4>BOTTOM</h4>
                <ul>
                    <li class="filter-btn" data-filter="short-pants">SHORT PANTS</li>
                    <li class="filter-btn" data-filter="long-pants">LONG PANTS</li>
                </ul>
            </div>
            <div class="filter-group">
                <h4>BAG</h4>
                <ul>
                    <li class="filter-btn" data-filter="backpack">BACKPACK</li>
                    <li class="filter-btn" data-filter="waistbag">WAISTBAG</li>
                    <li class="filter-btn" data-filter="slingbag">SLINGBAG</li>
                    <li class="filter-btn" data-filter="totebag">TOTEBAG</li>
                </ul>
            </div>
        </div>

        <!-- PANEL KISI PRODUK KANAN -->
        @php
    $sedangPromo = (date('d') == date('m') || date('m') == '12');
    $faktorHarga = (date('d') == date('m')) ? 0.80 : ((date('m') == '12') ? 0.85 : 1);
@endphp

<div class="products-grid">
    <!-- 1. PRODUK DISKON OTOMATIS -->
    <x-product-card slug="kaos" name="Oversized T-Shirt Black" :originalPrice="$sedangPromo ? 'Rp 149.000' : ''" :price="'Rp ' . number_format(149000 * $faktorHarga, 0, ',', '.')" image="produk-kaos.png" category="t-shirt" :promo="$sedangPromo" description="Potongan rileks urban streetwear, 100% Cotton Combed 24s tebal & adem." />
    
    <!-- PRODUK STOK HABIS (Tetap) -->
    <x-product-card slug="hoodie" name="Heavyweight Street Hoodie" price="Rp 299.000" image="produk-hoodie.png" category="hoodie" :soldOut="true" description="Potongan drop-shoulder tebal & nyaman, bahan Cotton Fleece 330gsm." />
    
    <!-- PRODUK HARGA NORMAL (Tetap) -->
    <x-product-card slug="tas" name="Exclusive Sling Bag" price="Rp 125.000" image="produk-tas.png" category="slingbag" description="Tas selempang taktis minimalis, bahan Cordura anti-air berkualitas." />
    
    <!-- 2. PRODUK DISKON OTOMATIS -->
    <x-product-card slug="flanel-cyber-punk-shirt" name="Flannel Cyber Punk Shirt" :originalPrice="$sedangPromo ? 'Rp 189.000' : ''" :price="'Rp ' . number_format(189000 * $faktorHarga, 0, ',', '.')" image="Flanel cyber punk shirt/Flanel Cyberpunk Shirt hitam.jpg.jpeg" category="shirt" :promo="$sedangPromo" description="Kemeja flanel motif kotak cyber punk, bahan akrilik wol tebal." />
    
    <!-- PRODUK HARGA NORMAL (Tetap) -->
    <x-product-card slug="minimalist-street-polo" name="Minimalist Street Polo" price="Rp 135.000" image="Minimalist street polo/Minimalist Street Polo hitam.jpg.jpeg" category="polo" description="Kaos polo kerah rapi regular fit, bahan premium pique cotton knit." />
    
    <!-- 3. PRODUK DISKON OTOMATIS -->
    <x-product-card slug="industrial-longsleeves-tee" name="Industrial Longsleeves Tee" :originalPrice="$sedangPromo ? 'Rp 169.000' : ''" :price="'Rp ' . number_format(169000 * $faktorHarga, 0, ',', '.')" image="Industrial longsleeves tee/Industrial Long sleeves Tee hitam.jpg.jpeg" category="longsleeves" :promo="$sedangPromo" description="Kaos lengan panjang industrial dengan rib tebal, 100% Cotton Combed." />
    
    <!-- PRODUK HARGA NORMAL (Tetap) -->
    <x-product-card slug="cargo-short-pants-utility" name="Cargo Short Pants Utility" price="Rp 155.000" image="cargo short pants utility/cargo short pants utility hitam.jpg" category="short-pants" description="Celana pendek kargo multi-saku, kain drill katun kokoh anti-robek." />
    
    <!-- 4. PRODUK DISKON OTOMATIS -->
    <x-product-card slug="denim-loose-fit-long-pants" name="Denim Loose Fit Long Pants" :originalPrice="$sedangPromo ? 'Rp 279.000' : ''" :price="'Rp ' . number_format(279000 * $faktorHarga, 0, ',', '.')" image="denim loose fit long pants/Denim Loose Fit Long Pants hitam.jpg.jpeg" category="long-pants" :promo="$sedangPromo" description="Celana jeans potongan longgar 90-an, bahan denim tebal 13.5oz washed." />
    
    <!-- PRODUK HARGA NORMAL (Tetap) -->
    <x-product-card slug="tactical-urban-backpack" name="Tactical Urban Backpack" price="Rp 349.000" image="tactical urban backpack/Tactical Urban Backpack hitam.jpg.jpeg" category="backpack" description="Ransel komuter berkapasitas besar dengan slot laptop & Cordura waterproof." />
    <x-product-card slug="street-movement-waistbag" name="Street Movement Waistbag" price="Rp 115.000" image="street movement waistbag/Street Movement Waistbag hitam.jpg.jpeg" category="waistbag" description="Tas pinggang ringkas untuk mobilitas harian & barang esensial." />
    <x-product-card slug="canvas-raw-urban-totebag" name="Canvas Raw Urban Totebag" price="Rp 99.000" image="canvas raw urban totebag/Canvas Raw Urban Tote Bag hitam.jpg.jpeg" category="totebag" description="Totebag kanvas tebal bertekstur raw, kuat & serbaguna untuk harian." />
</div>




    </div> <!-- Penutup elemen main-content -->


</div>
            <!-- SECTION ABOUT & CONTACT US (BOX STYLE ABU-ABU TERANG MINIMALIS) -->
            <div style="max-width: 1400px; margin: 60px auto 40px auto; padding: 0 40px;">
            <div style="background-color: #f8f9fa; color: #16161a; border: 1px solid #e1e8ed; border-top: 4px solid #ff4757; border-radius: 12px; padding: 45px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02); display: flex; gap: 50px; flex-wrap: wrap;">
                
                <!-- Kotak Kiri: About Us -->
                <div style="flex: 1; min-width: 300px; border-right: 1px solid #e1e8ed; padding-right: 40px;">
                    <h3 style="font-size: 15px; font-weight: 800; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 20px; color: #16161a; display: flex; align-items: center; gap: 8px;">
                        <span style="color: #ff4757;"></span> ABOUT DISIT.ID
                    </h3>
                    <p style="font-size: 14px; color: #57606f; line-height: 1.7; text-align: justify; font-weight: 500;">
                        DISIT.ID adalah pergerakan fashion independent (<span style="color: #ff4757; font-weight: 600;">streetwear & distro movement</span>) yang focus menyediakan pakaian berkualitas premium dengan desain orisinal yang berani. Kami berkomitmen untuk mendukung kebebasan berekspresi generasi muda melalui lini pakaian yang nyaman digunakan untuk aktivitas harian urban kultur.
                    </p>
                </div>

                <!-- Kotak Kanan: Contact Us -->
                <div style="flex: 1; min-width: 300px;">
                    <h3 style="font-size: 15px; font-weight: 800; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 20px; color: #16161a; display: flex; align-items: center; gap: 8px;">
                        <span style="color: #ff4757;"></span> CONTACT US
                    </h3>
                    <ul style="list-style: none; font-size: 14px; color: #57606f; display: flex; flex-direction: column; gap: 16px;">
                        <!-- Alamat -->
                        <li style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px; line-height: 1;"></span>
                            <div style="line-height: 1.5;">
                                <span style="font-weight: 700; color: #16161a; display: block; margin-bottom: 2px;">Official Store:</span>
                                Jl. Lowokwaru No. 45, Kota Malang, Jawa Timur
                            </div>
                        </li>
                        <!-- WhatsApp -->
                        <li style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px; line-height: 1;"></span>
                            <div style="line-height: 1.5;">
                                <span style="font-weight: 700; color: #16161a; display: block; margin-bottom: 2px;">WhatsApp Hotline:</span>
                                <a href="https://wa.me" target="_blank" style="color: #ff4757; text-decoration: none; font-weight: 600; transition: 0.2s;" onmouseover="this.style.color='#ff6b81'; this.style.textDecoration='underline';" onmouseout="this.style.color='#ff4757'; this.style.textDecoration='none';">+62 812-3456-7890</a>
                            </div>
                        </li>
                        <!-- Email -->
                        <li style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px; line-height: 1;"></span>
                            <div style="line-height: 1.5;">
                                <span style="font-weight: 700; color: #16161a; display: block; margin-bottom: 2px;">Email Support:</span>
                                <a href="mailto:support@disit.id" style="color: #57606f; text-decoration: none;" onmouseover="this.style.color='#ff4757';" onmouseout="this.style.color='#57606f';">support@disit.id</a>
                            </div>
                        </li>
                        <!-- Jam -->
                        <li style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px; line-height: 1;"></span>
                            <div style="line-height: 1.5;">
                                <span style="font-weight: 700; color: #16161a; display: block; margin-bottom: 2px;">Jam Operasional:</span>
                                Setiap Hari (10:00 AM - 10:00 PM WIB)
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>



        <!-- FOOTER COPYRIGHT KECIL -->
        <div style="text-align: center; padding: 20px; font-size: 12px; color: #a4b0be; background-color: #16161a; margin-top: 40px;">
            &copy; 2026 DISIT.ID. All Rights Reserved.
        </div>
        <script>
            document.querySelectorAll('.filter-btn').forEach(button => {
                button.addEventListener('click', function() {
                    // 1. Atur efek visual menu aktif (warna merah)
                    document.querySelectorAll('.filter-btn').forEach(btn => {
                        btn.style.color = '#57606f';
                        btn.style.fontWeight = 'normal';
                    });
                    this.style.color = '#ff4757';
                    this.style.fontWeight = 'bold';

                    const targetFilter = this.getAttribute('data-filter');
                    const products = document.querySelectorAll('.product-card');

                    // 2. Logika memfilter kartu produk
                    products.forEach(product => {
                        const productCategory = product.getAttribute('data-category');
                        
                        if (targetFilter === 'all' || targetFilter === productCategory) {
                            product.style.display = 'flex'; // Tampilkan produk yang cocok
                        } else {
                            product.style.display = 'none'; // Sembunyikan produk yang tidak cocok
                        }
                    });
                });
            });
        </script>
   <script>
    function pilihWarna(urlGambarBaru, elemenTombol) {
        // Mengubah gambar besar di sebelah kiri
        const imageSlot = document.getElementById('main-product-image');
        if (imageSlot) {
            imageSlot.src = urlGambarBaru;
        }

        // Mengatur efek aktif tombol box-option warna asli
        elemenTombol.parentElement.querySelectorAll('.box-option').forEach(btn => {
            btn.classList.remove('selected');
        });
        elemenTombol.classList.add('selected');
    }
</script>


    </body>
    </html>
