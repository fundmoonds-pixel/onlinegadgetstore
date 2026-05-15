<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product-page</title>
    <!-- bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">


</head>

<body style="background-image: url('/img/wp6.jpg');">


    <?php
    
    $id = $_GET['ID'];
    include 'config.php';
    $record = mysqli_query($con, " SELECT * FROM `tblproduct` WHERE ID = '$id' ");
    $data = mysqli_fetch_array($record);

    ?>

    <div class="container">
        <div class="row m-1">
            <div class="col-md-6 m-auto bg-light border border-primary mt-5">


                <form action="update.php" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <p class="text-center fw-bold fs-2 my-2 text-warning">Product Update:</p>

                    </div>


                    <div class="mb-3">
                        <label class="form-label">Product Name:</label>
                        <input type="text" value="<?php echo $data['PName'] ?> " name="Pname" class="form-control" placeholder="Enter Product Name">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Product Price:</label>
                        <input type="text" value="<?php echo $data['PPrice'] ?> " name="Pprice" class="form-control" id="exampleFormControlInput1" placeholder="Enter Product Price">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Add Product Image:</label>
                        <input type="file" name="Pimage" class="form-control"><br>
                        <img src=" <?php echo $data['PImage'] ?> " alt="" style="height: 100px;">
                    </div>

                    <div class=" mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Select Page Category</label>
                        <select class="form-select " name="Pages">
                            <option value="Home">Home</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Mobile">Mobile</option>
                            <option value="Tablet">Tablet</option>
                        </select>
                    </div>
                    <input type="hidden" name="id" value="<?php echo $data['Id'] ?> ">
                    <button name="update" class="bg-danger fs-5 fw-bold my-3 form-control">Update</button>

                </form>

            </div>
        </div>
    </div>

    <!-- php update code -->

    <?php
    if (isset($_POST['update'])) {
        $id = $_POST['id'];

        $produt_name = $_POST['Pname'];
        $produt_Price = $_POST['Pprice'];
        $produt_image = $_FILES['Pimage'];
        $image_loc = $_FILES['Pimage']['tmp_name'];
        $image_name = $_FILES['Pimage']['name'];
        $img_des = "Uploadimage/" . $image_name;
        move_uploaded_file($image_loc, "Uploadimage/" . $image_name);
        $produt_category = $_POST['Pages'];

        include 'config.php';
        mysqli_query( $con," UPDATE `tblproduct` SET `PName`=' $produt_name',`PPrice`='$produt_Price',`PImage`='$img_des',`PCategory`='$produt_category' WHERE ID = '$id' ");
        header("location:index.php");

    }

    ?>

</body>

</html>