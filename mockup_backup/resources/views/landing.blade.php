@extends('layouts.app')

@section('title', 'SGP Books - Katalog Buku Tulis & Program Afiliasi')

@section('content')
<div x-data="{ 
    checkoutModal: false, 
    activeProduct: null,
    qty: 1,
    customerName: '',
    customerPhone: '',
    customerAddress: '',
    showSuccessToast: false,
    successMessage: '',
    affRef: '',

    products: [
        {
            id: 1,
            name: 'Buku Tulis Al-Khwarizmi',
            slug: 'buku-tulis-al-khwarizmi',
            price: 50000,
            priceFormatted: 'Rp 50.000',
            packInfo: '1 Pack (isi 10 pcs campur)',
            stock: 120,
            image: '/images/BUKU1_clean.png', // TEMPAT GAMBAR PRODUK
            sticker: '/images/STICKER1.png',
            desc: 'Buku tulis edisi Al-Khwarizmi. Menyajikan inspirasi tokoh ilmuwan Muslim yang ahli dalam matematika dan algoritma.',
            badge: 'Terlaris'
        },
        {
            id: 2,
            name: 'Buku Tulis Al-Jazari',
            slug: 'buku-tulis-al-jazari',
            price: 50000,
            priceFormatted: 'Rp 50.000',
            packInfo: '1 Pack (isi 10 pcs campur)',
            stock: 85,
            image: '/images/BUKU2_clean.png', // TEMPAT GAMBAR PRODUK
            sticker: '/images/STICKER2.png',
            desc: 'Buku tulis edisi Al-Jazari. Menginspirasi semangat belajar melalui tokoh perintis ilmu mekanik dan teknik mesin Islam.',
            badge: 'Populer'
        },
        {
            id: 3,
            name: 'Buku Tulis Ibnu Al-Haitham',
            slug: 'buku-tulis-ibnu-al-haitham',
            price: 50000,
            priceFormatted: 'Rp 50.000',
            packInfo: '1 Pack (isi 10 pcs campur)',
            stock: 94,
            image: '/images/BUKU3_clean.png', // TEMPAT GAMBAR PRODUK
            sticker: '/images/STICKER3.png',
            desc: 'Buku tulis edisi Ibnu Al-Haitham. Mengenalkan bapak optik modern yang mengagumkan melalui desain cover inspiratif.',
            badge: 'Baru'
        },
        {
            id: 4,
            name: 'Buku Tulis Maryam Al-Asturlabi',
            slug: 'buku-tulis-maryam-al-asturlabi',
            price: 50000,
            priceFormatted: 'Rp 50.000',
            packInfo: '1 Pack (isi 10 pcs campur)',
            stock: 75,
            image: '/images/BUKU4_clean.png', // TEMPAT GAMBAR PRODUK
            sticker: '/images/STICKER4.png',
            desc: 'Buku tulis edisi Maryam Al-Asturlabi. Tokoh ilmuwan perempuan muslim perintis pembuat astrolabe untuk astronomi.',
            badge: 'Premium'
        },
        {
            id: 5,
            name: 'Buku Tulis Fatimah Al-Fihry',
            slug: 'buku-tulis-fatimah-al-fihry',
            price: 50000,
            priceFormatted: 'Rp 50.000',
            packInfo: '1 Pack (isi 10 pcs campur)',
            stock: 110,
            image: '/images/BUKU5_clean.png', // TEMPAT GAMBAR PRODUK
            sticker: '/images/STICKER5.png',
            desc: 'Buku tulis edisi Fatimah Al-Fihry. Pendiri universitas pertama di dunia, inspirasi luar biasa untuk pendidikan.',
            badge: 'Eksklusif'
        }
    ],

    init() {
        this.affRef = localStorage.getItem('affiliate_ref') || '';
    },

    openCheckout(product) {
        this.activeProduct = product;
        this.qty = 1;
        this.checkoutModal = true;
    },

    get totalCommission() {
        if (!this.activeProduct) return 0;
        return Math.round((this.activeProduct.price * this.qty) * 0.10);
    },

    get totalPrice() {
        if (!this.activeProduct) return 0;
        return this.activeProduct.price * this.qty;
    },

    formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    },

    submitOrder() {
        if (!this.customerName || !this.customerPhone || !this.customerAddress) {
            alert('Harap isi semua kolom data pengiriman!');
            return;
        }

        // Mock Order Saving
        const commissionAmount = this.totalCommission;
        const totalAmount = this.totalPrice;
        const ref = this.affRef;

        let pCust = this.customerPhone.trim();
        if (pCust.startsWith('+62')) pCust = pCust.slice(3);
        else if (pCust.startsWith('62')) pCust = pCust.slice(2);
        else if (pCust.startsWith('0')) pCust = pCust.slice(1);
        const formattedCustPhone = '+62' + pCust;

        let orders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
        const newOrder = {
            id: 'ORD-' + Math.floor(Math.random() * 900000 + 100000),
            product_name: this.activeProduct.name,
            qty: this.qty,
            total_price: totalAmount,
            customer_name: this.customerName,
            customer_phone: formattedCustPhone,
            affiliate_ref: ref,
            commission: ref ? commissionAmount : 0,
            status: 'success',
            date: new Date().toLocaleDateString('id-ID')
        };
        orders.unshift(newOrder);
        localStorage.setItem('mock_orders', JSON.stringify(orders));

        // Add commission to affiliate profile mock
        if (ref) {
            let affiliates = JSON.parse(localStorage.getItem('mock_affiliates') || '{}');
            if (!affiliates[ref]) {
                affiliates[ref] = { total_commission: 0, sales_count: 0 };
            }
            affiliates[ref].total_commission += commissionAmount;
            affiliates[ref].sales_count += 1;
            localStorage.setItem('mock_affiliates', JSON.stringify(affiliates));
        }

        this.checkoutModal = false;
        
        if (ref) {
            this.successMessage = `Pesanan sukses dibuat! Pembelian tercatat menggunakan kode referral: ${ref}. Mitra mendapat komisi ${this.formatRupiah(commissionAmount)}!`;
        } else {
            this.successMessage = `Pesanan sukses dibuat! Terima kasih telah berbelanja di SGP Books.`;
        }

        this.showSuccessToast = true;
        this.customerName = '';
        this.customerPhone = '';
        this.customerAddress = '';
        
        setTimeout(() => {
            this.showSuccessToast = false;
        }, 6000);
    }
}">

    <!-- Hero Section with Glowing Backdrops -->
    <div class="relative overflow-hidden pt-28 pb-20 md:pt-36 md:pb-32 flex items-center justify-center">
        <div class="absolute top-1/4 left-1/4 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-primary-600/20 blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 translate-x-1/2 translate-y-1/2 w-96 h-96 rounded-full bg-indigo-500/10 blur-[150px] pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-primary-500/10 text-primary-300 border border-primary-500/20 mb-6 uppercase tracking-wider animate-pulse">
                <i class="fa-solid fa-sparkles"></i> Sahabatnya Anak Pintar
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold font-outfit tracking-tight text-white mb-6 leading-snug">
                Buku Tulis Sahabat Garis Pintar<br>
                yang <span class="gradient-text">Menginspirasi Generasi</span>
            </h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                Menyajikan konten Sahabat Garis Pintar melalui cerita, ilustrasi, dan aktivitas di setiap halamannya. Dapatkan pahala dan keuntungan instan dengan membagikan tautan produk. Komisi afiliasi <span class="text-primary-300 font-semibold">10% bersih</span> untuk Anda.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#katalog" class="w-full sm:w-auto bg-primary-600 hover:bg-primary-500 text-white font-semibold px-8 py-4 rounded-xl shadow-xl shadow-primary-600/30 transition-all duration-300 hover:translate-y-[-2px] active:translate-y-0 text-center">
                    <i class="fa-solid fa-store mr-2"></i> Belanja Sekarang
                </a>
                <a href="/register" class="w-full sm:w-auto px-8 py-4 rounded-xl text-gray-300 hover:text-white font-semibold transition border border-white/10 hover:border-white/30 text-center glass-card">
                    Gabung Jadi Mitra <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- How Affiliate Works Section -->
    <div class="py-16 bg-slate-900/50 border-y border-white/5 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold font-outfit text-white">Bagaimana Program Afiliasi Bekerja?</h2>
                <p class="text-sm text-gray-400 mt-2">Hanya butuh 3 langkah mudah untuk mulai mencetak komisi harian Anda</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="glass-card p-8 rounded-2xl relative group hover:border-primary-500/30 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-primary-500/10 flex items-center justify-center text-primary-400 font-bold font-outfit text-lg border border-primary-500/20 mb-6 group-hover:scale-110 transition duration-300">
                        1
                    </div>
                    <h3 class="text-lg font-bold font-outfit text-white mb-2">Daftar Akun Mitra</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Lakukan registrasi secara gratis. Sistem kami akan secara otomatis menghasilkan kode afiliasi unik untuk Anda.
                    </p>
                </div>
                
                <!-- Step 2 -->
                <div class="glass-card p-8 rounded-2xl relative group hover:border-primary-500/30 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 font-bold font-outfit text-lg border border-indigo-500/20 mb-6 group-hover:scale-110 transition duration-300">
                        2
                    </div>
                    <h3 class="text-lg font-bold font-outfit text-white mb-2">Sebarkan Tautan Unik</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Bagikan link jualanmu di status WA, tetangga , saudara , keluarga, teman ,sebagai hadiah , yang butuh buku tulis. Siapapun yang mengklik link Anda akan otomatis terekam sistem.
                    </p>
                </div>
                
                <!-- Step 3 -->
                <div class="glass-card p-8 rounded-2xl relative group hover:border-primary-500/30 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 font-bold font-outfit text-lg border border-emerald-500/20 mb-6 group-hover:scale-110 transition duration-300">
                        3
                    </div>
                    <h3 class="text-lg font-bold font-outfit text-white mb-2">Dapatkan Komisi 10%</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Setiap transaksi selesai, komisi 10% dari nilai belanja masuk ke dompet Anda. Tarik saldo Anda langsung ke rekening bank kapan saja.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Catalog Section -->
    <div id="katalog" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12">
            <div>
                <h2 class="text-3xl font-bold font-outfit text-white">Seri Ilmuwan Muslim</h2>
                <p class="text-sm text-gray-400 mt-1">Koleksi buku tulis Sahabat Garis Pintar yang edukatif dan inspiratif</p>
            </div>
            <!-- Search / Filter simulator -->
            <div class="flex gap-2">
                <span class="bg-primary-500/20 text-primary-300 text-xs font-semibold px-4 py-2 rounded-full border border-primary-500/30">Semua Produk</span>
                <span class="bg-slate-800 text-slate-400 text-xs font-semibold px-4 py-2 rounded-full hover:text-white cursor-pointer transition">Seri Tokoh</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <template x-for="product in products" :key="product.id">
                <div class="glass-card rounded-3xl overflow-hidden hover:translate-y-[-4px] transition-all duration-300 border border-white/5 hover:border-white/10 group flex flex-col justify-between">
                    <div>
                        <!-- Product Image -->
                        <div class="relative overflow-hidden h-72 bg-slate-950 flex items-center justify-center">
                            <img :src="product.image" :alt="product.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <!-- Sticker overlay -->
                            <template x-if="product.sticker">
                                <div class="absolute bottom-8 right-8 flex flex-col items-center z-10">
                                    <div class="bg-primary-500 text-white text-[10px] font-black px-2 py-0.5 rounded-md uppercase transform -rotate-6 mb-1 shadow-sm z-20">Free Sticker!</div>
                                    <img :src="product.sticker" class="w-24 h-24 object-contain group-hover:scale-110 group-hover:-rotate-12 transition-all duration-300 transform -rotate-6">
                                </div>
                            </template>
                            <!-- Badge -->
                            <div class="absolute top-4 left-4 bg-gradient-to-r from-primary-600 to-indigo-500 text-white font-bold text-xs px-3.5 py-1.5 rounded-full shadow-lg shadow-primary-600/30 font-outfit" x-text="product.badge"></div>
                        </div>

                        <!-- Product details -->
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-medium text-primary-400 font-mono" x-text="product.packInfo"></span>
                                <span class="text-xs bg-slate-800 text-slate-300 px-2.5 py-1 rounded-md font-medium">Stok: <strong class="text-white" x-text="product.stock"></strong></span>
                            </div>
                            <h3 class="text-2xl font-bold font-outfit text-white mb-3" x-text="product.name"></h3>
                            <p class="text-sm text-gray-400 leading-relaxed mb-4" x-text="product.desc"></p>
                            
                            <!-- Spesifikasi Buku -->
                            <div class="mb-6 bg-slate-900/40 border border-white/5 rounded-2xl p-4 grid grid-cols-3 gap-2 text-center">
                                <div>
                                    <div class="text-[10px] text-primary-400 font-extrabold uppercase tracking-wider">Cover</div>
                                    <div class="text-xs font-bold text-gray-200 mt-1 flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-layer-group text-[10px] text-primary-500"></i>Ivory 210 gsm
                                    </div>
                                </div>
                                <div class="border-x border-white/5">
                                    <div class="text-[10px] text-primary-400 font-extrabold uppercase tracking-wider">Isi</div>
                                    <div class="text-xs font-bold text-gray-200 mt-1 flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-file-lines text-[10px] text-primary-500"></i>HVS 60 gsm
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-primary-400 font-extrabold uppercase tracking-wider">Tebal</div>
                                    <div class="text-xs font-bold text-gray-200 mt-1 flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-book-open text-[10px] text-primary-500"></i>66 Hal
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 pt-0">
                        <div class="border-t border-white/5 pt-6 flex items-center justify-between">
                            <div>
                                <span class="block text-xs text-gray-400 uppercase tracking-wider font-semibold">Harga Paket</span>
                                <span class="text-2xl font-extrabold font-outfit text-white" x-text="product.priceFormatted"></span>
                            </div>
                            <button @click="openCheckout(product)" class="bg-primary-600 hover:bg-primary-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-primary-600/20 transition-all hover:scale-105 duration-200">
                                <i class="fa-solid fa-cart-shopping mr-2"></i> Beli Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Success Order Notification Toast -->
    <div x-show="showSuccessToast" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-10"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-10"
         class="fixed bottom-6 right-6 z-50 max-w-md bg-emerald-950/90 border border-emerald-500/50 backdrop-blur-md rounded-2xl p-5 shadow-2xl flex gap-4">
        <div class="bg-emerald-500/10 text-emerald-400 w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 text-xl border border-emerald-500/25">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
            <h4 class="text-sm font-bold font-outfit text-white mb-1">Transaksi Berhasil!</h4>
            <p class="text-xs text-gray-300 leading-normal" x-text="successMessage"></p>
            <button @click="showSuccessToast = false" class="absolute top-3 right-3 text-slate-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    </div>

    <!-- Interactive Checkout Modal -->
    <div x-show="checkoutModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div @click="checkoutModal = false" 
             x-show="checkoutModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>

        <!-- Modal Body -->
        <div x-show="checkoutModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="relative glass-card rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl z-10 border border-white/10 max-h-[90vh] flex flex-col">
            
            <!-- Header -->
            <div class="p-6 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-xl font-bold font-outfit text-white">Formulir Pembelian</h3>
                <button @click="checkoutModal = false" class="text-gray-400 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Form Content (Scrollable) -->
            <div class="p-6 space-y-6 overflow-y-auto flex-grow">
                <template x-if="activeProduct">
                    <div class="bg-slate-900/60 p-4 rounded-2xl border border-white/5 flex gap-4">
                        <img :src="activeProduct.image" :alt="activeProduct.name" class="w-20 h-20 object-cover rounded-xl bg-slate-950 border border-white/5 flex-shrink-0">
                        <div>
                            <h4 class="font-bold text-white text-sm" x-text="activeProduct.name"></h4>
                            <p class="text-xs text-gray-400 mt-1" x-text="activeProduct.packInfo"></p>
                            <div class="mt-2 text-primary-400 font-extrabold text-md" x-text="formatRupiah(activeProduct.price)"></div>
                        </div>
                    </div>
                </template>

                <!-- Shipping Details -->
                <div class="space-y-4">
                    <h4 class="text-xs uppercase font-bold text-primary-400 tracking-wider">Detail Pengiriman</h4>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Nama Lengkap Penerima</label>
                        <input type="text" x-model="customerName" placeholder="Masukkan nama penerima..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">No. WhatsApp Aktif</label>
                        <div class="flex gap-2">
                            <span class="inline-flex items-center px-4 rounded-xl border border-white/10 bg-slate-950 text-gray-400 text-sm font-semibold font-mono">+62</span>
                            <input type="tel" x-model="customerPhone" required placeholder="81234567890" class="flex-grow bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Alamat Lengkap Pengiriman</label>
                        <textarea rows="2" x-model="customerAddress" placeholder="Masukkan alamat lengkap rumah Anda..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition resize-none"></textarea>
                    </div>
                </div>

                <!-- Quantity adjustment -->
                <div class="flex items-center justify-between border-t border-white/5 pt-4">
                    <span class="text-sm font-semibold text-gray-300">Jumlah Pembelian</span>
                    <div class="flex items-center bg-slate-950 border border-white/10 rounded-xl px-2 py-1">
                        <button @click="if (qty > 1) qty--" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-white rounded-lg hover:bg-slate-900 transition"><i class="fa-solid fa-minus text-xs"></i></button>
                        <span class="w-12 text-center text-white font-bold font-mono text-sm" x-text="qty"></span>
                        <button @click="qty++" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-white rounded-lg hover:bg-slate-900 transition"><i class="fa-solid fa-plus text-xs"></i></button>
                    </div>
                </div>

                <!-- Live Affiliate Simulation details -->
                <div class="bg-indigo-950/40 rounded-2xl border border-indigo-500/20 p-4 space-y-2">
                    <div class="flex items-center justify-between text-xs text-indigo-300">
                        <span>Kode Afiliasi Aktif:</span>
                        <span class="font-bold font-mono text-white bg-indigo-900/60 px-2 py-0.5 rounded" x-text="affRef ? affRef : 'Tidak ada (Direct)'"></span>
                    </div>
                    <div x-show="affRef" class="flex items-center justify-between text-xs text-emerald-300">
                        <span>Komisi Mitra (10%):</span>
                        <span class="font-bold font-mono" x-text="formatRupiah(totalCommission)"></span>
                    </div>
                </div>
            </div>

            <!-- Footer (Total Price & Order Action) -->
            <div class="p-6 border-t border-white/5 bg-slate-900/40 flex items-center justify-between gap-4">
                <div>
                    <span class="block text-[10px] text-gray-400 uppercase tracking-widest font-semibold">Total Pembayaran</span>
                    <span class="text-xl font-extrabold font-outfit text-white" x-text="formatRupiah(totalPrice)"></span>
                </div>
                <button @click="submitOrder" class="flex-grow sm:flex-none bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-6 py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 transition-all text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cart-arrow-down"></i> Konfirmasi Order
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
