<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>E-commerce</title>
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
 <link rel="stylesheet" href="styletab.css">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
 <!-- ourpartner -->
 <!-- navbarr -->
 <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH
+8abtTE1Pi6jizo"crossorigin="anonymous"></script>
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
 <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<?php
include 'header.php';
?>

<body style="background-image: radial-gradient( circle farthest-corner at 10% 20%,  rgba(234,249,249,0.67) 0.1%, rgba(239,249,251,0.63) 90.1% );">
  <!-- connn -->
  <!-- connn -->

  <div class="container">

    <div class="row m-1 d-flex">
      <div class="col-md-12 m-auto ">
      
  <p class="text-center fw-bold fs-1 my-3 p-2 text-primary">Contact Us:</p>
  <p class="text-center fs-5 w-responsive mx-auto mb-5">Do you have any questions? Please do not hesitate to contact us directly. Our team will 
come
    back to you within
    a matter of hours to help you.</p>

      <section>
<p class="text-center fw-bold fs-6 my-3 p-2 text-primary">Address: AG-22, Ring Rd, Block AG, Poorbi Shalimar Bag, Shalimar Bagh, Delhi, 110088 
Hours: Opens 10 am Phone: 011 4509 4720</p>
</section>
        <form action=" " method="POST" enctype="multipart/form-data">
          <div class="m-4">

          </div>
          <div class="m-3 d-flex">
            <label class="form-label bg-light text-dark fs-6 pt-1 mx-3" >Name:</label>
            <input type="text" name="name" class="form-control mx-3 rounded-pill" placeholder="enter name">
          </div>
          <div class="m-3 d-flex">
            <label for="exampleFormControlInput1" class="form-label bg-light text-dark fs-6 pt-1 mx-3">Subject:</label>
            <input type="text" name="subject" class="form-control mx-3 rounded-pill" id="exampleFormControlInput1" placeholder="enter subject">
          </div>
          <div class="m-3 d-flex">
            <label for="exampleFormControlInput1" class="form-label bg-light text-dark fs-6 pt-1 mx-4">Email:</label>
            <input type="email" name="email" class="form-control mx-3 rounded-pill" id="exampleFormControlInput1" placeholder="enter valid email">
          </div>
          <div class="m-3 d-flex">
            <label for="exampleFormControlInput1" class="form-label bg-light text-dark fs-6 pt-1 ">Description:</label>
            <textarea name="description" placeholder="Write something.." class="form-control m-2 rounded-pill  px-5" style="height:150px"></textarea>

          </div>
          <button name="submit" class=" rounded-pill p-2 bg-primary mb-5 m-auto w-50 fs-6 pt-1 text-white form-control">Submit</button>
        </form>
      </div>
    </div>
  </div>


  <?php
 include 'footer.php';
 ?>
</body>

</html>




<?php

if (isset($_POST['submit'])) {
  include 'config.php';
  $user_name = $_POST['name'];
  $user_email = $_POST['email'];
  $user_description = $_POST['description'];
  $user_subject = $_POST['subject'];
  //insert product

  $result = mysqli_query($con, " INSERT INTO `contact`(`Name`, `Email`, `Description`, `Subject`) VALUES ('$user_name','$user_email','$user_description','$user_subject')");
}
?>