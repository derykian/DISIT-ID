<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 24px; font-weight: 800; color: #16161a; letter-spacing: 0.5px;">
            Dashboard Pelanggan — <span style="color: #ff4757;">DISIT.ID</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="border-top: 5px solid #ff4757;">
                <div style="padding: 36px;">
                    
                    <!-- Sapaan Utama Diperbesar & Berwarna -->
                    <h3 style="font-size: 28px; font-weight: 800; color: #16161a; margin-bottom: 12px; line-height: 1.3;">
                        Selamat Datang di <span style="color: #ff4757;">DISIT.ID</span>, <span style="color: #1e90ff;">{{ Auth::user()->name }}</span>!
                    </h3>

                    <!-- Deskripsi Singkat Lebih Besar & Jelas -->
                    <p style="font-size: 17px; color: #4b5563; line-height: 1.7; max-width: 820px; margin-bottom: 28px;">
                        Temukan koleksi <strong style="color: #16161a;">streetwear & apparel distro eksklusif</strong> dengan kualitas material terbaik. Melalui akun ini, Anda dapat memilih varian produk, melakukan pemesanan, mengunduh nota PDF, serta memantau status pengiriman secara <em style="color: #ff4757; font-weight: 600;">real-time</em>.
                    </p>

                    <!-- Tombol Navigasi Utama Lebih Besar & Tegas -->
                    <div style="display: flex; flex-wrap: wrap; gap: 14px;">
                        <a href="{{ route('home') }}" style="background-color: #ff4757; color: #ffffff; padding: 14px 26px; border-radius: 8px; font-weight: 800; text-decoration: none; font-size: 16px; letter-spacing: 0.3px; box-shadow: 0 4px 10px rgba(255, 71, 87, 0.25);">
                            Belanja Katalog Produk
                        </a>
                        <a href="{{ route('akun') }}" style="background-color: #16161a; color: #ffffff; padding: 14px 26px; border-radius: 8px; font-weight: 800; text-decoration: none; font-size: 16px; letter-spacing: 0.3px;">
                            Cek Status Pesanan Saya
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
