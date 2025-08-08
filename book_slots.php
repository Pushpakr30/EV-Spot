<?php
require_once("config.php");
$userid=$_POST["userid"];
$storeid=$_POST["storeid"];
$name=$_POST["name"];
$chargeslot=$_POST["chargeslot"];
$timeslot=$_POST["timeslot"];

$bookdate=$_POST["bookdate"];

$query1="select * from slot_tracker where storeid='".$storeid."' and charging_slot='".$chargeslot."' and  duration='".$timeslot."' and  booking_date='".$bookdate."' ";
$exec1=mysqli_query($conn,$query1);
$c=mysqli_num_rows($exec1);
echo $c;
if($c){
    echo "<script>alert('Sorry this slot is Booked by another user, Please Choose another Slot');window.location.href='userhome.php';</script>";
}
else{


    
    $query="insert into book_slots(custname,custid,evstation_id,charging_slot,duration,booking_date,oredered_date) values('$name','$userid','$storeid','$chargeslot','$timeslot','$bookdate', now())";
  
    $exec=mysqli_query($conn,$query);
   
    if($exec)
    {
        echo "<script>alert('EV Charging Booking Request Sent Successfully, We will confirm soon');window.location.href='userhome.php';</script>";
    }
    
    else{
        echo die(mysqli_error($conn));
        echo "<script>alert('Failed, Try Again');window.location.href='userhome.php';</script>";
    
    }
}

?>