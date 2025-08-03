<?php
include "dbcon.php";
if(isset($_GET['id'])){
    $id =$_GET['id'];
    $sql="DELETE FROM PET_CAT WHERE PET_CATID = '$id';";
    mysqli_query($conn,$sql);
     header ("location:pet-category.php");

}
?>