<!-- <?php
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
function cek_data_new ($data){
    (isset($_GET[$data]) == true) ? {$_GET[$data] == null} ? 0 : $_GET[$data] : 0;
} -->

$angka = 10;

// if ($angka == 10){
//     echo "ini angka 10";
// }else{
//     echo "ini bukan angka 10";
// }

echo ($angka == 10) ? "ini angka 10" : "ini bukan angka 10";

// ternary operator
// ?=output true
// :=output false
?>