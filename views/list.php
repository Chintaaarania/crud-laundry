<?php
include_once "controllers/TransaksiController.php";
$controller = new TransaksiController();
$data = $controller->model->getAll();
?>

<h2>Data Laundry</h2>
<a href="views/tambah.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>No HP</th>
    <th>Alamat</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while($row = $data->fetch_assoc()) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_pelanggan']; ?></td>
    <td><?= $row['no_hp']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td><?= $row['harga']; ?></td>
    <td>
        <a href="views/edit.php?id=<?= $row['id_transaksi']; ?>">Edit</a> |
        <a href="index.php?hapus=<?= $row['id_transaksi']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>