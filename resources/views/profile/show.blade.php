<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - WillGarage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between border-b pb-4 mb-6">
            <h1 class="text-xl font-bold text-gray-800">Profil Pengguna</h1>
            <a href="{{ route('profile.edit') }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                Edit Profil
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center gap-4 mb-6">
            @if (!empty($user->avatar))
                <img src="{{ asset('storage/' . $user->avatar) }}"
                     alt="Avatar {{ $user->name }}"
                     class="w-20 h-20 rounded-full object-cover border">
            @else
                <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center text-xl font-bold text-gray-600">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Nama Lengkap</span>
                <span class="font-medium text-gray-800">{{ $user->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Email</span>
                <span class="font-medium text-gray-800">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">No. Telepon</span>
                <span class="font-medium text-gray-800">{{ $user->phone ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Alamat</span>
                <span class="font-medium text-gray-800 text-right max-w-xs">{{ $user->address ?? '-' }}</span>
            </div>
        </div>
    </div>
</body>
</html>