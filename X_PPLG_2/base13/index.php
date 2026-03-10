<?php include 'proses.php'; 
if(cek_data_get("status") == "imigran"){
    echo "
    <script>
    alert("jangan masuk, anda ilegal");
    </script>
    ";
}
?>
<style>
    body {
    background-color: #09637E;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0;
}

.hai {
    padding: 40px 20px;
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

.hai h2 a {
    color: #7AB2B2;
    text-decoration: none;
    font-weight: bold;
    transition: 0.5s;
}
.hai h2 a:hover{
    color: #053544;
    font-weight: bold;
}
</style>
<?php include 'proses.php'; 
if(cek_data_get("status") == "imigran"){
    echo "
    <script>
    alert('jangan masuk, anda ilegal);
    </script>
    ";
}
?>
<html>
<head>
    <title>login dan register menggunakan mysql</title>
</head>
<body>
    <div class="hai">
        <h1>login</h1>
        <form action="" method="post">
            <label for="">username</label>
            <input type="text" name="user">
            <br>
            <label for="">password</label>
            <input type="password" name="pass">
            <br>
            <br>
            <input type="submit" name="dor" value="login">
        </form>
        <h2>tidak punya akun? buat <a href="register.php">disini</a></h2>
    </div>
</body>
</html>