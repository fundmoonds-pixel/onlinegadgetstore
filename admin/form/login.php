<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
                             <!-- bootstrap CDN -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" 
integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">  


</head>
<body style="background-image: url('/img/wl1.jpg'); ">
    
<div class="container">
<div class="row m-1 ">
    <div class="col-md-6 m-auto  shadow bg-white p-3  border border-primary  rounded-pill p-5 mt-5" 
    style=" font-family: 'poppins' sans-serif;" >

<form action="login1.php" method="POST" >

<div class="mb-3">
<p class="text-primary text-center fs-2 fw-bold my-3 ">admin Sign-in </p>
 
</div>


<div class="d-flex px-3 mt-5">
  <label class=" p-1 fs-5 rounded-pill">adminname</label>
  <input type="text" name="username" class="form-control   rounded-pill" placeholder="Enter username">
</div>

<div class="d-flex px-3 mb-5 mt-3">
  <label for="exampleFormControlInput1" class=" fs-5  p-1 my-2 ">password</label>
  <input type="password" name="userpassword"  class="form-control   rounded-pill" id="exampleFormControlInput1" placeholder="Enter password">
</div>

<button class="w-100 mb-5 rounded-pill p-1 bg-primary fs-5 text-white">Signin</button>

</form>

</div>
</div>
</div>