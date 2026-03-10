<?php include 'proses.php'; ?>
<style>
body {
    background-color: #09637E;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0;
}

.dem {
    padding: 60px 50px;
    background-color: #EBF4F6;
    margin-top: 150px;
    border-radius: 15px;
    box-shadow: 0px 4px 8px #053544;
    color: #088395;
}

input[type="text"] {
    padding: 4px;
    border-radius: 10px;
    border: 2px solid #088395;
    width: 60%;
    outline: none;
    transition: 0.3s;
}

input[type="password"] {
    padding: 4px;
    border-radius: 10px;
    border: 2px solid #088395;
    width: 60%;
    outline: none;
    transition: 0.3s;
}

input[type="submit"],
button {
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    background-color: #088395;
    color: white;
    cursor: pointer;
    font-weight: bold;
}

.dem h2 a {
    color: #7AB2B2;
    text-decoration: none;
    font-weight: bold;
    transition: 0.5s;
}
.dem h2 a:hover{
    color: #053544;
    font-weight: bold;
}
</style>
<html>
<head>
    <title>login dan register menggunakan mysql</title>
</head>
<body>
    <div class="dem">
    <h1>daftar</h1>
    <form action="" method="post">
        <label for="">username</label>
        <input type="text" name="user_reg">
        <br>
        <label for="">password</label>
        <input type="text" name="pass_reg">
        <br>
        <br>
        <input type="submit" name="dor" value="register">
    </form>
    <h2>sudah punya akun? balik <a href="index.php">kembali</a></h2>
    </div>
</html>

<!-- adalah pokoknya -->