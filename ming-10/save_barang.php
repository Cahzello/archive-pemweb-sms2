<meta name="viewport"  content="width=device, initial-scale=1">
<link rel="stylesheet" href="w3.css">

<div class="w3-container w3-teal">

<center>
<div class="w3-panel w3-blue w3-card-4">
<h2>Save Data Barang
</div>
<hr>
<?php
$kode = $_POST['kode'];
$namabarang = $_POST['namabarang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$kodespl = $_POST['kodespl'];

$con = mysqli_connect("localhost", "root", "", "if7");

$querySql = "INSERT INTO BARANG VALUES ('$kode', '$namabarang', '$harga', '$stok', $kodespl)";


if($kode != '' && $namabarang != '' && $harga != '' && $stok != ''){
	$hasil = mysqli_query($con, $querySql);
	echo "<div class='w3-panel w3-green w3-card-4'>";
	echo " Data Barang Telah di Save";
	echo "</div>";
} else {
	echo "<div class='w3-panel w3-red w3-card-4'>";
	echo " Data Gagal di Save";
	echo "</div>";
	echo "<h1 class='w3-card-4 w3-round w3-yellow'> 
	
	Data tidak boleh kosong
	
	</h1>";
}

?>

</div>