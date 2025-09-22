<?php
include "Form.php";

$form = new Form("simpan.php", "post");
$form->addText("nama_produk", "Nama Produk");
$form->addSelect("kategori", [
    "lampu" => "Lampu",
    "kipas" => "Kipas Angin",
    "magic com" => "Magic Com",
    "blender" => "Blender",
    "setrika" => "Setrika",
    "mixer" => "Mixer",
    "raket nyamuk" => "Raket Nyamuk",
    "kalkulator" => "Kalkulator",
    "antena" => "Antena",
    "Remote tv" => "Remote TV",
    "stb" => "STB",
    "speaker" => "Speaker",
    "jam dinding" => "Jam Dinding",
    "kabel" => "Kabel",
    "saklar" => "Saklar",
    "stop kontak" => "Stop kontak",
    "lainnya" => "Lainnya"
]);
$form->addText("harga", "Harga (Rp)");
$form->addText("stok", "Jumlah Stok");
$form->addCheckbox("garansi", [
    "1 Tahun" => "Garansi 1 Tahun",
]);
$form->addTextarea("deskripsi", "Deskripsi Produk");
// metode pembayaran fixed cash
$form->addRadio("Metode Pembayaran", ["Cash" => "Cash"]);
$form->addSubmit("Simpan Data");

echo $form->getForm();
?>
