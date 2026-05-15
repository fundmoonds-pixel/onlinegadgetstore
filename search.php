<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <!-- bootstrap CDN -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" 
integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body class=" m-5" style="background-image: url('/img/wl1.jpg'); " >
    



<form  method="post" class=" text-center bg-warning m-5 p-5 rounded-pill">
<input type="textbox" name="str" required class=" rounded-pill m-2  p-2">
<input type="submit" name="submit" value="search"class=" rounded-pill  p-2 m-2 " >

</form>
<?php
 include 'footer.php';
 ?>
</body>
</html>

<?php 
$con = mysqli_connect('localhost','root','','ecommerce');

if(isset($_POST['submit'])){
    $str=mysqli_real_escape_string($con,$_POST['str']);
    $sql="select * from tblproduct where PName like '%$str%' or PCategory like '%$str%'";
    
    $res=mysqli_query($con,$sql);
    if(mysqli_num_rows($res)>0){
        while($row=mysqli_fetch_assoc($res)){
        echo "<a class=' text-decoration-none fs-5 text-white' href='index.php?id=".$row['Id']."'>".$row['PName']."</a>" ;
        echo "<br/>";
            
        }
      
    }
       else{
        echo "<a class=' text-decoration-none fs-5 text-white'>try next</a>";
       }

}

?>