<?php
require_once "db.php";
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO service
    (name,mobile,email,brand,model,service_type,service_date,address)
    VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss", $name,$mobile,$email,$brand,$model,$service,$date,$address);

    if($stmt->execute())
    {
        echo "<script>alert('Service Booked Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Error saving service booking');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Car Service</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    margin:0;
}

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:#0d6efd;
}

input,
select,
textarea{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

input[type=submit]{
    background:#0d6efd;
    color:white;
    border:none;
    cursor:pointer;
    font-size:18px;
}

input[type=submit]:hover{
    background:#084298;
}

.back-btn{
    width:100%;
    padding:10px;
    background:#6c757d;
    color:white;
    border:none;
    border-radius:5px;
    font-size:18px;
    cursor:pointer;
    margin-top:10px;
}

  button:hover{
            background:#004999;
        }

        .back-btn{
            display:block;
            width:100%;
            padding:12px;
            margin-top:10px;
            background:#6c757d;
            color:white;
            text-align:center;
            text-decoration:none;
            font-size:18px;
            border-radius:5px;
            box-sizing:border-box;
        }

        .back-btn:hover{
            background:#5a6268;
        }


</style>

</head>

<body>

<div class="container">

<h2>Car Service Booking</h2>

<form method="post">

<label>Name</label>
<input type="text" name="name" required>

<label>Mobile Number</label>
<input type="text" name="mobile" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Car Brand</label>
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

<label>Car Model</label>
<input type="text" name="model" required>

<label>Service Type</label>
<select name="service" required>
<option>General Service</option>
<option>Engine Service</option>
<option>Oil Change</option>
<option>Car Wash</option>
<option>Wheel Alignment</option>
<option>Battery Replacement</option>
<option>AC Service</option>
</select>

<label>Preferred Date</label>
<input type="date" name="date" required>

<label>Address</label>
<textarea name="address" rows="4" required></textarea>

<input type="submit" name="submit" value="Book Service">

</form>

<a href="index.php" class="back-btn">
    Back to Home
</a>

</div>

</body>
</html>