@extends('layouts.app')

@section('title', 'Mitra Dashboard - SGP Books Affiliate')

@section('content')
<div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
    // Mock State
    affiliateCode: 'BUDI001',
    refUrl: '',
    copied: false,
    
    // Wallets & Commission stats
    totalCommission: 380000,
    salesCount: 8,
    pendingWithdraw: 0,
    walletBalance: 230000,

    // Form inputs
    withdrawAmount: '',
    bankName: 'BCA',
    customBankName: '',
    accountNumber: '',
    accountName: '',
    
    // Withdraw List
    withdrawals: [
        { id: 'WD-001', amount: 150000, bank: 'BCA', account: '123-xxx-890', status: 'approved', date: '10/05/2026' }
    ],

    // Sales list
    sales: [
        { id: 'ORD-8921', product: 'Buku Tulis SGP Kiky Premium', qty: 2, total: 150000, commission: 15000, status: 'success', date: '15/05/2026' },
        { id: 'ORD-7612', product: 'Buku Tulis SGP Campus Executive', qty: 1, total: 110000, commission: 11000, status: 'success', date: '14/05/2026' },
        { id: 'ORD-4319', product: 'Buku Tulis SGP Kiky Premium', qty: 4, total: 300000, commission: 30000, status: 'success', date: '12/05/2026' }
    ],

    init() {
        this.generateUrl();
        this.loadMockData();
        this.bankName = localStorage.getItem('user_bank_name') || 'BCA';
        this.accountNumber = localStorage.getItem('user_account_number') || '';
        this.accountName = localStorage.getItem('user_name') || 'Budi Santoso';
    },

    loadMockData() {
        // Load data from localStorage if exists
        const mockAff = JSON.parse(localStorage.getItem('mock_affiliates') || '{}');
        const orders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
        
        if (mockAff[this.affiliateCode]) {
            this.totalCommission = 380000 + mockAff[this.affiliateCode].total_commission;
            this.walletBalance = 230000 + mockAff[this.affiliateCode].total_commission;
            this.salesCount = 8 + mockAff[this.affiliateCode].sales_count;
        }

        // Add matching local orders to sales table
        const userOrders = orders.filter(o => o.affiliate_ref === this.affiliateCode);
        userOrders.forEach(o => {
            this.sales.unshift({
                id: o.id,
                product: o.product_name,
                qty: o.qty,
                total: o.total_price,
                commission: o.commission,
                status: o.status,
                date: o.date
            });
        });

        // Load local withdrawals if exist
        const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        this.withdrawals = [...localWds, ...this.withdrawals];
        
        // Sum pending local withdrawals
        const pendingSum = localWds.filter(w => w.status === 'pending').reduce((sum, w) => sum + w.amount, 0);
        this.pendingWithdraw = pendingSum;
        this.walletBalance -= pendingSum;
    },

    generateUrl() {
        const base = window.location.origin;
        this.refUrl = `${base}/?ref=${this.affiliateCode.trim().toUpperCase()}`;
    },

    copyLink() {
        navigator.clipboard.writeText(this.refUrl);
        this.copied = true;
        setTimeout(() => this.copied = false, 2500);
    },

    submitWithdraw() {
        const amount = parseInt(this.withdrawAmount);
        if (!amount || amount < 50000) {
            alert('Minimal penarikan komisi adalah Rp 50.000');
            return;
        }
        if (amount > this.walletBalance) {
            alert('Saldo dompet tidak mencukupi untuk melakukan penarikan ini!');
            return;
        }
        
        const selectedBank = this.bankName === 'Lainnya' ? this.customBankName.trim() : this.bankName;
        if (!selectedBank) {
            alert('Harap masukkan nama bank kustom Anda!');
            return;
        }
        
        if (!this.accountNumber || !this.accountName) {
            alert('Harap isi semua informasi rekening bank!');
            return;
        }

        const newWd = {
            id: 'WD-' + Math.floor(Math.random() * 900 + 100),
            amount: amount,
            bank: selectedBank,
            account: this.accountNumber.substring(0, 3) + '-xxx-' + this.accountNumber.substring(this.accountNumber.length - 3),
            status: 'pending',
            date: new Date().toLocaleDateString('id-ID')
        };

        // Save mock withdrawal
        let localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        localWds.unshift(newWd);
        localStorage.setItem('mock_withdrawals', JSON.stringify(localWds));

        // Update UI
        this.withdrawals.unshift(newWd);
        this.pendingWithdraw += amount;
        this.walletBalance -= amount;
        
        // Reset form
        this.withdrawAmount = '';
        this.accountNumber = '';
        this.customBankName = '';
        
        alert('Pengajuan penarikan dana berhasil dikirim! Menunggu persetujuan admin.');
    },

    formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }
}">

    <!-- Welcome and Affiliate Code Generator -->
    <div class="mb-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold font-outfit text-white">Dashboard Mitra</h1>
            <p class="text-sm text-gray-400 mt-1">Selamat datang kembali, <span class="text-primary-300 font-semibold">Budi Santoso</span>! Pantau penjualan Anda hari ini.</p>
        </div>
        
        <!-- Live Link Generator -->
        <div class="glass-card rounded-2xl p-5 border border-white/5 flex flex-col sm:flex-row items-center gap-4 w-full lg:max-w-xl">
            <div class="w-full">
                <label class="block text-[10px] text-gray-400 uppercase tracking-widest font-bold mb-1.5">Kode Afiliasi Anda</label>
                <div class="flex">
                    <input type="text" x-model="affiliateCode" @input="generateUrl" class="bg-slate-950 border border-white/10 rounded-l-xl px-4 py-2.5 text-sm text-white font-mono uppercase tracking-wider focus:outline-none focus:border-primary-500 w-28">
                    <input type="text" x-model="refUrl" readonly class="bg-slate-900 border border-white/10 border-l-0 text-gray-400 px-4 py-2.5 text-xs select-all w-full focus:outline-none">
                </div>
            </div>
            <button @click="copyLink" class="w-full sm:w-auto self-end bg-primary-600 hover:bg-primary-500 text-white font-bold px-5 py-3 rounded-xl text-sm flex items-center justify-center gap-2 whitespace-nowrap transition">
                <i class="fa-solid" :class="copied ? 'fa-check text-emerald-300' : 'fa-copy'"></i>
                <span x-text="copied ? 'Tersalin!' : 'Salin Link'"></span>
            </button>
        </div>
    </div>

    <!-- Stats Dashboard Widget Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Card 1 -->
        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-primary-500/5"><i class="fa-solid fa-wallet"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Saldo Bisa Ditarik</span>
            <div class="text-2xl font-extrabold font-outfit text-white" x-text="formatRupiah(walletBalance)"></div>
            <div class="text-xs text-gray-500 mt-2">Dapat ditarik ke rekening Anda</div>
        </div>

        <!-- Card 2 -->
        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-amber-500/5"><i class="fa-solid fa-hourglass-half"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Pencairan Tertunda</span>
            <div class="text-2xl font-extrabold font-outfit text-amber-400" x-text="formatRupiah(pendingWithdraw)"></div>
            <div class="text-xs text-gray-500 mt-2">Sedang diproses oleh Admin</div>
        </div>

        <!-- Card 3 -->
        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-emerald-500/5"><i class="fa-solid fa-sack-dollar"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Komisi Diterima</span>
            <div class="text-2xl font-extrabold font-outfit text-emerald-400" x-text="formatRupiah(totalCommission)"></div>
            <div class="text-xs text-gray-500 mt-2">Akumulasi seluruh komisi Anda</div>
        </div>

        <!-- Card 4 -->
        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-indigo-500/5"><i class="fa-solid fa-cart-shopping"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Transaksi Referral</span>
            <div class="text-2xl font-extrabold font-outfit text-indigo-400" x-text="salesCount + ' Penjualan'"></div>
            <div class="text-xs text-gray-500 mt-2">Buku sukses terjual lewat Anda</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Column 1 & 2: Referral Sales History Table -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card rounded-2xl border border-white/5 p-6 overflow-hidden">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold font-outfit text-white"><i class="fa-solid fa-list-check text-primary-400 mr-2"></i> Riwayat Komisi & Penjualan</h3>
                    <span class="bg-primary-500/10 text-primary-400 text-[10px] font-bold px-2.5 py-1 rounded-full border border-primary-500/20">LIVE DATA</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase font-bold text-gray-400 border-b border-white/5">
                            <tr>
                                <th class="py-3 px-2">ID Order</th>
                                <th class="py-3">Produk Buku</th>
                                <th class="py-3 text-center">Jumlah (Qty)</th>
                                <th class="py-3 text-right">Nilai Belanja</th>
                                <th class="py-3 text-right text-emerald-400">Komisi (10%)</th>
                                <th class="py-3 text-center">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-gray-300">
                            <template x-for="sale in sales" :key="sale.id">
                                <tr class="hover:bg-slate-900/40 transition">
                                    <td class="py-4 px-2 font-mono text-xs font-semibold text-white" x-text="sale.id"></td>
                                    <td class="py-4 font-medium" x-text="sale.product"></td>
                                    <td class="py-4 text-center font-bold" x-text="sale.qty"></td>
                                    <td class="py-4 text-right font-mono" x-text="formatRupiah(sale.total)"></td>
                                    <td class="py-4 text-right font-mono font-bold text-emerald-400" x-text="formatRupiah(sale.commission)"></td>
                                    <td class="py-4 text-center text-xs text-gray-500" x-text="sale.date"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Column 3: Withdraw Form & Withdraw History -->
        <div class="space-y-6">
            <!-- Payout Request Card -->
            <div class="glass-card rounded-2xl border border-white/5 p-6">
                <h3 class="text-lg font-bold font-outfit text-white mb-4"><i class="fa-solid fa-cash-register text-amber-400 mr-2"></i> Tarik Komisi</h3>
                
                <form @submit.prevent="submitWithdraw" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Pilih Bank</label>
                        <div class="relative">
                            <select x-model="bankName" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-primary-500 appearance-none cursor-pointer">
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
                            <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 pointer-events-none"><i class="fa-solid fa-chevron-down text-xs"></i></span>
                        </div>
                    </div>

                    <div x-show="bankName === 'Lainnya'" x-cloak class="transition-all duration-300">
                        <label class="block text-xs font-semibold text-amber-400 mb-1.5">Nama Bank / E-Wallet Baru</label>
                        <div class="relative">
                            <input type="text" x-model="customBankName" :required="bankName === 'Lainnya'" placeholder="Tulis nama bank kustom..." class="w-full bg-slate-950 border border-amber-500/30 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">No. Rekening / No. HP Wallet</label>
                        <input type="text" x-model="accountNumber" required placeholder="Masukkan nomor rekening..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Nama Pemilik Rekening</label>
                        <input type="text" x-model="accountName" required placeholder="Nama lengkap Anda..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Jumlah Penarikan (IDR)</label>
                        <input type="number" min="50000" x-model="withdrawAmount" required placeholder="Contoh: 100000" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500 font-mono">
                        <span class="block text-[10px] text-gray-500 mt-1">Minimal penarikan saldo adalah Rp 50.000</span>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-500 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-primary-600/20 transition-all">
                        Ajukan Penarikan Dana
                    </button>
                </form>
            </div>

            <!-- Withdrawal History Widget -->
            <div class="glass-card rounded-2xl border border-white/5 p-6">
                <h3 class="text-sm font-bold font-outfit text-white mb-4"><i class="fa-solid fa-receipt text-gray-400 mr-2"></i> Status Penarikan Terakhir</h3>
                <div class="space-y-3">
                    <template x-for="wd in withdrawals" :key="wd.id">
                        <div class="bg-slate-900/60 border border-white/5 rounded-xl p-4 flex items-center justify-between">
                            <div>
                                <span class="block text-xs font-mono font-bold text-white" x-text="wd.id"></span>
                                <span class="text-[10px] text-gray-400 mt-1" x-text="`${wd.bank} • ${wd.account} • ${wd.date}`"></span>
                            </div>
                            <div class="text-right">
                                <span class="block text-sm font-bold font-mono text-white" x-text="formatRupiah(wd.amount)"></span>
                                <span class="inline-block text-[9px] uppercase font-extrabold px-2 py-0.5 rounded-full mt-1" 
                                      :class="{
                                          'bg-amber-500/10 text-amber-400 border border-amber-500/20': wd.status === 'pending',
                                          'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20': wd.status === 'approved'
                                      }" x-text="wd.status === 'pending' ? 'Pending' : 'Lunas'"></span>
                            </div>
                        </div>
                    </template>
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
</div>
@endsection
