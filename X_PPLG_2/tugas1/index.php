<?php include 'kalkulasi.php';  ?>
<html>

<head>
    <title>konversi suhu</title>
</head>

<body>
    <h1>celcius : <?= $celcius ?> <span>°C</span></h1>
    <h1>farenheit : <?= $farenheit ?> <span>°F</span></h1>
    <h1>kelvin : <?= $kelvin ?> <span>°K</span></h1>
    <h1>reamur : <?= $reamur ?> <span>°R</span></h1>
    <form action="" method="get">
        <label>celcius</label>
        <input type="number" name="celcius">
        <button type="submit" name="dor" value="hitung_c">hitung</button>
        <br>
        <label>farenheit</label>
        <input type="number" name="farenheit">
        <button type="submit" name="dor" value="hitung_f">hitung</button>
        <br>
        <label>kelvin</label>
        <input type="number" name="kelvin">
        <button type="submit" name="dor" value="hitung_k">hitung</button>
        <br>
        <label>reamur</label>
        <input type="number" name="reamur">
        <button type="submit" name="dor" value="hitung_r">hitung</button>
    </form>
    <a href="index.php">
        <button>bersihkan</button>
</body>

</html>