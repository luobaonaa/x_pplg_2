<?php
function cek_data($umur){
    //jika isset sudah benar maka kembalikan nilainya lainnya, kembalikan "belum ada umurnya"
    if (isset($_GET[$umur]) == true){
        if ($_GET[$umur] >= 18){
            echo "kamu uda tua... aku bangga padamu";
        }ujihyj879yi97ui9y6iyy
        else{
            echo "kicikici";
        }
    }
    else{
        echo "beloomm ada umur woi";
    }
}
?>
<html>

<head>
    <title>cek umur</title>
</head>

<body>
    <form action="" method="get">
        <label>umur</label>
        <input type="text" name="umur">
        <input type="submit" value="cek umur">
    </form>
    <button>
        <a href="http://localhost/X_PPLG_2/base7/index2.php">pencet ulang</a>
    </button>
    <h1>
        <?php
            cek_data('umur');
            ?>
    </h1>
</body>

</html>