<?php
require_once "db.php";
if(isset($_POST['submit']))
{
    $seller_name = $_POST['seller_name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $fuel = $_POST['fuel'];
    $transmission = $_POST['transmission'];
    $km = $_POST['km'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp,"uploads/".$image);

    $stmt = $conn->prepare("INSERT INTO sell_car
    (seller_name,mobile,email,brand,model,year,fuel,transmission,km,price,description,image)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssisssisss", $seller_name,$mobile,$email,$brand,$model,$year,$fuel,$transmission,$km,$price,$description,$image);

    if($stmt->execute())
    {
        echo "<script>alert('Car Added Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Error saving car');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sell Your Car</title>

    <style>

        body{
            background:#f5f5f5;
            font-family:Arial, sans-serif;
        }

        .container{
            width:600px;
            margin:30px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 10px gray;
        }

        h2{
            text-align:center;
            color:#0066cc;
        }

        label{
            font-weight:bold;
        }

        input,
        select,
        textarea{
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:15px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            background:#0066cc;
            color:white;
            border:none;
            font-size:18px;
            cursor:pointer;
            border-radius:5px;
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

<h2>Sell Your Car</h2>

<form method="POST" enctype="multipart/form-data">

<label>Seller Name</label>
<input type="text" name="seller_name" required>

<label>Mobile Number</label>
<input type="text" name="mobile" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Car Brand</label>
<input type="text" name="brand" required>

<label>Car Model</label>
<input type="text" name="model" required>

<label>Manufacturing Year</label>
<input type="number" name="year" required>

<label>Fuel Type</label>

<select name="fuel">
    <option>Petrol</option>
    <option>Diesel</option>
    <option>CNG</option>
    <option>Electric</option>
</select>

<label>Transmission</label>

<select name="transmission">
    <option>Manual</option>
    <option>Automatic</option>
</select>

<label>KM Driven</label>
<input type="number" name="km">

<label>Expected Price</label>
<input type="number" name="price" required>

<label>Description</label>
<textarea name="description" rows="5"></textarea>

<label>Upload Car Image</label>
<input type="file" name="image" required>
<input type="file" name="image" required>
<input type="file" name="image" required>

<button type="submit" name="submit">
    Sell My Car
</button>

<a href="index.php" class="back-btn">
    Back to Home
</a>

</form>

</div>

</body>
</html>