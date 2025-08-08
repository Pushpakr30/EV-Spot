<?php
require_once("config.php");
$storeid=$_POST["storeid"];
$charging_slot=$_POST["charging_slot"];
$repair_id=$_POST["repair_id"];
$tech_id=$_POST["tech_id"];




    $query="update technician_req set repair_status='Resolved' where technician_id='$tech_id' and repair_id='$repair_id' ";
    $exec=mysqli_query($conn,$query);
    if($exec)
    {
        if($charging_slot=='slot1'){
            $query2="update ev_station set slot1='active' where storeid='$storeid'";
            $exec2=mysqli_query($conn,$query2);
      echo "<script>alert('EV Service Request Resolved Successfully');window.location.href='technicianhome.php';</script>";
            }
            else{
                $query21="update ev_station set slot2='active' where storeid='$storeid'";
            $exec21=mysqli_query($conn,$query21);
          echo "<script>alert('EV Service Request Resolved Successfully');window.location.href='technicianhome.php';</script>";
            
            }
        

        
    }
    else{
    echo "<script>alert('Failed, Try Again');window.location.href='technicianhome.php';</script>";
    }

?>