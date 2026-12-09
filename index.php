<?php
$pageTitle = "CarZone - Find Your Dream Car";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        .hero{
            position: relative;
            height:100vh;
            background:
            linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.65)),
            url("maj.png") no-repeat center center;
            background-size:cover;
            display:flex;
            flex-direction:column;
            padding:30px 8%;
        }

        header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:10px 0;
        }

        .logo{
            font-size:24px;
            font-weight:bold;
            color:#fff;
            text-transform:uppercase;
            letter-spacing:1px;
            display:flex;
            align-items:center;
            gap:12px;
        }

        .logo span{
            color:#ff3333;
        }

        .logo img{
            width:100px;
            height:100px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid white;
        }

        nav ul{
            display:flex;
            list-style:none;
            gap:25px;
        }

        nav ul li a{
            color:#ddd;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
            text-transform:uppercase;
            transition:.3s;
        }

        nav ul li a:hover,
        nav ul li a.active{
            color:#ff3333;
        }

        .hero-content{
            flex:1;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            color:#fff;
            text-align:center;
        }

        .hero-content h1{
            font-size:55px;
            font-weight:900;
            line-height:1.1;
            text-transform:uppercase;
            margin-bottom:20px;
            white-space:nowrap;
            text-align:center;
        }

        .hero-content h1 span{
            color:#ff3333;
        }

        .hero-content p{
            font-size:22px;
            color:#eee;
            margin-bottom:30px;
        }

        .cta-buttons{
            display:flex;
            gap:30px;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:13px 30px;
            text-decoration:none;
            border-radius:5px;
            font-weight:bold;
            transition:.3s;
        }

        .btn-primary{
            background:#ff3333;
            color:#fff;
        }

        .btn-primary:hover{
            background:#d10000;
        }

        .btn-secondary{
            border:2px solid white;
            color:white;
        }

        .btn-secondary:hover{
            background:white;
            color:black;
        }

        .services-section{
            margin-top:0;
            padding:70px 5%;
            text-align:center;
            background:#fff;
        }

        .services-section h2{
            font-size:30px;
            margin-bottom:45px;
            text-transform:uppercase;
        }

        .services-grid{
            display:grid;
            grid-template-columns:repeat(6,1fr);
            gap:30px;
        }

        .service-card{
           background:#fff;
           padding:15px 10px;
           border-radius:10px;
           box-shadow:0 5px 10px rgba(0,0,0,.08);
           transition:.3s;
        }

        .service-card:hover{
            transform:translateY(-8px);
        }

       .icon-wrapper{
          width:45px;
          height:45px;
		  font-size:16px;
          background:#ff3333;
          color:white;
          border-radius:70%;
          display:flex;
          justify-content:center;
          align-items:center;
          margin:auto auto 12px;
          font-size:18px;
       }

        .service-card:nth-child(even) .icon-wrapper{
            background:#222;
        }

        .service-card h3{
            margin-bottom:8px;
			font-size:16px
        }

        .service-card p{
            font-size:13px;
			color:#666;
            line-height:1.5;
        }
            
        @media(max-width:768px){

        .services-grid{
          grid-template-columns:repeat(3,1fr);
        }

        header{
          flex-direction:column;
          gap:30px;
        }

        nav ul{
          flex-wrap:wrap;
          justify-content:center;
        }

       .hero-content{
            flex:1;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            color:#fff;
            text-align:center;
        }

       .cta-buttons{
          justify-content:center;
          flex-wrap:wrap;
       }

       .hero-content h1{
         font-size:40px;
       }
}
    </style>
</head>

<body>

<section class="hero">

<header>

<div class="logo">
    <img src="carzonelogo.jpeg" alt="CarZone Logo">
</div>

<nav>
<ul>
<li><a href="index.php" class="active">Home</a></li>
<li><a href="buycar.php">Buy Car</a></li>
<li><a href="sellcar.php">Sell Your Car</a></li>
<li><a href="service.php">Service</a></li>
<li><a href="insurance.php">Insurance & Loan</a></li>
<li><a href="contact.php">Contact Us</a></li>
<li><a href="login.php">Login</a></li>

</ul>
</nav>

</header>

<div class="hero-content">

<h1>Find Your <span>Dream Car</span></h1>

<p>Buy, Sell & Service Cars at One Place</p>


</div>

</section>

<section class="services-section">

<h2>Our Services</h2>

<div class="services-grid">

<?php
$services = [
    ["fa-car","Buy Car","Find the best car from a wide range of options."],
    ["fa-tags","Sell Your Car","Sell your used car quickly at the best market price."],
    ["fa-wrench","Car Service","Professional servicing by trusted mechanics."],
    ["fa-shield-halved","Insurance & Loan","Easy finance and insurance for every customer."],
    ["fa-phone","Contact Us","We're available 24×7 to help you with your needs."],
    ["fa-right-to-bracket", "Login", "Sign in securely to access your CarZone account."]
];

foreach($services as $service){
?>
<div class="service-card">
    <div class="icon-wrapper">
        <i class="fa-solid <?php echo $service[0]; ?>"></i>
    </div>
    <h3><?php echo $service[1]; ?></h3>
    <p><?php echo $service[2]; ?></p>
</div>
<?php } ?>

</div>

</section>

</body>
</html>