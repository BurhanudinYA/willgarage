<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kendaraan</title>
</head>
<body>
    <div>
        <h1>Detail Kendaraan</h1>
        <a href="{{ route('vehicles.index') }}">Kembali ke Daftar</a>
        <a href="{{ route('vehicles.edit', $vehicle->vehicle_id) }}">Edit</a>

        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Plat Nomor</th>
                <td>{{ $vehicle->license_plate }}</td>
            </tr>
            <tr>
                <th>Jenis Kendaraan</th>
                <td>{{ $vehicle->vehicle_type }}</td>
            </tr>
            <tr>
                <th>Merk &amp; Model</th>
                <td>{{ $vehicle->brand_and_model }}</td>
            </tr>
            <tr>
                <th>Tahun</th>
                <td>{{ $vehicle->year }}</td>
            </tr>
        </table>
    </div>
</body>
</html>