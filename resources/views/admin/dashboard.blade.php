@extends('layouts.app')

@section('title', 'Admin Dashboard - SGP Books')

@section('content')
<div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
    // Tabs state
    activeTab: 'withdrawals', // 'products', 'orders', 'withdrawals', 'affiliates'

    // Real dashboard counts from database
    totalSalesVal: @json($orders->sum('total_price')),
    totalAffCount: @json($affiliates->count()),
    activeProdCount: @json($products->count()),
    pendingWdVal: @json($withdraws->where('status', 'pending')->sum('amount')),
    toastMessage: '',
    toastType: 'success',
    showToast: false,
    showConfirmModal: false,
    confirmTitle: '',
    confirmText: '',
    confirmAction: null,
    transferModal: false,
    activeWd: null,
    wdCopiedAccount: false,
    wdCopiedAmount: false,

    // Real products from database
    products: @json($products).map(p => ({ 
        id: p.id, 
        name: p.name, 
        price: p.price, 
        stock: p.stock, 
        pack: 'Isi 10 Buku' 
    })),

    // Product form
    newProdName: '',
    newProdPrice: '',
    newProdStock: '',
    newProdPack: '',
    editingProductId: null,

    // Real affiliates from database
    affiliates: @json($affiliates),

    // Real Orders from database
    orders: @json($orders).map(o => ({ 
        id: o.id, 
        name: o.customer_name, 
        phone: o.customer_phone, 
        product: o.product_name, 
        total: o.total_price, 
        ref: o.affiliate_ref || '-', 
        status: o.status || 'Success', 
        date: new Date(o.created_at).toLocaleDateString('id-ID') 
    })),

    // Real Withdraws from database
    withdraws: @json($withdraws).map(w => ({ 
        id: w.id, 
        name: w.account_name || 'Mitra', 
        bank: w.bank_name, 
        account: w.account_number.substring(0,3) + '-xxx-' + w.account_number.substring(w.account_number.length - 3), 
        fullAccount: w.account_number, 
        phone: '081234567890', 
        amount: w.amount, 
        status: w.status, 
        date: new Date(w.created_at).toLocaleDateString('id-ID') 
    })),

    init() {
        this.loadLocalData();
    },

    loadLocalData() {
        // Load custom orders from checkout (if any are local-only)
        const localOrders = JSON.parse(localStorage.getItem('mock_orders') || '[]');
        localOrders.forEach(o => {
            const existing = this.orders.find(ord => ord.id === o.id);
            if (!existing) {
                this.orders.unshift({
                    id: o.id,
                    name: o.customer_name,
                    phone: o.customer_phone,
                    product: o.product_name,
                    total: o.total_price,
                    ref: o.affiliate_ref || '-',
                    status: 'Success',
                    date: o.date
                });
                this.totalSalesVal += o.total_price;
            }
        });

        // Load custom withdrawals from mitra dashboard (if any are local-only)
        const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        localWds.forEach(w => {
            const existing = this.withdraws.find(wd => wd.id === w.id);
            if (!existing) {
                this.withdraws.unshift({
                    id: w.id,
                    name: w.name || 'Mitra',
                    bank: w.bank,
                    account: w.account,
                    fullAccount: w.fullAccount || w.account,
                    phone: w.phone || '081234567890',
                    amount: w.amount,
                    status: w.status,
                    date: w.date
                });
                if (w.status === 'pending') {
                    this.pendingWdVal += w.amount;
                }
            }
        });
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
        }
        return clean;
    },

    confirmApproveWd() {
        if (!this.activeWd) return;
        const wd = this.activeWd;
        wd.status = 'approved';
        this.pendingWdVal -= wd.amount;
        
        // Update localStorage
        const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        const target = localWds.find(w => w.id === wd.id);
        if (target) {
            target.status = 'approved';
            localStorage.setItem('mock_withdrawals', JSON.stringify(localWds));
        }
        
        this.triggerToast(`Penarikan dana ${wd.id} senilai ${this.formatRupiah(wd.amount)} sukses disetujui dan ditransfer!`, 'success');
        this.transferModal = false;

        // Open WhatsApp API
        const formattedPhone = this.formatWhatsAppPhone(wd.phone || '081234567890');
        const message = `Halo *${wd.name}*,\n\nPenarikan dana (withdraw) Anda dengan *ID ${wd.id}* sebesar *${this.formatRupiah(wd.amount)}* telah sukses ditransfer ke rekening Anda:\n\n*Bank:* ${wd.bank}\n*Rekening:* ${wd.fullAccount || wd.account}\n*Tanggal:* ${wd.date || new Date().toLocaleDateString('id-ID')}\n\nBerikut terlampir bukti transfernya.\n\nTerima kasih atas kerja samanya! 🚀`;
        const waUrl = `https://api.whatsapp.com/send?phone=${formattedPhone}&text=${encodeURIComponent(message)}`;
        window.open(waUrl, '_blank');
    },

    approveWd(wd) {
        wd.status = 'approved';
        this.pendingWdVal -= wd.amount;
        
        // Update localStorage
        const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
        const target = localWds.find(w => w.id === wd.id);
        if (target) {
            target.status = 'approved';
            localStorage.setItem('mock_withdrawals', JSON.stringify(localWds));
        }
        
        this.triggerToast(`Penarikan dana ${wd.id} senilai ${this.formatRupiah(wd.amount)} sukses disetujui dan ditransfer!`, 'success');
    },

    rejectWd(wd) {
        this.triggerConfirm(
            'Yakin Ingin Menolak? ⚠️',
            `Apakah Anda benar-benar yakin ingin menolak pengajuan penarikan dana dari ${wd.name} sebesar ${this.formatRupiah(wd.amount)}?`,
            () => {
                wd.status = 'rejected';
                this.pendingWdVal -= wd.amount;

                // Update localStorage
                const localWds = JSON.parse(localStorage.getItem('mock_withdrawals') || '[]');
                const target = localWds.find(w => w.id === wd.id);
                if (target) {
                    target.status = 'rejected';
                    localStorage.setItem('mock_withdrawals', JSON.stringify(localWds));
                }

                this.triggerToast(`Penarikan dana ${wd.id} berhasil ditolak.`, 'success');
            }
        );
    },

    async addProduct() {
        if (!this.newProdName || !this.newProdPrice || !this.newProdStock) {
            this.triggerToast('Harap isi data produk secara lengkap!', 'warning');
            return;
        }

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
                        pack: this.newProdPack
                    })
                });
                const result = await response.json();
                if (result.success) {
                    const target = this.products.find(prod => prod.id === this.editingProductId);
                    if (target) {
                        target.name = result.product.name;
                        target.price = result.product.price;
                        target.stock = result.product.stock;
                        target.pack = result.product.packInfo;
                    }
                    this.editingProductId = null;
                    this.triggerToast('Produk sukses diperbarui!', 'success');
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
                        pack: this.newProdPack
                    })
                });
                const result = await response.json();
                if (result.success) {
                    this.products.push({
                        id: result.product.id,
                        name: result.product.name,
                        price: result.product.price,
                        stock: result.product.stock,
                        pack: result.product.packInfo
                    });
                    this.activeProdCount++;
                    this.triggerToast('Produk baru sukses ditambahkan ke katalog!', 'success');
                } else {
                    this.triggerToast('Gagal menambahkan produk.', 'error');
                }
            }
            
            // Reset form
            this.newProdName = '';
            this.newProdPrice = '';
            this.newProdStock = '';
            this.newProdPack = '';
        } catch (error) {
            console.error(error);
            this.triggerToast('Terjadi kesalahan koneksi server.', 'error');
        }
    },

    startEditProduct(p) {
        this.editingProductId = p.id;
        this.newProdName = p.name;
        this.newProdPrice = p.price;
        this.newProdStock = p.stock;
        this.newProdPack = p.pack;
    },

    cancelEditProduct() {
        this.editingProductId = null;
        this.newProdName = '';
        this.newProdPrice = '';
        this.newProdStock = '';
        this.newProdPack = '';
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
                        this.activeProdCount = this.products.length;
                        this.triggerToast(`Produk "${p.name}" sukses dihapus!`, 'success');
                    } else {
                        this.triggerToast('Gagal menghapus produk.', 'error');
                    }
                } catch (error) {
                    console.error(error);
                    this.triggerToast('Terjadi kesalahan koneksi server.', 'error');
                }
            }
        );
    },

    triggerToast(msg, type='success') {
        this.toastMessage = msg;
        this.toastType = type;
        this.showToast = true;
        setTimeout(() => {
            this.showToast = false;
        }, 4000);
    },

    triggerConfirm(title, text, action) {
        this.confirmTitle = title;
        this.confirmText = text;
        this.confirmAction = action;
        this.showConfirmModal = true;
    },

    formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }
}">

    <!-- Welcome & Page Header -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold font-outfit text-white">Panel Administrator</h1>
            <p class="text-sm text-gray-400 mt-1">Akses penuh pemilik usaha untuk kelola pesanan, produk, komisi mitra, dan pencairan dana.</p>
        </div>
        <div class="flex items-center gap-2 bg-slate-900 border border-white/5 px-4 py-2.5 rounded-xl text-xs font-semibold text-gray-400">
            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-ping"></span>
            Status Toko: <strong class="text-white">AKTIF & ONLINE</strong>
        </div>
    </div>

    <!-- Administrative Statistics Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-primary-500/5"><i class="fa-solid fa-chart-line"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Omzet Penjualan</span>
            <div class="text-2xl font-extrabold font-outfit text-white" x-text="formatRupiah(totalSalesVal)"></div>
            <div class="text-xs text-emerald-400 mt-2 font-semibold"><i class="fa-solid fa-arrow-up text-xs mr-1"></i> +18.4% bulan ini</div>
        </div>

        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-amber-500/5"><i class="fa-solid fa-circle-dollar-to-slot"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Persetujuan WD Tertunda</span>
            <div class="text-2xl font-extrabold font-outfit text-amber-400" x-text="formatRupiah(pendingWdVal)"></div>
            <div class="text-xs text-gray-500 mt-2">Menunggu persetujuan transfer</div>
        </div>

        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-emerald-500/5"><i class="fa-solid fa-users"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Total Mitra Terdaftar</span>
            <div class="text-2xl font-extrabold font-outfit text-emerald-400" x-text="totalAffCount + ' Orang'"></div>
            <div class="text-xs text-gray-500 mt-2">Mitra aktif membagikan link</div>
        </div>

        <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 text-7xl text-indigo-500/5"><i class="fa-solid fa-box-open"></i></div>
            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Jumlah Produk Aktif</span>
            <div class="text-2xl font-extrabold font-outfit text-indigo-400" x-text="activeProdCount + ' Paket'"></div>
            <div class="text-xs text-gray-500 mt-2">Katalog produk buku tulis aktif</div>
        </div>
    </div>

    <!-- Tab Selection Layout -->
    <div class="flex items-center gap-1.5 bg-slate-950 p-1.5 rounded-2xl border border-white/5 mb-8 w-fit overflow-x-auto max-w-full">
        <button @click="activeTab = 'withdrawals'" 
                :class="activeTab === 'withdrawals' ? 'tab-dark-wd-active' : 'text-gray-400 hover:text-white font-medium'"
                class="px-5 py-3 rounded-xl text-xs tracking-wider uppercase transition flex items-center gap-2 whitespace-nowrap tab-dark-btn">
            <i class="fa-solid fa-cash-register"></i> Persetujuan WD
        </button>
        <button @click="activeTab = 'products'" 
                :class="activeTab === 'products' ? 'tab-dark-prod-active' : 'text-gray-400 hover:text-white font-medium'"
                class="px-5 py-3 rounded-xl text-xs tracking-wider uppercase transition flex items-center gap-2 whitespace-nowrap tab-dark-btn">
            <i class="fa-solid fa-box"></i> Kelola Produk
        </button>
        <button @click="activeTab = 'orders'" 
                :class="activeTab === 'orders' ? 'tab-dark-ord-active' : 'text-gray-400 hover:text-white font-medium'"
                class="px-5 py-3 rounded-xl text-xs tracking-wider uppercase transition flex items-center gap-2 whitespace-nowrap tab-dark-btn">
            <i class="fa-solid fa-clipboard-list"></i> Pesanan Masuk
        </button>
        <button @click="activeTab = 'affiliates'" 
                :class="activeTab === 'affiliates' ? 'bg-primary-600 text-white font-bold' : 'text-gray-400 hover:text-white font-medium'"
                class="px-5 py-3 rounded-xl text-xs tracking-wider uppercase transition flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-user-friends"></i> Daftar Mitra
        </button>
    </div>

    <!-- Active Tab Containers -->
    <div class="space-y-6">

        <!-- 1. PERSETUJUAN WITHDRAWAL -->
        <div x-show="activeTab === 'withdrawals'" class="glass-card rounded-2xl border border-white/5 p-6" x-cloak>
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold font-outfit text-white">Konfirmasi & Payout Mitra</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Approve penarikan komisi yang diajukan oleh mitra afiliasi setelah melakukan transfer.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase font-bold text-gray-400 border-b border-white/5">
                        <tr>
                            <th class="py-3 px-2">ID Payout</th>
                            <th class="py-3">Nama Mitra</th>
                            <th class="py-3">Detail Bank / Dompet</th>
                            <th class="py-3 text-right">Jumlah (WD)</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center">Aksi Payout</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-gray-300">
                        <template x-for="wd in withdraws" :key="wd.id">
                            <tr class="hover:bg-slate-900/40 transition">
                                <td class="py-4 px-2 font-mono text-xs font-semibold text-white" x-text="wd.id"></td>
                                <td class="py-4 font-semibold text-white" x-text="wd.name"></td>
                                <td class="py-4">
                                    <span class="block text-sm" x-text="wd.bank"></span>
                                    <span class="text-[10px] text-gray-400" x-text="wd.account"></span>
                                </td>
                                <td class="py-4 text-right font-mono font-bold text-amber-400" x-text="formatRupiah(wd.amount)"></td>
                                <td class="py-4 text-center">
                                    <span class="inline-block text-[9px] font-extrabold px-2.5 py-1 rounded-full uppercase"
                                          :class="{
                                              'bg-amber-500/10 text-amber-400 border border-amber-500/20': wd.status === 'pending',
                                              'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20': wd.status === 'approved',
                                              'bg-rose-500/10 text-rose-400 border border-rose-500/20': wd.status === 'rejected'
                                          }" x-text="wd.status === 'pending' ? 'Pending' : (wd.status === 'rejected' ? 'Ditolak' : 'Selesai / Paid')"></span>
                                </td>
                                <td class="py-4 text-center">
                                    <template x-if="wd.status === 'pending'">
                                        <div class="flex gap-2 justify-center">
                                            <button @click="openTransferModal(wd)" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-3.5 py-2 rounded-xl shadow-md transition-all">
                                                <i class="fa-solid fa-circle-check mr-1.5"></i> Approve & Kirim
                                            </button>
                                            <button @click="rejectWd(wd)" class="bg-rose-600/20 hover:bg-rose-600 border border-rose-500/30 text-rose-400 hover:text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all">
                                                <i class="fa-solid fa-circle-xmark mr-1.5"></i> Tolak
                                            </button>
                                        </div>
                                    </template>
                                    <template x-if="wd.status === 'approved'">
                                        <span class="text-xs text-gray-500"><i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i> Dana Terkirim</span>
                                    </template>
                                    <template x-if="wd.status === 'rejected'">
                                        <span class="text-xs text-rose-400 font-semibold"><i class="fa-solid fa-circle-xmark mr-1"></i> Ditolak</span>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. KELOLA PRODUK -->
        <div x-show="activeTab === 'products'" class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-cloak>
            <!-- Add Product Form -->
            <div class="glass-card rounded-2xl border border-white/5 p-6 h-fit">
                <h3 class="text-lg font-bold font-outfit text-white mb-4"><i class="fa-solid fa-circle-plus text-primary-400 mr-2"></i> <span x-text="editingProductId ? 'Edit Produk' : 'Tambah Produk Baru'"></span></h3>
                <form @submit.prevent="addProduct" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Nama Produk</label>
                        <input type="text" x-model="newProdName" placeholder="Contoh: Buku Tulis SGP Kiky..." class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Harga Jual (IDR)</label>
                        <input type="number" x-model="newProdPrice" placeholder="Contoh: 75000" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-primary-500 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Stok Awal</label>
                        <input type="number" x-model="newProdStock" placeholder="Contoh: 100" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-primary-500 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">Keterangan Pack</label>
                        <input type="text" x-model="newProdPack" placeholder="Contoh: Isi 10 Buku / 38 Lembar" class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-primary-500">
                    </div>
                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-500 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-primary-600/20 transition-all" x-text="editingProductId ? 'Simpan Perubahan' : 'Simpan Produk Ke Katalog'">
                    </button>
                    <button type="button" x-show="editingProductId" @click="cancelEditProduct()" class="w-full bg-slate-800 hover:bg-slate-700 text-gray-300 font-bold py-3.5 rounded-xl text-sm transition-all mt-2">
                        Batal Edit
                    </button>
                </form>
            </div>

            <!-- Products List -->
            <div class="lg:col-span-2 glass-card rounded-2xl border border-white/5 p-6">
                <h3 class="text-lg font-bold font-outfit text-white mb-6">Daftar Buku Tulis Aktif</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <template x-for="p in products" :key="p.id">
                        <div class="bg-slate-900/60 border border-white/5 rounded-2xl p-5 flex flex-col justify-between">
                            <div>
                                <span class="bg-primary-500/10 text-primary-400 text-[10px] font-mono font-bold px-2 py-0.5 rounded" x-text="p.pack"></span>
                                <h4 class="text-md font-bold font-outfit text-white mt-2 mb-1" x-text="p.name"></h4>
                                <div class="text-lg font-extrabold text-white mt-2 font-mono" x-text="formatRupiah(p.price)"></div>
                            </div>
                            <div class="border-t border-white/5 mt-4 pt-4 flex items-center justify-between text-xs text-gray-400">
                                <span>Stok: <strong class="text-white" x-text="p.stock"></strong> pack</span>
                                <div class="flex gap-2">
                                    <button @click="startEditProduct(p)" class="text-sky-400 hover:text-sky-300 font-semibold flex items-center gap-1 bg-sky-950/40 border border-sky-500/20 px-2.5 py-1 rounded-lg transition"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                    <button @click="deleteProduct(p)" class="text-red-400 hover:text-red-300 font-semibold flex items-center gap-1 bg-red-950/40 border border-red-500/20 px-2.5 py-1 rounded-lg transition"><i class="fa-solid fa-trash-can mr-1"></i> Hapus</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- 3. PESANAN MASUK -->
        <div x-show="activeTab === 'orders'" class="glass-card rounded-2xl border border-white/5 p-6" x-cloak>
            <h3 class="text-lg font-bold font-outfit text-white mb-6">Log Pemesanan Pelanggan</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase font-bold text-gray-400 border-b border-white/5">
                        <tr>
                            <th class="py-3 px-2">ID Order</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Produk</th>
                            <th class="py-3 text-right">Harga Total</th>
                            <th class="py-3 text-center">Referral Mitra</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-gray-300">
                        <template x-for="order in orders" :key="order.id">
                            <tr class="hover:bg-slate-900/40 transition">
                                <td class="py-4 px-2 font-mono text-xs font-semibold text-white" x-text="order.id"></td>
                                <td class="py-4">
                                    <span class="block text-sm font-semibold text-white" x-text="order.name"></span>
                                    <span class="text-[10px] text-gray-400" x-text="order.phone"></span>
                                </td>
                                <td class="py-4 text-xs font-semibold" x-text="order.product"></td>
                                <td class="py-4 text-right font-mono font-bold" x-text="formatRupiah(order.total)"></td>
                                <td class="py-4 text-center">
                                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded"
                                          :class="order.ref === '-' ? 'text-gray-500 bg-slate-800' : 'text-primary-300 bg-primary-950/40 border border-primary-500/20'"
                                          x-text="order.ref"></span>
                                </td>
                                <td class="py-4 text-center">
                                    <span class="inline-block text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 uppercase" x-text="order.status"></span>
                                </td>
                                <td class="py-4 text-center text-xs text-gray-500" x-text="order.date"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. DAFTAR MITRA -->
        <div x-show="activeTab === 'affiliates'" class="glass-card rounded-2xl border border-white/5 p-6" x-cloak>
            <h3 class="text-lg font-bold font-outfit text-white mb-6">Manajemen & Laporan Mitra</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase font-bold text-gray-400 border-b border-white/5">
                        <tr>
                            <th class="py-3 px-2">Kode Referal</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Email</th>
                            <th class="py-3 text-center">Buku Terjual (Sales)</th>
                            <th class="py-3 text-right text-emerald-400">Total Akumulasi Komisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-gray-300">
                        <template x-for="aff in affiliates" :key="aff.code">
                            <tr class="hover:bg-slate-900/40 transition">
                                <td class="py-4 px-2 font-mono text-sm font-extrabold text-primary-300" x-text="aff.code"></td>
                                <td class="py-4 font-semibold text-white" x-text="aff.name"></td>
                                <td class="py-4 text-gray-400" x-text="aff.email"></td>
                                <td class="py-4 text-center font-bold font-mono text-white" x-text="aff.sales"></td>
                                <td class="py-4 text-right font-mono font-bold text-emerald-400" x-text="formatRupiah(aff.commission)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Beautiful Dinamik Custom Toast for Admin Dashboard -->
    <div x-show="showToast" x-cloak class="toast flex items-start gap-4 text-left border bg-slate-950/80 backdrop-blur-md"
         :style="toastType === 'error' ? 'border-color: #fecdd3;' : (toastType === 'warning' ? 'border-color: #fde68a;' : 'border-color: #d1fae5;')"
         style="z-index: 99999; border-radius: 24px; padding: 24px; max-width: 400px; box-shadow: 0 20px 60px rgba(0,0,0,0.8);">
        
        <!-- Success Icon -->
        <div x-show="toastType === 'success'" style="background: #064e3b; color: #34d399; width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"><i class="fa-solid fa-circle-check"></i></div>
        
        <!-- Error Icon -->
        <div x-show="toastType === 'error'" style="background: #7f1d1d; color: #f87171; width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"><i class="fa-solid fa-circle-xmark"></i></div>
        
        <!-- Warning Icon -->
        <div x-show="toastType === 'warning'" style="background: #78350f; color: #fbbf24; width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;"><i class="fa-solid fa-triangle-exclamation"></i></div>

        <div style="flex-grow: 1;">
            <div style="font-weight: 800; color: white; margin-bottom: 4px;" x-text="toastType === 'error' ? 'Oops! Gagal ❌' : (toastType === 'warning' ? 'Perhatian! ⚠️' : 'Yey! Berhasil 🎉')"></div>
            <div style="font-size: 13px; color: #94a3b8; line-height: 1.5;" x-text="toastMessage"></div>
        </div>
        <button @click="showToast = false" style="background: none; border: none; color: #94a3b8; cursor: pointer; margin-left: 8px;"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <!-- Premium Manual Transfer Modal for Dark Admin Dashboard -->
    <div x-show="transferModal" x-cloak class="modal-overlay" style="z-index: 99999;">
        <div class="glass-card p-6 animate-slide-in" style="max-width: 480px; padding: 32px; border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.05); background: #0b0f19; box-shadow: 0 24px 60px rgba(0,0,0,0.8); text-align: left;">
            <div class="flex items-center justify-between" style="margin-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 16px;">
                <h3 style="font-size: 22px; font-weight: 800; color: white; display: flex; align-items: center; gap: 8px; font-family: 'Outfit', sans-serif;">
                    <span class="text-orange-500"><i class="fa-solid fa-money-bill-transfer"></i></span> Transfer Cuan Mitra
                </h3>
                <button @click="transferModal = false" style="background: rgba(255,255,255,0.05); border: none; width: 36px; height: 36px; border-radius: 50%; color: #94a3b8; cursor: pointer; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <p style="font-size: 14px; color: #94a3b8; line-height: 1.6; margin-bottom: 20px;">
                Silakan lakukan transfer manual ke rekening mitra berikut melalui Mobile Banking / ATM Anda:
            </p>
            
            <template x-if="activeWd">
                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px;">
                    <!-- Bank Name -->
                    <div style="background: rgba(255,255,255,0.02); padding: 16px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.05);">
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Bank / E-Wallet</div>
                        <span class="inline-block text-xs font-extrabold px-3 py-1 rounded-lg bg-orange-500/10 text-orange-400 border border-orange-500/20 uppercase" x-text="activeWd.bank"></span>
                    </div>
                    
                    <!-- Account Number -->
                    <div style="background: rgba(255,255,255,0.02); padding: 16px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.05); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Nomor Rekening / HP</div>
                            <div style="font-family: monospace; font-size: 18px; font-weight: 800; color: white;" x-text="activeWd.fullAccount || activeWd.account"></div>
                        </div>
                        <button @click="copyToClipboard(activeWd.fullAccount || activeWd.account, 'account')" class="px-3.5 py-2.5 rounded-xl font-bold text-xs uppercase transition flex items-center gap-1.5" :class="wdCopiedAccount ? 'bg-emerald-600 text-white' : 'bg-slate-800 hover:bg-slate-700 text-gray-300 border border-white/5'" style="min-width: 95px; justify-content: center; height: 38px; box-shadow: none;">
                            <span x-show="!wdCopiedAccount"><i class="fa-solid fa-copy"></i> Salin</span>
                            <span x-show="wdCopiedAccount"><i class="fa-solid fa-check"></i> Tersalin</span>
                        </button>
                    </div>
                    
                    <!-- Account Holder Name -->
                    <div style="background: rgba(255,255,255,0.02); padding: 16px; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.05);">
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Atas Nama (Mitra)</div>
                        <div style="font-size: 16px; font-weight: 800; color: white;" x-text="activeWd.name"></div>
                    </div>
                    
                    <!-- Nominal -->
                    <div style="background: rgba(16, 185, 129, 0.03); padding: 16px; border-radius: 16px; border: 1px solid rgba(16, 185, 129, 0.15); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; font-weight: 800; color: #34d399; text-transform: uppercase; margin-bottom: 6px;">Nominal Transfer</div>
                            <div style="font-family: 'Outfit', sans-serif; font-size: 24px; font-weight: 800; color: #34d399;" x-text="formatRupiah(activeWd.amount)"></div>
                        </div>
                        <button @click="copyToClipboard(activeWd.amount, 'amount')" class="px-3.5 py-2.5 rounded-xl font-bold text-xs uppercase transition flex items-center gap-1.5" :class="wdCopiedAmount ? 'bg-emerald-600 text-white' : 'bg-slate-800 hover:bg-slate-700 text-gray-300 border border-white/5'" style="min-width: 95px; justify-content: center; height: 38px; box-shadow: none;">
                            <span x-show="!wdCopiedAmount"><i class="fa-solid fa-copy"></i> Salin</span>
                            <span x-show="wdCopiedAmount"><i class="fa-solid fa-check"></i> Tersalin</span>
                        </button>
                    </div>
                </div>
            </template>
            
            <div class="flex gap-3" style="margin-top: 12px;">
                <button @click="transferModal = false" class="bg-slate-800 hover:bg-slate-700 text-gray-300 font-bold px-5 py-3.5 rounded-xl text-xs uppercase tracking-wider transition flex-1 text-center">Batal ❌</button>
                <button @click="confirmApproveWd()" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-3.5 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-emerald-600/20 transition flex-[2] text-center">Saya Sudah Transfer 👍</button>
            </div>
        </div>
    </div>

    <!-- Premium Dynamic Custom Confirm Modal for Dark Dashboard -->
    <div x-show="showConfirmModal" x-cloak class="modal-overlay" style="z-index: 99999;">
        <div class="glass-card p-6 text-center animate-slide-in" style="max-width: 400px; padding: 32px; border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.05); background: #0b0f19; box-shadow: 0 24px 60px rgba(0,0,0,0.8);">
            <div style="background: rgba(225, 29, 72, 0.1); color: #fb7185; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px; flex-shrink: 0; border: 1px solid rgba(225, 29, 72, 0.2);"><i class="fa-solid fa-triangle-exclamation"></i></div>
            
            <h3 style="font-size: 20px; font-weight: 800; color: white; margin-bottom: 12px; font-family: 'Outfit', sans-serif;" x-text="confirmTitle"></h3>
            <p style="font-size: 14px; color: #94a3b8; line-height: 1.6; margin-bottom: 28px;" x-text="confirmText"></p>
            
            <div class="flex gap-3 justify-center">
                <button @click="showConfirmModal = false" class="bg-slate-800 hover:bg-slate-700 text-gray-300 font-bold px-5 py-3 rounded-xl text-xs uppercase tracking-wider transition flex-1">Batal ❌</button>
                <button @click="confirmAction(); showConfirmModal = false;" class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-5 py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-rose-600/20 transition flex-1">Ya, Yakin! 👍</button>
            </div>
        </div>
    </div>
</div>
@endsection
