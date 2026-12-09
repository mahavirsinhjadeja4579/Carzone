<?php
session_start();
require_once "db.php";

// Login button click
if(isset($_POST['login']))
{
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, mobile, password_hash FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password_hash']))
    {
        $_SESSION['user'] = $user['mobile'];
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit();
    }
    else
    {
        $error = "Invalid Mobile Number or Password";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CarZone Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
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


.login-box{

    width:360px;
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
    margin-bottom:25px;
    color:#333;
}


input{

    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;

}


button{

    width:100%;
    padding:12px;
    margin-top:15px;
    background:#e63946;
    color:white;
    border:none;
    border-radius:8px;
    font-size:17px;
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
    margin-top:20px;
    color:#333;

}


.error{

    color:red;
    margin-bottom:10px;

}


</style>

</head>


<body>


<div class="login-box">


<div class="logo">
Car<span>Zone</span>
</div>


<h2>User Login</h2>


<?php
if(isset($error))
{
    echo "<p class='error'>$error</p>";
}
?>


<form method="POST">


<input type="text" 
name="mobile" 
placeholder="Enter Mobile Number"
maxlength="10"
required>


<input type="password" 
name="password" 
placeholder="Enter Password"
required>


<button type="submit" name="login">
Login
</button>


</form>


<br>


<p>
New User?
<a href="register.php">
Create Account
</a>
</p>


<a class="back" href="index.php">
Back To Home
</a>


</div>


</body>
</html>