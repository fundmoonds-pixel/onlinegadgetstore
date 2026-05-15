<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View cart</title>
    <link rel="stylesheet" href="style.css" class="style">
     <!-- bootstrap CDN -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" 
integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
 <!-- bootstrap home jva cdn -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
 <!-- fontawesome -->
 <script src="https://kit.fontawesome.com/c4f67496d9.js" crossorigin="anonymous"></script>
 <!-- bootstrap icon CDN -->
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
 <!-- google font -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Dekko&display=swap" rel="stylesheet">
 <!-- ourpartner -->
 <link rel="stylesheet" href="style1.css">
 <link rel="stylesheet" href="style2.css">
 <link rel="stylesheet" href="style3.css">
 <link rel="stylesheet" href="style4.css">
 
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
</head>

<style>


</style>
<body>
    
<?php

include 'header.php';

?>

<div class="container">
    <div class="row">
    <div class="col-lg-12 bg-light mb-5 rounded text-center ">
            <h1 class="text-warning">My Cart</h1>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row  justify-content-around ">
        <div class="col-sm-12 col-md-6 col-lg-9">
          <table class=" table table-bordered text-center " >
            <thead  >
                <th class=" bg-danger text-white fs-5"> Serial No.</th>
                <th class=" bg-danger text-white fs-5">Product Name</th>
                <th class=" bg-danger text-white fs-5">Producr Price</th>
                <th class=" bg-danger text-white fs-5">Product Quantity</th>
                <th class=" bg-danger text-white fs-5">Total Price</th>
                <th class=" bg-danger text-white fs-5">Update</th>
                <th class=" bg-danger text-white fs-5">Delete</th>
            </thead>

            <tbody>

            <?php

$ptotal = 0;
$total = 0;
$i = 0;
if(isset($_SESSION['cart'])){
foreach($_SESSION['cart'] as $key => $value){
  $ptotal = $value['productPrice'] * $value['productQuantity'];
  $total += $value['productPrice'] * $value['productQuantity']; 
  $i = $key +1;

    echo " 
    <form action ='Insertcart.php' method ='POST'>
    <tr>
    <td> $i</td>
    <td><input type= 'hidden' name='PName' value= '$value[productName]'>$value[productName]</td>
    <td><input type= 'hidden' name='PPrice' value= '$value[productPrice]'>$value[productPrice]</td>
    <td><input type= '' name='PQuantity' value= '$value[productQuantity]'> </td>
    <td> $ptotal</td>
    <td><button name='update' class=' bg-warning' >Update</button> </td>
    <td><button name='remove' class=' bg-danger' >Delete</button> </td>
    <td><input type='hidden' name='item' value= '$value[productName]'> </td>
    </tr>
    </form>
    ";


}

}

?>

            </tbody>
          </table>

          </div>
<div class="col-lg-3 text-center">
    <h3>TOTAL</h3>
    <h1 class="bg-danger text-white"><?php echo number_format($total ,2)  ?>  </h1>
</div>
    </div>
</div>

</body>
</html>