<?php

function ceke_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == null){
            return "tombol di klik tapi belom di isi kocak"
        }else{
            return($_GET[$data]);
        }
    else{
        return"anda belom ngisi apapon ye";
}
?>
<html>
    <head>
        <title>kalku</title>
    </head>
    <body>
        <h1><?php echo cek_data('angka1'); ?><h/1>
        <hr>
        <form action="" method="get">
            <label>angka pertama</label>
            <input type="text" name="angka1">
            <input type="submit" value="cek angka">
        </form>
    </body>
</html>