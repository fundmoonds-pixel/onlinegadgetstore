<?php

$Id = $_GET['ID'];
include('config.php');
mysqli_query($con, " DELETE FROM `tblproduct` WHERE ID = $Id");
header("location:index.php");


?>