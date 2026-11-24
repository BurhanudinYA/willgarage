<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - WillGarage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen py-10 text-slate-900">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
        <div class="bg-[#0f1f38] px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-orange-400">Will Garage</p>
                <h1 class="text-xl font-bold text-white">Edit Profil</h1>
            </div>
            <a href="{{ route('profile.show') }}"
               class="text-sm font-medium text-slate-200 hover:text-orange-400 transition">
                Kembali
            </a>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-[#0f1f38] mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#f97316]">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0f1f38] mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="100" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#f97316]">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0f1f38] mb-1">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" maxlength="20"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#f97316]">
                @error('phone')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('profile.show') }}"
                   class="px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-[#f97316] text-white text-sm font-semibold rounded-lg hover:bg-orange-600 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>