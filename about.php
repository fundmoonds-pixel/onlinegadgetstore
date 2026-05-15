<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce</title>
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
    <link rel="stylesheet" href="styletab.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
    <!-- ourpartner -->
    <!-- navbarr -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH
+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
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
                <section>
                <p class="text-center fw-bold fs-1 my-3 p-2 text-primary">Disclaimers:</p>
                    <p class="text-center fs-6 my-3 p-2 text-dark">
                    
Apple does not promise that the site or any content, service or feature of the site will be error-free or uninterrupted, or that any defects will be corrected, or that your use of the site will provide specific results. The site and its content are delivered on an "as-is" and "as-available" basis. All information provided on the site is subject to change without notice. Apple cannot ensure that any files or other data you download from the site will be free of viruses or contamination or destructive features. Apple disclaims all warranties, express or implied, including any warranties of accuracy, non-infringement, merchantability and fitness for a particular purpose. Apple disclaims any and all liability for the acts, omissions and conduct of any third parties in connection with or related to your use of the site and/or any apple services. You assume total responsibility for your use of the site and any linked sites. Your sole remedy against apple for dissatisfaction with the site or any content is to stop using the site or any such content. This limitation of relief is a part of the bargain between the parties.

The above disclaimer applies to any damages, liability or injuries caused by any failure of performance, error, omission, interruption, deletion, defect, delay in operation or transmission, computer virus, communication line failure, theft or destruction of or unauthorized access to, alteration of, or use, whether for breach of contract, tort, negligence or any other cause of action.

Apple reserves the right to do any of the following, at any time, without notice: (1) to modify, suspend or terminate operation of or access to the site, or any portion of the site, for any reason; (2) to modify or change the site, or any portion of the site, and any applicable policies or terms; and (3) to interrupt the operation of the site, or any portion of the site, as necessary to perform routine or non-routine maintenance, error correction, or other changes.
                        </p>
                </section>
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