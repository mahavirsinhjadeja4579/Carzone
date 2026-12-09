<?php
require_once "db.php";
$contact_message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");
    $stmt = $conn->prepare("INSERT INTO contact_messages (name,mobile,email,message) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $name, $mobile, $email, $message);
    $contact_message = $stmt->execute() ? "Message sent successfully!" : "Could not send message.";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CarZone - Contact Us</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f4f4;
}

/* Header */
.header{
    background:#0d6efd;
    color:#fff;
    text-align:center;
    padding:20px;
    font-size:30px;
    font-weight:bold;
}

/* Contact Form */
.container{
    width:90%;
    max-width:800px;
    margin:30px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,.2);
}

.container h2{
    text-align:center;
    color:#0d6efd;
    margin-bottom:20px;
}

input, textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:16px;
}

textarea{
    resize:none;
    height:120px;
}

button{
    width:100%;
    padding:14px;
    background:#0d6efd;
    color:#fff;
    border:none;
    border-radius:6px;
    font-size:18px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#084298;
}

/* Owner Section */

.owner-title{
    text-align:center;
    margin:40px 0 20px;
    color:#0d6efd;
    font-size:32px;
}

.owner-container{
    width:95%;
    margin:auto;
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin-bottom:40px;
}

.owner-card{
    width:300px;
    background:#fff;
    border-radius:10px;
    text-align:center;
    padding:20px;
    box-shadow:0 0 12px rgba(0,0,0,.15);
    transition:.3s;
}

.owner-card:hover{
    transform:translateY(-8px);
}

.owner-card img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #0d6efd;
}

.owner-card h3{
    margin-top:15px;
    color:#222;
}

.owner-card p{
    margin-top:8px;
    font-size:17px;
    color:#555;
}

/* Back Button */

.back{
    text-align:center;
    margin:30px;
}

.back a{
    text-decoration:none;
    background:#198754;
    color:white;
    padding:12px 30px;
    border-radius:6px;
    font-size:18px;
}

.back a:hover{
    background:#146c43;
}

@media(max-width:900px){

.owner-container{
    flex-direction:column;
    align-items:center;
}

.owner-card{
    width:90%;
}

}
</style>

</head>
<body>

<div class="header">
    CONTACT US
</div>

<div class="container">

<h2>Get In Touch</h2>
<?php if($contact_message !== "") echo "<p style='text-align:center;color:green;'>" . htmlspecialchars($contact_message) . "</p>"; ?>

<form action="" method="post">

<input type="text" name="name" placeholder="Enter Your Name" required>

<input type="tel" name="mobile" placeholder="Enter Mobile Number" required>

<input type="email" name="email" placeholder="Enter Email Address" required>

<textarea name="message" placeholder="Enter Your Message"></textarea>

<button type="submit">Send Message</button>

</form>

</div>

<div class="back">
<a href="index.php">Back to Home</a>
</div>

</body>
</html>