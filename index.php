<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            color: #4a4a8a;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            outline: none;
        }

        .form-group input[type="text"]:focus {
            border-color: #667eea;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 10px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s;
            flex: 1;
            justify-content: center;
        }

        .radio-option input[type="radio"] {
            accent-color: #667eea;
            width: 16px;
            height: 16px;
        }

        .radio-option:hover {
            border-color: #667eea;
            background: #f0f0ff;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        .result-card {
            margin-top: 30px;
            background: #f8f9ff;
            border: 2px solid #667eea;
            border-radius: 10px;
            padding: 25px;
        }

        .result-card h3 {
            color: #4a4a8a;
            margin-bottom: 15px;
            font-size: 18px;
            text-align: center;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        .result-item:last-child {
            border-bottom: none;
        }

        .result-item .label {
            color: #888;
            font-weight: 600;
        }

        .result-item .value {
            color: #333;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-laki {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-perempuan {
            background: #fce7f3;
            color: #be185d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📋 Form Data Mahasiswa</h2>
        <p>Silakan isi data diri kamu dengan lengkap</p>
    </div>

    <form method="POST" action="">
        <div class="form-group">
            <label>👤 Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap..." required>
        </div>

        <div class="form-group">
            <label>🎓 NIM</label>
            <input type="text" name="nim" placeholder="Masukkan NIM..." required>
        </div>

        <div class="form-group">
            <label>🏫 Kelas</label>
            <input type="text" name="kelas" placeholder="Masukkan kelas..." required>
        </div>

        <div class="form-group">
            <label>⚧ Jenis Kelamin</label>
            <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                    👦 Laki-laki
                </label>
                <label class="radio-option">
                    <input type="radio" name="jenis_kelamin" value="Perempuan">
                    👧 Perempuan
                </label>
            </div>
        </div>

        <button type="submit" name="submit" class="btn-submit">🚀 Kirim Data</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = htmlspecialchars($_POST['nama']);
        $nim = htmlspecialchars($_POST['nim']);
        $kelas = htmlspecialchars($_POST['kelas']);
        $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);

        $badge_class = ($jenis_kelamin == 'Laki-laki') ? 'badge-laki' : 'badge-perempuan';
    ?>
        <div class="result-card">
            <h3>✅ Data Berhasil Disimpan!</h3>
            <div class="result-item">
                <span class="label">👤 Nama</span>
                <span class="value"><?= $nama ?></span>
            </div>
            <div class="result-item">
                <span class="label">🎓 NIM</span>
                <span class="value"><?= $nim ?></span>
            </div>
            <div class="result-item">
                <span class="label">🏫 Kelas</span>
                <span class="value"><?= $kelas ?></span>
            </div>
            <div class="result-item">
                <span class="label">⚧ Jenis Kelamin</span>
                <span class="value">
                    <span class="badge <?= $badge_class ?>"><?= $jenis_kelamin ?></span>
                </span>
            </div>
        </div>
    <?php } ?>
</div>

</body>
</html>