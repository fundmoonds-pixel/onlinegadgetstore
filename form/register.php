<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-up form</title>
    <!-- bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/c4f67496d9.js" crossorigin="anonymous"></script>
    <!-- bootstrap icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body style="background-image: url('../img/wl1.jpg'); ">
    <div class="container">
        <div class="row m-1">
            <div class="col-md-8 mt-5 m-auto  shadow border bg-white  border-info rounded-pill p-5"  style=" font-family: 'poppins' sans-serif;">

                <p class="text-danger text-center fs-1 fw-bold my-3 ">User Sign-up</p>
                <form action="insert.php" method="POST">
                    <div class="d-flex px-3 mt-5">
                        <label for="" class=" fs-5 flex-1 p-1 my-2 ">Username:</label>
                        <input type="text" name="name" placeholder="Enter" class="  my-2  rounded-pill form-control">
                    </div>
                    <div class="d-flex px-3 ">
                        <label for=""class=" fs-5 flex-1 p-1 my-2 ">Email
                        </label>
                        <input type="email" name="email" placeholder="Enter Email" class=" my-2  rounded-pill form-control">
                    </div>
                    <div class="d-flex px-3 ">
                        <label for=""class=" fs-5 flex-1 p-1 my-2 ">Number</label>
                        <input type="number" name="number" placeholder="Enter Number" class=" my-2  rounded-pill form-control">
                    </div>
                    <div class="d-flex px-3 ">
                        <label for=""class=" fs-5 flex-1 p-1 my-2 ">Password</label>
                        <input type="password" name="password" placeholder="Enter Password" class=" my-2  rounded-pill form-control">
                    </div>
                    <div class="mb-3 d-flex m-5 text-center">
                        <button name="submit" class="w-100 mx-1 mb-5 rounded-pill p-2 bg-danger fs-6 text-white">Signup</button>
                    <!-- </div> -->
                    <!-- <div class="mb-3 "> -->
                        <button class="w-100  rounded-pill p-2 mb-5 bg-primary fs-6 text-white"> <a href="login.php" class="text-decoration-none  text-white">Already Signin</a> </button>
                    </div>


                </form>
            </div>
        </div>
    </div>

</body>

</html>