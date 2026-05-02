<?php
$nama_toko = "Raris Store";
function hitung_tharga($harga_barang){
    global $nama_toko;
    echo " Selamat datang di $nama_toko <br>";
    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;

    echo "Harga barang: Rp " . $harga_barang . "<br>";
    echo "Jumlah transaksi: " . $jumlah_transaksi . "<br>";
    echo "------------------------------<br>";

}
hitung_tharga(50000);
hitung_tharga(75000);   
hitung_tharga(100000);
?>