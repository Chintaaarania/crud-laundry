<?php
include_once "../controllers/TransaksiController.php";
$controller = new TransaksiController();

$id = $_GET['id'];
$data = $controller->model->getById($id);
$row = $data->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update(
        $id,
        $_POST['nama'],
        $_POST['hp'],
        $_POST['alamat'],
        $_POST['harga']
    );
    header("Location: ../index.php");
}
?>

<h2>Edit Data Laundry</h2>
<form method="POST">
Nama :
<input type="text" name="nama" value="<?= $row['nama_pelanggan']; ?>"><br><br>

No HP :
<input type="text" name="hp" value="<?= $row['no_hp']; ?>"><br><br>

Alamat :
<input type="text" name="alamat" value="<?= $row['alamat']; ?>"><br><br>

Harga :
<input type="text" name="harga" value="<?= $row['harga']; ?>"><br><br>

<button type="submit" name="update">Update</button>
</form>