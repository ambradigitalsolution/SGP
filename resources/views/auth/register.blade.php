@extends('layouts.app')

@section('title', 'Pendaftaran Mitra - SGP Books')

@section('content')
<div class="py-20 flex items-center justify-center relative overflow-hidden">
    <!-- Neon glow backdrop -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-primary-600/10 blur-[120px] pointer-events-none"></div>

    <div class="max-w-md w-full mx-auto px-4 relative z-10">
        <div class="glass-card rounded-3xl p-8 border border-white/10 shadow-2xl">
            <!-- Branding -->
            <div class="text-center mb-8">
                <div class="bg-gradient-to-tr from-primary-600 to-indigo-400 p-3 rounded-2xl w-14 h-14 mx-auto mb-4 flex items-center justify-center shadow-lg shadow-primary-500/20">
                    <i class="fa-solid fa-user-plus text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold font-outfit text-white">Daftar Kemitraan SGP</h2>
                <p class="text-xs text-gray-400 mt-1">Gabung gratis sekarang dan mulai dapatkan komisi 10% Anda</p>
            </div>

            <form method="POST" action="{{ route('register') }}" x-data="{ bankName: '{{ old('bankName', 'BCA') }}', customBankName: '{{ old('customBankName') }}' }" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap Anda..." class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    @error('name')<span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    @error('email')<span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-key"></i></span>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter..." class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    @error('password')<span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-key"></i></span>
                        <input type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi..." class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">No. WhatsApp</label>
                    <div class="flex gap-2">
                        <span class="inline-flex items-center px-4 rounded-xl border border-white/10 bg-slate-950 text-gray-400 text-sm font-semibold font-mono">+62</span>
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="81234567890" class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                        </div>
                    </div>
                    @error('phone')<span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Alamat Lengkap</label>
                    <div class="relative">
                        <span class="absolute top-3 left-3.5 text-slate-500"><i class="fa-solid fa-location-dot"></i></span>
                        <textarea name="address" required placeholder="Tulis alamat lengkap penjemputan/pengiriman..." class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500" rows="2">{{ old('address') }}</textarea>
                    </div>
                    @error('address')<span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Pilih Bank untuk Penarikan</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-building-columns"></i></span>
                        <select name="bankName" x-model="bankName" class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-10 py-3.5 text-sm text-white focus:outline-none focus:border-primary-500 appearance-none cursor-pointer">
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
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 pointer-events-none"><i class="fa-solid fa-chevron-down text-xs"></i></span>
                    </div>
                </div>

                <div x-show="bankName === 'Lainnya'" x-cloak class="transition-all duration-300">
                    <label class="block text-xs font-semibold text-amber-400 mb-1.5">Nama Bank / E-Wallet Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-amber-500"><i class="fa-solid fa-credit-card"></i></span>
                        <input type="text" name="customBankName" x-model="customBankName" :required="bankName === 'Lainnya'" placeholder="Tulis nama bank kustom..." class="w-full bg-slate-950 border border-amber-500/30 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">No. Rekening / No. HP Wallet</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-wallet"></i></span>
                        <input type="text" name="accountNumber" value="{{ old('accountNumber') }}" required placeholder="Masukkan nomor rekening atau no. HP..." class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                    @error('accountNumber')<span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div class="text-xs text-gray-400">
                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="terms" required class="rounded bg-slate-950 border-white/10 text-primary-600 focus:ring-primary-500 focus:ring-offset-slate-900 mt-0.5">
                        <span class="leading-normal">Saya menyetujui seluruh <a href="#" class="text-primary-400 hover:text-primary-300 font-semibold underline">Syarat & Ketentuan Kemitraan</a> yang berlaku di SGP Books.</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-500 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-primary-600/30 transition-all duration-300 hover:translate-y-[-1px]">
                    Daftar Sekarang
                </button>
            </form>

            <div class="border-t border-white/5 mt-8 pt-6 text-center text-xs text-gray-400">
                Sudah memiliki akun? <a href="/login" class="text-primary-400 hover:text-primary-300 font-bold transition">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
