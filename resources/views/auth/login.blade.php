@extends('layouts.app')

@section('title', 'Masuk Area Mitra - SGP Books')

@section('content')
<div class="py-20 flex items-center justify-center relative overflow-hidden">
    <!-- Neon glow backdrop -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-primary-600/10 blur-[120px] pointer-events-none"></div>

    <div class="max-w-md w-full mx-auto px-4 relative z-10">
        <div class="glass-card rounded-3xl p-8 border border-white/10 shadow-2xl">
            <!-- Branding -->
            <div class="text-center mb-8">
                <div class="bg-gradient-to-tr from-primary-600 to-indigo-400 p-3 rounded-2xl w-14 h-14 mx-auto mb-4 flex items-center justify-center shadow-lg shadow-primary-500/20">
                    <i class="fa-solid fa-lock text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold font-outfit text-white">Selamat Datang Kembali</h2>
                <p class="text-xs text-gray-400 mt-1">Masukkan kredensial Anda untuk masuk ke area akun</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="window.location.href='/affiliate/dashboard'" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" required placeholder="nama@email.com" class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-gray-400">Kata Sandi</label>
                        <a href="https://api.whatsapp.com/send?phone=6282210605911&text=Halo%20Admin%20SGP%2C%20saya%20lupa%20password%20untuk%20akun%20mitra%20saya.%0A%0ADetail%20Akun%3A%0A-%20Nama%3A%20%5BTulis%20Nama%20Anda%5D%0A-%20Email%3A%20%5BTulis%20Email%20Anda%5D%0A-%20No.%20Telp%3A%20%5BTulis%20No.%20Telp%20Anda%5D%0A%0AMohon%20bantuannya%20untuk%20reset%20password.%20Terima%20kasih%21" target="_blank" class="text-xs text-primary-400 hover:text-primary-300 font-medium transition">Lupa password?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-key"></i></span>
                        <input type="password" required placeholder="••••••••" class="w-full bg-slate-950 border border-white/10 rounded-xl pl-10 pr-4 py-3.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary-500">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-gray-400">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" class="rounded bg-slate-950 border-white/10 text-primary-600 focus:ring-primary-500 focus:ring-offset-slate-900">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-500 text-white font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-primary-600/30 transition-all duration-300 hover:translate-y-[-1px]">
                    Masuk Sekarang
                </button>
            </form>

            <div class="border-t border-white/5 mt-8 pt-6 text-center text-xs text-gray-400">
                Belum menjadi mitra? <a href="/register" class="text-primary-400 hover:text-primary-300 font-bold transition">Daftar di sini</a>
            </div>


        </div>
    </div>
</div>
@endsection
