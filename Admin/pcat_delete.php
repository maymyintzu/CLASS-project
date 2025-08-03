<?php
include "dbcon.php";
if(isset($_GET['id'])){
    $id =$_GET['id'];
    $sql="DELETE FROM PRODUCT_CAT WHERE PRODUCT_CATID = '$id';";
    mysqli_query($conn,$sql);
     header ("location:product-category.php");

}
?>