<center>
<h2>Save Edit Data Barang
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

$querySql = "UPDATE BARANG set namabarang='$namabarang', harga='$harga', stok='$stok', kodespl='$kodespl' where kode='$kode'";

if($kode != '' && $namabarang != '' && $harga != '' && $stok != ''){
	$hasil = mysqli_query($con, $querySql);
	echo "</table> <br> Data Barang Telah di Save";
} else {
	echo "</table> <br> Data Gagal di Save";
}

?>
<hr>
<h2> Data Terbaru
<a href="tampil_barang.php">Tampil Barang</a>
