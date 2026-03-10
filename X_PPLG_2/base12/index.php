<?php include 'proses.php' ?>
<link rel="stylesheet" href="style.css">
<html>
    <head>
        <title>CRUD Function</title>
    </head>
    <body>
        <div class="balok">
            <h1>Tambah sayur</h1>
            <form action="" method="GET">
                <label>Sayur</label>
                <input type="text" name="sayur">
                <input type="submit" name="dor" value="Tambah">
            </form>
            <a href="index.php">
                <button>Refresh</button>
            </a>
        </div>
        <hr>
        <div class="daftar">
            <h1>Daftar Sayur</h1>
            <table border=1>
                <tr>
                    <th>No</th>
                    <th>Nama Sayur</th>
                    <th colspan="2">Aksi</th>
                </tr>
                <?php 
            $num = 1;
            foreach(tampil() as $data){
                ?>
                <tr>
                    <td><?= $num; ?></td>
                    <td><?= $data['nama']; ?></td>
                    <td><a href="hapus.php?id=<?= $data['id_sayur']; ?>">Hapus</a></td>
                    <td><a href="rubah.php?id=<?= $data['id_sayur']; ?>">Rubah</a></td>
                </tr>
                <?php
                $num++;
            }
            ?>
            </table>
        </div>
    </body>
</html>