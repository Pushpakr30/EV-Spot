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
            <li><a class="nav-link active" href="addtechnician.php">Technician Team</a></li>
            <li><a class="nav-link " href="service_request.php">Service Request</a></li>
            <li><a class="nav-link " href="admin_view_completedorders.php">Completed Orders</a></li>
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
                <h1 class="p-5 ">Create and Manage - Technician Team</h1>
               
              </div>
        </div>
      </div>
    </div>

  </section><!-- End Hero -->

  <main id="main">

  <div class="container">
      <div class="row">

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-light">Add Technician</div>
                <div class="card-body">
                <form action="add_technician.php" method="POST"  enctype="multipart/form-data">
                    <div class="row my-2">
                        <div class="col">
                        <input type="text" class="form-control" placeholder="Enter Name" name="name" required>
                        </div>
                     
                    </div>
                    <div class="row  my-2">
                       
                        <div class="col">
                        <input type="text" class="form-control" placeholder="Enter Phone No" pattern="[1-9]{1}[0-9]{9}" maxlength="10"  name="contact"  required>
                        </div>
                        <div class="col">
                        <input type="file" class="form-control" placeholder="Choose Profile pic" name="image" required>
                        </div>
                    </div>
                   
                
                    <div class="row  my-2">
                        <div class="col">
                        <input type="text" class="form-control" placeholder="Enter Username" name="username" required>
                        </div>
                        <div class="col">
                        <input type="password" class="form-control" placeholder="Enter Password"   name="password"  required>
                        </div>
                    </div>
                    <div class="row  my-2">
                        <div class="col">
                        <input type="submit" value="Add Technician" class="form-control btn btn-success">
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-light">View Technician</div>
                <div class="card-body">
                <table class="table table-striped border">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Profile</th>
                        <th colspan="2">Action</th>
                        
                        
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                    require_once("session.php");
                    $query="select * from technician";
                    $exec=mysqli_query($conn,$query);
         
                    while($i=mysqli_fetch_assoc($exec))
                    {
                        $technician_id=$i["technician_id"];
                        $name=$i["name"];
                        $contact=$i["contact"];
                        $profilepic=$i["profilepic"];
                        $username=$i["username"];
                        
                      
                        ?>
                        <tr>
                            <td><?php echo $name; ?></td>
                            <td><?php echo $contact; ?></td>
                            <td><img src="uploads/<?php echo $profilepic; ?>" alt="profile" width="80px;"/></td>
                            <td><a href="deletetech.php?dele_tech=<?php echo $username; ?>" class="btn btn-danger">Delete</a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
     </div>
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