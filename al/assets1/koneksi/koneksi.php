<?php
    $conn = "host=localhost port=5432 dbname=postgres user=postgres password=12345678";
    $koneksi = pg_connect($conn);

    if($koneksi){
        $kon = 'Terkoneksi';
    }else {
         $kon = 'Tidak Terkoneksi';
    }
// echo "$kon";


?>