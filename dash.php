
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <style>
        button{
            padding:10px;
            width: 100px;
            margin-left:30px;
            background-color:rgb(251, 114, 139);
            border:none;
            color:white;
            font-size:16px;
            border-radius:6px;
            cursor: pointer;
        }
    </style>
    <?php
    session_start();
    $id = $_SESSION['PID'];
    $n = $_SESSION['PNAME'];
    echo "<center><h1 class='name'>Hello {$_SESSION['PNAME']}</h1></center>";
    if(isset($_POST["logout"])){
        echo "<script>window.open('logout.php','_self')</script>";
    }
    
?>
<form action="" method="post">
    <button name="logout">Logout</button>
</form>
</body>
</html>