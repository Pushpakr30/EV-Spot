<?php
require_once("config.php");
$fname=$_POST["fname"];
$lname=$_POST["lname"];
$email=$_POST["email"];

$contact=$_POST["contact"];
$address=$_POST["address"];
$city=$_POST["city"];
$state=$_POST["state"];

$username=$_POST["username"];
$password=$_POST["password"];


$query1="select * from login where username='".$username."'";
$exec1=mysqli_query($conn,$query1);
$c=mysqli_num_rows($exec1);
if(!$c){
   
    
    $query="insert into user_register(fname,lname,email,phone,address,city,state,username,password) values('$fname','$lname','$email','$contact','$address','$city','$state','$username','$password')";
  
    $query2="insert into login(username,password,role) values('$username','$password','user')";
    $exec=mysqli_query($conn,$query2);
   
    if($conn->query($query) == TRUE)
    {
        echo "<script>alert('Account Created Successfully, Please login to access');window.location.href='index.html';</script>";
    }
    
    else{
        echo die(mysqli_error($conn));
        echo "<script>alert('Registration Failed, Try Again');window.location.href='index.html';</script>";
    
    }

}
else{
echo "<script>alert('Sorry, Username is already registered');window.location.href='index.html';</script>";
}

?>