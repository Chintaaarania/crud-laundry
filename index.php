<?php
include_once "controllers/TransaksiController.php";
$controller = new TransaksiController();

if(isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php");
}

include_once "views/list.php";
?>