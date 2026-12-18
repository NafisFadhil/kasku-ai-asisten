<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Kasku Asisten Keuangan UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6F8F7] text-[#162420] flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl border border-[#E7ECEA] shadow-sm p-7 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-[#0F7E62] flex items-center justify-center text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h4"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xl font-bold tracking-tight text-[#162420]">kasku</div>
                    <div class="text-[11px] font-semibold tracking-wider text-[#667772] uppercase">Asisten Keuangan UMKM</div>
                </div>
            </div>

            <h1 class="text-xl font-bold text-[#162420] mb-1">Masuk ke ruang usaha</h1>
            <p class="text-sm text-[#667772] mb-6">Pantau arus kas, laba rugi, dan neraca Toko Sejahtera secara real-time.</p>

            @if(session('success'))
                <div class="mb-4 rounded-xl bg-[#EBF7F3] border border-[#D1ECE3] px-4 py-3 text-sm text-[#0F7E62]">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-xl bg-[#FDF0EE] border border-[#F5D0CA] px-4 py-3 text-sm text-[#C94A38]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#4A5954] mb-1.5">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', 'pemilik@tokosejahtera.id') }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2.5 text-sm text-[#162420] focus:border-[#0F7E62] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7E62]/15"
                        placeholder="nama@tokosejahtera.id"
                    >
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-[#4A5954] mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        value="password123"
                        required
                        class="w-full rounded-xl border border-[#DCE4E1] bg-[#FAFBFB] px-3.5 py-2.5 text-sm text-[#162420] focus:border-[#0F7E62] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7E62]/15"
                        placeholder="••••••••"
                    >
                </div>
                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#0F7E62] hover:bg-[#0C664F] text-white font-semibold text-sm py-3 transition shadow-sm"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#EDF1EF]">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#667772] mb-2.5">Akun Demo Cepat (Password: password123)</div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('pemilik@tokosejahtera.id')" class="rounded-xl border border-[#E7ECEA] bg-[#F6F8F7] hover:bg-[#EBF7F3] hover:border-[#D1ECE3] px-2.5 py-2 text-center transition">
                        <div class="text-xs font-semibold text-[#162420]">Pemilik</div>
                        <div class="text-[10px] text-[#667772]">Akses penuh</div>
                    </button>
                    <button type="button" onclick="fillDemo('staf@tokosejahtera.id')" class="rounded-xl border border-[#E7ECEA] bg-[#F6F8F7] hover:bg-[#EBF7F3] hover:border-[#D1ECE3] px-2.5 py-2 text-center transition">
                        <div class="text-xs font-semibold text-[#162420]">Staf</div>
                        <div class="text-[10px] text-[#667772]">Catat & lihat</div>
                    </button>
                    <button type="button" onclick="fillDemo('konsultan@tokosejahtera.id')" class="rounded-xl border border-[#E7ECEA] bg-[#F6F8F7] hover:bg-[#EBF7F3] hover:border-[#D1ECE3] px-2.5 py-2 text-center transition">
                        <div class="text-xs font-semibold text-[#162420]">Konsultan</div>
                        <div class="text-[10px] text-[#667772]">Baca & ekspor</div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }
    </script>
</body>
</html>
