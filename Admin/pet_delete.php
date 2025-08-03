<?php
include "dbcon.php";
if(isset ($_GET['id'])){
    $id =$_GET['id'];
    $sql = "DELETE FROM PET WHERE PET_ID = '$id'";
    mysqli_query($conn,$sql);
    header ("location:pet.php");
}
?>
