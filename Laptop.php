<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>laptop</title>
  <!-- bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <!-- bootstrap home jva cdn -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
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

  <?php
  include 'header.php';
  ?>
</head>

<body>
        <!-- horizontzl spin-- -->
        <div class=" p-3 text-white fs-6" style=" background-color: rgb(11,11,69); ">
          <span class="  fs-6  ">Select Your Brand, Model & We'll Help You Unblock the Best Price.
            Schedule a Free Pickup! at E-commerce. Support Available. Get Instant discount on Paid Instantly Service: </span>
        </div>

        <div class="  p-3  text-center bg-warning" >
          <span class="  text-dark  fs-6 mx-3 font-bold" style=" font-weight:bold; ">
            Product Laptop: </span>
        </div>


        <!-- horizontzl spin -->
        <!-- slider -->
        <div class="ddd ">
          <div class="ddd-sss ">
            <img class="ggg" src="/our/sd1.png" />
            <img class="ggg" src="/our/es1.png" />
            <img class="ggg" src="/our/freeshipping.png" />
            <img class="ggg" src="/our/sc1.png" />
            <img class="ggg" src="/our/sg2.png" />
            <img class="ggg" src="/our/mb1.png" />
          </div>
        </div>
        <!-- slider -->
        <!-- carousel -->
        <!-- slider -->
        <div class="logo  ">
          <div class="logo-slide ">
            <img src="/admin/product/Uploadimage/ap1.png" />
            <img src="/admin/product/Uploadimage/ap2w.png" />
            <img src="/admin/product/Uploadimage/ap5.png" />
            <img src="/admin/product/Uploadimage/app1.png" />
            <img src="/admin/product/Uploadimage/app2.png" />
            <img src="/admin/product/Uploadimage/apptab2.png" />
            <img src="/admin/product/Uploadimage/hp1.png" />
            <img src="/admin/product/Uploadimage/hp2.png" />
            <img src="/admin/product/Uploadimage/hp6.png" />
            <img src="/admin/product/Uploadimage/hp4.png" />
            <img src="/admin/product/Uploadimage/oppo5.png" />
            <img src="/admin/product/Uploadimage/oppo7.png" />
            <img src="/admin/product/Uploadimage/tab1.png" />
            <img src="/admin/product/Uploadimage/tab4.png" />
            <img src="/admin/product/Uploadimage/tablet1.png" />
            <img src="/admin/product/Uploadimage/hp4.png" />
          </div>
          <div class="logo-slide ">
            <img src="/admin/product/Uploadimage/ap1.png" />
            <img src="/admin/product/Uploadimage/ap2w.png" />
            <img src="/admin/product/Uploadimage/ap5.png" />
            <img src="/admin/product/Uploadimage/app1.png" />
            <img src="/admin/product/Uploadimage/app2.png" />
            <img src="/admin/product/Uploadimage/apptab2.png" />
            <img src="/admin/product/Uploadimage/hp1.png" />
            <img src="/admin/product/Uploadimage/hp2.png" />
            <img src="/admin/product/Uploadimage/hp6.png" />
            <img src="/admin/product/Uploadimage/hp4.png" />
            <img src="/admin/product/Uploadimage/oppo5.png" />
            <img src="/admin/product/Uploadimage/oppo7.png" />
            <img src="/admin/product/Uploadimage/tab1.png" />
            <img src="/admin/product/Uploadimage/tab4.png" />
            <img src="/admin/product/Uploadimage/tablet1.png" />
            <img src="/admin/product/Uploadimage/hp4.png" />
          </div>
        </div>
        <!-- slider -->
        <!-- carousel -->
        <div class="container-fluid ">
          <div class="col-md-12">
            <div class="row">

              <p class="card-text  text-dark " style="font-size: 30px; font-family: 'poppins' sans-serif; font-weight:bold; text-align:center;margin-bottom: 80px;"> <i class="bi bi-arrow-down"></i> Category LAPTOP</p>


              <?php
              include 'config.php';
              $Record = mysqli_query($con, "SELECT * FROM tblproduct");
              while ($row = mysqli_fetch_array($Record)) {
                $check_page = $row['PCategory'];
                if ($check_page === 'Laptop') {
                  echo "
    
    <div class='col-md-6 col-lg-4 m-auto mb-3'>

    <form action = 'Insertcart.php' method = 'POST'>
  
<div class='card m-auto' style='width: 18rem;  border: 1px solid white; box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px; border-radius:40px ;'  >
  <img src='admin/product/$row[PImage]' class='card-img-top m-3'  style=' padding:10px; border-radius:40px ; box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px; width:257px; height:270px;  
' >
  <div class='card-body text-center ' style=' '>
    <h5 class='card-title text-danger fs-4 fw-bold'>$row[PName]</h5>
    <p class='card-text text-danger fs-4 fw-bold'> "; ?> <span><i class="fa-solid fa-indian-rupee-sign"></i></span> <?php echo number_format($row['PPrice'], 2) ?><?php echo "  </p>

    <input type = 'hidden' name= 'PName' value = '$row[PName]' >
    <input type = 'hidden' name= 'PPrice' value = '$row[PPrice]' >
    <input type='number' name= 'PQuantity' value = ' min= '1' max = '20'' placeholder = 'Add Quantity'  style='width:200px ; background-color: white ; 
border-radius: 10px; padding:1px;'><br><br>
    <input type='submit' name= 'addCart' class=' btn btn-danger  font-bold text-white ' value ='Add To Cart'
  style=' font-family: 'poppins' sans-serif; font-weight: bold; font-size: 10px;  margin: 0 13px 0 13px;
   box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;' >

   
  </div>
</div>
</form>
</div>
 ";
                                                                                                                                                                }
                                                                                                                                                              }

                                                                                                                                                                  ?>

            </div>
          </div>
        </div>

        <?php
        include 'footer.php';
        ?>


  
</body>

</html>