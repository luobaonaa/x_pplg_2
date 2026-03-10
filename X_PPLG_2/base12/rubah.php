<?php include 'proses.php';
// Mencari sayur yang id nya sama dengan id di URL
$query = "SELECT * FROM sayur WHERE id_sayur=".cek_data("id");
// Memanggil fungsi sql query
$data = mysqli_query(db(), $query);
// Memanggil data dari perintahnya
$x = mysqli_fetch_assoc($data);
// fetch = ambil
// assoc = array dalam array ( assosiatif data )

?>
<link rel="stylesheet" href="style1.css">
<html>

<head>
    <title>Document</title>
</head>

<body>
    <div class="edit-box">
        <h1>Rubah Sayur</h1>
        <p>Pastikan nama sayurnya benar</p>
        <form action="" method="GET">
            <input type="hidden" name="id" value="<?= $x['id_sayur']; ?>">
            <input type="text" name="rubah_sayur" placeholder="<?= $x['nama']; ?>">
            <input type="submit" name="dor" value="Rubah">
        </form>
    </div>
</body>

</html>