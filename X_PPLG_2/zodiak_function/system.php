<?php
function cek_data($data){
    if(isset($_GET[$data]) == TRUE){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}
$cek_bulan = cek_data("bulan");
$cek_tanggal = cek_data("tgl");
if($cek_data == 1){
    if($cek_tanggal >= 20 && $cek_tanggal <=31){
        $zodiak = aquarius;
    }elseif($cek_tanggal >= 19 && $cek_tanggal <=28){
        $zodiak = pisaces;
    }
}elseif($cek_bulan == 2)

