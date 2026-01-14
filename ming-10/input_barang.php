<meta name="viewport"  content="width=device, initial-scale=1">
<link rel="stylesheet" href="w3.css">

<form action="save_barang.php" method=POST>
<center>
<div class="w3-container w3-teal w3-animate-opacity">

<div class="w3-panel w3-blue w3-card-4">
<h1> Form Input Barang
</div>
<hr>

<div class="w3-panel w3-cyan w3-card-4">

<table>

		<tr> <td width=200px>KODE<td><input type=text name=kode value='' size=10>
		<tr><td>Nama Barang <td><input type=text name=namabarang value='' size=10> 
		<tr><td>Harga<td><input type=text name=harga value='' size=10>
		<tr><td>Stok <td><input type=text name=stok value='' size=10>
		<tr><td>Kode SPL <td><select name=kodespl>
	
		

<?php
$con = mysqli_connect("localhost", "root", "", "if7");

$query = "SELECT * FROM supplier ";

$hasil = mysqli_query($con, $query);

$row = mysqli_fetch_row($hasil);

do {
	list($kode, $namabarang, $harga, $stok, $telp) = $row;
	echo "<option value='$kode'>$namabarang";
	
} while ($row = mysqli_fetch_row($hasil));
echo "</select>";
echo "</table>";

//echo "<HR> <a href='input_barang.php'>input barang</a>";
?>
</div>
<hr>
<div class="w3-panel w3-yellow w3-card-4" style="padding: 10px;">
	<input type=submit value="Input Barang" class="w3-btn w3-card-4 w3-round-xlarge w3-green">
	<input type=reset class="w3-btn w3-card-4 w3-round-xlarge w3-red">
</form>
<br>
</div>
</div>