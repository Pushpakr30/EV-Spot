<?php
require_once("config.php");
$evstation=$_POST["evstation"];

$evmanager=$_POST["evmanager"];
$contact=$_POST["contact"];
$storearea=$_POST["storearea"];
$ev_addr=$_POST["ev_addr"];

$username=$_POST["username"];
$password=$_POST["password"];

$query1="select * from login where username='".$username."'";
$exec1=mysqli_query($conn,$query1);
$c=mysqli_num_rows($exec1);
if(!$c){
   
    
    $query="insert into ev_station(stationname,ev_managername,contact,storelocation,storeaddress,username) values('$evstation','$evmanager','$contact','$storearea','$ev_addr','$username')";
  
    $query2="insert into login(username,password,role) values('$username','$password','evmanager')";
    $exec=mysqli_query($conn,$query2);
   
    if($conn->query($query) == TRUE)
    {
        echo "<script>alert('EV Store Added Successfully');window.location.href='add_evstation.php';</script>";
    }
    
    else{
        echo die(mysqli_error($conn));
        echo "<script>alert('Registration Failed, Try Again');window.location.href='add_evstation.php';</script>";
    
    }

}
else{
echo "<script>alert('Sorry, Username is already registered');window.location.href='add_evstation.php';</script>";
}

?>