<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admission - Sta. Isabel Montessori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admission.css" />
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
                    <li class="nav-item"><a class="nav-link active" href="admissions.php">Admissions</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="hero">
        <h1>Admissions</h1>
        <p>Your journey to quality education starts here</p>
        <button class="btn btn-primary" onclick="location.href='apply.php'">Apply Now</button>
    </section>

    <!-- ADMISSION REQUIREMENTS SECTION -->
    <section class="admission-req py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Admission Requirements</h2>
            <div class="row g-4 justify-content-center">

                <!-- Pre-School -->
                <div class="col-md-3 col-sm-6">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <!-- Front -->
                            <div class="flip-card-front">
                                <img src="image/Uniform/Pre-School.jpg" alt="Pre-School">
                                <h4>Pre-School</h4>
                            </div>
                            <!-- Back -->
                            <div class="flip-card-back">
                                <h5>Requirements</h5>
                                <ul>
                                    <li>Birth Certificate (PSA)</li>
                                    <li>2x2 ID Pictures</li>
                                    <li>Medical Certificate</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grade School -->
                <div class="col-md-3 col-sm-6">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="image/Uniform/Intermediate Level.jpg" alt="Grade School">
                                <h4>Grade School</h4>
                            </div>
                            <div class="flip-card-back">
                                <h5>Requirements</h5>
                                <ul>
                                    <li>Report Card (Form 138)</li>
                                    <li>Good Moral Certificate</li>
                                    <li>Birth Certificate (PSA)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Junior High School -->
                <div class="col-md-3 col-sm-6">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="image/Uniform/Junior high School.jpg" alt="Junior High School">
                                <h4>Junior High School</h4>
                            </div>
                            <div class="flip-card-back">
                                <h5>Requirements</h5>
                                <ul>
                                    <li>Report Card (Form 138)</li>
                                    <li>Good Moral Certificate</li>
                                    <li>Birth Certificate (PSA)</li>
                                    <li>2x2 ID Pictures</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Senior High School -->
                <div class="col-md-3 col-sm-6">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="image/Uniform/Senior High School.jpg" alt="Senior High School">
                                <h4>Senior High School</h4>
                            </div>
                            <div class="flip-card-back">
                                <h5>Requirements</h5>
                                <ul>
                                    <li>Report Card (Form 138)</li>
                                    <li>Good Moral Certificate</li>
                                    <li>Birth Certificate (PSA)</li>
                                    <li>ESC/QVR Certificate (if applicable)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- IMPORTANT REMINDERS SECTION -->
    <section class="reminders-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Important Reminders</h2>
            <div class="row g-4">

                <!-- Reminder 1 -->
                <div class="col-md-4">
                    <div class="reminder-card">
                        <h4>Submission of Requirements</h4>
                        <p>Please ensure all admission requirements are submitted on or before the deadline. Late
                            submissions will not be accepted.</p>
                    </div>
                </div>

                <!-- Reminder 2 -->
                <div class="col-md-4">
                    <div class="reminder-card">
                        <h4>Entrance Examination</h4>
                        <p>All applicants are required to take the entrance exam. Schedule will be sent via email after
                            initial screening.</p>
                    </div>
                </div>

                <!-- Reminder 3 -->
                <div class="col-md-4">
                    <div class="reminder-card">
                        <h4>Interview</h4>
                        <p>Parents and students must attend the scheduled interview to complete the admission process.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== ONLINE APPLICATION SECTION ===== -->
    <section class="online-application py-5">
        <div class="container text-center">
            <h2 class="section-title mb-5">Online Application Steps</h2>
            <div class="row justify-content-center g-4">

                <!-- Step 1 -->
                <div class="col-md-3 col-sm-6">
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5>Step 1: Register</h5>
                        <p>Create an account with your basic details to start the application.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-md-3 col-sm-6">
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>Step 2: Fill Application</h5>
                        <p>Complete the online application form with all the required information.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-md-3 col-sm-6">
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-upload"></i>
                        </div>
                        <h5>Step 3: Upload Documents</h5>
                        <p>Attach necessary documents like certificates, IDs, and forms.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="col-md-3 col-sm-6">
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5>Step 4: Submit & Confirm</h5>
                        <p>Review your application and submit it. Receive confirmation via email.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== ADMISSION FORM SECTION ===== -->
    <section class="admission-form-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Admission Form</h2>
            <form class="admission-form mx-auto" action="#" method="POST">

                <div class="row g-3">
                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" id="fullname" name="fullname" class="form-control"
                            placeholder="Enter your full name" required>
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <input type="date" id="dob" name="dob" class="form-control" required>
                    </div>

                    <!-- Grade Level -->
                    <div class="col-md-6">
                        <label for="grade" class="form-label">Grade Level</label>
                        <select id="grade" name="grade" class="form-select" required>
                            <option value="">Select grade level</option>
                            <option>Pre-School</option>
                            <option>Grade School</option>
                            <option>Junior High School</option>
                            <option>Senior High School</option>
                        </select>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email"
                            required>
                    </div>

                    <!-- Contact Number -->
                    <div class="col-md-6">
                        <label for="contact" class="form-label">Contact Number</label>
                        <input type="tel" id="contact" name="contact" class="form-control"
                            placeholder="Enter your contact number" required>
                    </div>

                    <!-- Address -->
                    <div class="col-md-6">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" id="address" name="address" class="form-control"
                            placeholder="Enter your address" required>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="submit-btn">Submit Application</button>
                    </div>
                </div>

            </form>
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