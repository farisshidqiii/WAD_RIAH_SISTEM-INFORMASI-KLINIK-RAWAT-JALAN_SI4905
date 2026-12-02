<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Provinsi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f7fa; }
        h1 { color: #1f3a5f; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 10px 14px; text-align: left; }
        th { background: #1f3a5f; color: #fff; }
        tr:nth-child(even) { background: #f0f4f8; }
        .info { color: #c0392b; }
    </style>
</head>
<body>
    <h1>Daftar Provinsi</h1>
    <p>Data dari API publik Wilayah Indonesia.</p>

    @if (count($provinsi) > 0)
        <table>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Nama Provinsi</th>
            </tr>
            @foreach ($provinsi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ $item['name'] }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p class="info">Data gagal diambil dari API.</p>
    @endif
</body>
</html>