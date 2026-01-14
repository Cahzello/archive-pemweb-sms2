<meta name="viewport"  content="width=device, initial-scale=1">
<link rel="stylesheet" href="w3.css">

<center>
<div class="w3-container w3-teal w3-animate-opacity" style="height: 100vh;">
<div class="w3-panel w3-blue w3-card-4 w3-spin">
<h2>Menampilkan Data Barang
</div>
<hr>
<div class="w3-responsive w3-spin">
<table border=1 class="w3-table-all">
<?php
$con = mysqli_connect("localhost", "root", "", "if7");

$query = "SELECT * FROM BARANG ";

$hasil = mysqli_query($con, $query);

$row = mysqli_fetch_row($hasil);
echo "<tr class='w3-light-grey w3-hover-black'> <th> kode<th> namabarang <th> harga <th> stok";

do {
	list($kode, $namabarang, $harga, $stok) = $row;
	echo "<tr> <td> $kode<td> $namabarang <td> $harga <td> $stok";
	
} while ($row = mysqli_fetch_row($hasil));
echo "</table>";
echo "</div>";

echo "<HR> <a href='input_barang.php' class='w3-btn w3-card-4 w3-round-large w3-yellow w3-spin'>input barang</a>";
?>
</div>