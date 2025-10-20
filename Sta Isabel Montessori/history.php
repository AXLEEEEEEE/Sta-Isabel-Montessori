<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>History School - Sta. Isabel Montessori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="history.css" />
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
                            <li><a class="dropdown-item" href="our_school.php">Our School</a></li>
                            <li><a class="dropdown-item active" href="history.php">History</a></li>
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
        <h1>Our History</h1>
        <p>Tracing the legacy of excellence and commitment through the years</p>
        <button class="btn btn-primary" onclick="location.href='history.php'">Learn More</button>
    </section>

    <!-- HISTORY SECTION -->
    <section class="history-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Our History</h2>

            <!-- Row 1 -->
            <div class="row align-items-center mb-5">
                <div class="col-md-6">
                    <div class="history-text">
                        <h4>Founded in 1998</h4>
                        <p>
                            The school began with a mission to provide quality education to the local community,
                            starting with only a handful of classrooms and passionate teachers.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <img src="image/founding.jpg" alt="School founding" class="history-img">
                </div>
            </div>

            <!-- Row 2 -->
            <div class="row align-items-center mb-5 flex-md-row-reverse">
                <div class="col-md-6">
                    <div class="history-text">
                        <h4>Expansion in 2005</h4>
                        <p>
                            With growing student enrollment, new buildings and facilities were added to accommodate
                            Junior and Senior High School departments.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <img src="image/extension.jpg" alt="Expansion" class="history-img">
                </div>
            </div>

            <!-- Row 3 -->
            <div class="row align-items-center mb-5">
                <div class="col-md-6">
                    <div class="history-text">
                        <h4>Present Day</h4>
                        <p>
                            Today, the institution continues to uphold excellence, integrating modern facilities,
                            innovative teaching methods, and holistic student development.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <img src="image/present.jpg" alt="Modern campus" class="history-img">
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