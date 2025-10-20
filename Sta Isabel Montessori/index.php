 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1" />
     <title>Sta. Isabel Montessori - Home</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- Font Awesome for Icons -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
     <link href="index.css" rel="stylesheet">
 </head>

 <body>

     <!-- NAVBAR -->
     <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
         <div class="container">
             <a class="navbar-brand d-flex align-items-center" href="index.php">
                 <img src="image/Logo/Logo.jpg" alt="Logo" class="nav-logo">
                 <span class="fw-bold">Sta.Isabel Montessori</span>
             </a>
             <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                 <span class="navbar-toggler-icon"></span>
             </button>
             <div class="collapse navbar-collapse" id="navbarNav">
                 <ul class="navbar-nav ms-auto">
                     <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                     <li class="nav-item dropdown">
                         <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button"
                             data-bs-toggle="dropdown" aria-expanded="false">
                             About Us
                         </a>
                         <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
                             <li><a class="dropdown-item" href="our_school.php">Our School</a></li>
                             <li><a class="dropdown-item" href="history.php">History</a></li>
                         </ul>
                     </li>



                     <li class="nav-item"><a class="nav-link" href="programs.php">Programs&Events</a></li>
                     <li class="nav-item"><a class="nav-link" href="admissions.php">Admissions</a></li>
                     <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                 </ul>
             </div>
         </div>
     </nav>

     <!-- HERO -->
     <section class="hero d-flex align-items-center">
         <div class="overlay"></div>
         <div class="container position-relative text-white text-center">
             <h1 class="hero-title">Building Bright Futures</h1>
             <p class="hero-subtitle">From Elementary to Senior High School</p>
             <a href="admissions.html" class="btn btn-warning btn-lg">Admission Now</a>
         </div>
     </section>

     <!-- WELCOME SECTION -->
     <section class="welcome py-5">
         <div class="container">
             <div class="row align-items-center">
                 <!-- Logo -->
                 <div class="col-md-4 text-center mb-4 mb-md-0">
                     <img src="image/Logo/Logo.jpg" alt="School Logo" class="welcome-logo">
                 </div>
                 <!-- Text -->
                 <div class="col-md-8 text-center text-md-start">
                     <h5 class="welcome-subtitle">Welcome to</h5>
                     <h2 class="welcome-title">Sta.Isabel Montessori</h2>
                     <p class="lead">
                         Sta. Isabel Montessori is a private DepEd-accredited school committed to providing
                         quality education from Elementary to Senior High School. We aim to nurture lifelong learners
                         and responsible leaders of tomorrow.
                     </p>
                     <p>
                         With a holistic curriculum, dedicated teachers, and strong values formation,
                         we are shaping the next generation of achievers.
                     </p>
                     <a href="about.php" class="btn btn-warning btn-lg fw-bold">History</a>
                 </div>
             </div>
         </div>
     </section>

     <!-- MISSION & VISION -->
     <section class="py-5 bg-light">
         <div class="container">
             <h2 class="section-title text-center mb-5">Mission & Vision</h2>
             <div class="row g-4">
                 <div class="col-md-6">
                     <div class="p-4 shadow-sm bg-white h-100">
                         <h4 class="text-warning fw-bold">Our Mission</h4>
                         <p>
                             To provide a Christ-centered and holistic education that develops competent, compassionate,
                             and responsible individuals who will contribute positively to society.
                         </p>
                     </div>
                 </div>
                 <div class="col-md-6">
                     <div class="p-4 shadow-sm bg-white h-100">
                         <h4 class="text-warning fw-bold">Our Vision</h4>
                         <p>
                             Sta. Isabel Montessori envisions itself as a leading institution of learning
                             recognized for academic excellence, values formation, and service to the community.
                         </p>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <!-- STA ISABEL MARCH SONG -->
     <section class="school-song py-5">
         <div class="container text-center">
             <h2 class="section-title mb-4">Sta.Isabel March</h2>

         </div>
     </section>

     <!-- OUR CURRICULUM -->
     <section class="curriculum py-5 bg-light">
         <div class="container text-center">
             <h2 class="section-title mb-5">Our Curriculum and Uniform</h2>
             <div class="row g-4">
                 <!-- Preschool -->
                 <div class="col-md-3">
                     <div class="card shadow-sm h-100">
                         <img src="image/Uniform/Pre-School.jpg" class="card-img-top" alt="Preschool">
                         <div class="card-body">
                             <h5 class="card-title">Preschool</h5>
                             <p class="card-text">Nurturing young minds with love and creativity.</p>
                             <a href="programs.html#preschool" class="btn btn-warning w-100">Enroll Now</a>
                         </div>
                     </div>
                 </div>
                 <!-- Grade School -->
                 <div class="col-md-3">
                     <div class="card shadow-sm h-100">
                         <img src="image/Uniform/Intermediate Level.jpg" class="card-img-top" alt="Grade School">
                         <div class="card-body">
                             <h5 class="card-title">Intermediate Level</h5>
                             <p class="card-text">Strong foundations in academics and values.</p>
                             <a href="programs.html#gradeschool" class="btn btn-warning w-100">Enroll Now</a>
                         </div>
                     </div>
                 </div>
                 <!-- Junior High -->
                 <div class="col-md-3">
                     <div class="card shadow-sm h-100">
                         <img src="image/Uniform/Junior high School.jpg" class="card-img-top" alt="Junior High School">
                         <div class="card-body">
                             <h5 class="card-title">Junior High School</h5>
                             <p class="card-text">Preparing learners for higher education and life skills.</p>
                             <a href="programs.html#juniorhigh" class="btn btn-warning w-100">Enroll Now</a>
                         </div>
                     </div>
                 </div>
                 <!-- Senior High -->
                 <div class="col-md-3">
                     <div class="card shadow-sm h-100">
                         <img src="image/Uniform/Senior High School.jpg" class="card-img-top" alt="Senior High School">
                         <div class="card-body">
                             <h5 class="card-title">Senior High School</h5>
                             <p class="card-text">Academic and technical tracks for future success.</p>
                             <a href="programs.html#seniorhigh" class="btn btn-warning w-100">Enroll Now</a>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <!-- SENIOR HIGH SCHOOL ACADEMIC TRACK WITH ICONS -->
     <section class="shs-track py-5 bg-light">
         <div class="container text-center">
             <h2 class="section-title mb-5">Senior High School Academic Track</h2>
             <div class="row g-4 justify-content-center">

                 <div class="col-md-3">
                     <div class="card shadow-sm h-100 track-card">
                         <div class="card-body">
                             <i class="fas fa-flask fa-2x mb-2"></i>
                             <h5 class="card-title">STEM</h5>
                             <p class="card-text">Science, Technology, Engineering, Math</p>
                         </div>
                     </div>
                 </div>

                 <div class="col-md-3">
                     <div class="card shadow-sm h-100 track-card">
                         <div class="card-body">
                             <i class="fas fa-chart-line fa-2x mb-2"></i>
                             <h5 class="card-title">ABM</h5>
                             <p class="card-text">Accountancy, Business, Management</p>
                         </div>
                     </div>
                 </div>

                 <div class="col-md-3">
                     <div class="card shadow-sm h-100 track-card">
                         <div class="card-body">
                             <i class="fas fa-user-graduate fa-2x mb-2"></i>
                             <h5 class="card-title">HUMSS</h5>
                             <p class="card-text">Humanities and Social Sciences</p>
                         </div>
                     </div>
                 </div>

             </div>
         </div>
     </section>

     <!-- PRODIGY Courses Section -->
     <section class="prodigy-courses py-5">
         <div class="container text-center">
             <div class="header mb-3">
                 <h1>Sta.Isabel Montessori Nueva Ecija Inc.</h1>
             </div>

             <div class="partner mb-4">
                 <p>In Partnership with</p>
             </div>

             <div class="title mb-4">
                 <h2>PRODIGY <br> Music Studio and Learning Center</h2>
             </div>

             <div class="subtitle mb-3">
                 <h4>Courses Offered:</h4>
             </div>

             <div class="courses d-flex flex-wrap justify-content-center gap-4">
                 <!-- Music Courses -->
                 <div class="course-card">
                     <i class="fas fa-music course-icon"></i>
                     <p>Piano</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-microphone course-icon"></i>
                     <p>Voice</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-guitar course-icon"></i>
                     <p>Guitar</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-guitar course-icon"></i>
                     <p>Ukulele</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-drum course-icon"></i>
                     <p>Drums</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-music course-icon"></i>
                     <p>Violin</p>
                 </div>

                 <!-- Other Courses -->
                 <div class="course-card">
                     <i class="fas fa-swimmer course-icon"></i>
                     <p>Swimming</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-paint-brush course-icon"></i>
                     <p>Painting</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-child course-icon"></i>
                     <p>Dancing</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-hand-rock course-icon"></i>
                     <p>Mix Martial Arts</p>
                 </div>
                 <div class="course-card">
                     <i class="fas fa-tv course-icon"></i>
                     <p>TV Acting & Modelling</p>
                 </div>
             </div>

             <div class="enroll mt-4">
                 <button class="btn btn-warning btn-lg">ENROLL NOW</button>
             </div>
         </div>
     </section>



     <section class="activities py-5">
         <div class="container text-center">
             <h2 class="section-title mb-5">School Activities</h2>
             <div class="row g-4">
                 <div class="col-md-3">
                     <div class="activity-card">
                         <img src="image/Sports.jpg" alt="Sports & Games" class="activity-img">
                         <h5 class="activities-title mt-3">Sports & Games</h5>
                         <p class="activities-text">Encouraging teamwork, discipline, and physical fitness.</p>
                     </div>
                 </div>
                 <div class="col-md-3">
                     <div class="activity-card">
                         <img src="image/music.jpg" alt="Music & Arts" class="activity-img">
                         <h5 class="activities-title mt-3">Music & Arts</h5>
                         <p class="activities-text">Nurturing creativity through performances and art activities.</p>
                     </div>
                 </div>
                 <div class="col-md-3">
                     <div class="activity-card">
                         <img src="image/Science Month.jpg" alt="Science & Tech" class="activity-img">
                         <h5 class="activities-title mt-3">Science & Tech</h5>
                         <p class="activities-text">Promoting innovation and critical thinking through experiments.</p>
                     </div>
                 </div>
                 <div class="col-md-3">
                     <div class="activity-card">
                         <img src="image/Backyard Camping.jpg" alt="Backyard Camping" class="activity-img">
                         <h5 class="activities-title mt-3">Backyard Camping</h5>
                         <p class="activities-text">Building camaraderie and outdoor skills through fun camping
                             activities.</p>
                     </div>
                 </div>
             </div>
         </div>
     </section>



     <!-- ACHIEVEMENTS SECTION -->
     <section class="achievements py-5">
         <div class="container text-center">
             <h2 class="section-title mb-5">Our Achievements</h2>
             <div class="row g-4">
                 <div class="col-md-4 achievement-item">
                     <i class="fas fa-award achievement-icon"></i>
                     <h3 class="achievement-number">120+</h3>
                     <p class="achievement-text">Academic Awards & Recognition</p>
                 </div>
                 <div class="col-md-4 achievement-item">
                     <i class="fas fa-trophy achievement-icon"></i>
                     <h3 class="achievement-number">50+</h3>
                     <p class="achievement-text">Sports Championships</p>
                 </div>
                 <div class="col-md-4 achievement-item">
                     <i class="fas fa-graduation-cap achievement-icon"></i>
                     <h3 class="achievement-number">100%</h3>
                     <p class="achievement-text">Passing Rate in National Exams</p>
                 </div>
             </div>
         </div>
     </section>

     <!-- NEWS & EVENTS SECTION -->
     <section class="news-events py-5">
         <div class="container text-center">
             <h2 class="section-title mb-5">Recent News & Events</h2>

             <div class="news-carousel">
                 <div class="news-carousel-inner">

                     <div class="card">
                         <img src="image/Science Month.jpg" class="card-img-top" alt="News 1">
                         <div class="card-body">
                             <h5 class="card-title">Science Fair 2025</h5>
                             <p class="card-text">Our students showcased amazing projects in the annual science fair.
                             </p>
                         </div>
                     </div>

                     <div class="card">
                         <img src="image/Sports.jpg" class="card-img-top" alt="News 2">
                         <div class="card-body">
                             <h5 class="card-title">Sports Fest</h5>
                             <p class="card-text">A week-long celebration of sports and teamwork across all grade
                                 levels.</p>
                         </div>
                     </div>

                     <div class="card">
                         <img src="image/taekwondo.jpg" class="card-img-top" alt="News 3">
                         <div class="card-body">
                             <h5 class="card-title">11<sup>th</sup> Tirak Taekwondo International Tournament 2025</h5>
                             <p class="card-text">Taekwondo Silver and Bronze Medalist</p>
                         </div>
                     </div>

                 </div>
             </div>
         </div>
     </section>

     <!-- FACILITIES SECTION -->
     <section class="facilities py-5">
         <div class="container text-center">
             <h2 class="section-title mb-5">Our Facilities</h2>
             <div class="row g-4">
                 <div class="col-md-4">
                     <img src="image/Library.jpg" class="img-fluid rounded shadow-sm facility-img" alt="Library">
                     <p class="mt-2 facility-text">Modern Library</p>
                 </div>
                 <div class="col-md-4">
                     <img src="image/Science Lab.jpg" class="img-fluid rounded shadow-sm facility-img"
                         alt="Science Lab">
                     <p class="mt-2 facility-text"> Science Laboratories</p>
                 </div>
                 <div class="col-md-4">
                     <img src="image/Gym.jpg" class="img-fluid rounded shadow-sm facility-img" alt="Sports Area">
                     <p class="mt-2 facility-text">Sports Facilities</p>
                 </div>
             </div>
         </div>
     </section>


     <!-- ACCREDITATIONS & AFFILIATES -->
     <section class="affiliates py-5 bg-white">
         <div class="container text-center">
             <h2 class="section-title mb-5">Accreditations</h2>

             <div class="row justify-content-center g-4">
                 <!-- DepEd -->
                 <div class="col-6 col-md-3">
                     <div class="affiliate-box">
                         <img src="image/Logo/Deped Logo.png" class="affiliate-logo" alt="DepEd">
                         <p class="mt-2">DepEd Recognized</p>
                     </div>
                 </div>

                 <!-- PAASCU -->
                 <div class="col-6 col-md-3">
                     <div class="affiliate-box">
                         <img src="image/Logo/Paascu.png" class="affiliate-logo" alt="PAASCU">
                         <p class="mt-2">PAASCU Accredited</p>
                     </div>
                 </div>

                 <!-- TESDA -->
                 <div class="col-6 col-md-3">
                     <div class="affiliate-box">
                         <img src="image/Logo/Tesda.png" class="affiliate-logo" alt="TESDA">
                         <p class="mt-2">TESDA Certified</p>
                     </div>
                 </div>

                 <!-- CHED -->
                 <div class="col-6 col-md-3">
                     <div class="affiliate-box">
                         <img src="image/Logo/Ched Logo.png" class="affiliate-logo" alt="CHED">
                         <p class="mt-2">CHED Recognized</p>
                     </div>
                 </div>
             </div>
         </div>
     </section>


     <!-- AT A GLANCE SECTION -->
     <section class="glance-section py-5">
         <div class="container text-center">
             <h2 class="section-title mb-5">STA ISABEL MONTESSORI <span>AT A GLANCE</span></h2>
             <div class="row g-4">

                 <!-- Item 1 -->
                 <div class="col-6 col-md-4 col-lg">
                     <div class="glance-item">
                         <i class="fas fa-users"></i>
                         <h3>41% / 59%</h3>
                         <p>Male / Female Inclusive Population</p>
                     </div>
                 </div>

                 <!-- Item 2 -->
                 <div class="col-6 col-md-4 col-lg">
                     <div class="glance-item">
                         <i class="fas fa-trophy"></i>
                         <h3>71%</h3>
                         <p>University Qualifiers</p>
                     </div>
                 </div>

                 <!-- Item 3 -->
                 <div class="col-6 col-md-4 col-lg">
                     <div class="glance-item">
                         <i class="fas fa-graduation-cap"></i>
                         <h3>90%</h3>
                         <p>Licensed Professional Teachers</p>
                     </div>
                 </div>

                 <!-- Item 4 -->
                 <div class="col-6 col-md-4 col-lg">
                     <div class="glance-item">
                         <i class="fas fa-award"></i>
                         <h3>32</h3>
                         <p>Accreditations & Affiliates</p>
                     </div>
                 </div>

                 <!-- Item 5 -->
                 <div class="col-6 col-md-4 col-lg">
                     <div class="glance-item">
                         <i class="fas fa-user-check"></i>
                         <h3>100%</h3>
                         <p>Vaccinated Teaching & Non-Teaching Staff</p>
                     </div>
                 </div>

             </div>
         </div>
     </section>
     <!-- FAQ SECTION -->
     <section class="faq py-5 bg-light">
         <div class="container">
             <h2 class="section-title text-center mb-5">Frequently Asked Questions</h2>
             <div class="accordion" id="faqAccordion">
                 <div class="accordion-item">
                     <h2 class="accordion-header" id="faq1">
                         <button class="accordion-button" type="button" data-bs-toggle="collapse"
                             data-bs-target="#collapse1">
                             What are the admission requirements?
                         </button>
                     </h2>
                     <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                         <div class="accordion-body">
                             Birth certificate, report cards, recommendation letter, and accomplished application form.
                         </div>
                     </div>
                 </div>
                 <div class="accordion-item">
                     <h2 class="accordion-header" id="faq2">
                         <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                             data-bs-target="#collapse2">
                             Are uniforms mandatory?
                         </button>
                     </h2>
                     <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                         <div class="accordion-body">
                             Yes, all students must wear the official school uniform.
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <!-- GOOGLE MAPS SECTION -->
     <section class="maps py-5">
         <div class="container text-center">
             <h2 class="section-title mb-5">Find Us</h2>
             <div class="ratio ratio-16x9 maps-frame">
                 <iframe
                     src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3848.3958612164183!2d120.85154651019484!3d15.300707359492675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396dffb0b6919ed%3A0x4d148b421919a052!2sSta.%20Isabel%20Montessori%20(N.%20E.)%20Inc.!5e0!3m2!1sen!2sph!4v1759054900767!5m2!1sen!2sph"></iframe>
             </div>
         </div>
     </section>


     <!-- FOOTER -->
     <footer class="footer text-white py-5">
         <div class="container">
             <div class="row">
                 <!-- Logos + Motto -->
                 <div class="col-md-4 text-center text-md-start mb-4 mb-md-0">
                     <div
                         class="footer-logos d-flex justify-content-center justify-content-md-start align-items-center mb-3">
                         <!-- School Logo -->
                         <img src="image/Logo/Logo.jpg" alt="School Logo" class="footer-logo">
                         <!-- DepEd Logo -->
                         <img src="image/Logo/Deped Logo.png" alt="DepEd Logo" class="footer-icon">
                         <!-- Bagong Pilipinas Logo -->
                         <img src="image/Logo/Bagong Pilipinas Logo.jpg" alt="Bagong Pilipinas Logo"
                             class="footer-icon">
                     </div>
                     <h5 class="fw-bold">Sta.Isabel Montessori</h5>
                     <p>"Building Bright Futures, One Student at a Time."</p>
                 </div>

                 <!-- School Info -->
                 <div class="col-md-4 text-center mb-4 mb-md-0">
                     <h5 class="fw-bold">School Information</h5>
                     <p class="mb-1">DepEd Accredited Private School</p>
                     <p class="mb-1">Serving Kindergarten to Senior High School</p>
                     <p class="mb-1">Committed to Academic Excellence & Values Formation</p>
                 </div>

                 <!-- Contact Info -->
                 <div class="col-md-4 text-center text-md-start">
                     <h5 class="fw-bold">Contact Us</h5>
                     <p class="mb-1">Brgy Sto Cristo San Antonio, Nueva Ecija, Philippines</p>
                     <p class="mb-1">Phone: (044) 123-4567</p>
                     <p class="mb-1">Email: info@staisabel.edu.ph</p>
                     <p class="mb-1">
                         <a href="https://www.facebook.com/YourSchoolPage" target="_blank">
                             <i class="fab fa-facebook fa-lg me-2"></i>Facebook Page
                         </a>
                     </p>
                 </div>

             </div>

             <hr class="my-4 border-light">
             <div class="text-center">
                 <p class="mb-0">&copy; 2025 Sta.Isabel Montessori. All Rights Reserved.</p>
             </div>
         </div>
     </footer>


     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 </body>

 </html>