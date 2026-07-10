<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    margin-top:40px;
    border:none;
    border-radius:15px;
    box-shadow:0px 3px 10px rgba(0,0,0,0.15);
}

.table th{
    background:#0d6efd;
    color:white;
    text-align:center;
}

.table td{
    text-align:center;
    vertical-align:middle;
}

h2{
    font-weight:bold;
}

.btn{
    border-radius:8px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">
📦 Data Penjualan
</h4>

<a href="tambah_penjualan.php" class="btn btn-light">
+ Tambah Penjualan
</a>

</div>

<div class="card-body">

<div class="mb-3">
    <input
        type="text"
        id="keyword"
        class="form-control"
        placeholder="🔍 Cari nama barang...">
</div>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Total</th>
<th>Aksi</th>

</tr>

</thead>

<tbody id="hasil">

<?php

$data = mysqli_query($conn,"SELECT * FROM tabel_penjualan");

$no=1;

while($d=mysqli_fetch_array($data))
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

<a href="edit_penjualan.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
✏ Edit
</a>

<a href="hapus_penjualan.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">
🗑 Hapus
</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function(){

$("#keyword").keyup(function(){

let keyword=$(this).val();

$.ajax({

url:"cari_penjualan.php",

method:"POST",

data:{
keyword:keyword
},

success:function(data){

$("#hasil").html(data);

}

});

});

});

</script>

</body>
</html>