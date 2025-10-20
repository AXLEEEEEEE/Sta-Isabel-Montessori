<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact - Sta. Isabel Montessori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="contact.css" />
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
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
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <!-- ===== HERO CONTACT SECTION ===== -->
    <section class="hero">
        <h1>Contact Us</h1>
        <p>We’re here to assist you. Reach out with any questions or concerns.</p>
        <button class="btn btn-primary" onclick="location.href='contact.php'">Send a Message</button>
    </section>

    <!-- ===== CONTACT SECTION ===== -->
    <section class="contact-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Contact Us</h2>

            <!-- Unified Box -->
            <div class="contact-box-wrapper p-4">
                <div class="row g-4">

                    <!-- Left Column: Contact Info with Icons -->
                    <div class="col-lg-5">
                        <div class="contact-box">
                            <i class="fas fa-envelope"></i>
                            <h4>General Inquiries</h4>
                            <p>Sta.Isabel_Montessori@yahoo.com.ph</p>
                            <p><i class="fas fa-phone-alt"></i> (045) 800 6566</p>
                        </div>
                        <div class="contact-box">
                            <i class="fas fa-user-graduate"></i>
                            <h4>Admission</h4>
                            <p>admission.tms@gmail.com</p>
                        </div>
                        <div class="contact-box">
                            <i class="fas fa-money-bill-wave"></i>
                            <h4>Tuition and Assessment</h4>
                            <p>cashier.tms@gmail.com</p>
                        </div>
                        <div class="contact-box">
                            <i class="fas fa-file-alt"></i>
                            <h4>School Records</h4>
                            <p>tms.enroll@gmail.com</p>
                        </div>
                        <div class="contact-box">
                            <i class="fas fa-users-cog"></i>
                            <h4>Human Resource</h4>
                            <p>tmshrdept2019@gmail.com</p>
                        </div>
                    </div>

                    <!-- Right Column: Contact Form -->
                    <div class="col-lg-7">
                        <form class="contact-form" action="#" method="POST">
                            <h4>Send a Message</h4>
                            <div class="mb-3">
                                <input type="text" id="name" name="name" class="form-control" placeholder="Full Name"
                                    required>
                            </div>
                            <div class="mb-3">
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="Email Address" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" id="subject" name="subject" class="form-control"
                                    placeholder="Subject" required>
                            </div>
                            <div class="mb-3">
                                <textarea id="message" name="message" class="form-control" rows="5"
                                    placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="submit-btn">Send Message</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ===== OFFICE HOURS SECTION ===== -->
    <section class="office-hours-section py-5">
        <div class="container text-center">
            <h2 class="section-title mb-4">Office Hours</h2>
            <p class="office-hours-text">Mondays – Fridays : 8:00 AM to 5:00 PM</p>
        </div>
    </section>

    <!-- ===== GOOGLE MAPS SECTION ===== -->
    <section class="gmaps-section py-5">
        <div class="container text-center">
            <h2 class="section-title mb-4">Find Us Here</h2>
            <div class="map-wrapper">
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
                        <img src="image/Logo/Bagong Pilipinas Logo.jpg" alt="Bagong Pilipinas Logo" class="footer-icon">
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
                <p class="developer-credit mb-0">Website Developer: Adrian Paul C. Padilla</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>