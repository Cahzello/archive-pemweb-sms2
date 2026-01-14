<center>
<h2>Hasil Pencarian Data 
<hr>
<table border=0>

<?php

$namabarang = $_POST['namabarang'];

$con = mysqli_connect("localhost", "root", "", "if7");

$query = "SELECT * FROM BARANG WHERE namabarang LIKE '%$namabarang%'";

$hasil = mysqli_query($con, $query);

$row = mysqli_fetch_row($hasil);
//echo "<tr> <th> kode<th> namabarang <th> harga <th> stok";

do {
	list($kode, $namabarang, $harga, $stok, $kodespl) = $row;
	if($kode != ''){
		echo "<tr><td><img src='gambar/$kode.png' widht=200px height=200px>";
		echo "<tr> <td width=200px>KODE<td>: $kode ";
		echo "<tr><td>Nama Barang <td>: $namabarang "; 
		echo "<tr><td>Harga<td>: $harga ";
		echo "<tr><td>Stok <td>: $stok";
		echo "<tr><td>Stok <td>: $kodespl";
		echo "<tr><td colspan=2><hr>";
	}
} while ($row = mysqli_fetch_row($hasil));

if($kode == ''){
	echo "Data tidak ditemukan !!";
}



echo "</table>";