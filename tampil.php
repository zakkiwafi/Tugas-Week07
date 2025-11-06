<?php
$koneksi = new mysqli("localhost", "root", "", "parkiran");
$result = $koneksi->query("SELECT * FROM kendaraan");
?>

<h2>Data Kendaraan Terdaftar</h2>

<table border="1" cellpadding="8">
<tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Atribut Tambahan</th></tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['jenis'] ?></td>
<td><?= $row['atribut_tambahan'] ?></td>
</tr>
<?php endwhile; ?>
</table>
