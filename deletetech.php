<?php 
require_once("config.php");
$dept_user=$_GET["dele_tech"];
//echo $id;
$query="delete from  technician where username='".$dept_user."'";
$query2="delete from login where username='".$dept_user."'";

$exec=mysqli_query($conn,$query2);
$exec2=mysqli_query($conn,$query);

if($exec2)
{
    echo "<script>alert('Technician Deleted Successfully!!');window.location.href='addtechnician.php';</script>";
}
?>