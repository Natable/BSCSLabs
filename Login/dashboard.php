<?php
session_start();


if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Hello <?php echo $_SESSION["username"]; ?>!</h2>
    <p>You have successfully logged in.</p>

    <?php 
    $testHash = "testing";
    echo "this is a hashed password: " . password_hash($testHash, PASSWORD_DEFAULT);
    echo "<br>";
    echo "this is MD5: " . md5($testHash);
    echo "<br>";
    echo "this is SHA1: " . sha1($testHash);
    echo "<br>";
    echo "this is MD5: " . sha1(md5($testHash));
    
    
    ?>
    <br><a href = "logout.php">Logout</a>
</body>
</html>