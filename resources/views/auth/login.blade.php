<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Duitku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0d1114] text-white min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <!-- Brand -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-[#29b6f6] to-[#0288d1] flex items-center justify-center text-2xl font-extrabold shadow-lg shadow-sky-500/20 mb-3">
                D
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Masuk ke Duitku</h1>
            <p class="text-xs text-zinc-400 mt-1">Kelola dompet dan pengeluaranmu dengan rapi.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-2xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-xs text-rose-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="rounded-3xl bg-[#181c20] border border-white/5 p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                       class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
            </div>

            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
            </div>

            <label class="flex items-center gap-2 text-xs text-zinc-400">
                <input type="checkbox" name="remember" class="rounded bg-[#0d1114] border-white/10">
                Ingat saya
            </label>

            <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] py-3 text-sm font-semibold text-white hover:opacity-95 transition active:scale-[0.98]">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-zinc-400 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#00AED6] font-semibold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</body>
</html>
