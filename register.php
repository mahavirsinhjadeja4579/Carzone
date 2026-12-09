<?php
session_start();
require_once "db.php";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password == $confirm)
    {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,mobile,email,password_hash) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $mobile, $email, $password_hash);

        if($stmt->execute()) {
            $_SESSION['user'] = $mobile;
            header("Location: login.php");
            exit();
        } else {
            $error = ($stmt->errno == 1062) ? "Mobile number already registered" : "Registration failed. Please try again.";
        }
        $stmt->close();
    }
    else
    {
        $error = "Password does not match";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>CarZone Create Account</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}


body{

    height:100vh;
    background:
    linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.7)),
    url("car-bg.jpg");

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

}


.register-box{

    width:380px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 0 20px black;
    text-align:center;

}


.logo{

    font-size:32px;
    font-weight:bold;
    color:#e63946;
    margin-bottom:10px;

}


.logo span{
    color:#222;
}


h2{

    margin-bottom:20px;

}


input{

    width:100%;
    padding:12px;
    margin:8px 0;

    border:1px solid #ccc;
    border-radius:8px;

}


button{

    width:100%;
    padding:12px;

    background:#e63946;
    color:white;

    border:none;
    border-radius:8px;

    font-size:16px;
    cursor:pointer;

}


button:hover{

    background:#b71c1c;

}


a{

    text-decoration:none;
    color:#e63946;

}


.back{

    display:block;
    margin-top:15px;
    color:#333;

}


.error{

    color:red;
    margin-bottom:10px;

}


</style>

</head>


<body>


<div class="register-box">


<div class="logo">
Car<span>Zone</span>
</div>


<h2>Create Account</h2>


<?php

if(isset($error))
{
    echo "<p class='error'>$error</p>";
}

?>


<form method="POST">


<input type="text"
name="name"
placeholder="Enter Full Name"
required>


<input type="text"
name="mobile"
placeholder="Enter Mobile Number"
maxlength="10"
required>


<input type="email"
name="email"
placeholder="Enter Email"
required>


<input type="password"
name="password"
placeholder="Create Password"
required>


<input type="password"
name="confirm"
placeholder="Confirm Password"
required>


<button type="submit" name="register">
Create Account
</button>


</form>


<br>


<p>
Already have account?
<a href="login.php">
Login
</a>
</p>


<a class="back" href="index.php">
← Back To Home
</a>


</div>


</body>
</html>