<center>
<h2>Hasil Pencarian Data 
<hr>
<table border=0>

<?php

$kode = $_GET['q'];

$con = mysqli_connect("localhost", "root", "", "if7");

$query_kode = "SELECT * FROM barang WHERE kodespl = '$kode'";

$hasil = mysqli_query($con, $query_kode);

$row = mysqli_fetch_row($hasil);
//echo "<tr> <th> kode<th> namabarang <th> harga <th> stok";

do {
	list($kode, $namabarang, $harga, $stok, $telp) = $row;
	if($kode != ''){
		echo "<tr><td colspan=2 style='text-align: center;'><img src='gambar/$kode.png' widht=200px height=200px>";
		echo "<tr> <td width=200px>KODE<td>: $kode ";
		echo "<tr><td>Nama Supplier <td>: $namabarang "; 
		echo "<tr><td>Alamat <td>: $harga ";
		echo "<tr><td>Kota <td>: $stok";
		echo "<tr><td>KODESPL <td>: $telp";
		echo "<tr><td colspan=2><hr>";
	}
} while ($row = mysqli_fetch_row($hasil));

if($kode == ''){
	echo "Data tidak ditemukan !!";
}



echo "</table>";