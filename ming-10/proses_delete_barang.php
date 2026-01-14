<form action="save_delete_barang.php" method=POST>

<center>
<h2>Proses Delete Data Barang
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
		echo "<tr> <td width=200px>KODE<td><input type=text name=kode value='$kode' size=10 readonly>";
		echo "<tr><td>Nama Barang <td><input type=text name=namabarang value='$namabarang' size=10> "; 
		echo "<tr><td>Harga<td><input type=text name=harga value='$harga' size=10>";
		echo "<tr><td>Stok <td><input type=text name=stok value='$stok' size=10>";
		echo "<tr><td>Kode SPL <td><input type=text name=kodespl value='$kodespl' size=10>";
		echo "<tr><td colspan=2><hr>";
	}
} while ($row = mysqli_fetch_row($hasil));

if($kode == ''){
	echo "Data tidak ditemukan !!";
}



echo "</table>";
?>

<hr>
<input type=submit value="Delete">
</form>