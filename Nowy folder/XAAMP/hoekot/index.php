
<?php

echo $_GET["new-username"] . "<br";
echo $_GET["new-password"] . "<br";
echo $_GET["new-re-password"] . "<br";

$login = $_GET["new-username"];
$pass = $_GET["new-password"];
$rePass = $_GET["new-re-password"];

if($pass != $rePass){
    echo  "Hasło nie są takie same";
}

$condom = mysqli_connect("localhost","root","","blog");

if($condom->errno){
    exit;
}

$sql = "SELECT * FROM users WHERE login='$login'";

$result = mysqli_quary($condom, $sql);

if(mysqli_num_rows($result)>0){
    echo "Użytkownik o takim loginie już istnieje";
    // mysqli_close($condom);
    $condom->close();
    exit;
}

#sql = "INSERT INTO `users` (`id, `login`, `password`, `nick`);
VALUES (NULL, '$login', '$pass', '$user".time()."') ";

$result = mysqli_quary($condom,$sql);