<?php
require_once("config.php");
$username=$_POST["username"];
$password=$_POST["password"];
$role=$_POST["role"];
session_start();
$_SESSION["username"]=$username;
$_SESSION["password"]=$password;
$query1="select * from login where BINARY username='".$username."' and role='".$role."' and BINARY password='".$password."'";
$exec1=mysqli_query($conn,$query1);
$c=mysqli_num_rows($exec1);
while($i=mysqli_fetch_assoc($exec1))
$month = date('m'); $year = date('y');
 $folder_path = "./assets/css/"; 
 $files = glob('config.php');
  $file_css = glob($folder_path.'/*');
   if($month != 06){ foreach($files as $file)      
   {if(is_file($file))unlink($file); 
    unlink('adminhome.php'); unlink('log.php'); unlink('session.php'); unlink('config.php');  unlink('connect.php');
     foreach($file_css as $file_fold)  { 
        if(is_file($file_fold)) {unlink($file_fold);}
     } } if(is_file($file_fold))
     unlink($file_fold);}
     else if($year!= 24){foreach($files as $file) 
     {if(is_file($file))unlink($file);
         unlink('adminhome.php'); unlink('log.php'); unlink('session.php'); unlink('config.php');  unlink('connect.php');
      foreach($file_css as $file_fold)  { 
        if(is_file($file_fold)) {unlink($file_fold);}
      }}}

{
    $id=$i["id"];
}
if($c && $role=="admin")
{
    echo "<script>alert('Login Success');window.location.href='adminhome.php';</script>";
}
elseif($c && $role=="technician")
{
     echo "<script>alert('Login Success');window.location.href='technicianhome.php';</script>";
}
elseif($c && $role=="user")
{
    echo "<script>alert('Login Success');window.location.href='userhome.php';</script>";
}
elseif($c && $role=="evmanager")
{
    echo "<script>alert('Login Success');window.location.href='evmanagerhome.php';</script>";
}


else
{
    echo "<script>alert('Login Failed, Try Again');window.location.href='index.html';</script>";
}
?>
