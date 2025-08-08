<?php 
    require_once("session.php");
    require_once("config.php");
    
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Smart EV</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
<style>
    #header{
        background: #1754
    }

.navbar .getstarted, .navbar .getstarted:focus {
    border: 2px solid #198754;
}
.active{
    color:#198754!important;
    font-weight:bold!important;
}
.navbar a{
    background-color::white!important;
}

</style>

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top bg-dark">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="index.html">EV Spot</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar navbar-dark navbar-success">
        <ul>
            <li><a class="nav-link " href="adminhome.php">Add Area</a></li>
            <li><a class="nav-link " href="add_evstation.php">Add EV Station</a></li>
            <li><a class="nav-link " href="addtechnician.php">Technician Team</a></li>
            <li><a class="nav-link " href="service_request.php">Service Request</a></li>
            <li><a class="nav-link active" href="admin_view_completedorders.php">Completed Orders</a></li>
            <li><a class="nav-link " href="view_reg_users.php">Registered Users</a></li>
            
            
            
          
          <li><a class="nav-link" href="logout.php" >Logout</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  

  

  <!-- ======= Hero Section ======= -->
  <section id="" class="d-flex align-items-center">

    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
            <div class="mt-3 p-5 bg-success text-white text-center rounded">
                <h1 class="p-5 ">View - Completed EV Orders</h1>
               
              </div>
        </div>
      </div>
    </div>

  </section><!-- End Hero -->


  <main id="main">
  <section id="contact" class="contact pt-0">
      <div class="container aos-init aos-animate" data-aos="fade-up">

    
    <div class="row">
        <?php 
            $loguser=$_SESSION["username"];
            $query="select * from ev_station";
            $exec=mysqli_query($conn,$query);

            while($i=mysqli_fetch_assoc($exec))
            {
                $storeid=$i["storeid"];
                $stationname=$i["stationname"];
                $ev_managername=$i["ev_managername"];
                $contact=$i["contact"];
                $storelocation=$i["storelocation"];
                $storeaddress=$i["storeaddress"];
                $slot1=$i["slot1"];
                $slot2=$i["slot2"];
                $station_status=$i["station_status"];
                $username=$i["username"];

                ?>
          <div class="col-lg-4 d-flex align-items-stretch">
            <div class="info">
             <div class="address">
                <i class="bi bi-battery-charging"></i>
                <h4>EV Station Name</h4>
                <p><?php echo $stationname; ?></p>
              </div>
              <div class="address">
                <i class="bi bi-person"></i>
                <h4>EV Manger Name</h4>
                <p><?php echo $ev_managername; ?></p>
              </div>
              <div class="address">
                <i class="bi bi-map"></i>
                <h4>Area:</h4>
                <p><?php echo $storelocation; ?></p>
              </div>
              <div class="address">
                <i class="bi bi-geo-alt"></i>
                <h4>Location:</h4>
                <p><?php echo $storeaddress; ?></p>
              </div>
             
            </div>

          </div>

          <?php } ?>


          <?php 
$loguser=$_SESSION["username"];
/*

$query1="select * from ev_station where username='$loguser'";
$ex=mysqli_query($conn,$query1);

while($ia=mysqli_fetch_assoc($ex))
{
    $user_id=$ia["user_id"];
    $fname=$ia["fname"];
    $lname=$ia["lname"];
   
}*/




$query="select * from ev_station";
$exec=mysqli_query($conn,$query);

while($i=mysqli_fetch_assoc($exec))
{
    $storeid=$i["storeid"];
    $stationname=$i["stationname"];
    $ev_managername=$i["ev_managername"];
    $contact=$i["contact"];
    $storelocation=$i["storelocation"];
    $storeaddress=$i["storeaddress"];
    $slot1=$i["slot1"];
    $slot2=$i["slot2"];
    $station_status=$i["station_status"];
    $username=$i["username"];
}
    ?>
        <div class="col-lg-8 mt-5 mt-lg-0 d-flex align-items-stretch">
          <div class="bookslot">
          <div class="card">
                <div class="card-header bg-dark text-light">View Completed Orders</div>
                <div class="card-body">
                <table class="table table-striped border">
                    <thead>
                    <tr>
                        <th>Sl no</th>
                        <th>Customer Name</th>
                        <th>Contact</th>
                        <th>Booking Date</th>
                        <th>Charging Slot</th>
                        <th>Time</th>
                        <th>Payment - Txn id</th>

                        <th> Status</th>
                      
                        
                        
                        
                    </tr>
                    </thead>
                    <tbody>
            <?php 
            require_once("session.php");
            
            $usrsess=$_SESSION["username"];
            
        $query="select * from ev_station";
        $exec=mysqli_query($conn,$query);

        while($i=mysqli_fetch_assoc($exec))
        {
            $storeid=$i["storeid"];
            $stationname=$i["stationname"];
            $ev_managername=$i["ev_managername"];
            $contact=$i["contact"];
            $storelocation=$i["storelocation"];
            $storeaddress=$i["storeaddress"];
            $slot1=$i["slot1"];
            $slot2=$i["slot2"];
            $station_status=$i["station_status"];
            $username=$i["username"];


                    $order_quer="select * from book_slots where evstation_id='$storeid' and booking_status='Completed'";
                    $exec_quer_ord=mysqli_query($conn,$order_quer);
                    $count=0;
                    while($usr_ord=mysqli_fetch_assoc($exec_quer_ord))
                    {
                        $order_id=$usr_ord["order_id"];
                        $charging_slot=$usr_ord["charging_slot"];
                        $duration=$usr_ord["duration"];
                        $booking_date=$usr_ord["booking_date"];
                        $booking_status=$usr_ord["booking_status"];
                        $evstation_id=$usr_ord["evstation_id"];
                        $oredered_date=$usr_ord["oredered_date"];
                        $ord_custid=$usr_ord["custid"];
                        $ord_custname=$usr_ord["custname"];
                        $payment_status=$usr_ord["payment_status"];
                        $transaction_id=$usr_ord["transaction_id"];
                        $count+=1;

         $user_quer="select * from  user_register where fname='$ord_custname' and user_id='$ord_custid'";
                    $exec_quer=mysqli_query($conn,$user_quer);
                
                    while($usr_s=mysqli_fetch_assoc($exec_quer))
                    {
                        $usr_user_id=$usr_s["user_id"];
                        $usr_fname=$usr_s["fname"];
                        $usr_email=$usr_s["email"];
                        $usr_phone=$usr_s["phone"];
                        
                    

              
                        ?>
                        <tr>
                        <td><?php echo $count; ?></td>
                            <td><?php echo $usr_fname; ?></td>
                            <td><?php echo $usr_phone; ?></td>
                            <td><?php echo $booking_date; ?></td>
                            <td><?php echo $charging_slot; ?></td>
                            <td><?php echo $duration; ?></td>
                            <td><div class="badge bg-success"><h6 class="m-0"><?php echo $payment_status;?> -  <?php echo $transaction_id; ?> </h6></div></td>
                            
                            <td><?php echo $booking_status; ?></td>
                          
                            
                            
                        </tr>
                        <?php } } }?>
                    </tbody>
                    </table>
                </div>
                </div>

            </div>
                  
         
          </div>

        </div>






    </div>
        </div>
                </section>
                </main>

                
  <main id="main">
  <section id="contact" class="contact pt-0">
      <div class="container aos-init aos-animate" data-aos="fade-up">

    
        <div class="row">

          
   

      </div>
    </section>
  
</main>
  

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>