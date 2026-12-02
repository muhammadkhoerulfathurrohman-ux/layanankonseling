<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tahun Ajaran</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #ffffff;
            color: #123b31;
        }

        .page {
            max-width: 980px;
            margin: 30px auto;
            padding: 32px;
            border: 1px solid #dfe7e4;
            box-shadow: 0 0 10px rgba(0,0,0,0.04);
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #123b31;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 8px 0 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #dfe7e4;
            padding: 12px 10px;
            text-align: left;
        }

        th {
            background: #003f38;
            color: #fff;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 12px;
        }

        .status-aktif {
            background: #d2f5e4;
            color: #008b62;
        }

        .status-nonaktif {
            background: #e7f0f2;
            color: #547067;
        }

        .footer {
            margin-top: 26px;
            text-align: right;
            font-size: 13px;
            color: #547067;
        }

        @media print {
            body { background: #fff; }
            .page { margin: 0; border: none; box-shadow: none; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>DAFTAR TAHUN AJARAN</h1>
            <p>SMK Negeri 11 Bandung</p>
        </div>

        <div class="no-print" style="margin-bottom: 16px; text-align: right;">
            <button onclick="window.print()" style="padding: 10px 18px; background: #008575; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: bold;">Cetak</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahunAjaran as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>{{ $item->semester == '1' ? 'Ganjil' : 'Genap' }}</td>
                        <td>{{ $item->tanggal_mulai->format('d/m/Y') }}</td>
                        <td>{{ $item->tanggal_selesai->format('d/m/Y') }}</td>
                        <td>
                            <span class="status {{ $item->status == 'aktif' ? 'status-aktif' : 'status-nonaktif' }}">
                                {{ $item->status == 'aktif' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 18px;">Belum ada data tahun ajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <p>Periode aktif saat ini: {{ $periodeAktif ? $periodeAktif->tahun . ' - ' . ($periodeAktif->semester == '1' ? 'Ganjil' : 'Genap') : 'Belum ditentukan' }}</p>
        </div>
    </div>
</body>
</html>
