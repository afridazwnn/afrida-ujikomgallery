<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Statistik Postingan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f3f4f6; }
    </style>
    </head>
<body>
    <h1>Laporan Statistik Postingan ({{ $months }} bulan)</h1>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Total Postingan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($labels as $i => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $data[$i] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


