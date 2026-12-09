<?php
require_once "db.php";
$message = "";

if(isset($_POST['insurance_submit']))
{
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $insurance = $_POST['insurance'];

    $stmt = $conn->prepare("INSERT INTO insurance_requests (name,mobile,email,brand,model,insurance_type) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $name, $mobile, $email, $brand, $model, $insurance);
    $message = $stmt->execute() ? "Insurance Request Submitted Successfully!" : "Insurance request could not be saved.";
    $stmt->close();
}

if(isset($_POST['loan_submit']))
{
    $name = $_POST['lname'];
    $mobile = $_POST['lmobile'];
    $email = $_POST['lemail'];
    $amount = $_POST['amount'];
    $income = $_POST['income'];
    $tenure = $_POST['tenure'];

    $stmt = $conn->prepare("INSERT INTO loan_requests (name,mobile,email,amount,income,tenure) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $name, $mobile, $email, $amount, $income, $tenure);
    $message = $stmt->execute() ? "Loan Request Submitted Successfully!" : "Loan request could not be saved.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>CarZone - Insurance & Loan</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f2f2f2;
}

.header{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:15px;
    font-size:28px;
}

.container{
    width:90%;
    margin:30px auto;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
}

.box{
    width:47%;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:#0d6efd;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    background:#0d6efd;
    color:white;
    border:none;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#084298;
}

.success{
    width:90%;
    margin:20px auto;
    background:#d1e7dd;
    color:#0f5132;
    padding:12px;
    border-radius:5px;
    text-align:center;
}

.back{
    text-align:center;
    margin-bottom:30px;
}

.back a{
    text-decoration:none;
    background:red;
    color:white;
    padding:10px 25px;
    border-radius:5px;
    font-size:18px;
}

.back a:hover{
    background:darkred;
}

</style>

</head>

<body>

<div class="header">
CarZone - Insurance & Loan
</div>

<?php
if($message!="")
{
    echo "<div class='success'>$message</div>";
}
?>

<div class="container">

<div class="box">

<h2>Car Insurance</h2>

<form method="post">

<input type="text" name="name" placeholder="Full Name" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<input type="email" name="email" placeholder="Email Address" required>

<select name="brand" required>
<option>Tata</option>
<option>Maruti Suzuki</option>
<option>Hyundai</option>
<option>Mahindra</option>
<option>Toyota</option>
<option>Kia</option>
<option>BMW</option>
<option>Mercedes</option>
<option>Honda</option>
<option>Ford</option>
<option>Nissan</option>
<option>MG</option>
<option>Volkswagen</option>
<option>Land Rover</option>
<option>Jaguar</option>
<option>Volvo</option>

</select>

<input type="text" name="model" placeholder="Car Model" required>

<select name="insurance" required>
<option>Select Insurance Type</option>
<option>Third Party</option>
<option>Comprehensive</option>
<option>Zero Depreciation</option>
</select>

<button type="submit" name="insurance_submit">
Apply Insurance
</button>

</form>

</div>

<div class="box">

<h2>Car Loan</h2>

<form method="post">

<input type="text" name="lname" placeholder="Full Name" required>

<input type="text" name="lmobile" placeholder="Mobile Number" required>

<input type="email" name="lemail" placeholder="Email Address" required>

<input type="number" name="amount" placeholder="Loan Amount" required>

<input type="number" name="income" placeholder="Monthly Income" required>

<select name="tenure" required>
<option>Select Loan Tenure</option>
<option>1 Year</option>
<option>3 Years</option>
<option>5 Years</option>
<option>7 Years</option>
</select>

<button type="submit" name="loan_submit">
Apply Loan
</button>

</form>

</div>

</div>

<div class="back">
<a href="index.php">Back to Home</a>
</div>

</body>
</html>