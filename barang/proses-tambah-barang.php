<?php
include "../koneksi.php";

if(isset($_POST['submit'])) {
    $kode = $_POST['kode-barang'];
    $nama = $_POST['nama-barang'];
    $merk = $_POST['merk-barang'];
    $harga = $_POST['harga-barang'];
    $jumlah = $_POST['jumlah-barang'];


$sql = "INSERT INTO barang (kode_barang, nama_barang, merk, harga, jumlah) 
        VALUE ('$kode', '$nama', '$merk', '$harga', '$jumlah')";

$query = mysqli_query($db, $sql);

if ($query) {
    echo "<script>alert('Data Berhasil di Simpan');</script>";
    header("Location: data-barang.php");
} else {
    echo "<script>alert('Data Gagal di Simpan');</script>";
    header("Location: tambah-barang.php");
}
}
?>