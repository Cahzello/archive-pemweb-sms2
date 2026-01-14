<Center>
<h1>MENAMPILKAN RELASI PENJUALAN - RIZKY RASYA MAHESWARA 10124241
<hr>
<table border=1>
<?php
$con = mysqli_connect("localhost", "root", "", "if7");

$query = "SELECT KODEBRG, NAMABARANG, NAMAPEMBELI, HARGA, JUMLAHBELI, JUMLAHBELI * HARGA AS TOTALHARGA FROM penjualan INNER JOIN barang on penjualan.KODEBRG = barang.KODE;";

$hasil = mysqli_query($con, $query);

$row = mysqli_fetch_row($hasil);

echo "<tr><th>NO <th>KODE BARANG<th>NAMABARANG<th>NAMA PEMBELI<th>HARGA<th>JUMLAHBELI <th> TOTALHARGA";

$i = 1;

$totalHarga = 0;
do {
	list($kodebrg, $namabarang, $namapembeli, $harga, $jumlahbeli, $totalharga) = $row;
	echo "<tr><td>$i<td>$kodebrg<td>$namapembeli<td>$harga<td>$harga<td>$jumlahbeli<td>$totalharga";
	$i++;
} while ($row = mysqli_fetch_row($hasil));
echo "</table>";