<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>

    <form method="post" action="">
        <h1>Login Page</h1>
        Name : 
        <input type="text" name="name" id="name"><br><br>
        Email : 
        <input type="text" name="email" id="email"><br><br>
        Password : 
        <input type="password" name="password" id="password"><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    
</body>
</html>


<?php

include("database.php");

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];

   $result = $admin->findOne(["name"=>$name,
                                "email"=>$email,
                                "password"=>$password]);
    if($result){
        $_SESSION['name']=$name;
        echo "<script>
            alert('Login Successfull');
            window.location='dashboard.php';
            </script>";
    }
    else{

        echo "<script>
                alert('Invalid Credentials');
              </script>";
    }


}



?>