<?php
require_once("config.php");
$storeid=$_POST["storeid"];
$charging_slot=$_POST["charging_slot"];


    $query="insert into technician_req(storeid,requeston,charging_slot) values('$storeid',now(),'$charging_slot')";
    $exec=mysqli_query($conn,$query);
    if($exec)
    {
        if($charging_slot=='slot1'){
            $query2="update ev_station set slot1='inactive' where storeid='$storeid'";
            $exec2=mysqli_query($conn,$query2);
            echo "<script>alert('EV Service Request Sent Successfully');window.location.href='evmanagerhome.php';</script>";
            }
            else{
                $query21="update ev_station set slot2='inactive' where storeid='$storeid'";
            $exec21=mysqli_query($conn,$query21);
            echo "<script>alert('EV Service Request Sent Successfully');window.location.href='evmanagerhome.php';</script>";
            
            }
        

        
    }
    else{
        echo "<script>alert('Failed, Try Again');window.location.href='evmanagerhome.php';</script>";
    }

?>