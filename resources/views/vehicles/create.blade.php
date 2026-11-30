<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 32px 16px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        h1 {
            margin: 0;
            font-size: 24px;
        }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .btn-secondary {
            background-color: #e5e7eb;
            color: #111827;
        }
        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background-color: #ffffff;
            color: #1f2937;
        }
        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tambah Kendaraan</h1>
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="license_plate">Plat Nomor</label>
                <input type="text" id="license_plate" name="license_plate" value="{{ old('license_plate') }}" placeholder="Contoh: D 1234 ABC" required>
            </div>

            <div class="form-group">
                <label for="vehicle_type">Jenis Kendaraan</label>
                <select id="vehicle_type" name="vehicle_type" required>
                    <option value="" disabled {{ old('vehicle_type') ? '' : 'selected' }}>Pilih jenis kendaraan</option>
                    <option value="Mobil" {{ old('vehicle_type') === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="Motor" {{ old('vehicle_type') === 'Motor' ? 'selected' : '' }}>Motor</option>
                </select>
            </div>

            <div class="form-group">
                <label for="brand_and_model">Merk &amp; Model</label>
                <input type="text" id="brand_and_model" name="brand_and_model" value="{{ old('brand_and_model') }}" placeholder="Contoh: Honda Vario 160" required>
            </div>

            <div class="form-group">
                <label for="year">Tahun</label>
                <input type="number" id="year" name="year" value="{{ old('year') }}" placeholder="Contoh: 2023" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Kendaraan</button>
        </form>
    </div>
</body>
</html>