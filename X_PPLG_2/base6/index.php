<?php
function best_moment(){;
    echo "berkat dari tuhan";
}
// fungsi nama parameter
function best_of_month($bulan){;
    echo $bulan, " adalah bulan terbaik";
}
function tambah($a, $b){
    echo $a, "+", $b, " = ", ($a+$b);
}
?>
<html>
    <head>
        <title>a</title>
    </head>
    <body>
        <h1><?php best_moment(); ?></h1>
        <h1><?php best_of_month("maret"); ?></h1>
        <h1><?php tambah(5,5) ?></h1>
        <p>hai</p>
    </body>
</html>