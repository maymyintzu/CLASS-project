<?php
include "dbcon.php";
if(isset ($_GET['id'])){
    $id =$_GET['id'];
    $sql = "DELETE FROM PRODUCT WHERE PRODUCT_ID = '$id'";
    mysqli_query($conn,$sql);
    header ("location:product.php");
}
?>
