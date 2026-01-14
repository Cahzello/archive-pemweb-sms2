<center>
<h1>Menampilkan Gaji Pegawai
<hr>
<table>

<?php
$namapegawai = $_POST['namapegawai'];
$bagian = $_POST['bagian'];
$masuk = $_POST['masuk'];
$anak = $_POST['anak'];

	$totalSemuaGaji =0;
	$gajipokok;
	if($bagian == "HRD"){
		$gajipokok = 8000000;
	} else if ($bagian == "Keuangan"){
		$gajipokok = 6000000;
	} else if ($bagian == "IT"){
		$gajipokok = 7000000;
	} else { $gajipokok = 0; }
	
	$persenanAnak = $anak * 0.1; 
	$tjAnak = $gajipokok * $persenanAnak;
	
	$lamaKerja = date("Y") - $masuk;
	
	$persenanLamaKerja = $lamaKerja * 0.1;
	$tjKerja = $gajipokok * $persenanLamaKerja;
	
	$totalGaji = $gajipokok + $tjAnak + $tjKerja;
	
	$totalSemuaGaji += $totalGaji;
	
echo  "<tr><td>Nama Pegawai<td>: " . $namapegawai;
echo  "<tr><td>Bagian<td>: " . $bagian;
echo  "<tr><td>Masuk<td>: " . $masuk;
echo  "<tr><td>Anak<td>: " . $anak;
echo "</table> <hr> <table>";
echo  "<tr><td>Gaji Pokok<td>: " . number_format($gajipokok,0,',','.');
echo  "<tr><td>Tunjangan Anak<td>: " . number_format($tjAnak,0,',','.');
echo  "<tr><td>Lama Kerja<td>: " . $lamaKerja . " Tahun";
echo  "<tr><td>Tunjangan Kerja<td>: " . number_format($tjKerja,0,',','.');
echo "</table> <hr> <table>";
echo  "<tr><td>Total Gaji<td>: " . number_format($totalGaji,0,',','.');
