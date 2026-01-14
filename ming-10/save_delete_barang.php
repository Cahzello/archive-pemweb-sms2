<center>
<h2>Delete Data Barang
<hr>
<table>
<?php
$kode = $_POST['kode'];
$namabarang = $_POST['namabarang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$kodespl = $_POST['kodespl'];

echo $kode, $namabarang, $harga, $stok, $kodespl;

$con = mysqli_connect("localhost", "root", "", "if7");

$querySql = "DELETE FROM barang WHERE kode='$kode'";

if($kode != '' && $namabarang != '' && $harga != '' && $stok != ''){
	$hasil = mysqli_query($con, $querySql);
	echo "</table> <br> Data Barang Telah di Delete!";
} else {
	echo "</table> <br> Data Gagal di Save";
}

?>
<hr>
<h2> Data Terbaru
<a href="tampil_barang.php">Tampil Barang</a>
