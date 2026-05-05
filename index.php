<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>
</head>
<body>

<h2>Form Data Mahasiswa</h2>

<form method="POST" action="">
    <table>
        <tr>
            <td>Nama</td>
            <td>: <input type="text" name="nama" required></td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>: <input type="text" name="nim" required></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>: <input type="text" name="kelas" required></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:
                <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
                <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Kirim"></td>
        </tr>
    </table>
</form>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $kelas = $_POST['kelas'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    echo "<h3>Data yang Diinput:</h3>";
    echo "Nama: " . $nama . "<br>";
    echo "NIM: " . $nim . "<br>";
    echo "Kelas: " . $kelas . "<br>";
    echo "Jenis Kelamin: " . $jenis_kelamin . "<br>";
}
?>

</body>
</html>