<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Data Dosen</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #1a202c; color: white; padding: 50px; }
        .container { max-width: 800px; margin: auto; background: #2d3748; padding: 25px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.4); }
        h2 { text-align: center; color: #63b3ed; margin-bottom: 20px; border-bottom: 2px solid #4a5568; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4a5568; padding: 12px; text-align: left; color: #a0aec0; font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #4a5568; }
        tr:hover { background: #3d495d; }
        .badge { background: #2b6cb0; padding: 5px 10px; border-radius: 5px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Data Dosen</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Mata Kuliah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dosens as $d)
                <tr>
                    <td><strong>{{ $d['nama'] }}</strong></td>
                    <td>{{ $d['nip'] }}</td>
                    <td><span class="badge">{{ $d['matkul'] }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </tbody>
    </table>
</body>
</html>