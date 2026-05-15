<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin home page</title>
  
                            <!-- bootstrap CDN -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">                        

                               <!-- fontawesome -->
  <script src="https://kit.fontawesome.com/c4f67496d9.js" crossorigin="anonymous"></script>
                             <!-- bootstrap icon CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


</head>

<?php

session_start();
if(!$_SESSION['admin']){

  header("location:form/login.php");

}

?>

<body style="background-image: url('/img/wp6.jpg'); ">
    
<nav class="navbar bg-dark">
  <div class="container-fluid text-white" style="background-image: url('/img/wp6.jpg');">
    <a class="navbar-brand  text-white"> <h1>Ecommerce</h1> </a>
    <span>
      <i class="fa-solid fa-circle-user"></i>
      <!-- <i class="bi bi-person-fill-lock"></i> -->
Hello, <?php
 echo $_SESSION['admin']
?> | 
      
    <a href="form/logout.php" class=" text-decoration-none text-white mx-2" ><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a> |
    <a href="/index.php" class=" text-decoration-none text-white mx-2"  ><i class="bi bi-person-check-fill"></i>UserPanel</a>
    </span>
   
  </div>
</nav>
      <div class=" bg-danger text-center" >
          <a  href="mystore.php" class=" text-decoration-none text-white pb-1 text-center col-md-6 m-auto mt-0 font-bold fs-1 " >Admin Panel</a>
      </div>
      <div class="text-center bg-warning p-3 mt-5 rounded-pill col-md-6 m-auto "  >
           <a href="product/index.php" class=" text-decoration-none bg-secondary p-2 rounded-pill border border-warning mx-2 text-white fs-5 fw-bold px-3">Add Post</a>
           <a href="user.php"class=" text-decoration-none text-white rounded-pill bg-secondary p-2 fs-5  border border-warning  fs-5 fw-bold px-3">Users</a>
      </div>


</body>
</html>

