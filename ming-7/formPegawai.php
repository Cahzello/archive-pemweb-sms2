<form action="prosesPegawai.php" method="post">
    <center>
        <h2>FORM PEGAWAI
            <hr>
            <table>
                <tr>
                    <td>Nama Pegawai
                    <td>:<input type=text name=namaPegawai>
                <tr>
                    <td>Bagian
                    <td>:<select name=bagian>
                            <option value="IT">IT</option>
                            <option value="PRODUKSI">Produksi</option>
                            <option value="KEUANGAN">Keuangan</option>
                        </select>
                <tr>
                    <td>Pendidikan
                    <td>:<input type="radio" name="pendidikan" value="D3">D3
                        <input type="radio" name="pendidikan" value="S1">S1
                        <input type="radio" name="pendidikan" value="S2">S2
                <tr>
                    <td>Tunjangan
                    <td>:<input type=checkbox name=makan value=MAKAN>Makan
                <tr>
                    <td>
                    <td>:<input type=checkbox name=transport value=TRANSPORT>Transport
                <tr>
                    <td>
                    <td>:<input type=checkbox name=anak value=ANAK>Anak
            </table>
            <hr>
            <input type=submit value="PROSES">
            <input type=reset value="RESET">
</form>