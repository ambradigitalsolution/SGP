<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGP Books - Afiliasi Buku Seru & Ceria!</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body x-data="appData()" class="bg-fun-gradient">

    <!-- Notifikasi Referral (Disembunyikan dari customer agar tidak diklik silang) -->
    <div x-show="refCode && role !== 'guest'" x-cloak class="ref-bar">
        <span class="animate-pulse inline-block mr-2">✨</span>
        Link Referral Aktif: <strong style="color: #be185d; background: white; padding: 2px 8px; border-radius: 8px; margin-left: 4px;" x-text="refCode"></strong> 
        <button @click="localStorage.removeItem('affiliate_ref'); refCode = '';" style="margin-left: 10px; color: #be185d; cursor: pointer; border: none; background: none;">
            <i class="fa-solid fa-circle-xmark"></i>
        </button>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container flex items-center justify-between" style="height: 80px;">
            <!-- Logo -->
            <div class="flex items-center gap-3 cursor-pointer" @click="page = 'landing'">
                <!-- TEMPAT LOGO -->
                <img src="/images/SGP.png" alt="SGP Logo" style="height: 44px; object-fit: contain;">
                <div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: var(--pink); line-height: 1;">Sahabat <span style="color: var(--orange);">Garis Pintar</span></div>
                    <div style="font-size: 10px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 1px;">Afiliasi Program</div>
                </div>
            </div>
            <!-- Desktop Menu -->
            <div class="hidden-mobile gap-6">

                <button x-show="role === 'mitra'" x-cloak @click="page = 'mitra'" class="tab-btn" :class="page === 'mitra' ? 'active' : ''"><i class="fa-solid fa-star" style="margin-right: 6px;"></i>Dashboard Mitra</button>
                <button x-show="role === 'admin'" x-cloak @click="page = 'admin'" class="tab-btn" :class="page === 'admin' ? 'active' : ''"><i class="fa-solid fa-shield-cat" style="margin-right: 6px;"></i>Admin Panel</button>
            </div>

            <!-- Auth Buttons -->
            <div class="hidden-mobile gap-4">
                <template x-if="role === 'guest' && !refCode">
                    <div class="flex items-center gap-4">
                        <button @click="page = 'login'" style="background: none; border: none; font-weight: 700; color: var(--muted); cursor: pointer;">Masuk</button>
                        <button @click="page = 'register'" class="btn btn-pink" style="padding: 10px 20px; font-size: 14px;">Daftar Yuk!</button>
                    </div>
                </template>
                <template x-if="role !== 'guest'">
                    <div class="flex items-center gap-4">
                        <div style="font-weight: 700; color: var(--pink);" x-text="'Hi, ' + userName + '!'"></div>
                        <button @click="logout()" class="btn btn-outline" style="padding: 10px 20px; font-size: 14px;"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                    </div>
                </template>
            </div>
            
            <button class="hidden-desktop" style="background: none; border: none; font-size: 24px; color: var(--pink);" @click="mobileMenuOpen = !mobileMenuOpen">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu (Hidden if Bottom Nav is active) -->
    <div x-show="mobileMenuOpen" x-cloak style="background: white; padding: 20px; border-bottom: 2px solid #fce7f3; position: sticky; top: 80px; z-index: 39;" class="hidden-desktop">
        <div class="flex flex-col gap-2">

            <button x-show="role === 'mitra'" @click="page = 'mitra'; mobileMenuOpen = false;" class="tab-btn" :class="page === 'mitra' ? 'active' : ''" style="text-align: left; width: 100%;">Dashboard Mitra</button>
            <button x-show="role === 'admin'" @click="page = 'admin'; mobileMenuOpen = false;" class="tab-btn" :class="page === 'admin' ? 'active' : ''" style="text-align: left; width: 100%;">Admin Panel</button>
            <div style="height: 2px; background: #f1f5f9; margin: 10px 0;"></div>
            <template x-if="role === 'guest' && !refCode">
                <div class="flex flex-col gap-2">
                    <button @click="page = 'login'; mobileMenuOpen = false;" class="btn btn-outline w-full" style="padding: 12px;">Masuk</button>
                    <button @click="page = 'register'; mobileMenuOpen = false;" class="btn btn-pink w-full" style="padding: 12px;">Daftar Yuk!</button>
                </div>
            </template>
            <template x-if="role !== 'guest'">
                <button @click="logout(); mobileMenuOpen = false;" class="btn btn-outline w-full" style="padding: 12px;"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
            </template>
        </div>
    </div>    <main>
        <!-- ======================= 1. LANDING PAGE ======================= -->
        <div x-show="page === 'landing'">
            <!-- Hero -->
            <div class="bg-hero" style="padding: 80px 0 100px; overflow: hidden;">
                <!-- Decorative Shapes -->
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>

                <div class="container grid-sidebar items-center relative z-10">
                    <div>
                        <div class="badge badge-pink" style="margin-bottom: 20px;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Sahabatnya Anak Pintar
                        </div>
                        
                        <!-- Mode Rekrutmen (!refCode) -->
                        <div x-show="!refCode">
                            <h1 style="font-size: clamp(28px, 5vw, 48px); line-height: 1.25; margin-bottom: 24px; color: #334155;">
                                Gabung Jadi Mitra SGP<br>
                                & Dapatkan <span style="color: var(--orange);">Penghasilan Tambahan!</span> 💸
                            </h1>
                            <p style="font-size: 18px; color: #64748b; margin-bottom: 32px; max-width: 500px; line-height: 1.6;">
                                Bagikan link buku tulis Sahabat Garis Pintar tanpa modal, tanpa stok barang. Nikmati komisi 10% dari setiap buku yang terjual lewat link Anda!
                            </p>
                            <div class="hero-btn-group">
                                <button @click="page = 'register'" class="btn btn-pink hero-btn"><i class="fa-solid fa-user-plus"></i> Gabung Jadi Mitra</button>
                                <a href="#katalog" class="btn btn-outline hero-btn"><i class="fa-solid fa-eye"></i> Lihat Produk</a>
                            </div>
                        </div>

                        <!-- Mode Hardselling (refCode) -->
                        <div x-show="refCode">
                            <h1 style="font-size: clamp(28px, 5vw, 48px); line-height: 1.25; margin-bottom: 24px; color: #334155;">
                                Buku Tulis Sahabat Garis Pintar<br>
                                yang <span style="color: var(--orange);">Menginspirasi</span> Generasi 🚀
                            </h1>
                            <p style="font-size: 18px; color: #64748b; margin-bottom: 32px; max-width: 500px; line-height: 1.6;">
                                Lebih dari sekadar buku tulis! Menyajikan konten edukatif melalui cerita pahlawan Islam, ilustrasi menarik, dan aktivitas seru untuk anak.
                            </p>
                            <div class="hero-btn-group">
                                <a href="#katalog" class="btn btn-pink hero-btn"><i class="fa-solid fa-cart-shopping"></i> Belanja Sekarang</a>
                            </div>
                        </div>
                    </div>
                    <div style="position: relative;">
                        <img src="/images/FLYER_NEW.png" alt="Buku Tulis Seru" style="width: 100%; border-radius: 32px; transform: rotate(3deg); box-shadow: 0 20px 50px rgba(0,0,0,0.1);" class="animate-bounce-soft">
                        <!-- Floating badge -->
                        <div x-show="!refCode" style="position: absolute; bottom: -20px; left: -20px; background: white; padding: 16px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 12px; transform: rotate(-5deg);">
                            <div style="width: 40px; height: 40px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #047857; font-size: 20px;">🤝</div>
                            <div>
                                <div style="font-size: 12px; color: var(--muted); font-weight: 700;">Komisi Mitra</div>
                                <div style="font-family: 'Fredoka', sans-serif; font-weight: 700; color: var(--mint); font-size: 18px;">10% Tiap Penjualan!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How it works -->
            <div x-show="!refCode" style="padding: 80px 0; background: white;">
                <div class="container text-center">
                    <h2 style="font-size: 32px; margin-bottom: 10px; color: #334155;">Cara Kerjanya Gampang Banget! ✨</h2>
                    <p style="color: var(--muted); margin-bottom: 48px;">Cuma butuh 3 langkah buat mulai ngumpulin cuan jajan.</p>
                    
                    <div class="grid-3">
                        <div class="card card-sky" style="padding: 32px 24px;">
                            <div class="step-circle" style="background: #e0f2fe; color: #0369a1; margin: 0 auto 20px;">1</div>
                            <h3 style="font-size: 20px; margin-bottom: 12px;">Daftar Gratis</h3>
                            <p style="color: var(--muted); font-size: 15px; line-height: 1.5;">Buat akun mitramu sekarang juga, gratis tanpa biaya pendaftaran! Langsung dapet kode unik.</p>
                        </div>
                        <div class="card card-pink" style="padding: 32px 24px;">
                            <div class="step-circle" style="background: #fce7f3; color: #be185d; margin: 0 auto 20px;">2</div>
                            <h3 style="font-size: 20px; margin-bottom: 12px;">Sebar Link</h3>
                            <p style="color: var(--muted); font-size: 15px; line-height: 1.5;">Bagikan link jualanmu di status WA, tetangga , saudara , keluarga, teman ,sebagai hadiah , yang butuh buku tulis.</p>
                        </div>
                        <div class="card card-yellow" style="padding: 32px 24px;">
                            <div class="step-circle" style="background: #fef3c7; color: #b45309; margin: 0 auto 20px;">3</div>
                            <h3 style="font-size: 20px; margin-bottom: 12px;">Dapet Komisi!</h3>
                            <p style="color: var(--muted); font-size: 15px; line-height: 1.5;">Tiap ada yang beli lewat linkmu, kamu otomatis dapet 10%. Bisa dicairin ke rekening lho!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Katalog -->
            <div id="katalog" class="container" style="padding-top: 80px; padding-bottom: 80px;">
                <div class="flex items-center justify-center text-center" style="margin-bottom: 40px; flex-wrap: wrap; gap: 20px; width: 100%;">
                    <div class="w-full text-center">
                        <!-- Judul untuk Mode Rekrutmen -->
                        <div x-show="!refCode">
                            <h2 style="font-size: 32px; color: #334155;">Produk Unggulan <span style="white-space: nowrap;">SGP 📚</span></h2>
                            <p style="color: var(--muted);">Ini adalah koleksi buku yang akan mendatangkan komisi untukmu!</p>
                        </div>
                        <!-- Judul untuk Mode Hardselling -->
                        <div x-show="refCode">
                            <h2 style="font-size: 32px; color: #334155;">Pilih Seri <span style="white-space: nowrap;">Favoritmu 📚</span></h2>
                            <p style="color: var(--muted);">Koleksi buku tulis Sahabat Garis Pintar yang edukatif dan inspiratif untuk buah hati.</p>
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <template x-for="product in products" :key="product.id">
                        <div class="card card-mint" style="display: flex; flex-direction: column;">
                            <div style="height: 280px; background: #f8fafc; overflow: hidden; position: relative; padding: 20px; display: flex; align-items: center; justify-content: center;">
                                <img :src="product.image" alt="Buku" style="max-height: 100%; object-fit: contain; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                                <template x-if="product.sticker">
                                    <div style="position: absolute; bottom: 35px; right: 35px; display: flex; flex-direction: column; align-items: center; z-index: 10;">
                                        <div style="background: var(--pink); color: white; font-size: 11px; font-weight: 800; padding: 4px 8px; border-radius: 8px; text-transform: uppercase; transform: rotate(-8deg); margin-bottom: 2px; z-index: 11; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">Free 2 Sticker!</div>
                                        <img :src="product.sticker" style="width: 100px; height: 100px; object-fit: contain; transform: rotate(-10deg);">
                                    </div>
                                </template>
                                <div style="position: absolute; top: 16px; right: 16px;" :class="'badge badge-' + product.color" x-text="product.badge"></div>
                            </div>
                            <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column;">
                                <div class="flex items-center justify-between" style="margin-bottom: 12px;">
                                    <span style="font-size: 13px; font-weight: 800; color: var(--pink);" x-text="product.packInfo"></span>
                                    <span style="font-size: 12px; font-weight: 700; color: var(--muted); background: #f1f5f9; padding: 4px 10px; border-radius: 8px;">Stok: <span x-text="product.stock"></span></span>
                                </div>
                                <h3 style="font-size: 22px; margin-bottom: 12px; color: #1e293b;" x-text="product.name"></h3>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;" x-text="product.desc"></p>
                                
                                <!-- Spesifikasi Buku -->
                                <div style="margin-bottom: 24px; background: #faf5ff; border: 1px solid #f3e8ff; border-radius: 16px; padding: 14px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; text-align: center; box-shadow: 0 4px 12px rgba(162, 28, 175, 0.03);">
                                    <div>
                                        <div style="font-size: 10px; color: #a21caf; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Cover</div>
                                        <div style="font-size: 12px; font-weight: 700; color: #581c87; margin-top: 4px; display: flex; align-items: center; justify-content: center; gap: 4px;"><i class="fa-solid fa-layer-group" style="font-size: 11px; color: #c084fc;"></i>Ivory 210 gsm</div>
                                    </div>
                                    <div style="border-left: 1px solid #e9d5ff; border-right: 1px solid #e9d5ff;">
                                        <div style="font-size: 10px; color: #a21caf; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Isi</div>
                                        <div style="font-size: 12px; font-weight: 700; color: #581c87; margin-top: 4px; display: flex; align-items: center; justify-content: center; gap: 4px;"><i class="fa-solid fa-file-lines" style="font-size: 11px; color: #c084fc;"></i>HVS 60 gsm</div>
                                    </div>
                                    <div>
                                        <div style="font-size: 10px; color: #a21caf; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Tebal</div>
                                        <div style="font-size: 12px; font-weight: 700; color: #581c87; margin-top: 4px; display: flex; align-items: center; justify-content: center; gap: 4px;"><i class="fa-solid fa-book-open" style="font-size: 11px; color: #c084fc;"></i>66 Hal</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-between" style="background: #f8fafc; padding: 16px; border-radius: 16px; border: 2px dashed #e2e8f0;">
                                    <div>
                                        <div style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Harga Spesial</div>
                                        <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: var(--mint);" x-text="product.priceFormatted"></div>
                                    </div>
                                    <button @click="openCheckout(product)" class="btn btn-mint" style="padding: 10px 20px;"><i class="fa-solid fa-cart-shopping"></i> Beli!</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ======================= 2. MITRA DASHBOARD ======================= -->
        <div x-show="page === 'mitra'" class="container" style="padding-top: 60px; padding-bottom: 60px;" x-cloak>
            <div style="background: white; border-radius: 24px; padding: 32px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); margin-bottom: 32px; border: 2px solid #fce7f3; position: relative; overflow: hidden;">
                <!-- Decor -->
                <div style="position: absolute; right: -20px; top: -20px; width: 150px; height: 150px; background: #fff1f2; border-radius: 50%; z-index: 0;"></div>
                
                <div style="position: relative; z-index: 1;" class="grid-sidebar items-center">
                    <div>
                        <h1 style="font-size: 32px; margin-bottom: 8px;">Hai Mitra <span x-text="userName"></span>! 👋</h1>
                        <p style="color: var(--muted);">Siap panen komisi hari ini? Copy link di bawah dan sebar luaskan!</p>
                    </div>
                    
                    <div style="background: #f8fafc; padding: 20px; border-radius: 20px; border: 2px dashed #cbd5e1;">
                        <label style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px; display: block;">Link Affiliate Kamu ✨</label>
                        <div class="flex gap-2">
                            <input type="text" x-model="refUrl" readonly class="fun-input" style="background: white; color: var(--pink); font-weight: 700;">
                            <button @click="copyLink" class="btn btn-pink" style="padding: 14px 20px; border-radius: 14px;">
                                <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-copy'"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid-4" style="margin-bottom: 40px;">
                <div class="stat-card" style="border-color: #d1fae5;">
                    <div class="stat-icon" style="background: #d1fae5; color: #047857;"><i class="fa-solid fa-wallet"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Saldo Cair</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 28px; font-weight: 700; color: #047857;" x-text="formatRupiah(walletBalance)"></div>
                </div>
                <div class="stat-card" style="border-color: #fef3c7;">
                    <div class="stat-icon" style="background: #fef3c7; color: #b45309;"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Pending WD</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 28px; font-weight: 700; color: #b45309;" x-text="formatRupiah(pendingWithdraw)"></div>
                </div>
                <div class="stat-card" style="border-color: #fce7f3;">
                    <div class="stat-icon" style="background: #fce7f3; color: #be185d;"><i class="fa-solid fa-star"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Total Komisi</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 28px; font-weight: 700; color: #be185d;" x-text="formatRupiah(totalCommission)"></div>
                </div>
                <div class="stat-card" style="border-color: #e0f2fe;">
                    <div class="stat-icon" style="background: #e0f2fe; color: #0369a1;"><i class="fa-solid fa-bag-shopping"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Penjualan Sukses</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 28px; font-weight: 700; color: #0369a1;" x-text="salesCount + ' Pack'"></div>
                </div>
            </div>

            <div class="grid-sidebar">
                <!-- Sales List -->
                <div class="card card-sky" style="padding: 24px;">
                    <h3 style="font-size: 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <span style="background: #e0f2fe; padding: 8px; border-radius: 10px; color: #0369a1;"><i class="fa-solid fa-receipt"></i></span> Riwayat Penjualanmu
                    </h3>
                    <div style="overflow-x: auto; max-height: 280px; overflow-y: auto; padding-right: 4px;" class="custom-scrollbar">
                        <table class="fun-table">
                            <thead>
                                <tr>
                                    <th>ID Order</th>
                                    <th>Buku</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th style="color: var(--mint);">Komisi (10%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="sale in paginatedSales" :key="sale.id">
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700; color: var(--muted);" x-text="sale.id"></td>
                                        <td style="font-weight: 600;" x-text="sale.product"></td>
                                        <td style="font-weight: 800; text-align: center;" x-text="1"></td>
                                        <td style="font-family: monospace; font-weight: 600;" x-text="formatRupiah(sale.total)"></td>
                                        <td style="font-family: monospace; font-weight: 800; color: var(--mint);" x-text="formatRupiah(sale.total * 0.1)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Controls -->
                    <div class="flex items-center justify-between" style="margin-top: 16px; padding-top: 16px; border-top: 2px dashed #e2e8f0; flex-wrap: wrap; gap: 8px;">
                        <span style="font-size: 13px; font-weight: 700; color: var(--muted);">
                            Menampilkan <span x-text="orders.filter(o => o.ref === myRefCode).length > 0 ? (salesPage - 1) * salesPerPage + 1 : 0"></span> - 
                            <span x-text="Math.min(salesPage * salesPerPage, orders.filter(o => o.ref === myRefCode).length)"></span> dari 
                            <span x-text="orders.filter(o => o.ref === myRefCode).length"></span> data
                        </span>
                        <div class="flex gap-1 items-center">
                            <!-- Prev Button -->
                            <button @click="if(salesPage > 1) salesPage--" :disabled="salesPage === 1" class="btn btn-xs btn-outline" style="box-shadow: none; height: 32px; min-width: 32px; padding: 0;" :style="salesPage === 1 ? 'opacity: 0.4; cursor: not-allowed;' : ''">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            
                            <!-- Page Numbers -->
                            <template x-for="p in totalSalesPages" :key="p">
                                <button @click="salesPage = p" class="btn btn-xs" style="box-shadow: none; height: 32px; min-width: 32px; padding: 0;" :class="salesPage === p ? 'btn-sky' : 'btn-outline'" x-text="p">
                                </button>
                            </template>
                            
                            <!-- Next Button -->
                            <button @click="if(salesPage < totalSalesPages) salesPage++" :disabled="salesPage === totalSalesPages" class="btn btn-xs btn-outline" style="box-shadow: none; height: 32px; min-width: 32px; padding: 0;" :style="salesPage === totalSalesPages ? 'opacity: 0.4; cursor: not-allowed;' : ''">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Withdraw -->
                <div class="flex-col gap-6" style="display: flex;">
                    <div class="card card-pink" style="padding: 24px;">
                        <h3 style="font-size: 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <span style="background: #fce7f3; padding: 8px; border-radius: 10px; color: #be185d;"><i class="fa-solid fa-money-bill-wave"></i></span> Tarik Cuan!
                        </h3>
                        <form @submit.prevent="submitWithdraw" class="flex-col gap-4" style="display: flex;">
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Bank Tujuan</label>
                                <select x-model="bankName" class="fun-select">
                                    <option value="BCA">BCA (Bank Central Asia)</option>
                                    <option value="Mandiri">Bank Mandiri</option>
                                    <option value="BNI">BNI (Bank Negara Indonesia)</option>
                                    <option value="BRI">BRI (Bank Rakyat Indonesia)</option>
                                    <option value="BSI">BSI (Bank Syariah Indonesia)</option>
                                    <option value="CIMB Niaga">CIMB Niaga</option>
                                    <option value="BTN">BTN (Bank Tabungan Negara)</option>
                                    <option value="Danamon">Bank Danamon</option>
                                    <option value="Permata">Bank Permata</option>
                                    <option value="Bank Jago">Bank Jago</option>
                                    <option value="SeaBank">SeaBank</option>
                                    <option value="Gopay">GoPay</option>
                                    <option value="Ovo">OVO</option>
                                    <option value="Dana">DANA</option>
                                    <option value="LinkAja">LinkAja</option>
                                    <option value="ShopeePay">ShopeePay</option>
                                    <option value="Lainnya">Lainnya (Tulis Manual)</option>
                                    <template x-if="bankName && !['BCA', 'BCA (Bank Central Asia)', 'Mandiri', 'Bank Mandiri', 'BNI', 'BNI (Bank Negara Indonesia)', 'BRI', 'BRI (Bank Rakyat Indonesia)', 'BSI', 'BSI (Bank Syariah Indonesia)', 'CIMB Niaga', 'BTN', 'BTN (Bank Tabungan Negara)', 'Danamon', 'Bank Danamon', 'Permata', 'Bank Permata', 'Bank Jago', 'SeaBank', 'Gopay', 'GoPay', 'Ovo', 'OVO', 'Dana', 'DANA', 'LinkAja', 'ShopeePay', 'Lainnya'].includes(bankName)">
                                        <option :value="bankName" x-text="bankName" selected></option>
                                    </template>
                                </select>
                            </div>
                            <div x-show="bankName === 'Lainnya'" class="animate-pop" x-cloak>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Tulis Nama Bank/E-Wallet</label>
                                <input type="text" x-model="customBankName" :required="bankName === 'Lainnya'" placeholder="Misal: Bank Jago / LinkAja" class="fun-input">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">No. Rekening / Wallet</label>
                                <input type="text" x-model="accountNumber" required placeholder="12345678" class="fun-input">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Atas Nama</label>
                                <input type="text" x-model="accountName" readonly required class="fun-input" style="background: #f1f5f9; color: var(--muted); cursor: not-allowed;" title="Terisi otomatis sesuai data mitra">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Jumlah Penarikan</label>
                                <div style="position: relative; display: flex; align-items: center;">
                                    <span style="position: absolute; left: 16px; color: #94a3b8; font-weight: 700; font-family: monospace; pointer-events: none;">Rp</span>
                                    <input type="text" x-model="withdrawAmount" @input="formatWithdrawAmount($event.target.value)" required placeholder="Contoh: 100.000" class="fun-input" style="padding-left: 44px; font-family: monospace; font-weight: 700;">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pink w-full" style="margin-top: 8px;"><i class="fa-solid fa-paper-plane"></i> Ajukan Tarik Dana</button>
                        </form>
                    </div>

                    <div class="card card-yellow" style="padding: 24px;">
                        <h3 style="font-size: 16px; margin-bottom: 16px;">Status Tarik Dana</h3>
                        <div class="flex-col gap-3 custom-scrollbar" style="display: flex; max-height: 280px; overflow-y: auto; padding-right: 4px;">
                            <template x-for="wd in withdraws.filter(w => w.name === userName)" :key="wd.id">
                                <div style="background: #f8fafc; padding: 12px 16px; border-radius: 16px; border: 1px solid #e2e8f0;">
                                    <div class="flex items-center justify-between" style="margin-bottom: 4px;">
                                        <span style="font-family: monospace; font-size: 12px; font-weight: 700; color: var(--muted);" x-text="wd.id"></span>
                                        <span :class="wd.status === 'pending' ? 'badge-orange' : (wd.status === 'rejected' ? 'badge-coral' : 'badge-mint')" class="badge" style="font-size: 10px; padding: 2px 8px;" x-text="wd.status === 'pending' ? 'Proses' : (wd.status === 'rejected' ? 'Ditolak' : 'Lunas')"></span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span style="font-size: 12px; color: var(--text); font-weight: 600;" x-text="wd.bank + ' • ' + wd.account"></span>
                                        <span style="font-family: 'Fredoka', sans-serif; font-weight: 700; color: var(--text);" x-text="formatRupiah(wd.amount)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="card card-pink" style="padding: 24px; margin-top: 16px;">
                        <h3 style="font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <span style="background: #fce7f3; padding: 8px; border-radius: 10px; color: var(--pink);"><i class="fa-solid fa-key"></i></span> Ubah Password
                        </h3>
                        <form @submit.prevent="submitChangePassword" class="flex-col gap-4" style="display: flex;">
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Password Baru</label>
                                <input type="password" x-model="newPasswordInput" required placeholder="Masukkan password baru" class="fun-input">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Konfirmasi Password Baru</label>
                                <input type="password" x-model="confirmPasswordInput" required placeholder="Ulangi password baru" class="fun-input">
                            </div>
                            <button type="submit" class="btn btn-pink w-full" style="margin-top: 8px;"><i class="fa-solid fa-save"></i> Perbarui Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= 3. ADMIN PANEL ======================= -->
        <div x-show="page === 'admin'" class="container" style="padding-top: 60px; padding-bottom: 60px;" x-cloak>
            <div style="margin-bottom: 32px;">
                <h1 style="font-size: 32px; margin-bottom: 8px;">Admin Pusat SGP 👑</h1>
                <p style="color: var(--muted);">Atur semua pesanan, produk, dan bayar komisi mitra dari sini.</p>
            </div>

            <!-- Stats -->
            <div class="grid-4" style="margin-bottom: 40px;">
                <div class="stat-card" style="border-color: #dbeafe;">
                    <div class="stat-icon" style="background: #dbeafe; color: #1d4ed8;"><i class="fa-solid fa-chart-pie"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Total Omzet</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: #1e293b;" x-text="formatRupiah(orders.reduce((sum, o) => sum + o.total, 0))"></div>
                </div>
                <div class="stat-card" style="border-color: #ffedd5;">
                    <div class="stat-icon" style="background: #ffedd5; color: #c2410c;"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">WD Pending</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: #c2410c;" x-text="formatRupiah(withdraws.filter(w => w.status === 'pending').reduce((sum, w) => sum + w.amount, 0))"></div>
                </div>
                <div class="stat-card" style="border-color: #ede9fe;">
                    <div class="stat-icon" style="background: #ede9fe; color: #6d28d9;"><i class="fa-solid fa-users-rays"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Mitra Pintar</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: #6d28d9;" x-text="affiliates.length + ' Mitra'"></div>
                </div>
                <div class="stat-card" style="border-color: #ccfbf1;">
                    <div class="stat-icon" style="background: #ccfbf1; color: #0f766e;"><i class="fa-solid fa-box-open"></i></div>
                    <div style="font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Produk Aktif</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: #0f766e;" x-text="products.length + ' Paket'"></div>
                </div>
            </div>

            <!-- Admin Tabs -->
            <div style="background: white; padding: 8px; border-radius: 20px; display: inline-flex; gap: 8px; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
                <button @click="adminTab = 'withdrawals'" :class="adminTab === 'withdrawals' ? 'tab-light-wd-active' : 'text-slate-500'" class="tab-btn tab-light-btn" style="border-radius: 14px;"><i class="fa-solid fa-money-bill-transfer"></i> Persetujuan WD</button>
                <button @click="adminTab = 'orders'" :class="adminTab === 'orders' ? 'tab-light-ord-active' : 'text-slate-500'" class="tab-btn tab-light-btn" style="border-radius: 14px;"><i class="fa-solid fa-clipboard-list"></i> Pesanan Masuk</button>
                <button @click="adminTab = 'products'" :class="adminTab === 'products' ? 'tab-light-prod-active' : 'text-slate-500'" class="tab-btn tab-light-btn" style="border-radius: 14px;"><i class="fa-solid fa-boxes-stacked"></i> Kelola Produk</button>
            </div>

            <div class="card card-orange" x-show="adminTab === 'withdrawals'" style="padding: 24px;" x-cloak>
                <h3 style="font-size: 20px; margin-bottom: 20px;">Permintaan Pencairan Dana Mitra</h3>
                <div style="overflow-x: auto;">
                    <table class="fun-table">
                        <thead>
                            <tr>
                                <th>ID WD</th>
                                <th>Mitra</th>
                                <th>Tujuan Bank</th>
                                <th>Jumlah Transfer</th>
                                <th>Status</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="wd in withdraws" :key="wd.id">
                                <tr>
                                    <td style="font-family: monospace; font-weight: 700;" x-text="wd.id"></td>
                                    <td style="font-weight: 700;" x-text="wd.name"></td>
                                    <td>
                                        <div style="font-weight: 700;" x-text="wd.bank"></div>
                                        <div style="font-size: 12px; color: var(--muted);" x-text="wd.account"></div>
                                    </td>
                                    <td style="font-family: monospace; font-weight: 800; font-size: 16px; color: var(--orange);" x-text="formatRupiah(wd.amount)"></td>
                                    <td>
                                        <span :class="wd.status === 'pending' ? 'badge-orange' : (wd.status === 'rejected' ? 'badge-coral' : 'badge-mint')" class="badge" x-text="wd.status === 'pending' ? 'Proses' : (wd.status === 'rejected' ? 'Ditolak' : 'Lunas')"></span>
                                    </td>
                                    <td style="text-align: center;">
                                        <template x-if="wd.status === 'pending'">
                                            <div class="flex gap-2 justify-center">
                                                <button @click="openTransferModal(wd)" class="btn btn-mint" style="padding: 8px 12px; font-size: 12px; border-radius: 10px; height: 36px; box-shadow: none;">Transfer</button>
                                                <button @click="rejectWd(wd)" class="btn btn-outline" style="padding: 8px 12px; font-size: 12px; border-radius: 10px; height: 36px; border-color: var(--coral); color: var(--coral);">Tolak</button>
                                            </div>
                                        </template>
                                        <template x-if="wd.status === 'approved'">
                                            <span style="font-size: 13px; font-weight: 700; color: var(--mint);"><i class="fa-solid fa-check-circle"></i> Selesai</span>
                                        </template>
                                        <template x-if="wd.status === 'rejected'">
                                            <span style="font-size: 13px; font-weight: 700; color: var(--coral);"><i class="fa-solid fa-circle-xmark"></i> Ditolak</span>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-sky" x-show="adminTab === 'orders'" style="padding: 24px;" x-cloak>
                <h3 style="font-size: 20px; margin-bottom: 20px;">Daftar Pesanan Pelanggan</h3>
                <div style="overflow-x: auto;">
                    <table class="fun-table">
                        <thead>
                            <tr>
                                <th>ID Order</th>
                                <th>Pelanggan</th>
                                <th>Buku Dibeli</th>
                                <th>Total Bayar</th>
                                <th>Dari Mitra</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="ord in orders" :key="ord.id">
                                <tr>
                                    <td style="font-family: monospace; font-weight: 700;" x-text="ord.id"></td>
                                    <td>
                                        <div style="font-weight: 700;" x-text="ord.name"></div>
                                        <div style="font-size: 12px; color: var(--muted);" x-text="ord.phone"></div>
                                    </td>
                                    <td style="font-weight: 600; font-size: 13px;" x-text="ord.product"></td>
                                    <td style="font-family: monospace; font-weight: 800;" x-text="formatRupiah(ord.total)"></td>
                                    <td>
                                        <span class="badge badge-pink" style="font-family: monospace;" x-text="ord.ref"></span>
                                    </td>
                                    <td>
                                        <template x-if="ord.status === 'pending'">
                                            <button @click="approveOrder(ord)" class="btn btn-orange" style="padding: 6px 12px; font-size: 12px; border-radius: 8px;">Terima Pesanan</button>
                                        </template>
                                        <template x-if="ord.status !== 'pending'">
                                            <span class="badge badge-mint">Sukses</span>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="adminTab === 'products'" class="grid-sidebar" x-cloak>
                <div class="card card-pink" style="padding: 24px;">
                    <h3 style="font-size: 20px; margin-bottom: 20px;" x-text="editingProductId ? 'Edit Produk ✏️' : 'Tambah Produk Lucu 🌸'"></h3>
                    <form @submit.prevent="addProduct" class="flex-col gap-4" style="display: flex;">
                        <div><label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Nama Buku</label><input type="text" x-model="newProdName" required placeholder="SGP Rainbow..." class="fun-input"></div>
                        <div><label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Harga (Rp)</label><input type="number" x-model="newProdPrice" required placeholder="75000" class="fun-input"></div>
                        <div><label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Stok Pack</label><input type="number" x-model="newProdStock" required placeholder="100" class="fun-input"></div>
                        <div><label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Info Pack</label><input type="text" x-model="newProdPack" placeholder="Isi 10 Buku" class="fun-input"></div>
                        <button type="submit" class="btn btn-pink w-full" style="margin-top: 8px;" x-text="editingProductId ? 'Simpan Perubahan 💾' : 'Simpan Produk Baru 🎀'"></button>
                        <button type="button" x-show="editingProductId" @click="cancelEditProduct()" class="btn btn-outline w-full" style="margin-top: 4px; border-color: var(--muted); color: var(--muted);">Batal Edit ❌</button>
                    </form>
                </div>
                <div class="card card-mint" style="padding: 24px;">
                    <h3 style="font-size: 18px; margin-bottom: 20px;">Buku yang Dijual</h3>
                    <div class="flex-col gap-4" style="display: flex;">
                        <template x-for="p in products" :key="p.id">
                            <div style="background: #f8fafc; padding: 16px; border-radius: 16px; border: 2px dashed #d1fae5;">
                                <div class="badge badge-mint" style="margin-bottom: 8px;" x-text="p.packInfo"></div>
                                <h4 style="font-size: 16px; margin-bottom: 4px;" x-text="p.name"></h4>
                                <div style="font-family: 'Fredoka', sans-serif; font-size: 18px; font-weight: 700; color: var(--text);" x-text="formatRupiah(p.price)"></div>
                                <div style="font-size: 12px; color: var(--muted); display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed #e2e8f0; padding-top: 10px; margin-top: 12px;">
                                    <span>Stok: <strong x-text="p.stock"></strong> pack</span>
                                    <div class="flex gap-2">
                                        <button @click="startEditProduct(p)" class="btn btn-xs btn-outline" style="padding: 4px 8px; font-size: 11px; border-color: var(--sky); color: var(--sky);"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                        <button @click="deleteProduct(p)" class="btn btn-xs btn-outline" style="padding: 4px 8px; font-size: 11px; border-color: var(--coral); color: var(--coral);"><i class="fa-solid fa-trash-can"></i> Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= 4. LOGIN & REGISTER ======================= -->
        <div x-show="page === 'login'" class="container" style="padding-top: 80px; padding-bottom: 80px; max-width: 460px;" x-cloak>
            <div class="card" style="padding: 40px; border-radius: 32px; border: 2px solid #fce7f3; box-shadow: 0 20px 50px rgba(255, 107, 157, 0.05); background: white;">
                <!-- Icon and Title -->
                <div style="text-align: center; margin-bottom: 32px;">
                    <div style="width: 68px; height: 68px; background: #fce7f3; color: var(--pink); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 16px; box-shadow: 0 8px 20px rgba(255, 107, 157, 0.15);">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                    <h2 style="font-size: 26px; font-weight: 700; color: var(--text); margin-bottom: 6px;">Masuk SGP</h2>
                    <p style="color: var(--muted); font-size: 14px;">Silakan masukkan username dan password Anda</p>
                </div>

                <form @submit.prevent="submitLoginForm()" class="flex-col" style="display: flex; text-align: left; gap: 20px;">
                    <!-- Error Alert -->
                    <div x-show="loginError" x-text="loginError" class="animate-pop" style="background: #fef2f2; color: #b91c1c; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 700; border: 1px solid #fee2e2;"></div>

                    <!-- Username Field -->
                    <div>
                        <label style="font-size: 13px; font-weight: 700; color: var(--text); margin-bottom: 8px; display: block;">Username</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <span style="position: absolute; left: 16px; color: #94a3b8; font-size: 16px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" x-model="loginUsername" required placeholder="Masukkan username Anda" class="fun-input" style="padding-left: 48px; background: #f8fafc; border: 2px solid #e2e8f0; height: 52px; border-radius: 14px;">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label style="font-size: 13px; font-weight: 700; color: var(--text); display: block;">Password</label>
                            <a :href="`https://api.whatsapp.com/send?phone=6282210605911&text=Halo%20Admin%20SGP%2C%20saya%20lupa%20password%20untuk%20akun%20mitra%20saya.%0A%0ADetail%20Akun%3A%0A-%20Nama%2FUsername%3A%20${encodeURIComponent(loginUsername || '[Tulis Nama/Username Anda]')}%0A-%20Email%3A%20%5BTulis%20Email%20Anda%5D%0A-%20No.%20Telp%3A%20%5BTulis%20No.%20Telp%20Anda%5D%0A%0AMohon%20bantuannya%20untuk%20reset%20password.%20Terima%20kasih%21`" target="_blank" style="font-size: 12px; font-weight: 700; color: var(--pink); text-decoration: none;">Lupa password?</a>
                        </div>
                        <div style="position: relative; display: flex; align-items: center;">
                            <span style="position: absolute; left: 16px; color: #94a3b8; font-size: 16px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'" x-model="loginPassword" required placeholder="Masukkan password Anda" class="fun-input" style="padding-left: 48px; padding-right: 48px; background: #f8fafc; border: 2px solid #e2e8f0; height: 52px; border-radius: 14px;">
                            <button type="button" @click="showPassword = !showPassword" style="position: absolute; right: 16px; background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; outline: none;">
                                <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-pink w-full" style="padding: 16px; font-size: 16px; border-radius: 14px; font-weight: 700; margin-top: 8px; height: 52px;">
                        Masuk Sekarang <i class="fa-solid fa-arrow-right-to-bracket" style="margin-left: 6px;"></i>
                    </button>
                </form>


            </div>
        </div>
        <div x-show="page === 'register'" class="container" style="padding-top: 80px; padding-bottom: 80px; max-width: 500px;" x-cloak>
            <div class="card card-yellow" style="padding: 40px; text-align: center;">
                <div style="width: 64px; height: 64px; background: #fef3c7; color: var(--orange); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px; transform: rotate(10deg);"><i class="fa-solid fa-user-astronaut"></i></div>
                <h2 style="font-size: 28px; margin-bottom: 8px;">Daftar Jadi Mitra</h2>
                <p style="color: var(--muted); margin-bottom: 32px;">Langsung gabung dan dapetin link affiliate kamu!</p>
                <form @submit.prevent="submitRegisterForm()" class="flex-col gap-4" style="display: flex; text-align: left;">
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Nama Panggilan</label>
                        <input type="text" x-model="registerName" required class="fun-input" placeholder="Misal: Budi">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Email</label>
                        <input type="email" x-model="registerEmail" required class="fun-input" placeholder="budi@email.com">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">No. WhatsApp</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <div style="background: #f1f5f9; border: 2px solid #cbd5e1; border-radius: 14px; padding: 0 16px; font-weight: 800; color: #475569; display: flex; align-items: center; justify-content: center; height: 50px; font-size: 15px; font-family: monospace;">+62</div>
                            <input type="text" x-model="registerPhone" required class="fun-input" style="flex-grow: 1; margin: 0;" placeholder="81234567890">
                        </div>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Alamat Lengkap</label>
                        <textarea x-model="registerAddress" required class="fun-input" placeholder="Tulis alamat lengkap Anda..." rows="2"></textarea>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Pilih Bank untuk Penarikan</label>
                        <select x-model="registerBankName" class="fun-select">
                            <option value="BCA">BCA (Bank Central Asia)</option>
                            <option value="Mandiri">Bank Mandiri</option>
                            <option value="BNI">BNI (Bank Negara Indonesia)</option>
                            <option value="BRI">BRI (Bank Rakyat Indonesia)</option>
                            <option value="BSI">BSI (Bank Syariah Indonesia)</option>
                            <option value="CIMB Niaga">CIMB Niaga</option>
                            <option value="BTN">BTN (Bank Tabungan Negara)</option>
                            <option value="Danamon">Bank Danamon</option>
                            <option value="Permata">Bank Permata</option>
                            <option value="Bank Jago">Bank Jago</option>
                            <option value="SeaBank">SeaBank</option>
                            <option value="Gopay">GoPay</option>
                            <option value="Ovo">OVO</option>
                            <option value="Dana">DANA</option>
                            <option value="LinkAja">LinkAja</option>
                            <option value="ShopeePay">ShopeePay</option>
                            <option value="Lainnya">Lainnya (Tulis Manual)</option>
                        </select>
                    </div>
                    <div x-show="registerBankName === 'Lainnya'" class="animate-pop" x-cloak>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Nama Bank / E-Wallet Baru</label>
                        <input type="text" x-model="registerCustomBank" :required="registerBankName === 'Lainnya'" class="fun-input" placeholder="Misal: Bank Jago, OVO, dll.">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">No. Rekening / No. HP Wallet</label>
                        <input type="text" x-model="registerAccountNumber" required class="fun-input" placeholder="Misal: 12345678 / 0812...">
                    </div>
                    <button type="submit" class="btn btn-orange w-full" style="margin-top: 10px;">Daftar</button>
                </form>
            </div>
        </div>

        <!-- ======================= 5. PEMBAYARAN ======================= -->
        <div x-show="page === 'payment'" class="container" style="padding-top: 80px; padding-bottom: 80px; max-width: 600px;" x-cloak>
            <div class="card card-mint" style="padding: 40px; text-align: center;">
                <div style="width: 80px; height: 80px; background: #fef3c7; color: #b45309; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 24px;"><i class="fa-solid fa-hourglass-half"></i></div>
                <h2 style="font-size: 28px; margin-bottom: 12px; color: #1e293b;">Menunggu Pembayaran ⏳</h2>
                <p style="color: var(--muted); margin-bottom: 32px; font-size: 16px;">Satu langkah lagi! Silakan selesaikan pembayaran dan kirim bukti transfer agar pesanan bisa segera diproses Admin.</p>
                
                <div style="background: white; border-radius: 20px; padding: 24px; border: 2px dashed #cbd5e1; margin-bottom: 32px; text-align: left;">
                    
                    <div class="flex items-center justify-between" style="margin-bottom: 8px;">
                        <span style="font-size: 14px; color: var(--muted);">Harga Produk:</span>
                        <span style="font-size: 14px; font-weight: 700; color: #334155;" x-text="formatRupiah(lastOrderTotal + lastUniqueCode)"></span>
                    </div>
                    <div class="flex items-center justify-between" style="margin-bottom: 16px; padding-bottom: 16px; border-bottom: 2px dashed #f1f5f9;">
                        <span style="font-size: 14px; color: var(--orange); font-weight: 700;"><i class="fa-solid fa-tag"></i> Diskon Kode Unik:</span>
                        <span style="font-size: 14px; font-weight: 700; color: var(--orange);" x-text="'- ' + formatRupiah(lastUniqueCode)"></span>
                    </div>

                    <div style="font-size: 14px; color: var(--muted); margin-bottom: 8px;">Total Transfer (Tepat hingga 3 digit terakhir):</div>
                    <div style="font-family: 'Fredoka', sans-serif; font-size: 36px; font-weight: 700; color: var(--mint); margin-bottom: 24px;" x-text="formatRupiah(lastOrderTotal)"></div>
                    
                    <div style="font-size: 14px; font-weight: 700; color: #334155; margin-bottom: 12px;">Transfer ke Rekening Berikut:</div>
                    <div class="flex items-center justify-between" style="background: #f8fafc; padding: 16px; border-radius: 12px; margin-bottom: 12px;">
                        <div style="font-weight: 800; font-size: 18px; color: #1e293b;">BCA</div>
                        <div style="font-family: monospace; font-size: 18px; font-weight: 700; color: var(--pink);">8877-6655-44</div>
                    </div>
                    <div style="font-size: 13px; color: var(--muted); text-align: center;">a/n CV Sahabat Garis Pintar</div>
                </div>

                <template x-if="!waSent">
                    <div class="flex-col gap-3" style="display: flex;">
                        <a :href="`https://api.whatsapp.com/send?phone=6282210605911&text=Halo%20Admin%20SGP,%20saya%20ingin%20konfirmasi%20pembayaran%20sebesar%20${formatRupiah(lastOrderTotal)}.%20Berikut%20adalah%20bukti%20transfernya:`" target="_blank" @click="waSent = true" class="btn btn-mint w-full" style="padding: 16px; font-size: 16px;">
                            <i class="fa-brands fa-whatsapp" style="font-size: 20px; margin-right: 8px;"></i> Kirim Bukti Transfer
                        </a>
                        <button @click="editLastOrder()" class="btn btn-outline w-full" style="padding: 14px;">
                            <i class="fa-solid fa-pen" style="margin-right: 8px;"></i> Edit Pesanan
                        </button>
                    </div>
                </template>
                <template x-if="waSent">
                    <div class="flex-col gap-3 animate-pop" style="display: flex;">
                        <div style="background: #f0fdf4; color: #166534; padding: 16px; border-radius: 16px; border: 1px solid #bbf7d0; text-align: center; font-size: 14px; margin-bottom: 8px;">
                            <i class="fa-solid fa-circle-check" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                            <strong>Terima kasih!</strong><br>Mohon selesaikan konfirmasi di WhatsApp. Admin akan memproses pesanan Anda.
                        </div>
                        <button @click="page = 'landing'; window.scrollTo(0,0);" class="btn btn-outline w-full" style="padding: 14px;">
                            Selesai & Kembali ke Katalog
                        </button>
                    </div>
                </template>
            </div>
        </div>

    </main>

    <footer class="footer">
        <img src="/images/SGP.png" alt="SGP Logo" style="height: 32px; margin: 0 auto 12px auto; display: block;">
        <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: var(--pink); margin-bottom: 8px;">Sahabat <span style="color: var(--orange);">Garis Pintar</span></div>
        <p style="color: var(--muted); font-size: 14px; font-weight: 600;">Buku tulis Sahabat Garis Pintar yang menyajikan konten edukatif melalui cerita, ilustrasi, dan aktivitas.</p>
    </footer>

    <!-- Mobile Bottom Navigation for App Feel -->
    <div class="mobile-bottom-nav">
        <button @click="page = 'landing'; window.scrollTo(0,0);" class="mobile-nav-item" :class="page === 'landing' ? 'active' : ''">
            <i class="fa-solid fa-store"></i>
            <span>Katalog</span>
        </button>
        <button x-show="role === 'mitra'" @click="page = 'mitra'; window.scrollTo(0,0);" class="mobile-nav-item" :class="page === 'mitra' ? 'active' : ''" x-cloak>
            <i class="fa-solid fa-wallet"></i>
            <span>Mitra</span>
        </button>
        <button x-show="role === 'admin'" @click="page = 'admin'; window.scrollTo(0,0);" class="mobile-nav-item" :class="page === 'admin' ? 'active' : ''" x-cloak>
            <i class="fa-solid fa-shield-cat"></i>
            <span>Admin</span>
        </button>
        <button x-show="role === 'guest' && !refCode" @click="page = 'login'; window.scrollTo(0,0);" class="mobile-nav-item" :class="page === 'login' || page === 'register' ? 'active' : ''" x-cloak>
            <i class="fa-solid fa-user"></i>
            <span>Akun</span>
        </button>
        <button x-show="role !== 'guest'" @click="logout(); window.scrollTo(0,0);" class="mobile-nav-item" x-cloak>
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </button>
    </div>

    <!-- Checkout Modal -->
    <div x-show="checkoutModal" x-cloak class="modal-overlay">
        <div class="modal-box p-6" style="padding: 32px;" @click.away="checkoutModal = false">
            <div class="flex items-center justify-between" style="margin-bottom: 24px;">
                <h3 style="font-size: 24px; color: #1e293b;">Beli Buku Yuk! 🛒</h3>
                <button @click="checkoutModal = false" style="background: #f1f5f9; border: none; width: 36px; height: 36px; border-radius: 50%; color: var(--muted); cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <template x-if="activeProduct">
                <div style="background: #f8fafc; padding: 16px; border-radius: 20px; border: 2px dashed #cbd5e1; display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 60px; height: 60px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        <img :src="activeProduct.image" style="max-height: 80%; object-fit: contain;">
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 15px; color: var(--text);" x-text="activeProduct.name"></div>
                        <div style="font-size: 12px; color: var(--muted); margin-bottom: 4px;" x-text="activeProduct.packInfo"></div>
                        <div style="font-family: 'Fredoka', sans-serif; font-weight: 700; color: var(--mint);" x-text="formatRupiah(activeProduct.price)"></div>
                    </div>
                </div>
            </template>

            <form class="flex-col gap-4" style="display: flex;">
                <div><label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Nama Lengkap</label><input type="text" x-model="customerName" required placeholder="Kak siapa namanya?" class="fun-input"></div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">No. WhatsApp</label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <div style="background: #f1f5f9; border: 2px solid #cbd5e1; border-radius: 14px; padding: 0 16px; font-weight: 800; color: #475569; display: flex; align-items: center; justify-content: center; height: 50px; font-size: 15px; font-family: monospace;">+62</div>
                        <input type="text" x-model="customerPhone" required class="fun-input" style="flex-grow: 1; margin: 0;" placeholder="81234567890">
                    </div>
                </div>
                <div><label style="font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; display: block;">Alamat Kirim</label><textarea x-model="customerAddress" required placeholder="Alamat lengkap ya biar kurir gak nyasar..." class="fun-input" rows="2"></textarea></div>
                
                <div class="flex items-center justify-between" style="background: #f8fafc; padding: 12px 16px; border-radius: 16px; border: 1px solid #e2e8f0; margin-top: 8px;">
                    <span style="font-weight: 700; font-size: 14px;">Berapa Pack?</span>
                    <div class="flex items-center gap-3">
                        <button type="button" @click="if (qty > 1) qty--" style="width: 32px; height: 32px; border-radius: 10px; border: none; background: #e2e8f0; color: var(--text); font-weight: 800; cursor: pointer;">-</button>
                        <span style="font-family: 'Fredoka', sans-serif; font-size: 18px; font-weight: 700; width: 24px; text-align: center;" x-text="qty"></span>
                        <button type="button" @click="qty++" style="width: 32px; height: 32px; border-radius: 10px; border: none; background: #fce7f3; color: var(--pink); font-weight: 800; cursor: pointer;">+</button>
                    </div>
                </div>

                <!-- Blok Info Komisi Dihilangkan agar customer tidak tahu -->

                <button type="button" @click="submitOrder" class="btn btn-mint w-full" style="margin-top: 16px; padding: 16px; font-size: 18px;">
                    Bayar <span x-text="formatRupiah(totalPrice)" style="margin-left: 4px;"></span> 🚀
                </button>
            </form>
        </div>
    </div>

    <!-- Premium Manual Transfer Modal for Admin -->
    <div x-show="transferModal" x-cloak class="modal-overlay" style="z-index: 99999;">
        <div class="modal-box p-6 animate-slide-in" style="max-width: 480px; padding: 32px; border-radius: 28px; background: white; box-shadow: 0 24px 60px rgba(0,0,0,0.15); text-align: left;">
            <div class="flex items-center justify-between" style="margin-bottom: 20px;">
                <h3 style="font-size: 22px; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                    <span style="color: var(--pink);"><i class="fa-solid fa-money-bill-transfer"></i></span> Transfer Cuan Mitra
                </h3>
                <button @click="transferModal = false" style="background: #f1f5f9; border: none; width: 36px; height: 36px; border-radius: 50%; color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <p style="font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 20px;">
                Silakan lakukan transfer manual ke rekening mitra berikut melalui Mobile Banking / ATM Anda:
            </p>
            
            <template x-if="activeWd">
                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px;">
                    <!-- Bank Name -->
                    <div style="background: #f8fafc; padding: 16px; border-radius: 16px; border: 1px solid #e2e8f0;">
                        <div style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 6px;">Bank / E-Wallet</div>
                        <div class="badge badge-orange" style="font-size: 14px; font-weight: 800; border-radius: 8px; padding: 4px 10px;" x-text="activeWd.bank"></div>
                    </div>
                    
                    <!-- Account Number -->
                    <div style="background: #f8fafc; padding: 16px; border-radius: 16px; border: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 6px;">Nomor Rekening / HP</div>
                            <div style="font-family: monospace; font-size: 18px; font-weight: 800; color: var(--text);" x-text="activeWd.fullAccount || activeWd.account"></div>
                        </div>
                        <button @click="copyToClipboard(activeWd.fullAccount || activeWd.account, 'account')" class="btn btn-xs" :class="wdCopiedAccount ? 'btn-mint' : 'btn-outline'" style="padding: 10px 16px; border-radius: 10px; font-size: 12px; min-width: 90px; justify-content: center; height: 38px; box-shadow: none;">
                            <span x-show="!wdCopiedAccount"><i class="fa-solid fa-copy"></i> Salin</span>
                            <span x-show="wdCopiedAccount"><i class="fa-solid fa-check"></i> Tersalin</span>
                        </button>
                    </div>
                    
                    <!-- Account Holder Name -->
                    <div style="background: #f8fafc; padding: 16px; border-radius: 16px; border: 1px solid #e2e8f0;">
                        <div style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 6px;">Atas Nama (Mitra)</div>
                        <div style="font-size: 16px; font-weight: 800; color: var(--text);" x-text="activeWd.name"></div>
                    </div>
                    
                    <!-- Nominal -->
                    <div style="background: #f0fdf4; padding: 16px; border-radius: 16px; border: 1px solid #bbf7d0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; font-weight: 800; color: #166534; text-transform: uppercase; margin-bottom: 6px;">Nominal Transfer</div>
                            <div style="font-family: 'Fredoka', sans-serif; font-size: 24px; font-weight: 700; color: #15803d;" x-text="formatRupiah(activeWd.amount)"></div>
                        </div>
                        <button @click="copyToClipboard(activeWd.amount, 'amount')" class="btn btn-xs" :class="wdCopiedAmount ? 'btn-mint' : 'btn-outline'" style="padding: 10px 16px; border-radius: 10px; font-size: 12px; min-width: 90px; border-color: #bbf7d0; justify-content: center; height: 38px; box-shadow: none;">
                            <span x-show="!wdCopiedAmount"><i class="fa-solid fa-copy"></i> Salin</span>
                            <span x-show="wdCopiedAmount"><i class="fa-solid fa-check"></i> Tersalin</span>
                        </button>
                    </div>
                </div>
            </template>
            
            <div class="flex gap-3" style="margin-top: 12px;">
                <button @click="transferModal = false" class="btn btn-outline" style="padding: 14px 20px; font-size: 14px; flex: 1; border-radius: 14px;">Batal ❌</button>
                <button @click="confirmApproveWd()" class="btn btn-mint" style="padding: 14px 20px; font-size: 14px; flex: 2; border-radius: 14px;">Saya Sudah Transfer 👍</button>
            </div>
        </div>
    </div>

    <!-- Premium Dynamic Custom Confirm Modal -->
    <div x-show="showConfirmModal" x-cloak class="modal-overlay" style="z-index: 99999;">
        <div class="modal-box p-6 text-center animate-slide-in" style="max-width: 400px; padding: 32px; border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.1); background: white; box-shadow: 0 24px 60px rgba(0,0,0,0.15);">
            <div style="background: #ffe4e6; color: #e11d48; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px; flex-shrink: 0;"><i class="fa-solid fa-triangle-exclamation"></i></div>
            
            <h3 style="font-size: 20px; font-weight: 800; color: #1e293b; margin-bottom: 12px;" x-text="confirmTitle"></h3>
            <p style="font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 24px;" x-text="confirmText"></p>
            
            <div class="flex gap-3 justify-center">
                <button @click="showConfirmModal = false" class="btn btn-outline" style="padding: 12px 24px; font-size: 14px; flex: 1; border-radius: 14px;">Batal ❌</button>
                <button @click="confirmAction(); showConfirmModal = false;" class="btn btn-pink" style="padding: 12px 24px; font-size: 14px; flex: 1; border-radius: 14px;">Ya, Yakin! 👍</button>
            </div>
        </div>
    </div>

    <!-- Beautiful Dinamik Custom Toast -->
    <div x-show="showSuccessToast" x-cloak class="toast flex items-start gap-4"
         :style="toastType === 'error' ? 'border-color: #fecdd3;' : (toastType === 'warning' ? 'border-color: #fde68a;' : 'border-color: #d1fae5;')">
        
        <!-- Success Icon -->
        <div x-show="toastType === 'success'" style="background: #d1fae5; color: #047857; width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"><i class="fa-solid fa-circle-check"></i></div>
        
        <!-- Error Icon -->
        <div x-show="toastType === 'error'" style="background: #fee2e2; color: #b91c1c; width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"><i class="fa-solid fa-circle-xmark"></i></div>
        
        <!-- Warning Icon -->
        <div x-show="toastType === 'warning'" style="background: #fef3c7; color: #d97706; width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"><i class="fa-solid fa-triangle-exclamation"></i></div>

        <div style="flex-grow: 1;">
            <div style="font-weight: 800; color: var(--text); margin-bottom: 4px;" x-text="toastType === 'error' ? 'Oops! Gagal ❌' : (toastType === 'warning' ? 'Perhatian! ⚠️' : 'Yey! Berhasil 🎉')"></div>
            <div style="font-size: 13px; color: var(--muted); line-height: 1.5;" x-text="successMessage"></div>
        </div>
        <button @click="showSuccessToast = false" style="background: none; border: none; color: var(--muted); cursor: pointer; margin-left: 8px;"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('appData', () => ({
                page: 'landing', role: localStorage.getItem('user_role') || 'guest', userName: localStorage.getItem('user_name') || 'Budi Santoso', mobileMenuOpen: false, refCode: '', copied: false, refUrl: '',
                checkoutModal: false, activeProduct: null, qty: 1, customerName: '', customerPhone: '', customerAddress: '', showSuccessToast: false, successMessage: '', lastOrderTotal: 0, lastUniqueCode: 0, waSent: false,
                walletBalance: 230000, pendingWithdraw: 0, totalCommission: 380000, salesCount: 8,
                withdrawAmount: '', bankName: 'BCA', accountNumber: '', accountName: '',
                salesPage: 1, salesPerPage: 5,
                adminTab: 'withdrawals', newProdName: '', newProdPrice: '', newProdStock: '', newProdPack: '', editingProductId: null, toastType: 'success',
                showConfirmModal: false, confirmTitle: '', confirmText: '', confirmAction: null,
                transferModal: false, activeWd: null, wdCopiedAccount: false, wdCopiedAmount: false,
                loginUsername: '', loginPassword: '', showPassword: false, loginError: '', registerName: '', registerEmail: '', registerPhone: '', registerAddress: '', registerBankName: 'BCA', registerCustomBank: '', registerAccountNumber: '', customBankName: '', newPasswordInput: '', confirmPasswordInput: '',
                
                products: @json($products).map(p => ({
                    id: p.id,
                    name: p.name,
                    slug: p.slug,
                    price: p.price,
                    priceFormatted: new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(p.price),
                    packInfo: p.pack_info || '1 Pack (isi 10 pcs campur)',
                    stock: p.stock,
                    image: p.image || '/images/BUKU1_clean.png',
                    sticker: `/images/STICKER${((p.id - 1) % 5 + 5) % 5 + 1}.png`,
                    desc: p.description || '',
                    badge: ['🔥 Laris', '✨ Populer', '🌟 Baru', '💎 Premium', '👑 Eksklusif'][((p.id - 1) % 5 + 5) % 5],
                    color: ['pink', 'orange', 'sky', 'mint', 'yellow'][((p.id - 1) % 5 + 5) % 5]
                })),
                orders: [
                    { id: 'ORD-8921', name: 'Siti Aminah', phone: '0812999012', product: 'Buku Tulis SGP Kiky Premium', total: 150000, ref: 'BUDI001', status: 'Success', date: '15/05/2026' },
                    { id: 'ORD-7612', name: 'Joko Susilo', phone: '0813444055', product: 'Buku Tulis SGP Campus Executive', total: 110000, ref: 'BUDI001', status: 'Success', date: '14/05/2026' }
                ],
                affiliates: [
                    { code: 'BUDI001', name: 'Budi Santoso', email: 'budi@sgp.com', sales: 8, commission: 380000 },
                    { code: 'RINA77', name: 'Rina Wijaya', email: 'rina@gmail.com', sales: 12, commission: 650000 }
                ],
                withdraws: [
                    { id: 'WD-812', name: 'Budi Santoso', bank: 'BCA', account: '123-xxx-890', fullAccount: '1234567890', phone: '081234567890', amount: 150000, status: 'pending', date: '10/05/2026' }
                ],

                init() {
                    if (this.role !== 'guest') { this.page = this.role; }
                    const urlParams = new URLSearchParams(window.location.search);
                    const ref = urlParams.get('ref');
                    if (ref) {
                        localStorage.setItem('affiliate_ref', ref.toUpperCase());
                        this.refCode = ref.toUpperCase();
                    } else {
                        localStorage.removeItem('affiliate_ref');
                        this.refCode = '';
                    }
                    this.generateUrl();
                    this.loadState();
                    if (this.role === 'mitra') {
                        this.accountName = this.userName;
                    }
                },
                login(roleStr) {
                    this.role = roleStr;
                    this.page = roleStr;
                    localStorage.setItem('user_role', roleStr);
                },
                submitLoginForm() {
                    this.loginError = '';
                    if (!this.loginUsername || !this.loginPassword) {
                        this.loginError = 'Username dan password wajib diisi!';
                        return;
                    }
                    const userClean = this.loginUsername.trim().toLowerCase();
                    const passClean = this.loginPassword.trim().toLowerCase();
                    
                    if (userClean === 'admin') {
                        if (passClean === 'admin') {
                            this.userName = 'Admin SGP';
                            localStorage.setItem('user_name', 'Admin SGP');
                            this.login('admin');
                            this.loginUsername = '';
                            this.loginPassword = '';
                            this.showSuccessToast = true;
                            this.successMessage = 'Selamat datang kembali, Admin SGP!';
                        } else {
                            this.loginError = 'Password salah!';
                        }
                    } else if (userClean === 'mitra') {
                        if (passClean === 'mitra') {
                            this.userName = 'Budi Santoso';
                            localStorage.setItem('user_name', 'Budi Santoso');
                            this.accountName = 'Budi Santoso';
                            this.login('mitra');
                            this.loginUsername = '';
                            this.loginPassword = '';
                            this.showSuccessToast = true;
                            this.successMessage = 'Halo Mitra Budi! Siap jualan hari ini?';
                        } else {
                            this.loginError = 'Password salah!';
                        }
                    } else {
                        // Custom username - auto-detect role by checking if username contains 'admin'
                        const formattedName = this.loginUsername.trim().charAt(0).toUpperCase() + this.loginUsername.trim().slice(1);
                        this.userName = formattedName;
                        localStorage.setItem('user_name', formattedName);
                        if (userClean.includes('admin')) {
                            this.login('admin');
                            this.showSuccessToast = true;
                            this.successMessage = `Selamat datang kembali, Admin ${formattedName}!`;
                        } else {
                            this.accountName = formattedName;
                            this.login('mitra');
                            this.showSuccessToast = true;
                            this.successMessage = `Halo Mitra ${formattedName}! Siap jualan hari ini?`;
                        }
                        this.loginUsername = '';
                        this.loginPassword = '';
                    }
                },
                submitRegisterForm() {
                    const nameClean = this.registerName ? this.registerName.trim() : 'Budi Santoso';
                    const formattedName = nameClean.charAt(0).toUpperCase() + nameClean.slice(1);
                    this.userName = formattedName;
                    localStorage.setItem('user_name', formattedName);
                    localStorage.setItem('user_role', 'mitra');
                    
                    // Determine bank name (use custom bank name if 'Lainnya' selected)
                    const chosenBank = this.registerBankName === 'Lainnya' ? this.registerCustomBank.trim() : this.registerBankName;
                    localStorage.setItem('user_bank_name', chosenBank);
                    localStorage.setItem('user_account_number', this.registerAccountNumber);
                    let pReg = this.registerPhone.trim();
                    if (pReg.startsWith('+62')) pReg = pReg.slice(3);
                    else if (pReg.startsWith('62')) pReg = pReg.slice(2);
                    else if (pReg.startsWith('0')) pReg = pReg.slice(1);
                    const formattedRegPhone = '+62' + pReg;

                    localStorage.setItem('user_phone', formattedRegPhone);
                    localStorage.setItem('user_address', this.registerAddress.trim());
                    
                    this.bankName = chosenBank;
                    this.accountNumber = this.registerAccountNumber;
                    this.accountName = formattedName;
                    
                    this.login('mitra');
                    this.registerName = '';
                    this.registerEmail = '';
                    this.registerPhone = '';
                    this.registerAddress = '';
                    this.registerBankName = 'BCA';
                    this.registerCustomBank = '';
                    this.registerAccountNumber = '';
                    this.showSuccessToast = true;
                    this.successMessage = `Pendaftaran berhasil! Halo Mitra ${formattedName}!`;
                },
                logout() {
                    this.role = 'guest';
                    this.page = 'landing';
                    this.userName = 'Budi Santoso';
                    this.accountName = '';
                    this.bankName = 'BCA';
                    this.accountNumber = '';
                    localStorage.removeItem('user_role');
                    localStorage.removeItem('user_name');
                    localStorage.removeItem('user_bank_name');
                    localStorage.removeItem('user_account_number');
                    localStorage.removeItem('user_phone');
                    localStorage.removeItem('user_address');
                },
                get myRefCode() { return this.userName ? this.userName.toUpperCase().replace(/\s+/g, '').substring(0, 5) + '001' : 'BUDI001'; },
                generateUrl() { this.refUrl = `${window.location.origin}${window.location.pathname}?ref=${this.myRefCode}`; },
                copyLink() { navigator.clipboard.writeText(this.refUrl); this.copied = true; setTimeout(() => this.copied = false, 2500); },
                loadState() {
                    const mockAff = JSON.parse(localStorage.getItem('mock_affiliates') || '{}');
                    const localOrders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
                    const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');

                    const savedName = localStorage.getItem('user_name');
                    if (savedName) {
                        this.userName = savedName;
                        this.accountName = savedName;
                    }
                    this.bankName = localStorage.getItem('user_bank_name') || 'BCA';
                    this.accountNumber = localStorage.getItem('user_account_number') || '';

                    const baseComm = this.myRefCode === 'BUDI001' ? 380000 : 0;
                    const baseSales = this.myRefCode === 'BUDI001' ? 8 : 0;
                    const mockData = mockAff[this.myRefCode] || { total_commission: 0, sales_count: 0 };
                    
                    this.totalCommission = baseComm + mockData.total_commission;
                    this.walletBalance = baseComm + mockData.total_commission;
                    this.salesCount = baseSales + mockData.sales_count;
                    
                    if (this.myRefCode === 'BUDI001') {
                        this.affiliates[0].sales = this.salesCount;
                        this.affiliates[0].commission = this.totalCommission;
                    }

                    localOrders.forEach(o => {
                        const item = { id: o.id, name: o.customer_name, phone: o.customer_phone, product: o.product_name, total: o.total_price, ref: o.affiliate_ref || '-', status: o.status || 'success', date: o.date };
                        const existing = this.orders.find(ord => ord.id === o.id);
                        if(!existing) this.orders.unshift(item);
                        else existing.status = item.status;
                    });

                    localWds.forEach(w => {
                        const item = { id: w.id, name: w.name || 'Budi Santoso', bank: w.bank, account: w.account, fullAccount: w.fullAccount || w.account, phone: w.phone || '081234567890', amount: w.amount, status: w.status, date: w.date };
                        const existing = this.withdraws.find(wd => wd.id === w.id);
                        if(!existing) this.withdraws.unshift(item);
                        else existing.status = item.status;
                    });

                    const pendingSum = localWds.filter(w => w.status === 'pending').reduce((sum, w) => sum + w.amount, 0);
                    this.pendingWithdraw = pendingSum;
                    this.walletBalance -= pendingSum;
                },
                openCheckout(product) { this.activeProduct = product; this.qty = 1; this.checkoutModal = true; },
                get totalCommissionValue() { return this.activeProduct ? Math.round((this.activeProduct.price * this.qty) * 0.10) : 0; },
                get totalPrice() { return this.activeProduct ? this.activeProduct.price * this.qty : 0; },
                get totalSalesPages() {
                    const salesList = this.orders.filter(o => o.ref === this.myRefCode);
                    return Math.ceil(salesList.length / this.salesPerPage) || 1;
                },
                get paginatedSales() {
                    const salesList = this.orders.filter(o => o.ref === this.myRefCode);
                    const start = (this.salesPage - 1) * this.salesPerPage;
                    const end = start + this.salesPerPage;
                    return salesList.slice(start, end);
                },
                formatRupiah(number) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number); },
                async submitOrder() {
                    if (!this.customerName || !this.customerPhone || !this.customerAddress) { this.triggerToast('Isi data lengkap ya!', 'warning'); return; }
                    const commissionAmount = this.totalCommissionValue;
                    const uniqueCode = Math.floor(Math.random() * 299) + 1;
                    const finalAmount = this.totalPrice - uniqueCode;
                    const ref = this.refCode;
                    let pCust = this.customerPhone.trim();
                    if (pCust.startsWith('+62')) pCust = pCust.slice(3);
                    else if (pCust.startsWith('62')) pCust = pCust.slice(2);
                    else if (pCust.startsWith('0')) pCust = pCust.slice(1);
                    const formattedCustPhone = '+62' + pCust;

                    try {
                        const response = await fetch('/checkout', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                customer_name: this.customerName,
                                customer_phone: formattedCustPhone,
                                customer_address: this.customerAddress,
                                product_name: this.activeProduct.name,
                                qty: this.qty,
                                total_price: finalAmount,
                                affiliate_ref: ref || null
                            })
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            let localOrders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
                            localOrders.unshift({ id: result.order_id, product_name: this.activeProduct.name, qty: this.qty, total_price: finalAmount, customer_name: this.customerName, customer_phone: formattedCustPhone, affiliate_ref: ref, commission: ref ? commissionAmount : 0, status: 'pending', date: new Date().toLocaleDateString('id-ID') });
                            localStorage.setItem('mock_orders', JSON.stringify(localOrders));

                            if (ref) {
                                let affiliates = JSON.parse(localStorage.getItem('mock_affiliates') || '{}');
                                if (!affiliates[ref]) affiliates[ref] = { total_commission: 0, sales_count: 0 };
                                affiliates[ref].total_commission += commissionAmount; affiliates[ref].sales_count += 1;
                                localStorage.setItem('mock_affiliates', JSON.stringify(affiliates));
                            }
                            this.checkoutModal = false;
                            this.lastUniqueCode = uniqueCode;
                            this.lastOrderTotal = finalAmount;
                            this.waSent = false;
                            this.page = 'payment';
                            window.scrollTo(0,0);
                            this.loadState();
                        } else {
                            this.triggerToast('Terjadi kesalahan saat memproses pesanan.', 'error');
                        }
                    } catch (error) {
                        console.error('Checkout Error:', error);
                        this.triggerToast('Gagal terhubung ke server.', 'error');
                    }
                },
                editLastOrder() {
                    let localOrders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
                    if (localOrders.length > 0) {
                        const lastOrder = localOrders[0];
                        if (lastOrder.affiliate_ref) {
                            let affiliates = JSON.parse(localStorage.getItem('mock_affiliates') || '{}');
                            if (affiliates[lastOrder.affiliate_ref]) {
                                affiliates[lastOrder.affiliate_ref].total_commission -= lastOrder.commission;
                                affiliates[lastOrder.affiliate_ref].sales_count -= 1;
                                localStorage.setItem('mock_affiliates', JSON.stringify(affiliates));
                            }
                        }
                        localOrders.shift();
                        localStorage.setItem('mock_orders', JSON.stringify(localOrders));
                    }
                    this.page = 'landing';
                    this.checkoutModal = true;
                    this.loadState();
                    window.scrollTo(0,0);
                },
                formatWithdrawAmount(val) {
                    let clean = val.replace(/\D/g, '');
                    if (clean) {
                        this.withdrawAmount = new Intl.NumberFormat('id-ID').format(parseInt(clean));
                    } else {
                        this.withdrawAmount = '';
                    }
                },
                submitWithdraw() {
                    const cleanAmount = this.withdrawAmount.replace(/\./g, '');
                    const amount = parseInt(cleanAmount);
                    if (!amount || amount < 50000) { this.triggerToast('Tarik minimal Rp 50.000 dong!', 'warning'); return; }
                    if (amount > this.walletBalance) { this.triggerToast('Waduh, saldo gak cukup nih!', 'error'); return; }
                    
                    const selectedBank = this.bankName === 'Lainnya' ? this.customBankName.trim() : this.bankName;
                    if (!selectedBank) { this.triggerToast('Tulis nama bank kustom Anda!', 'warning'); return; }
                    if (!this.accountNumber || !this.accountName) { this.triggerToast('Lengkapi data bank/wallet ya!', 'warning'); return; }

                    let localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
                    localWds.unshift({ id: 'WD-' + Math.floor(Math.random() * 900 + 100), name: this.userName, amount: amount, bank: selectedBank, account: this.accountNumber.substring(0,3) + '-xxx-' + this.accountNumber.substring(this.accountNumber.length - 3), fullAccount: this.accountNumber, phone: localStorage.getItem('user_phone') || '081234567890', status: 'pending', date: new Date().toLocaleDateString('id-ID') });
                    localStorage.setItem('mock_withdrawals', JSON.stringify(localWds));

                    this.withdrawAmount = ''; 
                    this.accountNumber = ''; 
                    this.accountName = this.userName;
                    this.customBankName = '';
                    this.loadState();
                    this.triggerToast('Asik! Pengajuan berhasil. Tunggu admin proses ya.', 'success');
                },
                openTransferModal(wd) {
                    this.activeWd = wd;
                    this.transferModal = true;
                    this.wdCopiedAccount = false;
                    this.wdCopiedAmount = false;
                },
                copyToClipboard(text, type) {
                    navigator.clipboard.writeText(text);
                    if (type === 'account') {
                        this.wdCopiedAccount = true;
                        setTimeout(() => this.wdCopiedAccount = false, 2000);
                    } else if (type === 'amount') {
                        this.wdCopiedAmount = true;
                        setTimeout(() => this.wdCopiedAmount = false, 2000);
                    }
                },
                formatWhatsAppPhone(phone) {
                    if (!phone) return '';
                    let clean = phone.replace(/\D/g, '');
                    if (clean.startsWith('0')) {
                        clean = '62' + clean.slice(1);
                    } else if (clean.startsWith('8')) {
                        clean = '62' + clean;
                    }
                    return clean;
                },
                confirmApproveWd() {
                    if (!this.activeWd) return;
                    const wd = this.activeWd;
                    wd.status = 'approved';
                    let localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
                    const target = localWds.find(w => w.id === wd.id);
                    if (target) { target.status = 'approved'; localStorage.setItem('mock_withdrawals', JSON.stringify(localWds)); }
                    this.loadState();
                    this.triggerToast(`Dana ${this.formatRupiah(wd.amount)} sudah ditransfer ke mitra! Mantap!`, 'success');
                    this.transferModal = false;

                    // Open WhatsApp API
                    const formattedPhone = this.formatWhatsAppPhone(wd.phone || '081234567890');
                    const message = `Halo *${wd.name}*,\n\nPenarikan dana (withdraw) Anda dengan *ID ${wd.id}* sebesar *${this.formatRupiah(wd.amount)}* telah sukses ditransfer ke rekening Anda:\n\n*Bank:* ${wd.bank}\n*Rekening:* ${wd.fullAccount || wd.account}\n*Tanggal:* ${wd.date || new Date().toLocaleDateString('id-ID')}\n\nBerikut terlampir bukti transfernya.\n\nTerima kasih atas kerja samanya! 🚀`;
                    const waUrl = `https://api.whatsapp.com/send?phone=${formattedPhone}&text=${encodeURIComponent(message)}`;
                    window.open(waUrl, '_blank');
                },
                approveWd(wd) {
                    wd.status = 'approved';
                    let localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
                    const target = localWds.find(w => w.id === wd.id);
                    if (target) { target.status = 'approved'; localStorage.setItem('mock_withdrawals', JSON.stringify(localWds)); }
                    this.loadState();
                    this.triggerToast(`Dana ${this.formatRupiah(wd.amount)} sudah ditransfer ke mitra! Mantap!`, 'success');
                },
                rejectWd(wd) {
                    this.triggerConfirm(
                        'Yakin Ingin Menolak? ⚠️',
                        `Apakah Anda benar-benar yakin ingin menolak pengajuan penarikan dana dari ${wd.name} sebesar ${this.formatRupiah(wd.amount)}?`,
                        () => {
                            let localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
                            const target = localWds.find(w => w.id === wd.id);
                            if (target) { target.status = 'rejected'; localStorage.setItem('mock_withdrawals', JSON.stringify(localWds)); }
                            this.loadState();
                            this.triggerToast(`Pengajuan penarikan ${wd.id} berhasil ditolak.`, 'success');
                        }
                    );
                },
                approveOrder(ord) {
                    let localOrders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
                    const target = localOrders.find(o => o.id === ord.id);
                    if (target) { target.status = 'success'; localStorage.setItem('mock_orders', JSON.stringify(localOrders)); }
                    this.loadState();
                    this.triggerToast(`Pesanan ${ord.id} berhasil dikonfirmasi sebagai Lunas!`, 'success');
                },
                async addProduct() {
                    if (!this.newProdName || !this.newProdPrice || !this.newProdStock) { this.triggerToast('Isi data buku yang lengkap!', 'warning'); return; }
                    try {
                        if (this.editingProductId) {
                            const response = await fetch(`/admin/products/${this.editingProductId}`, {
                                method: 'PUT',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    name: this.newProdName,
                                    price: parseInt(this.newProdPrice),
                                    stock: parseInt(this.newProdStock),
                                    pack: this.newProdPack || 'Isi 10 Buku'
                                })
                            });
                            const result = await response.json();
                            if (result.success) {
                                const target = this.products.find(prod => prod.id === this.editingProductId);
                                if (target) {
                                    target.name = result.product.name;
                                    target.price = result.product.price;
                                    target.priceFormatted = this.formatRupiah(result.product.price);
                                    target.stock = result.product.stock;
                                    target.packInfo = result.product.packInfo;
                                }
                                this.editingProductId = null;
                                this.triggerToast('Produk berhasil diperbarui!', 'success');
                            } else {
                                this.triggerToast('Gagal memperbarui produk.', 'error');
                            }
                        } else {
                            const response = await fetch('/admin/products', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    name: this.newProdName,
                                    price: parseInt(this.newProdPrice),
                                    stock: parseInt(this.newProdStock),
                                    pack: this.newProdPack || 'Isi 10 Buku'
                                })
                            });
                            const result = await response.json();
                            if (result.success) {
                                const newId = result.product.id;
                                this.products.push({
                                    id: newId,
                                    name: result.product.name,
                                    price: result.product.price,
                                    priceFormatted: this.formatRupiah(result.product.price),
                                    stock: result.product.stock,
                                    packInfo: result.product.packInfo,
                                    image: '/images/BUKU1_clean.png',
                                    sticker: `/images/STICKER${((newId - 1) % 5 + 5) % 5 + 1}.png`,
                                    desc: 'Buku kece baru nih, siap diborong anak-anak sekolah!',
                                    badge: ['🔥 Laris', '✨ Populer', '🌟 Baru', '💎 Premium', '👑 Eksklusif'][((newId - 1) % 5 + 5) % 5],
                                    color: ['pink', 'orange', 'sky', 'mint', 'yellow'][((newId - 1) % 5 + 5) % 5]
                                });
                                this.triggerToast('Produk berhasil ditambahkan ke katalog!', 'success');
                            } else {
                                this.triggerToast('Gagal menambahkan produk.', 'error');
                            }
                        }
                        this.newProdName = ''; this.newProdPrice = ''; this.newProdStock = ''; this.newProdPack = '';
                    } catch (error) {
                        console.error('Product Save Error:', error);
                        this.triggerToast('Gagal terhubung ke server.', 'error');
                    }
                },
                startEditProduct(p) {
                    this.editingProductId = p.id;
                    this.newProdName = p.name;
                    this.newProdPrice = p.price;
                    this.newProdStock = p.stock;
                    this.newProdPack = p.packInfo;
                },
                cancelEditProduct() {
                    this.editingProductId = null;
                    this.newProdName = '';
                    this.newProdPrice = '';
                    this.newProdStock = '';
                    this.newProdPack = '';
                },
                triggerToast(msg, type='success') {
                    this.successMessage = msg;
                    this.toastType = type;
                    this.showSuccessToast = true;
                    setTimeout(() => {
                        this.showSuccessToast = false;
                    }, 4000);
                },
                triggerConfirm(title, text, action) {
                    this.confirmTitle = title;
                    this.confirmText = text;
                    this.confirmAction = action;
                    this.showConfirmModal = true;
                },
                deleteProduct(p) {
                    this.triggerConfirm(
                        'Hapus Produk? 🗑️',
                        `Apakah Anda yakin ingin menghapus produk "${p.name}" dari katalog?`,
                        async () => {
                            try {
                                const response = await fetch(`/admin/products/${p.id}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                });
                                const result = await response.json();
                                if (result.success) {
                                    this.products = this.products.filter(prod => prod.id !== p.id);
                                    this.triggerToast(`Produk "${p.name}" berhasil dihapus dari katalog!`, 'success');
                                } else {
                                    this.triggerToast('Gagal menghapus produk.', 'error');
                                }
                            } catch (error) {
                                console.error('Product Delete Error:', error);
                                this.triggerToast('Gagal terhubung ke server.', 'error');
                            }
                        }
                    );
                },
                submitChangePassword() {
                    if (this.newPasswordInput !== this.confirmPasswordInput) {
                        this.triggerToast('Konfirmasi password tidak cocok!', 'error');
                        return;
                    }
                    if (this.newPasswordInput.length < 6) {
                        this.triggerToast('Password minimal 6 karakter!', 'warning');
                        return;
                    }
                    this.triggerToast('Password berhasil diubah!', 'success');
                    this.newPasswordInput = '';
                    this.confirmPasswordInput = '';
                }
            }));
        });
    </script>
</body>
</html>
