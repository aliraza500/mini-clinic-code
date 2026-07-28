<?php

include 'connect.php';

// Agar composer error de toh is line ko comment (//) kar sakte hain
require "vendor/autoload.php";

if(!isset($_SESSION['uid'])){
    header('Location: index.php');
}

// ID nikalna
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// FIX: Is query mein se opd.status hata diya hai kyunki woh table mein nahi hai
$query = "SELECT opd.id, doctors.name, doctors.speciality, doctors.fee, 
                 opd.patient, opd.father, opd.token_no, opd.date, 
                 opd.total_opd 
          FROM `opd` 
          INNER JOIN doctors ON doctors.doctorid = opd.doctorid 
          WHERE opd.id = '$id'";

$result = mysqli_query($conn, $query);

// Agar query khuda-na-khwasta fail ho toh error screen par dikhega
if(!$result){
    die("Database Query Failed: " . mysqli_error($conn));
}

$slipData = mysqli_fetch_array($result);

// Agar ID galat ho ya data na mile
if(!$slipData){
    die("<div style='color:red; text-align:center; margin-top:20px'>
    <h3> Error: Token ID ($id) Ka Koi Data Nahi Mila!</h3></div>");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token</title>
    <style>
        body{
            font-family: monospace;
            width: 80mm;
            margin: 0 auto;
        }
        .center{
            text-align:center;
        }
        hr{
            border: 1px dashed black;
        }
        .small{
            font-size:12px;
        }
        .bold{
            font-weight:bold;
        }
        .large{
            font-size:36pt;
            text-align:center;
        }
    </style>
</head>
<body>
    
<div class="center">
    <h3>Mini Clinic</h3>
</div>

<hr>

<p>
    <div class="large">
     <?= htmlspecialchars($slipData['token_no']) ?> 
    </div>
</p>
<p>
    <b>Date:</b>
     <?= htmlspecialchars($slipData['date']) ?>
</p>

<hr>

<p>
    <b>Patient:</b> 
<?= htmlspecialchars($slipData['patient']) ?> / 
<?= htmlspecialchars($slipData['father']) ?> 
<br>
   <b>Doctor:</b>
<?= htmlspecialchars($slipData['name']) ?>

</p>

<hr>

<p class="bold">Fee: Rs. 
<?= htmlspecialchars($slipData['total_opd']) ?>
</p>

<hr>

<div class="center small">
    Thank You 
    <br>
    Get Well Soon
     <br>
</div>

</body>
</html>


<!-- 
Asal mein 2 main errors thy jiski wajah se query bar-bar crash ho rahi thi aur data null aa raha tha:

status Column ka Error: Pehli query mein opd.status likha hua tha, jabki humne jo naya opd table banaya usme status naam ka koi column rakha hi nahi tha. Database ko jab woh column nahi mila, usne query wahi block kar di.

amount vs total_opd ka Error: Pehle page par jab data insert ho raha tha toh woh total_opd ke column mein ja raha تھا, lekin print_token.php par purani query opd.amount dhoond rahi thi. Column ka naam match na hone ki wajah se PHP ko empty data mil raha tha.

Ab jo code maine upar diya hai, usme se status hata diya hai aur amount ki jagah total_opd kar diya hai. Ise save karo, ab yeh crash nahi hoga.
-->