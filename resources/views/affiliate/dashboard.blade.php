@extends('layouts.app')

@section('title', 'Dashboard Mitra - SGP Books')

@section('content')
<div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
    // Mock State
    affiliateCode: 'BUDI001',
    refUrl: '',
    copied: false,
    
    // Wallets & Commission stats
    totalCommission: 380000,
    salesCount: 8,
    pendingWd: 0,
    
    // UI State
    activeTab: 'overview',
    showWdModal: false,
    wdAmount: '',
    wdBank: 'BCA',
    wdAccount: '',
    showToast: false,
    toastMsg: '',
    
    // Mock Sales Data
    sales: [
        { id: 'ORD-8921', name: 'Siti Aminah', product: 'Buku Tulis SGP Kiky Premium', commission: 15000, status: 'Lunas', date: '15/05/2026' },
        { id: 'ORD-7612', name: 'Joko Susilo', product: 'Buku Tulis SGP Campus Executive', commission: 11000, status: 'Lunas', date: '14/05/2026' },
        { id: 'ORD-4319', name: 'Lia Lestari', product: 'Buku Tulis SGP Kiky Premium', commission: 30000, status: 'Lunas', date: '12/05/2026' },
    ],

    // Mock Withdraw History
    withdrawHistory: [
        { id: 'WD-219', amount: 150000, bank: 'BCA', status: 'Selesai', date: '01/05/2026' },
        { id: 'WD-102', amount: 100000, bank: 'Dana', status: 'Selesai', date: '15/04/2026' }
    ],

    init() {
        this.refUrl = window.location.origin + '/?ref=' + this.affiliateCode;
        this.loadLocalData();
    },

    loadLocalData() {
        // Load custom orders from checkout that matches this affiliate
        const localOrders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
        const myOrders = localOrders.filter(o => o.affiliate_ref === this.affiliateCode);
        
        myOrders.forEach(o => {
            this.sales.unshift({
                id: o.id,
                name: o.customer_name,
                product: o.product_name,
                commission: o.commission,
                status: 'Lunas',
                date: o.date
            });
        });

        // Load affiliate profits
        const localAffs = JSON.parse(localStorage.getItem('mock_affiliates') || '{}');
        if (localAffs[this.affiliateCode]) {
            this.totalCommission += localAffs[this.affiliateCode].total_commission;
            this.salesCount += localAffs[this.affiliateCode].sales_count;
        }

        // Load withdrawals
        const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        localWds.forEach(w => {
            this.withdrawHistory.unshift({
                id: w.id,
                amount: w.amount,
                bank: w.bank,
                status: w.status === 'pending' ? 'Diproses' : (w.status === 'approved' ? 'Selesai' : 'Ditolak'),
                date: w.date
            });
            if (w.status === 'pending') {
                this.pendingWd += w.amount;
            }
        });
    },

    copyLink() {
        navigator.clipboard.writeText(this.refUrl);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    },
    
    formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    },

    submitWithdraw() {
        const amount = parseInt(this.wdAmount);
        const available = this.totalCommission - this.pendingWd - this.withdrawHistory.filter(w => w.status === 'Selesai').reduce((a, b) => a + b.amount, 0);

        if (!amount || amount < 50000) {
            alert('Minimal penarikan adalah Rp 50.000');
            return;
        }
        if (amount > available) {
            alert('Saldo komisi tidak mencukupi!');
            return;
        }
        if (!this.wdAccount) {
            alert('Harap masukkan nomor rekening/e-wallet Anda');
            return;
        }

        const newWd = {
            id: 'WD-' + Math.floor(Math.random() * 900 + 100),
            amount: amount,
            bank: this.wdBank,
            account: this.wdAccount,
            status: 'pending',
            date: new Date().toLocaleDateString('id-ID')
        };

        // Save to local storage mock
        let wds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        wds.unshift(newWd);
        localStorage.setItem('mock_withdrawals', JSON.stringify(wds));

        // Update local state
        this.withdrawHistory.unshift({
            id: newWd.id,
            amount: newWd.amount,
            bank: newWd.bank,
            status: 'Diproses',
            date: newWd.date
        });
        
        this.pendingWd += amount;
        this.showWdModal = false;
        
        this.toastMsg = 'Pengajuan penarikan dana berhasil dikirim! Menunggu review admin.';
        this.showToast = true;
        setTimeout(() => this.showToast = false, 4000);
        
        this.wdAmount = '';
        this.wdAccount = '';
    }
}">

    <!-- Welcome Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold font-outfit text-white">Halo, <span class="text-primary-400">{{ auth()->user()->name ?? 'Budi Santoso' }}</span> 👋</h1>
            <p class="text-sm text-gray-400 mt-1">Pantau performa penjualan dan komisi afiliasi Anda di sini.</p>
        </div>
        
        <!-- Referral Link Card -->
        <div class="bg-slate-900/60 border border-primary-500/30 p-4 rounded-2xl flex items-center gap-4 max-w-md w-full glass-card relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-500/10 rounded-full blur-xl"></div>
            <div class="w-12 h-12 bg-primary-500/20 text-primary-400 rounded-xl flex items-center justify-center flex-shrink-0 border border-primary-500/20">
                <i class="fa-solid fa-link"></i>
            </div>
            <div class="flex-grow overflow-hidden">
                <span class="block text-xs font-semibold text-gray-400 mb-1">Tautan Referal Anda</span>
                <div class="font-mono text-sm text-white truncate" x-text="refUrl"></div>
            </div>
            <button @click="copyLink" class="bg-primary-600 hover:bg-primary-500 text-white p-2.5 rounded-xl transition flex-shrink-0" :class="{'bg-emerald-600 hover:bg-emerald-500': copied}">
                <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-copy'"></i>
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-emerald-500/5"><i class="fa-solid fa-wallet"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Komisi Didapat</span>
            <div class="text-2xl font-extrabold font-outfit text-emerald-400" x-text="formatRupiah(totalCommission)"></div>
        </div>

        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-primary-500/5"><i class="fa-solid fa-boxes-packing"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Buku Terjual</span>
            <div class="text-2xl font-extrabold font-outfit text-white" x-text="salesCount + ' Paket'"></div>
        </div>

        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-amber-500/5"><i class="fa-solid fa-money-bill-transfer"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Penarikan Diproses</span>
            <div class="text-2xl font-extrabold font-outfit text-amber-400" x-text="formatRupiah(pendingWd)"></div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: History -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tabs -->
            <div class="flex items-center gap-2 bg-slate-900/50 p-1.5 rounded-xl border border-white/5 w-fit">
                <button @click="activeTab = 'overview'" 
                        :class="activeTab === 'overview' ? 'bg-primary-600 text-white font-bold' : 'text-gray-400 hover:text-white'"
                        class="px-5 py-2.5 rounded-lg text-sm transition">
                    Riwayat Penjualan
                </button>
                <button @click="activeTab = 'withdraw'" 
                        :class="activeTab === 'withdraw' ? 'bg-primary-600 text-white font-bold' : 'text-gray-400 hover:text-white'"
                        class="px-5 py-2.5 rounded-lg text-sm transition">
                    Riwayat Penarikan
                </button>
            </div>

            <!-- Sales History -->
            <div x-show="activeTab === 'overview'" class="glass-card rounded-2xl border border-white/5 p-6" x-cloak>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold font-outfit text-white">Penjualan Terakhir</h3>
                    <span class="text-xs font-semibold text-primary-400 bg-primary-500/10 px-3 py-1 rounded-full border border-primary-500/20">Bulan Ini</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase font-bold text-gray-400 border-b border-white/5">
                            <tr>
                                <th class="py-3 px-2">Order ID</th>
                                <th class="py-3">Pelanggan</th>
                                <th class="py-3">Produk</th>
                                <th class="py-3 text-right">Komisi (10%)</th>
                                <th class="py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-gray-300">
                            <template x-for="sale in sales" :key="sale.id">
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-2 font-mono text-xs text-white font-semibold" x-text="sale.id"></td>
                                    <td class="py-4 font-semibold text-white" x-text="sale.name"></td>
                                    <td class="py-4 text-xs" x-text="sale.product"></td>
                                    <td class="py-4 text-right font-mono font-bold text-emerald-400" x-text="formatRupiah(sale.commission)"></td>
                                    <td class="py-4 text-center">
                                        <span class="inline-block text-[9px] font-extrabold px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 uppercase" x-text="sale.status"></span>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="sales.length === 0">
                                <td colspan="5" class="py-8 text-center text-gray-500 text-sm font-semibold">Belum ada penjualan. Ayo sebar link kamu!</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Withdraw History -->
            <div x-show="activeTab === 'withdraw'" class="glass-card rounded-2xl border border-white/5 p-6" x-cloak>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold font-outfit text-white">Riwayat Penarikan Saldo</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase font-bold text-gray-400 border-b border-white/5">
                            <tr>
                                <th class="py-3 px-2">ID</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3 text-right">Jumlah</th>
                                <th class="py-3">Metode</th>
                                <th class="py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-gray-300">
                            <template x-for="wd in withdrawHistory" :key="wd.id">
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-2 font-mono text-xs text-white" x-text="wd.id"></td>
                                    <td class="py-4 text-gray-400" x-text="wd.date"></td>
                                    <td class="py-4 text-right font-mono font-bold text-white" x-text="formatRupiah(wd.amount)"></td>
                                    <td class="py-4 font-semibold text-primary-300" x-text="wd.bank"></td>
                                    <td class="py-4 text-center">
                                        <span class="inline-block text-[9px] font-extrabold px-2 py-0.5 rounded border uppercase"
                                              :class="wd.status === 'Selesai' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 
                                                     (wd.status === 'Ditolak' ? 'bg-rose-500/10 text-rose-400 border-rose-500/20' : 
                                                     'bg-amber-500/10 text-amber-400 border-amber-500/20')"
                                              x-text="wd.status"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Actions -->
        <div>
            <!-- Request Withdraw Card -->
            <div class="glass-card rounded-2xl border border-white/5 p-6 mb-6">
                <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center text-xl border border-emerald-500/20 mb-4">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <h3 class="text-lg font-bold font-outfit text-white mb-2">Tarik Saldo Komisi</h3>
                <p class="text-sm text-gray-400 mb-6 leading-relaxed">Cairkan komisi hasil penjualan ke rekening Bank atau E-Wallet (Ovo, Dana, Gopay, dll).</p>
                
                <button @click="showWdModal = true" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 transition-all font-outfit">
                    Ajukan Penarikan
                </button>
            </div>

            <!-- Mini Leaderboard (Static/Cosmetic) -->
            <div class="glass-card rounded-2xl border border-white/5 p-6">
                <h3 class="text-sm font-bold font-outfit text-white mb-4"><i class="fa-solid fa-trophy text-amber-400 mr-2"></i> Top Afiliator Bulan Ini</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-bold text-gray-400">1</div>
                        <div>
                            <div class="text-sm font-bold text-white">Ahmad R.</div>
                            <div class="text-xs text-emerald-400">Rp 2.450.000</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-bold text-gray-400">2</div>
                        <div>
                            <div class="text-sm font-bold text-white">Siti N.</div>
                            <div class="text-xs text-emerald-400">Rp 1.820.000</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-xs font-bold text-white border border-primary-400">3</div>
                        <div>
                            <div class="text-sm font-bold text-primary-300">Anda</div>
                            <div class="text-xs text-emerald-400" x-text="formatRupiah(totalCommission)"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Password Widget -->
            <div class="glass-card rounded-2xl border border-white/5 p-6 mt-6">
                <h3 class="text-sm font-bold font-outfit text-white mb-4"><i class="fa-solid fa-key text-primary-400 mr-2"></i> Ubah Password</h3>
                <form action="/affiliate/change-password" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Password Baru</label>
                        <input type="password" name="password" required placeholder="Masukkan password baru..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi password baru..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-500 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-primary-600/20 transition-all">
                        Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Withdraw Modal -->
    <div x-show="showWdModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="showWdModal = false" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"></div>
        <div class="relative glass-card rounded-3xl w-full max-w-md overflow-hidden shadow-2xl z-10 border border-white/10"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <div class="p-6 border-b border-white/5 flex items-center justify-between bg-slate-900/40">
                <h3 class="text-xl font-bold font-outfit text-white">Form Penarikan Dana</h3>
                <button @click="showWdModal = false" class="text-gray-400 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-6">
                <div class="bg-amber-500/10 border border-amber-500/20 rounded-xl p-4 mb-6">
                    <span class="block text-xs font-semibold text-amber-500 mb-1">Saldo Tersedia untuk Ditarik:</span>
                    <span class="text-2xl font-extrabold font-outfit text-white" x-text="formatRupiah(totalCommission - pendingWd - withdrawHistory.filter(w => w.status === 'Selesai').reduce((a, b) => a + b.amount, 0))"></span>
                </div>

                <form @submit.prevent="submitWithdraw" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Pilih Bank / E-Wallet</label>
                        <div class="relative">
                            <select x-model="wdBank" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 appearance-none">
                                <option value="BCA">BCA</option>
                                <option value="Mandiri">Mandiri</option>
                                <option value="BRI">BRI</option>
                                <option value="BNI">BNI</option>
                                <option value="BSI">BSI (Bank Syariah Indonesia)</option>
                                <option value="Dana">DANA</option>
                                <option value="Gopay">GoPay</option>
                                <option value="Ovo">OVO</option>
                                <option value="ShopeePay">ShopeePay</option>
                            </select>
                            <i class="fa-solid fa-chevron-down absolute right-4 top-4 text-gray-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Nomor Rekening / No HP</label>
                        <input type="text" x-model="wdAccount" placeholder="Contoh: 08123456..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Jumlah Penarikan (Rp)</label>
                        <input type="number" x-model="wdAmount" placeholder="Minimal Rp 50.000" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3.5 text-sm text-white font-mono focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 transition-all">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div x-show="showToast" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-10"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-10"
         class="fixed bottom-6 right-6 z-50 max-w-sm bg-slate-900 border border-white/10 backdrop-blur-md rounded-2xl p-4 shadow-2xl flex gap-3 items-center">
        <div class="bg-primary-500/10 text-primary-400 w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 border border-primary-500/20">
            <i class="fa-solid fa-info-circle"></i>
        </div>
        <p class="text-sm font-semibold text-white leading-tight" x-text="toastMsg"></p>
    </div>
</div>
@endsection
