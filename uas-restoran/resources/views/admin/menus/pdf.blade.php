<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Menu Restoran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #FF6B35;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #FF6B35;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background-color: #FF6B35;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-makanan {
            background-color: #28a745;
            color: white;
        }
        .badge-minuman {
            background-color: #17a2b8;
            color: white;
        }
        .badge-dessert {
            background-color: #ffc107;
            color: black;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN MENU RESTORAN</h1>
        <p>Restoran Sedap</p>
        <p>Jl. Raya No. 123, Jakarta - Indonesia</p>
        <p>Telp: (021) 1234-5678</p>
        <p><small>Dicetak pada: {{ date('d F Y, H:i') }} WIB</small></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">ID Menu</th>
                <th width="25%">Nama Menu</th>
                <th width="15%">Kategori</th>
                <th width="15%">Harga</th>
                <th width="28%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $key => $menu)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $menu->id_menu }}</td>
                <td><strong>{{ $menu->nama_menu }}</strong></td>
                <td>
                    @if(strpos($menu->kategori, 'Makanan') !== false)
                        <span class="badge badge-makanan">{{ $menu->kategori }}</span>
                    @elseif($menu->kategori == 'Minuman')
                        <span class="badge badge-minuman">{{ $menu->kategori }}</span>
                    @else
                        <span class="badge badge-dessert">{{ $menu->kategori }}</span>
                    @endif
                </td>
                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>{{ Str::limit($menu->deskripsi, 80) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Menu:</strong> {{ $menus->count() }} item</p>
        <p><strong>Total Kategori:</strong> {{ $menus->unique('kategori')->count() }} kategori</p>
    </div>

    <div class="footer">
        <p>© 2026 UAS Restoran - Rekayasa Web. Dokumen ini digenerate secara otomatis.</p>
    </div>
</body>
</html>
