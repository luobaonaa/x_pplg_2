<?php
$celcius = $farenheit = $kelvin = $reamur = "";

if (isset($_GET['dor'])) {
    $darderdor = $_GET['dor'];

    if ($darderdor == "hitung_c") {
        $celcius = $_GET['celcius'];
        $farenheit = ($celcius * 9/5) + 32;
        $kelvin = $celcius + 273.15;
        $reamur = 4/5 * $celcius;
    }

    elseif ($darderdor == "hitung_f") {
        $farenheit = $_GET['farenheit'];
        $celcius = ($farenheit - 32) * 5/9;
        $kelvin = $celcius + 273.15;
        $reamur = 4/5 * $celcius;
    }

    elseif ($darderdor == "hitung_k") {
        $kelvin = $_GET['kelvin'];
        $celcius = $kelvin - 273.15;
        $farenheit = ($celcius * 9/5) + 32;
        $reamur = 4/5 * $celcius;
    }

    elseif ($darderdor == "hitung_r") {
        $reamur = $_GET['reamur'];
        $celcius = 5/4 * $reamur;
        $farenheit = ($celcius * 9/5) + 32;
        $kelvin = $celcius + 273.15;
    }
}
?>