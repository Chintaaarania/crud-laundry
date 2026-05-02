<?php
class Transaksi {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM transaksi_laundry");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM transaksi_laundry WHERE id_transaksi=$id");
    }

    public function create($nama, $hp, $alamat, $harga) {
        return $this->conn->query("INSERT INTO transaksi_laundry 
        (nama_pelanggan, no_hp, alamat, harga) 
        VALUES ('$nama','$hp','$alamat','$harga')");
    }

    public function update($id, $nama, $hp, $alamat, $harga) {
        return $this->conn->query("UPDATE transaksi_laundry SET 
        nama_pelanggan='$nama',
        no_hp='$hp',
        alamat='$alamat',
        harga='$harga'
        WHERE id_transaksi=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM transaksi_laundry WHERE id_transaksi=$id");
    }
}
?>