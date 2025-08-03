<?php
include "dbcon.php";
if(isset($_GET['id'])){
    $id =$_GET['id'];
    $sql="DELETE FROM SERVICE_CAT WHERE SERVICE_CATID = '$id';";
    mysqli_query($conn,$sql);
    header ("location:service-category.php");

}
?>