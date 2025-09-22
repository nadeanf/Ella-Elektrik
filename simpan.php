<?php
$koneksi = new mysqli("localhost", "root", "", "ella_elektrik", 3380);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$nama_produk = $_POST['nama_produk'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$garansi = isset($_POST['garansi']) ? implode(", ", $_POST['garansi']) : "";
$deskripsi = $_POST['deskripsi'];
$metode_pembayaran = "Cash"; // fixed cash

$sql = "INSERT INTO produk (nama_produk, kategori, harga, stok, garansi, deskripsi, metode_pembayaran)
        VALUES ('$nama_produk','$kategori','$harga','$stok','$garansi','$deskripsi','$metode_pembayaran')";

if ($koneksi->query($sql) === TRUE) {
    echo "Data produk berhasil disimpan!";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>
