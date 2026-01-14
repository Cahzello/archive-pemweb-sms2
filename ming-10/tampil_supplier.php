<center>
<h2>Menampilkan Data Supplier
<hr>
<table border=1>
<?php
$con = mysqli_connect("localhost", "root", "", "if7");

$query = "SELECT * FROM supplier ";

$hasil = mysqli_query($con, $query);

$row = mysqli_fetch_row($hasil);
echo "<tr> <th> kode<th> namabarang <th> harga <th> stok <th> Telp";

do {
	list($kode, $namabarang, $harga, $stok, $telp) = $row;
	echo "<tr> <td><a href='tampil_supply_barang.php?q=$kode'> $kode<td> $namabarang <td> $harga <td> $stok <td> $telp";
	
} while ($row = mysqli_fetch_row($hasil));
echo "</table>";

//echo "<HR> <a href='input_barang.php'>input barang</a>";
echo "<HR> <a href='tampil_relasi.php'>relasi antar barang</a>";
