<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - WillGarage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen py-10 text-slate-900">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
        <div class="bg-[#0f1f38] px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-orange-400">Will Garage</p>
                <h1 class="text-xl font-bold text-white">Profil Pengguna</h1>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="px-4 py-2 bg-[#f97316] text-white text-sm font-semibold rounded-lg hover:bg-orange-600 transition">
                Edit Profil
            </a>
        </div>

        <div class="p-6">
            @if (session('success'))
                <div class="mb-5 p-3 rounded-lg bg-orange-50 border border-orange-200 text-orange-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center gap-4 pb-6 mb-6 border-b border-slate-200">
                <div class="w-16 h-16 rounded-full bg-[#0f1f38] text-orange-400 flex items-center justify-center text-xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#0f1f38]">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    <span class="inline-block mt-1 px-2.5 py-0.5 text-xs font-semibold rounded-full bg-orange-100 text-[#ea580c]">
                        {{ $user->role }}
                    </span>
                </div>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                    <span class="text-slate-500">Nama Lengkap</span>
                    <span class="font-semibold text-[#0f1f38]">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                    <span class="text-slate-500">Email</span>
                    <span class="font-semibold text-[#0f1f38]">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                    <span class="text-slate-500">No. Telepon</span>
                    <span class="font-semibold text-[#0f1f38]">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-2.5">
                    <span class="text-slate-500">Role</span>
                    <span class="font-semibold text-[#ea580c]">{{ $user->role }}</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>