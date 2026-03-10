<?php include 'system.php'
<html>
    <head>
        <title>zodiak</title>
    </head>
    <body>
    // <!-- zodiak  -->
    // <!-- aries= 21 maret - 17 april -->
    // <!-- taurus= 20 april - 20 mei -->
    // <!-- gemini= 21 mei - 20 juni -->
    // <!-- cancer= 21 juni - 22 juli -->
    // <!-- libra= 23 september - 22 oktober -->
    // <!-- scorpio= 23 oktober - 21 november -->
    // <!-- sagitarius= 22 november - 21 desember -->
    // <!-- capricon= 22 desember - 19 januari -->
    // <!-- aquarius= 20 januari - 18 februari -->
    // <!-- pisces= 19 febuari - 20 maret -->
        <h1>cek zodiak berdasarkan tanggal dan bulan</h1>
        <h1>zodiak <?= cek_zodiak(""); ?></h1>
        <form action="" method="get">
            <label>bulan</label>
            <select name="bulan">
                <option value="1">Januari</option>
                <option value="2">Februari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">may</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            <br>
            <label>tanggal</label>
            <input type="number" name="tgl">
            <input type="submit" value="cek_zodiak">
        </form>
        <a href="index.php">
            <button>refresh</button>
    </body>
</html>