<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form">
        <h1>Register here...</h1>
    <?php
        $con = new mysqli("localhost","root","","person");
        if(isset($_POST["reg"])){
            $id = $_POST["id"];
            $name = $_POST["name"];
            $email = $_POST["email"];
            $pass = $_POST["pass"];
            $sq = "select * from  info where PEMAIL = '$email'";
            $s = $con->query($sq);
            if($s->num_rows>0){
                echo "<script>alert('Already registered')</script>";
            }
            else{
                $sql = "insert into info(PID,PNAME,PEMAIL,PPASS) values('$id','$name','$email','$pass')";
                if($con->query($sql)){
                    echo "<script>document.location='login.php';</script>"; 
                    exit();
                }
                else
                    echo "<script>alert('Value inserted failed')</script>";
            }
            
        }
    ?>
        
    <form action="" method="post">
        <label for="">Enter ID</label>
        <input type="text" name="id" placeholder="Enter your ID">
        <label for="">Name</label>
        <input type="text" name="name" placeholder="Enter your name">
        <label for="">Email</label>
        <input type="email" name="email" placeholder="Enter your Email">
        <label for="">Password</label>
        <input type="password" name="pass" placeholder="Enter Password">
        <button type="submit" class="reg" name="reg">Register</button>
        <div class="login">
            <P>Already have an account?</P>
            <a href="login.php" class="loginbtn">Login</a>
        </div>
    </form>
    </div>
</body>
</html>