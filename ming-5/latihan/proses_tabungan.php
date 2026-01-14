<center>
<h1>Menampilkan Tabungan Nasabah
<hr>
<table border=1>
<tr><th>Bulan<th>Saldo Awal<th>Bunga<th>Saldo Akhir
<?php
$namaNasabah = $_POST['namanasabah'];
$bunga = $_POST['bunga'];
$lama = $_POST['lama'];
$saldoAwal = $_POST['saldoawal'];

$lamaDalamBulan = 12 * $lama;
$saldoAkhir = 0;

$b = $bunga/100;

for($i = 1; $i <= $lamaDalamBulan; $i++){
	$b = ($bunga/100) * $saldoAwal;	
	
	$saldoAkhir = $saldoAwal + $b;
	echo "<tr><td>$i<td>$saldoAwal<td>$b<td>" . round($saldoAkhir,2);
	$saldoAwal = $saldoAkhir;
}
