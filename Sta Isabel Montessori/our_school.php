<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Our School - Sta. Isabel Montessori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="our_school.css" />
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
                    <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            About Us
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
                            <li><a class="dropdown-item active" href="our_school.php">Our School</a></li>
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


    <!-- HERO SECTION -->
    <section class="hero">
        <h1>Our School</h1>
        <p>Your future begins in SIMS</p>
        <button class="btn btn-primary" onclick="location.href='admissions.php'">Enroll Now</button>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Content -->
                <div class="col-md-6">
                    <h2 class="section-title mb-3">Sta.Isabel Montessori School</h2>
                    <p>
                        Sta. Isabel Montessori provides quality education from Elementary to Senior High School.
                        Our mission is to guide students to achieve excellence both in academics and character
                        development.
                    </p>
                    <p>
                        We take pride in our dedicated faculty, modern facilities, and student-centered approach that
                        prepares learners for the future.
                    </p>
                </div>

                <!-- Right Image -->
                <div class="col-md-6 text-center">
                    <img src="image/school-building.jpg" alt="School Image" class="img-fluid rounded shadow">
                </div>

            </div>
        </div>
    </section>

    <!-- MISSION VISION VALUES -->
    <section class="mission-vision-values py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <h2 class="section-title">Our Mission, Vision & Values</h2>
            </div>

            <div class="row g-4">
                <!-- Mission -->
                <div class="col-md-4">
                    <div class="mv-card p-4 shadow-sm text-center">
                        <h3 class="sub-title">Our Mission</h3>
                        <p>
                            Our mission is to provide quality education that nurtures students’ potential,
                            builds character, and prepares them to become responsible citizens in society.
                        </p>
                    </div>
                </div>

                <!-- Vision -->
                <div class="col-md-4">
                    <div class="mv-card p-4 shadow-sm text-center">
                        <h3 class="sub-title">Our Vision</h3>
                        <p>
                            Our vision is to be a leading institution that empowers learners with knowledge,
                            skills, and values, enabling them to thrive in a global community.
                        </p>
                    </div>
                </div>

                <!-- Values -->
                <div class="col-md-4">
                    <div class="mv-card p-4 shadow-sm text-center">
                        <h3 class="sub-title">Our Core Values</h3>
                        <p>
                            We uphold the values of Integrity, Excellence, Discipline, and Compassion,
                            guiding every student in their journey toward personal and academic growth.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <hr class="styled-hr">

    <!-- QUALITY POLICY SECTION -->
    <section class="quality-policy py-5">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side: Title and Text -->
                <div class="col-md-6">
                    <h2 class="section-title">Quality Policy</h2>
                    <p class="policy-text">
                        We are committed to providing quality education that nurtures
                        excellence, innovation, and integrity. Our goal is to develop
                        lifelong learners who are prepared to contribute positively
                        to society.
                    </p>
                </div>

                <!-- Right Side: Slideshow -->
                <div class="col-md-6">
                    <div id="policyCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="image/Library.jpg" class="d-block w-100" alt="Slide 1">
                            </div>
                            <div class="carousel-item">
                                <img src="image/Science Lab.jpg" class="d-block w-100" alt="Slide 2">
                            </div>
                            <div class="carousel-item">
                                <img src="image/Gym.jpg " class="d-block w-100" alt="Slide 3">
                            </div>
                        </div>
                        <!-- Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#policyCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#policyCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>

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
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>