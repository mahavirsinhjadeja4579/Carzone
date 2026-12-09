<?php
require_once "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);


$brand = isset($_GET['brand']) ? $_GET['brand'] : "";

$cars = [

"Tata" => [

["Punch","₹6.20 Lakh","Petrol","Manual","tata/tatapunch.jpg"],
["Nexon","₹8.00 Lakh","Petrol","Manual","tata/tatanexon.jpg"],
["Harrier","₹15.00 Lakh","Diesel","Manual","tata/tataharrier.jpg"],
["Safari","₹16.50 Lakh","Diesel","Manual","tata/tatasafari.jpg"],
["Altroz","₹6.80 Lakh","Petrol","Manual","tata/tataaltroz.jpg"],
["Tiago","₹5.70 Lakh","Petrol","Manual","tata/tatatiago.jpg"],
["Tigor","₹6.40 Lakh","Petrol","Manual","tata/tatatigor.jpg"],
["Curvv","₹10.00 Lakh","Petrol","Automatic","tata/tatacurvv.jpg"],
["Punch EV","₹11.00 Lakh","Electric","Automatic","tata/tatapunchev.jpg"],
["Nexon EV","₹12.50 Lakh","Electric","Automatic","tata/tatanexonev.jpg"]

],

"Maruti Suzuki" => [

["Swift","₹6.50 Lakh","Petrol","Manual","ms/marutiswift.jpg"],
["Baleno","₹6.80 Lakh","Petrol","Manual","ms/marutibaleno.jpg"],
["Brezza","₹8.70 Lakh","Petrol","Manual","ms/marutibrezza.jpg"],
["Fronx","₹7.50 Lakh","Petrol","Manual","ms/marutifronx.jpg"],
["Grand Vitara","₹11.00 Lakh","Petrol","Automatic","ms/marutigrandvitara.jpg"],
["Dzire","₹6.90 Lakh","Petrol","Manual","ms/marutidzire.jpg"],
["Ertiga","₹8.90 Lakh","Petrol","Manual","ms/marutiertiga.jpg"],
["XL6","₹11.50 Lakh","Petrol","Automatic","ms/marutixl6.jpg"],
["Jimny","₹12.80 Lakh","Petrol","Manual","ms/marutijimny.jpg"],
["Celerio","₹5.80 Lakh","Petrol","Manual","ms/maruticelerio.jpg"]

],

"Hyundai" => [

["Creta","₹11.00 Lakh","Petrol","Manual","hyundai/creta.jpg"],
["Venue","₹7.90 Lakh","Petrol","Manual","hyundai/venue.jpg"],
["Verna","₹11.00 Lakh","Petrol","Automatic","hyundai/verna.jpg"],
["i20","₹7.00 Lakh","Petrol","Manual","hyundai/i20.jpg"],
["Exter","₹6.20 Lakh","Petrol","Manual","hyundai/exter.jpg"],
["Aura","₹6.60 Lakh","Petrol","Manual","hyundai/aura.jpg"],
["Alcazar","₹15.00 Lakh","Diesel","Automatic","hyundai/alcazar.jpg"],
["Tucson","₹29.00 Lakh","Diesel","Automatic","hyundai/tucson.jpg"],
["IONIQ 5","₹46.00 Lakh","Electric","Automatic","hyundai/ioniq5.jpg"],
["Grand i10 Nios","₹5.90 Lakh","Petrol","Manual","hyundai/grandi10.jpg"]

],

"Mahindra" => [

["Thar","₹11.50 Lakh","Diesel","Manual","mahindra/thar.jpg"],
["Scorpio N","₹13.99 Lakh","Diesel","Manual","mahindra/scorpion.jpg"],
["XUV700","₹14.50 Lakh","Diesel","Automatic","mahindra/xuv700.jpg"],
["Bolero","₹9.80 Lakh","Diesel","Manual","mahindra/bolero.jpg"],
["Bolero Neo","₹10.20 Lakh","Diesel","Manual","mahindra/boleroneo.jpg"],
["XUV 3XO","₹8.00 Lakh","Petrol","Manual","mahindra/xuv3xo.jpg"],
["Thar Roxx","₹13.50 Lakh","Diesel","Automatic","mahindra/tharroxx.jpg"],
["BE 6","₹18.00 Lakh","Electric","Automatic","mahindra/be6.jpg"],
["XEV 9e","₹21.00 Lakh","Electric","Automatic","mahindra/xev9e.jpg"],
["Scorpio Classic","₹13.00 Lakh","Diesel","Manual","mahindra/scorpioclassic.jpg"]

],


"Toyota" => [

["Innova Crysta","₹19.99 Lakh","Diesel","Manual","toyota/innova.jpg"],
["Innova Hycross","₹19.50 Lakh","Hybrid","Automatic","toyota/hycross.jpg"],
["Fortuner","₹35.50 Lakh","Diesel","Automatic","toyota/fortuner.jpg"],
["Urban Cruiser Hyryder","₹11.20 Lakh","Hybrid","Manual","toyota/hyryder.jpg"],
["Glanza","₹6.90 Lakh","Petrol","Manual","toyota/glanza.jpg"],
["Rumion","₹10.50 Lakh","Petrol","Manual","toyota/rumion.jpg"],
["Camry","₹48.00 Lakh","Hybrid","Automatic","toyota/camry.jpg"],
["Hilux","₹30.50 Lakh","Diesel","Manual","toyota/hilux.jpg"],
["Vellfire","₹1.22 Crore","Hybrid","Automatic","toyota/vellfire.jpg"],
["Land Cruiser 300","₹2.31 Crore","Diesel","Automatic","toyota/landcruiser.jpg"]

],

"Kia" => [

["Sonet","₹8.00 Lakh","Petrol","Manual","kia/sonet.jpg"],
["Seltos","₹11.20 Lakh","Petrol","Manual","kia/seltos.jpg"],
["Carens","₹11.50 Lakh","Petrol","Manual","kia/carens.jpg"],
["Syros","₹9.00 Lakh","Petrol","Automatic","kia/syros.jpg"],
["Carnival","₹63.00 Lakh","Diesel","Automatic","kia/carnival.jpg"],
["EV6","₹60.00 Lakh","Electric","Automatic","kia/ev6.jpg"],
["EV9","₹90.00 Lakh","Electric","Automatic","kia/ev9.jpg"],
["Carens Clavis","₹12.00 Lakh","Petrol","Automatic","kia/clavis.jpg"],
["Seltos X-Line","₹20.50 Lakh","Petrol","Automatic","kia/xline.jpg"],
["Sonet X-Line","₹14.50 Lakh","Petrol","Automatic","kia/sonetxline.jpg"]

],

"BMW" => [

["2 Series","₹43.90 Lakh","Petrol","Automatic","bmw/2series.jpg"],
["3 Series","₹74.90 Lakh","Petrol","Automatic","bmw/3series.jpg"],
["5 Series","₹72.90 Lakh","Petrol","Automatic","bmw/5series.jpg"],
["7 Series","₹1.84 Crore","Petrol","Automatic","bmw/7series.jpg"],
["X1","₹50.80 Lakh","Petrol","Automatic","bmw/x1.jpg"],
["X3","₹75.80 Lakh","Diesel","Automatic","bmw/x3.jpg"],
["X5","₹97.80 Lakh","Diesel","Automatic","bmw/x5.jpg"],
["X7","₹1.30 Crore","Diesel","Automatic","bmw/x7.jpg"],
["i4","₹72.50 Lakh","Electric","Automatic","bmw/i4.jpg"],
["iX","₹1.40 Crore","Electric","Automatic","bmw/ix.jpg"]

],

"Mercedes" => [

["A-Class","₹46.00 Lakh","Petrol","Automatic","mercedes/aclass.jpg"],
["C-Class","₹59.40 Lakh","Petrol","Automatic","mercedes/cclass.jpg"],
["E-Class","₹78.50 Lakh","Petrol","Automatic","mercedes/eclass.jpg"],
["S-Class","₹1.79 Crore","Petrol","Automatic","mercedes/sclass.jpg"],
["GLA","₹51.00 Lakh","Petrol","Automatic","mercedes/gla.jpg"],
["GLC","₹76.80 Lakh","Petrol","Automatic","mercedes/glc.jpg"],
["GLE","₹99.00 Lakh","Diesel","Automatic","mercedes/gle.jpg"],
["GLS","₹1.34 Crore","Diesel","Automatic","mercedes/gls.jpg"],
["EQE SUV","₹1.39 Crore","Electric","Automatic","mercedes/eqe.jpg"],
["EQS","₹1.63 Crore","Electric","Automatic","mercedes/eqs.jpg"]

],

"Honda" => [

["City","₹12.50 Lakh","Petrol","Manual","honda/city.jpg"],
["Amaze","₹8.20 Lakh","Petrol","Manual","honda/amaze.jpg"],
["Elevate","₹11.50 Lakh","Petrol","Manual","honda/elevate.jpg"],
["City Hybrid","₹20.80 Lakh","Hybrid","Automatic","honda/cityhybrid.jpg"],
["WR-V","₹9.50 Lakh","Petrol","Manual","honda/wrv.jpg"],
["Jazz","₹8.10 Lakh","Petrol","Manual","honda/jazz.jpg"],
["Brio","₹5.50 Lakh","Petrol","Manual","honda/brio.jpg"],
["Civic","₹18.00 Lakh","Petrol","Automatic","honda/civic.jpg"],
["CR-V","₹30.00 Lakh","Petrol","Automatic","honda/crv.jpg"],
["Accord","₹45.00 Lakh","Hybrid","Automatic","honda/accord.jpg"]

],

"Ford" => [

["EcoSport","₹8.50 Lakh","Petrol","Manual","ford/ecosport.jpg"],
["Endeavour","₹38.00 Lakh","Diesel","Automatic","ford/endeavour.jpg"],
["Figo","₹6.00 Lakh","Petrol","Manual","ford/figo.jpg"],
["Aspire","₹7.00 Lakh","Petrol","Manual","ford/aspire.jpg"],
["Freestyle","₹7.80 Lakh","Petrol","Manual","ford/freestyle.jpg"],
["Mustang","₹75.00 Lakh","Petrol","Automatic","ford/mustang.jpg"],
["Ranger","₹40.00 Lakh","Diesel","Automatic","ford/ranger.jpg"],
["Everest","₹45.00 Lakh","Diesel","Automatic","ford/everest.jpg"],
["Bronco","₹55.00 Lakh","Petrol","Automatic","ford/bronco.jpg"],
["Territory","₹28.00 Lakh","Petrol","Automatic","ford/territory.jpg"]

],

"Nissan" => [

["Magnite","₹6.50 Lakh","Petrol","Manual","nissan/magnite.jpg"],
["X-Trail","₹40.00 Lakh","Petrol","Automatic","nissan/xtrail.jpg"],
["Kicks","₹10.00 Lakh","Petrol","Manual","nissan/kicks.jpg"],
["Sunny","₹8.00 Lakh","Petrol","Manual","nissan/sunny.jpg"],
["Micra","₹6.00 Lakh","Petrol","Manual","nissan/micra.jpg"],
["Terrano","₹10.50 Lakh","Diesel","Manual","nissan/terrano.jpg"],
["GT-R","₹2.12 Crore","Petrol","Automatic","nissan/gtr.jpg"],
["Leaf","₹30.00 Lakh","Electric","Automatic","nissan/leaf.jpg"],
["Patrol","₹80.00 Lakh","Petrol","Automatic","nissan/patrol.jpg"],
["Juke","₹25.00 Lakh","Petrol","Automatic","nissan/juke.jpg"]

],

"MG" => [

["Comet EV","₹7.50 Lakh","Electric","Automatic","mg/cometev.jpg"],
["Astor","₹10.00 Lakh","Petrol","Manual","mg/astor.jpg"],
["Hector","₹14.00 Lakh","Petrol","Manual","mg/hector.jpg"],
["Hector Plus","₹18.00 Lakh","Diesel","Manual","mg/hectorplus.jpg"],
["Gloster","₹39.00 Lakh","Diesel","Automatic","mg/gloster.jpg"],
["ZS EV","₹18.98 Lakh","Electric","Automatic","mg/zsev.jpg"],
["Windsor EV","₹14.00 Lakh","Electric","Automatic","mg/windsor.jpg"],
["Cyberster","₹75.00 Lakh","Electric","Automatic","mg/cyberster.jpg"],
["M9","₹70.00 Lakh","Electric","Automatic","mg/m9.jpg"],
["MG 4 EV","₹30.00 Lakh","Electric","Automatic","mg/mg4ev.jpg"]

],

"Volkswagen" => [

["Virtus","₹11.50 Lakh","Petrol","Manual","volkswagen/virtus.jpg"],
["Taigun","₹11.80 Lakh","Petrol","Manual","volkswagen/taigun.jpg"],
["Polo","₹8.50 Lakh","Petrol","Manual","volkswagen/polo.jpg"],
["Vento","₹10.20 Lakh","Petrol","Manual","volkswagen/vento.jpg"],
["Tiguan","₹38.00 Lakh","Petrol","Automatic","volkswagen/tiguan.jpg"],
["Passat","₹32.00 Lakh","Diesel","Automatic","volkswagen/passat.jpg"],
["Jetta","₹18.00 Lakh","Petrol","Manual","volkswagen/jetta.jpg"],
["Ameo","₹7.50 Lakh","Petrol","Manual","volkswagen/ameo.jpg"],
["Golf GTI","₹45.00 Lakh","Petrol","Automatic","volkswagen/golfgti.jpg"],
["ID.4","₹55.00 Lakh","Electric","Automatic","volkswagen/id4.jpg"]

],

"Land Rover" => [

["Defender 90","₹1.05 Crore","Diesel","Automatic","landrover/defender90.jpg"],
["Defender 110","₹1.20 Crore","Diesel","Automatic","landrover/defender110.jpg"],
["Range Rover Evoque","₹69.50 Lakh","Petrol","Automatic","landrover/evoque.jpg"],
["Range Rover Velar","₹94.00 Lakh","Petrol","Automatic","landrover/velar.jpg"],
["Range Rover Sport","₹1.45 Crore","Petrol","Automatic","landrover/sport.jpg"],
["Range Rover","₹2.40 Crore","Petrol","Automatic","landrover/rangerover.jpg"],
["Discovery Sport","₹68.00 Lakh","Diesel","Automatic","landrover/discoverysport.jpg"],
["Discovery","₹1.35 Crore","Diesel","Automatic","landrover/discovery.jpg"],
["Defender OCTA","₹2.50 Crore","Petrol","Automatic","landrover/octa.jpg"],
["Range Rover SV","₹4.50 Crore","Petrol","Automatic","landrover/sv.jpg"]

],

"Jaguar" => [

["XE","₹48.00 Lakh","Petrol","Automatic","jaguar/xe.jpg"],
["XF","₹72.00 Lakh","Petrol","Automatic","jaguar/xf.jpg"],
["F-Pace","₹80.00 Lakh","Petrol","Automatic","jaguar/fpace.jpg"],
["E-Pace","₹65.00 Lakh","Petrol","Automatic","jaguar/epace.jpg"],
["I-Pace","₹1.20 Crore","Electric","Automatic","jaguar/ipace.jpg"],
["F-Type","₹1.00 Crore","Petrol","Automatic","jaguar/ftype.jpg"],
["XJ","₹1.10 Crore","Petrol","Automatic","jaguar/xj.jpg"],
["XJL","₹1.20 Crore","Petrol","Automatic","jaguar/xjl.jpg"],
["XK","₹95.00 Lakh","Petrol","Automatic","jaguar/xk.jpg"],
["C-X75","₹5.00 Crore","Hybrid","Automatic","jaguar/cx75.jpg"]

],

"Volvo" => [

["XC40","₹46.00 Lakh","Petrol","Automatic","volvo/xc40.jpg"],
["XC60","₹69.90 Lakh","Petrol","Automatic","volvo/xc60.jpg"],
["XC90","₹1.10 Crore","Hybrid","Automatic","volvo/xc90.jpg"],
["EX30","₹50.00 Lakh","Electric","Automatic","volvo/ex30.jpg"],
["EX40","₹57.00 Lakh","Electric","Automatic","volvo/ex40.jpg"],
["EC40","₹62.00 Lakh","Electric","Automatic","volvo/ec40.jpg"],
["S60","₹48.00 Lakh","Petrol","Automatic","volvo/s60.jpg"],
["S90","₹68.00 Lakh","Hybrid","Automatic","volvo/s90.jpg"],
["V60 Cross Country","₹48.00 Lakh","Petrol","Automatic","volvo/v60.jpg"],
["C40 Recharge","₹63.00 Lakh","Electric","Automatic","volvo/c40.jpg"]

]

];

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $brand; ?> Cars</title>

<style>

body{
margin:0;
font-family:Arial,sans-serif;
background:#f5f5f5;
}

h1{
background:#0d6efd;
color:white;
text-align:center;
padding:15px;
margin:0;
}

.back{
margin:20px;
}

.back a{
background:#dc3545;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
}

.back a:hover{
background:#bb2d3b;
}

.car-container{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
padding:20px;
}

.card{
background:white;
border-radius:10px;
box-shadow:0 0 10px #ccc;
overflow:hidden;
text-align:center;
transition:.3s;
}

.card:hover{
transform:scale(1.03);
}

.card img{
width:100%;
height:220px;
object-fit:cover;
}

.card h2{
margin:10px 0;
}

.card p{
margin:6px;
font-size:16px;
}

button{
background:#28a745;
color:white;
border:none;
padding:10px 20px;
margin:15px;
border-radius:5px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#218838;
}

</style>

</head>
<body>

<h1><?php echo $brand; ?> Cars</h1>

<div class="back">
<a href="buycar.php">⬅ Back</a>
</div>

<div class="car-container">

<?php

if(isset($cars[$brand]))
{

foreach($cars[$brand] as $car)
{

?>

<div class="card">

<img src="<?php echo $car[4]; ?>">

<h2><?php echo $car[0]; ?></h2>

<p><b>Price :</b> <?php echo $car[1]; ?></p>

<p><b>Fuel :</b> <?php echo $car[2]; ?></p>

<p><b>Transmission :</b> <?php echo $car[3]; ?></p>

<form method="get" action="purchase.php">
<input type="hidden" name="brand" value="<?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="model" value="<?php echo htmlspecialchars($car[0], ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="price" value="<?php echo htmlspecialchars($car[1], ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="fuel" value="<?php echo htmlspecialchars($car[2], ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="transmission" value="<?php echo htmlspecialchars($car[3], ENT_QUOTES, 'UTF-8'); ?>">
<button type="submit">Buy Now</button>
</form>

</div>

<?php

}

}
else
{

echo "<h2 style='text-align:center;'>No Cars Found</h2>";

}

?>

</div>

</body>
</html>
