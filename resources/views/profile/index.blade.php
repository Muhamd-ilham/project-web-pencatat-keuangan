@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<!-- Header Background Pemandangan Anime -->
<div class="relative overflow-hidden bg-gradient-to-b from-[#0284c7] via-[#0369a1] to-[#083e5c] px-4 pt-6 pb-12 text-center">
    <img src="{{ asset('images/hero-anime.jpg') }}"
         alt=""
         aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/65 via-[#072b45]/45 to-[#0b1520]/85 pointer-events-none"></div>

    <div class="relative z-10">
        <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-[#29b6f6] to-[#0288d1] border-4 border-white/25 flex items-center justify-center text-3xl font-bold text-white shadow-xl overflow-hidden">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($user->name, 0, 1)) }}
            @endif
        </div>
        <h1 class="text-xl font-bold text-white mt-3 drop-shadow-sm">{{ $user->name }}</h1>
        <p class="text-xs text-sky-100/90 drop-shadow-sm">{{ $user->email }}</p>
    </div>
</div>

<!-- Sheet Bawah Dark Mode -->
<div class="-mt-6 relative z-10 rounded-t-[1.75rem] bg-[#0d1114] px-4 pt-5 pb-8 space-y-4">

    <!-- Form Update Profil & Foto -->
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
          class="rounded-3xl bg-[#181c20] border border-white/5 p-5 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-bold text-white">Edit Profil & Foto</h2>

        <div>
            <label class="block text-xs text-zinc-400 mb-1.5">Foto Profil (Opsional, maks 2MB)</label>
            <input type="file" name="avatar" accept="image/*"
                   class="w-full text-xs text-zinc-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#00AED6]/20 file:text-[#00AED6] hover:file:bg-[#00AED6]/30">
        </div>

        <div>
            <label class="block text-xs text-zinc-400 mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
        </div>

        <div>
            <label class="block text-xs text-zinc-400 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
        </div>

        <button type="submit"
                class="w-full rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] py-3 text-sm font-semibold text-white active:scale-[0.98] transition">
            Simpan Perubahan
        </button>
    </form>

    <!-- Form Ganti Password -->
    <form action="{{ route('profile.password') }}" method="POST"
          class="rounded-3xl bg-[#181c20] border border-white/5 p-5 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-bold text-white">Ganti Password</h2>

        <div>
            <label class="block text-xs text-zinc-400 mb-1.5">Password Saat Ini</label>
            <input type="password" name="current_password" required
                   class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
        </div>

        <div>
            <label class="block text-xs text-zinc-400 mb-1.5">Password Baru</label>
            <input type="password" name="password" required
                   class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
        </div>

        <div>
            <label class="block text-xs text-zinc-400 mb-1.5">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
        </div>

        <button type="submit"
                class="w-full rounded-2xl bg-[#22272c] hover:bg-[#2b3138] py-3 text-sm font-semibold text-white transition">
            Perbarui Password
        </button>
    </form>

    <!-- Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar dari akun?')">
        @csrf
        <button type="submit"
                class="w-full rounded-2xl bg-rose-500/15 border border-rose-500/25 py-3.5 text-sm font-semibold text-rose-400 hover:bg-rose-500/25 transition">
            Keluar (Logout)
        </button>
    </form>

</div>
@endsection
