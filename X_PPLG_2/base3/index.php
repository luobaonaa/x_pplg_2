<?php
//  koneksi dari php ke mysql
$data = mysqli_connect(
    "localhost",
    "root",
    "root",
    "pasar"
);

var_dump($data);
?>