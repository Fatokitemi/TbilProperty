<!DOCTYPE html>
<html lang="en">
<head>
  
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tbil Properties</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    
  </style>
</head>

<body>
<!-- ================= NAVIGATION ================= -->
<nav class="navbar navbar-expand-lg" style="background-color: black;">
  <div class="container">

    <!-- LOGO -->
    <a class="navbar-brand fw-bold text-white" href="#">
      <img src="assets/img/logo.png" alt="logo" style="height:45px; margin-right:10px;">
     
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <!-- Left Menu Items -->
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="buy.php">Buy</a>
        </li>
         <li class="nav-item">
          <a class="nav-link text-white" href="rent.php">Rent</a>
        </li>
      

         <!-- DIGITAL MARKETING DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
            Property Management
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
           
            <li><a class="dropdown-item" href="property_management.php">Property Management</a></li>
            <li><a class="dropdown-item" href="building.php">Building Construction</a></li>
          </ul>
        </li>


        <!-- DIGITAL MARKETING DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
            Digital Marketing Services
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
           
            <li><a class="dropdown-item" href="https://tbildigital.com/website-design/">Website Design</a></li>
            <li><a class="dropdown-item" href="https://tbildigital.com/ppc-services/">PPC Services</a></li>
            <li><a class="dropdown-item" href="https://tbildigital.com/seo-services/">SEO Services</a></li>
            <li><a class="dropdown-item" href="https://tbildigital.com/smm-services/">SMM Services</a></li>
          </ul>
        </li>

        <!-- BOOK A FLIGHT DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
            Book a Flight Ticket
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="https://www.tbils.com/">Local Flights</a></li>
            <li><a class="dropdown-item" href="https://www.tbils.com/">International Flights</a></li>
            <li><a class="dropdown-item" href="https://www.tbils.com/visa-application">Visa Assistance</a></li>
            <li><a class="dropdown-item" href="https://www.tbils.com/apply/study-abroad">Study Abroad</a></li>
          </ul>
        </li>
      </ul>

      <!-- Right-side Login/Signup Buttons -->
      <div class="d-flex ms-auto">
        <a href="login.php" class="btn btn-outline-light"style="margin-right:30px;">Login</a>
        <a href="registration.php" class="btn btn-light me-2">Sign Up / Post a Property</a>
        
      </div>
    </div>
  </div>
</nav>
