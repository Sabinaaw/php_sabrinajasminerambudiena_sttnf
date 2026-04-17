<!DOCTYPE html>
<html>
<head>
    <title>Hasil Nilai</title>
</head>
<body>

<h2>Hasil Nilai Ujian</h2>

<?php
$nama = $_POST['nama'];
$email = $_POST['email'];
$nilai = $_POST['nilai'];

// Struktur kendali
if ($nilai > 70) {
    $hasil = "Lulus";
} else {
    $hasil = "Remedial";
}

// Output
echo "Nama: " . $nama . "<br>";
echo "Email: " . $email . "<br>";
echo "Nilai: " . $nilai . "<br>";
echo "Status: " . $hasil;
?>

</body>
</html>