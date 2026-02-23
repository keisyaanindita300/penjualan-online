<?php
 include '../koneksi.php';

 if(isset($_POST['submit'])){
     $kode_transaksi = $_POST['kode_transaksi'];
     $kode_barang = $_POST['kode_barang'];
     $nama_barang = $_POST['nama_barang'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
     $total_bayar = $_POST['total_bayar'];
     $tanggal = $_POST['tanggal'];

    $sql = "INSERT INTO transaksi (kode_transaksi, kode_barang, nama_barang, harga, jumlah, total_bayar, tanggal) VALUES ('$kode_transaksi', '$kode_barang', '$nama_barang', '$harga', '$jumlah', '$total_bayar', '$tanggal')";
    $result = mysqli_query($db, $sql);
    
    if($result){
        echo "<script>alert('Data transaksi berhasil ditambahkan');</script>";
        header("Location: data-transaksi.php");
    } else {
      echo "<script>alert('Gagal menambahkan data transaksi');</script>";
      header("Location: tambah-transaksi.php");
    }
 }
 ?>