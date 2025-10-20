<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Programs&Events - Sta. Isabel Montessori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="programs.css" />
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
                            <li><a class="dropdown-item" href="history.php">History</a></li>
                        </ul>
                    </li>



                    <li class="nav-item"><a class="nav-link active" href="programs.php">Programs&Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="admissions.php">Admissions</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <!-- HERO SECTION: PROGRAMS & EVENTS -->
    <section class="hero">
        <h1>Programs & Events</h1>
        <p>Explore our exciting school programs and upcoming events</p>
        <button class="btn btn-primary" onclick="location.href='programs-events.php'">Learn More</button>
    </section>

    <!-- ===== STA. ISABEL CALENDAR SECTION ===== -->
    <section class="calendar-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Sta. Isabel Calendar</h2>

            <div class="row g-4">

                <!-- Event 1 -->
                <div class="col-md-4">
                    <div class="event-card">
                        <div class="event-date">
                            <span class="day">12</span>
                            <span class="month">Oct</span>
                        </div>
                        <h5>Science Fair</h5>
                        <p>Join us for our annual school Science Fair showcasing student projects and innovations.</p>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="col-md-4">
                    <div class="event-card">
                        <div class="event-date">
                            <span class="day">25</span>
                            <span class="month">Oct</span>
                        </div>
                        <h5>Parents’ Day</h5>
                        <p>A special day to engage parents in school activities and celebrate student achievements.</p>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="col-md-4">
                    <div class="event-card">
                        <div class="event-date">
                            <span class="day">15</span>
                            <span class="month">Nov</span>
                        </div>
                        <h5>Sports Fest</h5>
                        <p>Our annual Sports Fest encourages teamwork, sportsmanship, and physical fitness.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== LATEST EVENTS SECTION ===== -->
    <section class="latest-events-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Latest Events</h2>
            <div class="row g-4">

                <!-- Event 1 -->
                <div class="col-md-4">
                    <div class="event-card">
                        <img src="image/Science Month.jpg" alt="Event 1" class="event-img">
                        <h5 class="event-title">Science Fair 2025</h5>
                        <p class="event-desc">Showcasing student projects and innovations in STEM.</p>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="col-md-4">
                    <div class="event-card">
                        <img src="image/sport fest.jpg" alt="Event 2" class="event-img">
                        <h5 class="event-title">Sports Fest</h5>
                        <p class="event-desc">Encouraging teamwork, sportsmanship, and physical fitness.</p>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="col-md-4">
                    <div class="event-card">
                        <img src="image/parents.jpg" alt="Event 3" class="event-img">
                        <h5 class="event-title">Parents’ Day</h5>
                        <p class="event-desc">Celebrating student achievements with parents and guardians.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== PROGRAMS SECTION ===== -->
    <section class="programs-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Programs & Offerings</h2>
            <div class="row g-4">

                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <i class="fas fa-book-open program-icon"></i>
                        <h5>Academic Programs</h5>
                        <p>Preschool, Grade School, and Senior High with specialized electives and tracks.</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <i class="fas fa-palette program-icon"></i>
                        <h5>Enrichment Programs</h5>
                        <p>Music, arts, sports, STEM clubs, and other creative learning opportunities.</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <i class="fas fa-users program-icon"></i>
                        <h5>Community & Leadership</h5>
                        <p>Student government, outreach programs, volunteer work, and leadership activities.</p>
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