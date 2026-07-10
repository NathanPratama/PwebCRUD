<?php

include "koneksi.php";

$keyword = $_POST['keyword'];

$query = mysqli_query($conn,"
SELECT *
FROM tabel_penjualan
WHERE nama_barang LIKE '%$keyword%'
ORDER BY id DESC
");

$no=1;

while($d=mysqli_fetch_array($query))
{

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['tanggal']; ?></td>

<td><?= $d['nama_barang']; ?></td>

<td><?= $d['jumlah']; ?></td>

<td>Rp <?= number_format($d['harga'],0,',','.'); ?></td>

<td><strong>Rp <?= number_format($d['total'],0,',','.'); ?></strong></td>

<td>

<a href="edit_penjualan.php?id=<?= $d['id']; ?>"
class="btn btn-warning btn-sm">
✏ Edit
</a>

<a href="hapus_penjualan.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">
🗑 Hapus
</a>

</td>

</tr>

<?php

}

?>