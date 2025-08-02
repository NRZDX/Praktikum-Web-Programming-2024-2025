<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Hasil Data Mahasiswa</h1>
    <p><strong>Nama:</strong> <?= esc($nama ?? '') ?></p>
    <p><strong>NIM:</strong> <?= esc($nim ?? '') ?></p>
    <p><strong>Kelas:</strong> <?= esc($kelas ?? '') ?></p>
    <p><strong>Mata Kuliah:</strong> <?= esc($matakuliah ?? '') ?></p>
    <p><strong>Dosen Pengampu:</strong> <?= esc($dosen ?? '') ?></p>
    <p><strong>Asisten Praktikum:</strong> <?= esc($asisten ?? '') ?></p>
</body>
</html>
