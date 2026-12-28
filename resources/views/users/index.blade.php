@extends('layouts.app')

@section('title', 'Manajemen Pengguna & Staf - WillGarage')

@push('styles')
<style>
    .wg-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 12px; }
    .wg-page-heading { color: #FF6500; font-size: 22px; font-weight: 700; margin: 0; }
    .btn-wg-navy { background-color: #0B192C; color: #fff; border: none; padding: 10px 20px; border-radius: 999px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .btn-wg-navy:hover { background-color: #132640; color: #fff; }
    .user-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
    .user-card { background: #fff; border: 1px solid #64748B; border-radius: 14px; padding: 20px 22px; display: flex; justify-content: space-between; align-items: center; }
    .user-name { font-weight: 700; font-size: 15px; color: #0F172A; }
    .user-email { font-size: 12px; color: #64748B; margin-top: 2px; }
    .user-role { font-weight: 700; font-size: 13px; color: #0B192C; margin-top: 10px; text-transform: capitalize; }
    .user-icon { width: 44px; height: 44px; border-radius: 50%; border: 2px solid #FF6500; color: #FF6500; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0; }
    .form-panel { background: #fff; border: 1px solid #64748B; border-radius: 14px; padding: 20px; margin-bottom: 22px; }
</style>
@endpush

@section('content')
<div class="wg-page-header">
    <h1 class="wg-page-heading">Manajemen Pengguna &amp; Staf</h1>
    <button type="button" class="btn-wg-navy" onclick="openCreateForm()">+ Tambah Data User</button>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div id="userFormPanel" class="form-panel" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <strong id="formPanelTitle" style="color: #0B192C;">Tambah Data Pengguna &amp; Staf</strong>
        <button type="button" class="btn-close" onclick="closeForm()"></button>
    </div>
    <form id="userForm" action="{{ route('users.store') }}" method="POST">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" name="name" id="inputName" placeholder="Nama Lengkap" class="form-control" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" id="inputEmail" placeholder="Email" class="form-control" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="phone" id="inputPhone" placeholder="No. HP" class="form-control">
            </div>
            <div class="col-md-2">
                <select name="role" id="inputRole" class="form-select" required>
                    <option value="admin">Admin</option>
                    <option value="service_advisor">Service Advisor</option>
                    <option value="mechanic">Montir / Mekanik</option>
                    <option value="customer">Customer</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="password" name="password" id="inputPassword" placeholder="Password" class="form-control">
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn-wg-navy">Simpan Data</button>
            </div>
        </div>
    </form>
</div>

<div class="user-grid">
    @forelse ($users as $user)
        <div class="user-card">
            <div>
                <div class="user-name">{{ $user->name }}</div>
                <div class="user-email">{{ $user->email }}</div>
                <div class="user-role">{{ str_replace('_', ' ', $user->role) }}</div>
                <div class="mt-2 d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3"
                        onclick="openEditForm('{{ route('users.update', $user->user_id) }}', '{{ $user->name }}', '{{ $user->email }}', '{{ $user->phone }}', '{{ $user->role }}')">
                        Edit
                    </button>
                    <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                    </form>
                </div>
            </div>
            <div class="user-icon">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        </div>
    @empty
        <p class="text-muted">Belum ada data pengguna.</p>
    @endforelse
</div>

<script>
    function openCreateForm() {
        document.getElementById('userFormPanel').style.display = 'block';
        document.getElementById('formPanelTitle').innerText = 'Tambah Data Pengguna & Staf';
        document.getElementById('userForm').action = "{{ route('users.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('inputName').value = '';
        document.getElementById('inputEmail').value = '';
        document.getElementById('inputPhone').value = '';
        document.getElementById('inputRole').value = 'mechanic';
        document.getElementById('inputPassword').required = true;
        document.getElementById('inputPassword').placeholder = 'Password wajib diisi';
    }

    function openEditForm(updateUrl, name, email, phone, role) {
        document.getElementById('userFormPanel').style.display = 'block';
        document.getElementById('formPanelTitle').innerText = 'Edit Data Pengguna & Staf';
        document.getElementById('userForm').action = updateUrl;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('inputName').value = name;
        document.getElementById('inputEmail').value = email;
        document.getElementById('inputPhone').value = phone || '';
        document.getElementById('inputRole').value = role;
        document.getElementById('inputPassword').required = false;
        document.getElementById('inputPassword').placeholder = 'Kosongkan jika tetap';
    }

    function closeForm() {
        document.getElementById('userFormPanel').style.display = 'none';
    }
</script>
@endsection