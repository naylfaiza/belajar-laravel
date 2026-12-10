<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori & Inventaris Laboratorium Komputer</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 980px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; margin-top: 0; border-bottom: 3px solid #2980b9; padding-bottom: 10px; }
        .nav-filter { margin-bottom: 18px; display: flex; gap: 10px; flex-wrap: wrap; }
        .nav-filter a { text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; background: #ecf0f1; color: #2c3e50; }
        .nav-filter a:hover { background: #dce4ec; }
        .nav-filter a.active { background: #2980b9; color: white; }
        .info-box { background: #eef6ff; border-left: 4px solid #2980b9; padding: 12px 15px; margin-bottom: 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: white; display: inline-block; }
        .badge-tersedia { background-color: #27ae60; }
        .badge-maintenance { background-color: #e74c3c; }
        .btn-detail { background-color: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; white-space: nowrap; }
        .btn-detail:hover { background-color: #217dbb; }
    </style>
</head>
<body>
<div class="container">
    <h1>Direktori & Inventaris Laboratorium Komputer</h1>

    <div class="nav-filter">
        <a href="{{ url('/laboratorium') }}" class="{{ $filter_aktif === 'Semua' ? 'active' : '' }}">Semua Lab</a>
        <a href="{{ url('/laboratorium/status/Tersedia') }}" class="{{ stripos($filter_aktif, 'Tersedia') !== false ? 'active' : '' }}">Tersedia</a>
        <a href="{{ url('/laboratorium/status/Maintenance') }}" class="{{ stripos($filter_aktif, 'Maintenance') !== false ? 'active' : '' }}">Maintenance</a>
    </div>

    <div class="info-box">
        Menampilkan <b>{{ count($daftar_lab) }} Ruang Laboratorium</b> (Filter: <b>{{ $filter_aktif }}</b>) dengan total akumulasi <b>{{ $total_pc }} Unit PC</b>.
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Lab</th>
                <th>Nama Laboratorium</th>
                <th>Penanggung Jawab</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar_lab as $lab)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $lab['kode_lab'] }}</b></td>
                <td>{{ $lab['nama_lab'] }}</td>
                <td>{{ $lab['penanggung_jawab'] }}</td>
                <td>{{ $lab['kapasitas_pc'] }} Unit PC</td>
                <td>
                    @if ($lab['status'] === 'Tersedia')
                        <span class="badge badge-tersedia">Tersedia</span>
                    @else
                        <span class="badge badge-maintenance">Sedang Maintenance</span>
                    @endif
                </td>
                <td>
                    <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>