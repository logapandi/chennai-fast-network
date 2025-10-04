<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>ACT Fiber</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    
    <!-- Include Bootstrap & AOS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        .hover-effect:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
  .ott-logo {
    max-height: 60px;
    object-fit: contain;
    transition: transform 0.3s;
  }

  .ott-logo:hover {
    transform: scale(1.1);
  }

  .ott-scroll {
    overflow-x: auto;
    white-space: nowrap;
    padding-bottom: 10px;
  }

  .ott-next {
    display: block;
    margin: 0 auto;
  }

    .hover-scale:hover {
    transform: scale(1.05);
    transition: transform 0.3s ease;
  }
  
  .form-control:focus {
    box-shadow: 0 0 8px rgba(255, 77, 77, 0.5);
    border-color: #ff4d4d;
  }
    </style>
</head>
<body>

<!-- Header -->
<header class="py-2 shadow-sm" style="background-color:red;">
    <div class="container d-flex align-items-center justify-content-between">
        
        <!-- Logo -->
        <a href="#homeSection" class="d-flex align-items-center text-decoration-none">
            <img src="assets/img/logo.png" alt="ACT Fiber Logo" width="50"/>
            <span class="ms-2 h5 text-white fw-bold">ACT Fiber</span>
        </a>

        <!-- Navbar toggler (for mobile) -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <nav class="ms-auto d-flex flex-column flex-lg-row align-items-center">
                <a href="#carouselSection" class="text-white px-3 py-2 rounded text-decoration-none hover-effect">Home</a>
                <a href="#tariffSection" class="text-white px-3 py-2 rounded text-decoration-none hover-effect">Tariff</a>
                <a href="#aboutSection" class="text-white px-3 py-2 rounded text-decoration-none hover-effect">About</a>
                <a href="#contactSection" class="text-white px-3 py-2 rounded text-decoration-none hover-effect">Contact</a>
            </nav>
        </div>
    </div>
</header>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
