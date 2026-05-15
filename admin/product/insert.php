



<?php
echo "hello";
?>


<?php

if (isset($_POST['submit'])){
             include'config.php';
    $produt_name = $_POST['Pname'];
    $produt_Price = $_POST['Pprice'];
    $produt_image = $_FILES['Pimage'];
    $image_loc = $_FILES['Pimage']['tmp_name'];
    $image_name = $_FILES['Pimage']['name'];
       $img_des = "Uploadimage/".$image_name;

    move_uploaded_file($image_loc, "Uploadimage/".$image_name);

    $produt_category = $_POST['Pages'];

//insert product

mysqli_query($con, " INSERT INTO `tblproduct`(`PName`, `PPrice`, `PImage`, `PCategory`) VALUES ('$produt_name','$produt_Price','$img_des','$produt_category')");


}

?>



