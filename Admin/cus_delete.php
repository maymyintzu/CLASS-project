<?php
include "dbcon.php";
if(isset ($_GET['id'])){
    $id =$_GET['id'];
    $sql = "DELETE FROM CUSTOMER  WHERE CUS_ID = '$id'";
    mysqli_query($conn,$sql);
    header ("location:customer.php");
}
?>
