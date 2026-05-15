<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="styleh.css">
    <!-- bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- fontawesome -->
    <script src="https://kit.fontawesome.com/c4f67496d9.js" crossorigin="anonymous"></script>
    <!-- bootstrap icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dekko&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="stylen.css" class="style">
    <link rel="stylesheet" href="styletab.css">


</head>

<body>

    <?php
    session_start();
    $count = 0;
    if (isset($_SESSION['cart'])) {
        $count = count($_SESSION['cart']);
    }

    ?>

    <header class="navbar  bg-dark p-1 m-0 text-white ">

        <div class="container-fluid font-monospace">
           
            <h6 class=" mt-2">
                <span id="datetime"></span>

                <script>
                   
                    function updateDateTime() {
                       
                        const now = new Date();

                    
                        const currentDateTime = now.toLocaleString();

                      
                        document.querySelector('#datetime').textContent = currentDateTime;
                    }

                   
                    setInterval(updateDateTime, 1000);
                </script>
            </h6>

            <div class="d-flex ">
                <a href="https://www.instagram.com/" class="text-white fs-6 my-1 text-decoration-none pe-2"> <i class="bi bi-instagram"></i></a>
                <a href="https://www.linkedin.com/" class="text-white fs-6 my-1 text-decoration-none pe-2"><i class="fab fa-linkedin-in"></i></a>

                <a href="" class="text-white fs-6 my-1 text-decoration-none pe-2"> <i class="bi bi-facebook"></i></a>

                <a href="https://twitter.com/" class='text-white fs-6 my-1 text-decoration-none pe-2'><i class="bi bi-twitter-x"></i></a>

                <a href="https://www.whatsapp.com/" class="text-white fs-6  my-1 text-decoration-none pe-2"><i class="bi bi-whatsapp"></i></a>


                </span>

            </div>
        </div>

    </header>

    <!-- btton -->
    <nav>
        <ul>
            <li class="lopo"> <img src="img/lop2.png" height="70px" width="200px" alt=""> </li>
            <li class="items"> <a href="viewcart.php" class="menu   fs-6 text-decoration-none pe-2 mx-2">
                    <i class="bi px-1 fs-6 bi-cart-plus-fill"></i>Cart (<?php echo $count  ?>) </a></li>
            <li class="items"><a href="#" class="fs-6 text-decoration-none "> <i class="bi px-1 fs-6  bi-person-circle"></i><span class="fs-6 text-decoration-none
">Hello,</span>
                    <span class=" pe-2 menu">


                    </span></a></li>


            <li class="items"> <?php
                                if (isset($_SESSION['user'])) {
                                    echo $_SESSION['user'];
                                    echo "
<a href='form/logout.php' class=' menu  fs-6 text-decoration-none pe-2' ><i class='bi 
bi-box-arrow-in-right fs-6 px-1 '></i>Logout</a>
";
                                } else {
                                    echo "
    <a href='form/login.php' class='menu  fs-6 text-decoration-none pe-2' ><i class='bi 
bi-box-arrow-in-right fs-6 px-1'></i>signin</a>
    ";
                                }

                                ?></li>

            <li class="items"><a href=""> <a href="admin/mystore.php" class=" menu  fs-6 text-decoration-none pe-2"><i class="bi 
bi-person-fill-gear fs-6 px-1"></i>Admin</a>
                </a></li>
            <li class="items"><a href=""> <a href="search.php" class=" menu  fs-6 text-decoration-none pe-2">
                        Search <i class="bi bi-search fs-6"></i></a>
                </a></li>
            <!-- <li class="items"><a href="#">Feedback</a></li> -->
            <li class="btn"><a href="#"><i class="fas fa-bars"></i></a></li>
        </ul>
    </nav>
    <script>
        $(document).ready(function() {
            $('.btn').click(function() {
                $('.items').toggleClass("show");
                $('ul li').toggleClass("hide");
            });
        });
    </script>

    <!-- navhome -->
    <section class="navbar navbar-expand-md   bg-dark">
        <button class="navbar-toggler mx-2 text-white" type="button" data-toggle="collapse" data-target="#collapse1">&#x2630;</button>
        <div class="collapse navbar-collapse justify-content-center" id="collapse1">
            <span></span>
            <ul class="navbar-nav">
                <li class="nav-item active mx-4">
                    <a class="nav-link text-white  " href="index.php">
                        <h6>Home</h6>
                    </a>
                </li>
                <li class="nav-item active mx-4 ">
                    <a class="nav-link text-white  " href="Mobile.php">
                        <h6>Mobile</h6>
                    </a>
                </li>
                <li class="nav-item active mx-4 ">
                    <a class="nav-link text-white  " href="Laptop.php">
                        <h6>Laptop</h6>
                    </a>
                </li>
                <li class="nav-item active mx-4">
                    <a class="nav-link text-white " href="Tablet.php">
                        <h6>Tablet</h6>
                    </a>
                </li>
                <li class="nav-item active mx-4">
                    <a class="nav-link text-white " href="contact.php">
                        <h6>contact us</h6>
                    </a>
                </li>
                <li class="nav-item active mx-4">
                    <a class="nav-link text-white " href="form/register.php">
                        <h6>singup</h6>
                    </a>
                </li>
                <li class="nav-item active mx-4">
                    <a class="nav-link text-white " href="about.php">
                        <h6>Disclaimer</h6>
                    </a>
                </li>
            </ul>
        </div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>





</body>

</html>