<center>
<h2>Menampilkan Data Barang Relasi Tabel Barang Dan Supplier
<hr>
<table border=1>
<?php
$con = mysqli_connect("localhost", "root", "", "if7");

$query = "SELECT BARANG.KODE, NAMABARANG, SUPPLIER.NAMASUPPLIER, BARANG.HARGA, BARANG.STOK, BARANG.HARGA * BARANG.STOK AS TOTAL, SUPPLIER.ALAMAT, SUPPLIER.TELP FROM BARANG, SUPPLIER WHERE BARANG.KODESPL = SUPPLIER.KODE";

$hasil = mysqli_query($con, $query);

$row = mysqli_fetch_row($hasil);

echo "<tr><th>NO <th> kode<th> namabarang <th> Nama Supplier <th> Harga <th> Stok <th> Total <th> Alamat <th> Telp";

$i = 1;

$totalHarga = 0;
do {
	list($kode, $namabarang, $namasupplier,$harga, $stok, $total, $alamat ,$telp) = $row;
	echo "<tr> <td> $i <td> $kode<td> $namabarang <td> $namasupplier <td> $harga <td> $stok <td> $total <td> $alamat <td> $telp";
	$i++;
	$totalHarga += $total;
} while ($row = mysqli_fetch_row($hasil));
echo "<tr> <td colspan=6> Total <td> $totalHarga";
echo "</table>";

echo "<HR> <a href='tampil_barang.php'>Tampilkan Data Barang</a>";
