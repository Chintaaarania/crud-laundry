<?php
include_once dirname(__DIR__) . "/controllers/TransaksiController.php";
$controller = new TransaksiController();

if(isset($_POST['simpan'])) {
    $controller->model->create(
        $_POST['nama'],
        $_POST['hp'],
        $_POST['alamat'],
        $_POST['harga']
    );
    header("Location: ../index.php");
}
?>

<h2>Tambah Data Laundry</h2>
<form method="POST">
Nama :
<input type="text" name="nama"><br><br>

No HP :
<input type="text" name="hp"><br><br>

Alamat :
<input type="text" name="alamat"><br><br>

Harga :
<input type="text" name="harga"><br><br>

<button type="submit" name="simpan">Simpan</button>
</form>