<?php
// super global variable
// &_GET['nama input'] = ambil data get
// &_POST['nama input'] = ambil data post

$umur = 17;
if ($umur < 18){
    echo "tidak dapat ktp wlek";
}else{
    echo "dapet ktp yey";
}
// shorthand if else
$ya = ($umur < 18) ? "t idak dapat ktp" : "dapat ktp"
echo $ya;
?>