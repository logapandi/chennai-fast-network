

<!DOCTYPE html>
<html lang="en">
<head>    <meta name="viewport" content="width=device-width, initial-scale=1" />
     <title>ACT Broadband - Fast & Reliable Internet Service</title>
    <meta name="description" content="ACT Broad band provides premium high-speed internet solutions with uninterrupted connectivity, ideal for homes and businesses.">
    <meta name="keywords" content="ACT Fiber, high-speed internet, broadband service, fiber connection, internet provider, premium internet, reliable connection">
    <meta name="author" content="ACT Fiber">
    <link rel="icon" href="assets/img/logo-1.png" type="image/png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css" />

    <!-- Include Bootstrap & Font Awesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
      /* Prevent body overflow */
body {
    overflow-x: hidden;
    overflow: none; /* hides horizontal overflow */
}
/* Parent container (e.g., #home) */
#home { position: relative; } /* Overlay to darken the background */
 #home { position: relative; } /* Overlay to darken the background */ 
 #home .overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.59); /* Adjust transparency as needed */ z-index: 1; } /* Ensure content is above the overlay */ #home .container { z-index: 2; } .navbar { transition: all 0.3s ease; } .navbar:hover { background-color: #c82333; /* Darker shade on hover */ } .navbar .nav-link { transition: color 0.3s ease, background-color 0.3s ease; border-radius: 5px; } .navbar .nav-link:hover { background-color: rgba(255, 255, 255, 0.2); color: #fff; } .navbar-brand img { transition: transform 0.3s ease; } .navbar-brand:hover img { transform: scale(1.1); } /* Reach out for us */ .icon-card { transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer; } .icon-card:hover { transform: translateY(-5px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); } .icon { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px; } /* priceing */ .ott-container { position: relative; overflow: hidden; width: 100%; max-width: 900px; margin: 0 auto; } .ott-scroll { overflow-x: auto; scroll-behavior: smooth; padding: 10px 0; } .ott-scroll::-webkit-scrollbar { display: none; } .ott-logo { max-height: 80px; cursor: pointer; transition: transform 0.3s; } .ott-logo:hover { transform: scale(1.1); } .ott-next { position: absolute; right: 0; top: 50%; transform: translateY(-50%); border-radius: 50%; padding: 10px 15px; } /* WhatsApp Icon Sticky */ .whatsapp-sticky { position: fixed; bottom: 20px; right: 20px; max-width: 60px; /* prevent too large icon */ max-height: 60px; width: 100%; /* responsive size */ height: auto; z-index: 1000; transition: transform 0.3s ease; overflow: hidden; /* prevents content overflow */ } .whatsapp-sticky img { width: 100%; height: auto; display: block; } .whatsapp-sticky:hover { transform: scale(1.1); } /* Phone Icon Sticky - Left Side */ .phone-sticky { position: fixed; top: 50%; left: 0; /* left side */ transform: translateY(-50%); background-color: #ffffff; /* white background */ color: #000; /* icon color if text */ border-radius: 0 8px 8px 0; /* rounded on right side */ width: 60px; /* box width */ height: 50px; /* box height */ display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); z-index: 1000; transition: transform 0.3s ease; text-decoration: none; } .phone-sticky:hover { transform: translateY(-50%) scale(1.05); } .phone-sticky img { width: 35px; height: 35px; }

/* WhatsApp Icon Sticky - Default: Right Side for Desktop */
.whatsapp-sticky {
    position: fixed;
    bottom: 20px;
    right: 20px; /* default for desktop */
    max-width: 60px; /* prevent too large icon */
    max-height: 60px;
    width: 100%; /* responsive size */
    height: auto;
    z-index: 1000;
    transition: transform 0.3s ease, right 0.3s ease, left 0.3s ease;
    overflow: hidden; /* prevents content overflow */
}

.whatsapp-sticky img {
    width: 100%;
    height: auto;
    display: block;
}

.whatsapp-sticky:hover {
    transform: scale(1.1);
}

/* Media Query for Mobile: Left Side on small screens */
@media (max-width: 768px) {
    .whatsapp-sticky {
        right: auto; /* remove right positioning */
        left: 20px;  /* apply left positioning */
    }
}

.form-control-lg {
    border-radius: 8px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }
  .form-control-lg:focus {
    border-color: #ffcccc;
    box-shadow: 0 0 8px rgba(255, 204, 204, 0.5);
  }
  .btn-light {
    transition: background-color 0.3s ease, color 0.3s ease;
  }
  .btn-light:hover {
    background-color: white;
    color: #ff0000;
  }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark py-3 px-4 shadow-lg sticky-top" style="background-color:red;">
  <div class="container d-flex align-items-center justify-content-between">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#home">
      <img src="assets/img/logo-1.png" alt="Logo" style="height:90px; margin:-22px; width:auto;" />
      <!-- <span class="fw-bold text-white d-none d-lg-inline ms-2">ACT Broadband</span> -->
    </a>

    <!-- Toggler (works on mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links (collapse for mobile) -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link text-white px-3" href="#home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white px-3" href="#pricing">Pricing</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white px-3" href="#about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white px-3" href="#contact">Contact</a>
        </li>
        <li class="nav-item">
          <a href="tel:+916380972066" class="nav-link text-white px-3 fw-bold">
            📞 +91 63809 72066
          </a>
        </li>
      </ul>
    </div>

  </div>
</nav>




<!-- Home Section -->
<section id="home" class="vh-100 d-flex align-items-center text-center text-white position-relative" style="background: url('assets/img/hero-6.png') 50% 10% / cover no-repeat fixed;">
  
  <!-- Overlay -->
  <div class="overlay"></div>

<div class="container position-relative">
    <!-- Phone number visible only on mobile -->
    <h3 class="d-block d-lg-none">+91 63809 72066</h3>

    <h1 class="display-4" style="font-weight:bolder;">
        ACT Broadband - Fast & Reliable Internet 
        <a href="#contact" style="color:yellow; font-weight: bold; text-decoration: none;">
            <br>Start-549/-only
        </a>
    </h1>
    <p>Empowering your connection with premium broadband services.</p>
    <a href="#contact" class="btn btn-light mt-3">Explore Plans</a>
</div>

</section>

<!-- Pricing Section -->
<section id="pricing" class="py-5 bg-light text-center" data-aos="fade-up">
  <div class="container">
   <h2 class="text-danger text-center mb-5" style="font-weight: 700; letter-spacing: 1px;">Pricing Plans</h2>

  
    <!-- Speed Plans -->
      <!-- Speed Plans -->
    <h4 class="text-danger mb-4 text-center" style="font-weight: 700; letter-spacing: 0.5px;">Speed Plans</h4>
    <div class="row g-4 justify-content-center mb-5 text-center">
      
      <!-- 75 Mbps -->
      <div class="col-md-3" data-aos="fade-up">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">75 Mbps</h5>
            <p class="card-text text-danger h5">₹575 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>

      <!-- 150 Mbps -->
      <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">150 Mbps</h5>
            <p class="card-text text-danger h5">₹845 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>

      <!-- 400 Mbps -->
      <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">400 Mbps</h5>
            <p class="card-text text-danger h5">₹1149 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>

      <!-- 1 Gbps -->
      <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">1 Gbps</h5>
            <p class="card-text text-danger h5">₹2999 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>

    </div>

    <!-- Entertainment Plans -->
    <h4 class="text-danger mb-4">Entertainment Plans</h4>
    <div class="row g-4 justify-content-center text-center">

      <!-- 75 Mbps Plan 1 -->
     
      <!-- 75 Mbps Plan 2 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Entertainment 75 Mbps</h5>
            <p class="card-text text-danger h5">₹749 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <!-- OTT Logos -->
            <div class="ott-scroll d-flex gap-3 overflow-auto px-2 mb-3">
              <img src="assets/img/primevideo.png" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/jio.jpeg" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/sunxt.png" alt="OTT 2" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/zee5.jpg" alt="OTT 3" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/450-live_57x57_2.webp" alt="OTT 4" class="ott-logo" style="max-height:40px;">
            </div>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>

      <!-- 150 Mbps Plan 1 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Entertainment 150 Mbps</h5>
            <p class="card-text text-danger h5">₹999 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <!-- OTT Logos -->
            <div class="ott-scroll d-flex gap-3 overflow-auto px-2 mb-3">
               <img src="assets/img/primevideo.png" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/jio.jpeg" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/sunxt.png" alt="OTT 2" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/zee5.jpg" alt="OTT 3" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/450-live_57x57_2.webp" alt="OTT 4" class="ott-logo" style="max-height:40px;">
            </div>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>

      <!-- 150 Mbps Plan 2 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Entertainment 150 Mbps</h5>
            <p class="card-text text-danger h5">₹1099 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <!-- OTT Logos -->
            <div class="ott-scroll d-flex gap-3 overflow-auto px-2 mb-3">
              <img src="assets/img/primevideo.png" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/netflix.png" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/jio.jpeg" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/sunxt.png" alt="OTT 2" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/zee5.jpg" alt="OTT 3" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/450-live_57x57_2.webp" alt="OTT 4" class="ott-logo" style="max-height:40px;">
            </div>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>
       <div class="col-md-4" data-aos="fade-up">
        <div class="card h-100 shadow border-0 rounded-4 text-center">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Entertainment 150 Mbps</h5>
            <p class="card-text text-danger h5">₹1399 / month</p>
            <img src="assets/img/router-1.png" alt="Free Router" class="img-fluid mb-3 mx-auto" style="max-height: 100px;">
            <p class="text-muted mb-3">Free Router Included</p>

            <!-- OTT Logos -->
            <div class="ott-scroll d-flex gap-3 overflow-auto px-2 mb-3">
              <img src="assets/img/primevideo.png" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/netflix.png" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/jio.jpeg" alt="OTT 1" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/sunxt.png" alt="OTT 2" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/zee5.jpg" alt="OTT 3" class="ott-logo" style="max-height:40px;">
              <img src="assets/img/450-live_57x57_2.webp" alt="OTT 4" class="ott-logo" style="max-height:40px;">
            </div>

            <a href="#contact" class="btn btn-danger rounded-pill px-4 mt-auto">Select</a>
          </div>
        </div>
      </div>


    </div>

  </div>
</section>


<!-- Call-to-Action Section -->
<section class="py-5 text-center text-white">
  <div class="container">
    <h2 class="fw-bold text-dark mb-3">Ready to Get Started?</h2>
    <p class="lead mb-4 text-dark ">
      Contact us today and enjoy a <strong style="color:red;" >Free Enquiry</strong> about our broadband plans and services.
    </p>
    <a href="tel:+916380972066" class="btn btn-danger btn-lg fw-bold text-white px-4 py-3 shadow-sm">
      📞 Click to call
    </a>
  </div>
</section>


<!-- About Section -->
<section id="about" class="py-5 bg-white" data-aos="fade-up">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Side: Content -->
      <div class="col-md-6 text-start" data-aos="fade-right">
        <h2 class="mb-4 text-danger">About ACT Fiber</h2>
        <p class="text-muted mb-4">We deliver innovative and tailored broadband solutions to empower your connectivity and growth.</p>
        
        <ul class="list-unstyled">
          <li class="mb-3 d-flex align-items-start">
            <span class="badge bg-danger rounded-circle me-3">1</span>
            <div>
              <h6 class="mb-1">High-Speed Internet</h6>
              <small class="text-muted">Experience blazing fast internet with uninterrupted service.</small>
            </div>
          </li>
          <li class="mb-3 d-flex align-items-start">
            <span class="badge bg-danger rounded-circle me-3">2</span>
            <div>
              <h6 class="mb-1">Reliable Connection</h6>
              <small class="text-muted">Stay connected with robust infrastructure and backup systems.</small>
            </div>
          </li>
          <li class="mb-3 d-flex align-items-start">
            <span class="badge bg-danger rounded-circle me-3">3</span>
            <div>
              <h6 class="mb-1">Affordable Plans</h6>
              <small class="text-muted">Flexible pricing options for all your personal or business needs.</small>
            </div>
          </li>
          <li class="mb-3 d-flex align-items-start">
            <span class="badge bg-danger rounded-circle me-3">4</span>
            <div>
              <h6 class="mb-1">Customer Support</h6>
              <small class="text-muted">24/7 assistance to resolve any issues promptly.</small>
            </div>
          </li>
          <li class="mb-3 d-flex align-items-start">
            <span class="badge bg-danger rounded-circle me-3">5</span>
            <div>
              <h6 class="mb-1">Secure Network</h6>
              <small class="text-muted">Advanced security measures to protect your data and privacy.</small>
            </div>
          </li>
        </ul>
      </div>
      
      <!-- Right Side: Image -->
      <div class="col-md-6 text-center" data-aos="fade-left">
        <img src="assets/img/about-us-right.png" alt="About Image" class="img-fluid rounded shadow-sm">
      </div>
      
    </div>
  </div>
</section>

<!----Reach out to us for ------>

<section class="py-5" style="background-color: #f5f5f5;">
  <div class="container text-center">
    <h2 class="text-danger mb-4">Reach out to us for:</h2>
    <div class="row g-4 justify-content-center">

      <!-- Icon Card -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-lightbulb"></i>
          </div>
          <p class="mb-0">Solving queries</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-file-invoice"></i>
          </div>
          <p class="mb-0">View & Download Bill</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-money-check-dollar"></i>
          </div>
          <p class="mb-0">Pay bill</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-tv"></i>
          </div>
          <p class="mb-0">Add & Remove channel</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-envelope"></i>
          </div>
          <p class="mb-0">Update Email ID & RTN</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-info-circle"></i>
          </div>
          <p class="mb-0">Plan information</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-list-alt"></i>
          </div>
          <p class="mb-0">Change Plan</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-tools"></i>
          </div>
          <p class="mb-0">Troubleshooting</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-clock"></i>
          </div>
          <p class="mb-0">Track request</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-wifi"></i>
          </div>
          <p class="mb-0">Mesh Purchase</p>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="icon-card p-4 bg-white rounded shadow-sm">
          <div class="icon bg-danger text-white rounded-circle mb-3">
            <i class="fas fa-shield-alt"></i>
          </div>
          <p class="mb-0">Safe custody</p>
        </div>
      </div>

    </div>
  </div>
</section>


    <!-- Bottom Offer -->
  <div class="mt-5 p-4 rounded bg-danger shadow-sm text-center " style="border: 2px solid #dc3545; box-shadow: 0 0 10px rgba(220,53,69,0.6); background-color: #fff;">
  <h5 class="text-white mb-2">Recommended for Best Value for Money</h5>
  <p class="h4 text-white ">Get @ <span class="text-white">$549/month</span></p>
</div>

</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-white" data-aos="fade-up">
  <div class="container">
    <div class="row align-items-center justify-content-center">

      <!-- Left Side Image -->
      <div class="col-md-6 mb-4 mb-md-0 text-center" data-aos="fade-right">
        <img src="assets/img/contact-section.png" alt="Contact Us" class="img-fluid rounded shadow-sm" style="max-height: 700px; width: 100%; object-fit: cover;">
      </div>

      <!-- Right Side Form -->
      <div class="col-md-6" data-aos="fade-left">
        <div class="bg-danger p-5 rounded shadow-sm h-100 d-flex flex-column justify-content-between">

          <h3 class="text-white mb-4 text-center">Get In Touch</h3>

          <!-- Form Section -->
          <form action="https://api.web3forms.com/submit" method="POST">
            <input type="hidden" name="access_key" value="68c5edce-3d28-4325-9552-c34f089abf68">

            <div class="mb-3">
              <input type="text" name="name" class="form-control form-control-lg" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <input type="email" name="email" class="form-control form-control-lg" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
              <textarea name="message" class="form-control form-control-lg" rows="5" placeholder="Your Message" required></textarea>
            </div>

            <input type="checkbox" name="botcheck" class="hidden" style="display: none;">

            <div class="d-grid">
              <button type="submit" class="btn btn-light btn-lg fw-bold">Submit</button>
            </div>
          </form>

          <!-- Image Below Form -->
          <div class="mt-4 text-center">
            <img src="assets/img/contact-image.png" alt="Contact Illustration" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 15px;">
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
<!-- Call-to-Action Section -->
<section class="py-5 text-center text-white">
  <div class="container">
    <h2 class="fw-bold text-dark mb-3">Ready to Get Started?</h2>
    <p class="lead mb-4 text-dark ">
      Contact us today and enjoy a <strong>Free Enquiry</strong> about our broadband plans and services.
    </p>
    <a href="tel:+916380972066" class="btn btn-danger btn-lg fw-bold text-white px-4 py-3 shadow-sm">
      📞 Click to call
    </a>
  </div>
</section>



<!-- WhatsApp Sticky Button -->
<a href="https://wa.me/916380972066" target="_blank" class="whatsapp-sticky">
  <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" width="50" />
</a>

<!-- Phone Sticky Button -->
<a href="tel:+916380972066" class="phone-sticky" aria-label="Call us">
  <img src="https://cdn-icons-png.flaticon.com/512/724/724664.png" alt="Call us" width="50" />
</a>


<!-- Footer -->
<footer class="py-4 bg-danger text-white text-center">
  <div class="container">
    <p class="mb-1">ACT BROADBAND CONNECTION PRIVATE LIMITED &copy; 2025 Business. All rights reserved.</p>
    <p class="mb-0">Designed by 
      <a href="https://sldigitalinfo.in" target="_blank" class="text-warning text-decoration-none">
        SL Digital Info
      </a>
    </p>
  </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800 });
</script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const nextBtn = document.querySelector('.ott-next');
    const scrollContainer = document.querySelector('.ott-scroll');
    
    nextBtn.addEventListener('click', () => {
      scrollContainer.scrollBy({
        left: 300,
        behavior: 'smooth'
      });
    });
  });
</script>
<!-- Bootstrap JS -->

  <script language="JavaScript">
    var frmvalidator  = new Validator("contactform");
    frmvalidator.addValidation("name","req","Please provide your name");
    frmvalidator.addValidation("email","req","Please provide your email");
    frmvalidator.addValidation("email","email",
      "Please enter a valid email address");
    </script>
    
<!-- Custom JS -->
<script src="js/script.js"></script>
</body>
</html>
