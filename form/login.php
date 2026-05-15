<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-in form</title>
    <!-- bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/c4f67496d9.js" crossorigin="anonymous"></script>
    <!-- bootstrap icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body class=" " style="background-image: url('../img/wl1.jpg'); ">
   
    <div class="container " >
        <div class="row m-1">
            <div class="col-md-8 mt-5 m-auto  shadow border bg-white border-info rounded-pill p-5" style=" font-family: 'poppins' sans-serif;" >

                <p class="text-primary text-center fs-1 fw-bold my-3 ">User Sign-in </p>
                <form action="login1.php" method="POST" >
                    <div class="d-flex px-3 mt-5">
                        <label for="" class=" fs-5 flex-1 p-1 my-2 " >Username:</label>
                        <input type="text" name="name" placeholder="Enter" class="  my-2  rounded-pill form-control">
                    </div>
                    <div class=" d-flex p-3 mb-5">
                        <label for=""class=" p-1 fs-5 rounded-pill">Userpassword:</label>
                        <input type="password" name="password" placeholder="Enter " class="form-control   rounded-pill">
                    </div>
                    <div class=" d-flex m-5 text-center">
                        <button class="w-100  rounded-pill p-1 bg-primary fs-5 text-white">Signin</button>
                    <!-- </div> -->
                    <!-- <div class="mb-3 "> -->
                        <button name="submit" class="w-100 mx-2 p-1 rounded-pill bg-danger fs-5 text-white"> <a href="register.php " class="text-decoration-none  text-white" > Signup</a></button>
                    </div>

                </form>

            </div>
            <!-- <p> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Magnam modi  -->
                <!-- d expedita est ex voluptas ipsa porro, modi magni blanditiis aliquam. </p> -->
        </div>
    </div>




</body>

</html>