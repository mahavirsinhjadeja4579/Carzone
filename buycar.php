<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Buy Car</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f5f5f5;
}

/* Header */
.header{
    background:#0d6efd;
    color:white;
    padding:15px;
    position:relative;
}

.header h1{
    margin:0;
    text-align:center;
}

/* Back Button */
.back-btn{
    position:absolute;
    left:20px;
    top:50%;
    transform:translateY(-50%);
    background:white;
    color:#0d6efd;
    padding:8px 18px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.back-btn:hover{
    background:#e6e6e6;
}

.brand-container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    padding:30px;
}

.brand{
    background:white;
    padding:20px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 0 10px #ccc;
    transition:.3s;
}

.brand:hover{
    transform:scale(1.05);
}

.brand img{
    width:80px;
    height:80px;
    object-fit:contain;
}

.brand a{
    text-decoration:none;
    color:black;
    font-size:20px;
    font-weight:bold;
}

.car-container{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    padding:20px;
}

.card{
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
    text-align:center;
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}

button{
    background:#28a745;
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#218838;
}

</style>
</head>

<body>

<div class="header">
    <a href="index.php" class="back-btn">Back</a>
    <h1>Buy Your Dream Car</h1>
</div>

<div class="brand-container">

<div class="brand">
<a href="cars.php?brand=Tata">
<img src="logo/tata logo.png"><br>
TATA
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Maruti Suzuki">
<img src="logo/ms logo.jpg"><br>
MARUTI SUZUKI
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Hyundai">
<img src="logo/hyundai logo.jpg"><br>
HYUNDAI
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Mahindra">
<img src="logo/mahindra logo.png"><br>
MAHINDRA
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Toyota">
<img src="logo/toyota logo.jpg"><br>
TOYOTA
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Kia">
<img src="logo/kia logo.png"><br>
KIA
</a>
</div>

<div class="brand">
<a href="cars.php?brand=BMW">
<img src="logo/bmw logo.jpg"><br>
BMW
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Mercedes">
<img src="logo/mercedes logo.jpg"><br>
MERCEDES
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Honda">
<img src="logo/honda logo.jpg"><br>
HONDA
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Ford">
<img src="logo/ford logo.png"><br>
FORD
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Nissan">
<img src="logo/nissan logo.jpg"><br>
NISSAN
</a>
</div>

<div class="brand">
<a href="cars.php?brand=MG">
<img src="logo/mg logo.png"><br>
MG
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Volkswagen">
<img src="logo/volkswagen logo.png"><br>
VOLKSWAGEN
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Land Rover">
<img src="logo/landrover logo.jpg"><br>
LAND ROVER
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Jaguar">
<img src="logo/jaguar logo.png"><br>
JAGUAR
</a>
</div>

<div class="brand">
<a href="cars.php?brand=Volvo">
<img src="logo/volvo logo.png"><br>
VOLVO
</a>
</div>

</div>

</body>
</html>