<?php 
require_once("config.php");
$hold_evstat=$_GET["hold_evstat"];
//echo $id;

$query="update ev_station set station_status='active' , slot1='active',slot2='active' where storeid='$hold_evstat'";

$exec2=mysqli_query($conn,$query);

if($exec2)
{
    echo "<script>alert('EV Station enabled Successfully!!');window.location.href='add_evstation.php';</script>";
}
else{
    echo "<script>alert('Unable to change status, try again later !!');window.location.href='add_evstation.php';</script>";
}
?>