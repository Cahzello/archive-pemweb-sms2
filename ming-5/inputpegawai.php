<form action="proses_pegawai.php" method=POST>
<center>
<h1>Input Pegawai
<hr>
<table>
	<tr><td>Nama Pegawai<td>:<input type=text name=namapegawai size=20>
	<tr><td>Bagian<td>:<select name=bagian>
		<option>HRD
		<option>IT
		<option>Keuangan
	</select>
	<tr><td>Masuk<td>:<input type=number min=1 name=masuk size=4>
	<tr><td>Anak<td>:<input type=number min=0 name=anak size=2>
</table>
<hr>
<input type=submit value=Proses>
<input type=reset value=Reset>
</form>