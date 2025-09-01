<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form">
        <h1>Login</h1>
    <?php
         $con = new mysqli("localhost","root","","person");
        if(isset($_POST["login"])){
            $uname = $_POST["uname"];
            $pass = $_POST["pass"];
            $sql = "select * from info where PEMAIL='$uname' and PPASS='$pass'";
            $sq = $con->query($sql);
            if($ro = mysqli_fetch_row($sq)){
                $id = $ro[0];
                $n = $ro[1];
                session_start();
                $_SESSION['PID'] = $id;
                $_SESSION['PNAME'] = $n;
                echo "<script>alert('Login successfull');document.location = 'dash.php';</script>";
                
            }
            else{
                echo "<script>alert('Login Failed');document.location = 'login.php';</script>";
            }
            

            
        }
    ?>

    <form action="" method="post">
        <label for="">Username</label>
        <input type="email" name="uname" placeholder="Enter username">

        <label for="">Password</label>
        <input type="password" name="pass" placeholder="Enter Password">
        
        <button type="submit" class="reg" name="login">Login</button>
        <div class="login">
            <P>Don't have an account?</P>
            <a class="loginbtn" href="register.php">Register</a>
        </div>
    </form>
    </div>
</body>
</html>