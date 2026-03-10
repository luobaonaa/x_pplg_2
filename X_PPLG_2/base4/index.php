<?php
// looping dor using list

$sayur = ["jagung", "asem", "melinju", "labu siam"];

echo $sayur[0];
echo "<br>";
echo $sayur[1];
echo "<br>";
echo $sayur[2];
echo "<br>";
echo $sayur[3];
echo "<br>";

for($a = 0; $a <= 3; $a++){
    echo $a;
}

// foreach(target as alias)
foreach($sayur as $a){
    echo $a;
    echo "br";
}
?>