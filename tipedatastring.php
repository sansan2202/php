<?php

// Data siswa
$namaSiswa = "Qiyal";
$kelasSiswa = "X PPLG 2";
$nilaiSiswa = 85;

// Data siswi
$namaSiswi = "Sansan";
$kelasSiswi = "X PPLG 1";
$nilaiSiswi = 92;

// Menampilkan perkenalan siswa
echo "<h2>Data Siswa</h2>";
echo "Nama : " . $namaSiswa . "<br>";
echo "Kelas : " . $kelasSiswa . "<br>";
echo "Nilai : " . $nilaiSiswa . "<br>";

// Menentukan keterangan nilai siswa
if ($nilaiSiswa >= 75) {
    echo "Keterangan : Lulus";
} else {
    echo "Keterangan : Tidak Lulus";
}

echo "<hr>";

// Menampilkan perkenalan siswi
echo "<h2>Data Siswi</h2>";
echo "Nama : " . $namaSiswi . "<br>";
echo "Kelas : " . $kelasSiswi . "<br>";
echo "Nilai : " . $nilaiSiswi . "<br>";

// Menentukan keterangan nilai siswi
if ($nilaiSiswi >= 75) {
    echo "Keterangan : Lulus";
} else {
    echo "Keterangan : Tidak Lulus";
}

?>