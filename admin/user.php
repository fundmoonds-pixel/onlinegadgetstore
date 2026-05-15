<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user</title>
    <link rel="stylesheet" href="style.css" class="style">

                                <!-- bootstrap CDN -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" 
integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">    

                               <!-- fontawesome -->
  <script src="https://kit.fontawesome.com/c4f67496d9.js" crossorigin="anonymous"></script>
                             <!-- bootstrap icon CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


</head>
<body style="background-image: url('/img/wp6.jpg');">

<?php


include 'mystore.php';
$con = mysqli_connect('localhost','root','','ecommerce');
$record = mysqli_query($con, "SELECT * FROM `tbluser` ");
$row_count = mysqli_num_rows($record);

?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-10">        

<table class="table table-secondary  table-bordered" >
<thead class="text-center" >
<th>S.N</th>
 <th>Name</th>
 <th>Email</th>
 <th>Number</th>
 <th>Delete</th>

</thead>
<tbody class="text-center fs-5 " >
<?php

$i = 0;

while($row = mysqli_fetch_array($record)){


    
 echo " 
    <tr>
    <td>";?><?php echo ++$i;  ?><?php echo " </td>
    <td>$row[Username]</td>
    <td>$row[Email]</td>
    <td>$row[Number]</td>
    <td><a href='delete.php? ID=$row[Id] ' class='btn btn-outline-danger' >Delete</a></td>
    </tr>
 ";

}

?>


</tbody>
</table>
</div>


<div class="col-md-2 pr-5 text-center" >
    <h3 class="text-white" >Total</h3>
    <h1 class="bg-white text-dark" > <?php echo $row_count ?> </h1>
</div>
</div>
</div>

</body>
</html>



