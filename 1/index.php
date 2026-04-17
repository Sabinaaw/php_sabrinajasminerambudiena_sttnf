<!DOCTYPE html>
<html>
<head>
    <title>Form Nilai Ujian</title>
</head>
<body>

<h2>Form Nilai Ujian</h2>

<form action="proses.php" method="POST">
    Nama: <br>
    <input type="text" name="nama" required><br><br>

    Email: <br>
    <input type="email" name="email" required><br><br>

    Nilai Ujian: <br>
    <input type="number" name="nilai" required><br><br>

    <button type="submit">Kirim</button>
</form>

</body>
</html>