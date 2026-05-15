<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product-page</title>
  <link rel="stylesheet" href="style.css" class="style">
  <!-- bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">


</head>

<body style="background-image: url('/img/wp6.jpg'); ">

  <div class="container">

    <div class="row m-1">

      <div class="col-md-8 m-auto bg-light border rounded-pill border-primary mt-5">



        <form action="insert.php" method="POST" enctype="multipart/form-data">



          <div class="m-4">

            <p class="text-center fw-bold fs-1 my-3 p-2 text-info">Product Details:</p>



          </div>





          <div class="m-3 d-flex">

            <label class="form-label fs-5 mx-3">ProductName:</label>

            <input type="text" name="Pname" class="form-control mx-3 rounded-pill" placeholder="Enter Product Name">

          </div>



          <div class="m-3 d-flex">

            <label for="exampleFormControlInput1" class="form-label fs-5 mx-3">ProductPrice:</label>

            <input type="text" name="Pprice" class="form-control mx-3 rounded-pill" id="exampleFormControlInput1" placeholder="Enter Product Price">

          </div>



          <div class="m-3 d-flex">

            <label for="exampleFormControlInput1" class="form-label fs-5 mx-3">AddImage:</label>

            <input type="file" name="Pimage" class="form-control mx-3 rounded-pill">

          </div>



          <div class=" m-3 d-flex">

            <label for="exampleFormControlInput1" class="form-label fs-5 mx-3">Selectcateg</label>

            <select class="form-select mx-3 rounded-pill " name="Pages">

              <option value="Home">Home</option>

              <option value="Laptop">Laptop</option>

              <option value="Mobile">Mobile</option>

              <option value="Tablet">Tablet</option>

            </select>

          </div>
      
            <button name="submit" class=" rounded-pill p-2 bg-primary mb-5 m-auto w-50 fs-5 text-white form-control">Upload</button>

          

        </form>



      </div>

    </div>

  </div>


  <!-- fetch data -->


  <div class="container">
    <div class="row m-1">
      <div class="col-md-12 m-auto   mt-5">

        <table class="table  ">
          <thead class=" fs-5 font-monospace bg-dark text-center text-white ">

            <th class="fs-5 font-monospace bg-dark text-center text-white">Id</th>
            <th class="fs-5 font-monospace bg-dark text-center text-white">Name</th>
            <th class="fs-5 font-monospace bg-dark text-center text-white">Price</th>
            <th class="fs-5 font-monospace bg-dark text-center text-white">Image</th>
            <th class="fs-5 font-monospace bg-dark text-center text-white">Category</th>
            <th class="fs-5 font-monospace bg-dark text-center text-white">Delete</th>
            <th class="fs-5 font-monospace bg-dark text-center text-white">Update</th>

          </thead>

          <tbody class=" text-center">

            <?php
            include 'config.php';
            $Record = mysqli_query($con, "SELECT * FROM `tblproduct` ");

            while ($row = mysqli_fetch_array($Record))

              echo "
     
<tr>
<td>$row[Id]</td>
<td>$row[PName]</td>
<td>$row[PPrice]</td>
<td><img src='$row[PImage]' height='80px' width='120px'> </td>
<td>$row[PCategory]</td>
<td><a href='delete.php? ID= $row[Id]' class = 'btn btn-danger'>Delete</a></td>
<td><a href='update.php? ID= $row[Id]' class = 'btn btn-warning'>Update</a></td>

</tr>
     ";

            ?>


          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>

</html>