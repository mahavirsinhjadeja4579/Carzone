<?php
require_once "db.php";

$brand = trim($_GET['brand'] ?? '');
$model = trim($_GET['model'] ?? '');
$price = trim($_GET['price'] ?? '');
$fuel = trim($_GET['fuel'] ?? '');
$transmission = trim($_GET['transmission'] ?? '');
$success = "";
$error = "";

if ($brand === '' || $model === '' || $price === '') {
    $error = "Invalid car selection. Please go back and select a car.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_purchase'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $fuel = trim($_POST['fuel'] ?? '');
    $transmission = trim($_POST['transmission'] ?? '');

    $stmt = $conn->prepare("INSERT INTO car_purchases
        (customer_name, mobile, email, brand, model, price, fuel, transmission)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssssssss", $customer_name, $mobile, $email, $brand, $model, $price, $fuel, $transmission);
        if ($stmt->execute()) {
            $success = "Your car purchase request has been submitted successfully!";
        } else {
            $error = "Could not save your request. Please try again.";
        }
        $stmt->close();
    } else {
        $error = "Database query error.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CarZone - Confirm Purchase</title>
<style>
body{margin:0;font-family:Arial,sans-serif;background:#f5f5f5}
.container{width:90%;max-width:520px;margin:45px auto;background:#fff;padding:28px;border-radius:10px;box-shadow:0 0 10px #ccc}
h2{text-align:center;color:#0d6efd}
input{width:100%;padding:12px;margin:9px 0 15px;box-sizing:border-box;border:1px solid #ccc;border-radius:5px}
button{width:100%;padding:12px;background:#28a745;color:white;border:0;border-radius:5px;font-size:16px;cursor:pointer}
.back{display:block;text-align:center;margin-top:18px;color:#0d6efd;text-decoration:none}
.success{background:#d1e7dd;color:#0f5132;padding:12px;border-radius:5px;text-align:center}
.error{background:#f8d7da;color:#842029;padding:12px;border-radius:5px;text-align:center}
.details{background:#f1f3f5;padding:12px;border-radius:6px;margin:15px 0}
</style>
</head>
<body>
<div class="container">
<h2>Confirm Your Car Purchase</h2>
<?php if($success !== ''): ?>
<p class="success"><?php echo htmlspecialchars($success); ?></p>
<p><b>Car:</b> <?php echo htmlspecialchars($brand . ' ' . $model); ?></p>
<?php elseif($error !== ''): ?>
<p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php else: ?>
<div class="details">
<b>Brand:</b> <?php echo htmlspecialchars($brand); ?><br>
<b>Model:</b> <?php echo htmlspecialchars($model); ?><br>
<b>Price:</b> <?php echo htmlspecialchars($price); ?><br>
<b>Fuel:</b> <?php echo htmlspecialchars($fuel); ?><br>
<b>Transmission:</b> <?php echo htmlspecialchars($transmission); ?>
</div>
<form method="post">
<input type="text" name="customer_name" placeholder="Enter Your Full Name" required>
<input type="tel" name="mobile" placeholder="Enter Mobile Number" pattern="[0-9]{10}" maxlength="10" required>
<input type="email" name="email" placeholder="Enter Email Address" required>
<input type="hidden" name="brand" value="<?php echo htmlspecialchars($brand, ENT_QUOTES); ?>">
<input type="hidden" name="model" value="<?php echo htmlspecialchars($model, ENT_QUOTES); ?>">
<input type="hidden" name="price" value="<?php echo htmlspecialchars($price, ENT_QUOTES); ?>">
<input type="hidden" name="fuel" value="<?php echo htmlspecialchars($fuel, ENT_QUOTES); ?>">
<input type="hidden" name="transmission" value="<?php echo htmlspecialchars($transmission, ENT_QUOTES); ?>">
<button type="submit" name="confirm_purchase">Confirm Buy</button>
</form>
<?php endif; ?>
<a class="back" href="buycar.php">Back to Buy Cars</a>
</div>
</body>
</html>
