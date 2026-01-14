<form action="proses_tabungan.php" method=POST>
<center>
<h1>Input Tabungan
<hr>
<table>
	<tr><td>Nama Nasabah<td>:<input type=text name=namanasabah size=20>
	<tr><td>Saldo Awal<td>:<input type=number min=1 name=saldoawal size=4>
	<tr><td>Bunga (persen)<td>:<input type=number min=1 name=bunga size=4>
	<tr><td>Lama<td>:<input type=number min=0 name=lama size=2>
</table>
<hr>
<input type=submit value=Proses>
<input type=reset value=Reset>
</form>