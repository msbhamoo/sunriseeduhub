<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admissions - Sunrise College for Higher Studies</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
     <!-- Navigation Bar -->
    <?php include 'includes/nav.php'; ?>

    <!-- Page Header -->
    <section class="page-header text-center text-white">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Admissions</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Admissions</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Admission Process Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Admission <span>Procedure</span></h2>
                <p class="section-subtitle">Follow these steps to secure your admission at Sunrise College for Higher Studies</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <div class="step-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h4>Application Form</h4>
                        <p>Fill out the application form online or collect it from the college admission office.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <div class="step-icon">
                            <i class="bi bi-file-earmark-check"></i>
                        </div>
                        <h4>Document Submission</h4>
                        <p>Submit required documents including mark sheets, certificates, and ID proof.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <div class="step-icon">
                            <i class="bi bi-currency-rupee"></i>
                        </div>
                        <h4>Fee Payment</h4>
                        <p>Pay the admission and course fees through online portal or at the fee counter.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <div class="step-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h4>Confirmation</h4>
                        <p>Receive your admission confirmation letter and student ID from the college.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="#" class="btn btn-primary me-2">Download Application Form</a>
                <a href="#admission-form" class="btn btn-outline-primary">Apply Online</a>
            </div>
        </div>
    </section>

    <!-- Admission Timeline Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Admission <span>Timeline</span></h2>
                <p class="section-subtitle">Important dates for the academic year 2023-24</p>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Event</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Admission Form Distribution</td>
                                            <td>June 1, 2023</td>
                                            <td>July 15, 2023</td>
                                        </tr>
                                        <tr>
                                            <td>Last Date for Form Submission</td>
                                            <td>-</td>
                                            <td>July 20, 2023</td>
                                        </tr>
                                        <tr>
                                            <td>Display of Merit List (First Round)</td>
                                            <td>July 25, 2023</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>First Round Admission</td>
                                            <td>July 26, 2023</td>
                                            <td>August 5, 2023</td>
                                        </tr>
                                        <tr>
                                            <td>Second Round Admission (If seats available)</td>
                                            <td>August 7, 2023</td>
                                            <td>August 15, 2023</td>
                                        </tr>
                                        <tr>
                                            <td>Commencement of Classes</td>
                                            <td>August 21, 2023</td>
                                            <td>-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted text-center">Note: Dates are subject to change. Please check the college notice board or website for updates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fee Structure Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Fee <span>Structure</span></h2>
                <p class="section-subtitle">Tuition and other fees for the academic year 2023-24</p>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="table-responsive fee-table mb-4">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Program</th>
                                    <th>Admission Fee (₹)</th>
                                    <th>Tuition Fee (₹ Per Year)</th>
                                    <th>Exam Fee (₹)</th>
                                    <th>Total (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Bachelor of Arts (BA)</td>
                                    <td>5,000</td>
                                    <td>15,000</td>
                                    <td>2,000</td>
                                    <td>22,000</td>
                                </tr>
                                <tr>
                                    <td>Bachelor of Science (B.Sc) - PCM</td>
                                    <td>5,000</td>
                                    <td>20,000</td>
                                    <td>3,000</td>
                                    <td>28,000</td>
                                </tr>
                                <tr>
                                    <td>Bachelor of Science (B.Sc) - PCB</td>
                                    <td>5,000</td>
                                    <td>20,000</td>
                                    <td>3,000</td>
                                    <td>28,000</td>
                                </tr>
                                <tr>
                                    <td>Integrated B.Ed</td>
                                    <td>8,000</td>
                                    <td>30,000</td>
                                    <td>4,000</td>
                                    <td>42,000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-info-circle-fill text-primary me-2"></i>Additional Information</h5>
                            <ul class="mb-0">
                                <li>Hostel fees are additional and depend on the type of accommodation.</li>
                                <li>Fee can be paid in two installments with prior permission from the Principal.</li>
                                <li>Late payment fee will be charged if fees are not paid by the due date.</li>
                                <li>Scholarships are available for meritorious and economically disadvantaged students.</li>
                                <li>All fees are subject to revision as per university/government guidelines.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Documents Required Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title mb-4">Required <span>Documents</span></h2>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    10th & 12th Mark sheets and Certificates (Original & Photocopy)
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Transfer Certificate from previous institution
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Character Certificate from previous institution
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Migration Certificate (if applicable)
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Caste Certificate (if applicable)
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    4 recent passport-sized photographs
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Aadhaar Card and proof of residence
                                </li>
                                <li class="list-group-item bg-transparent px-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Income Certificate (for scholarship applicants)
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Scholarship <span>Programs</span></h2>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p>Sunrise College offers various scholarships to support meritorious students and those from economically disadvantaged backgrounds:</p>
                            <div class="accordion" id="scholarshipAccordion">
                                <div class="accordion-item border-0 mb-3 shadow-sm">
                                    <h2 class="accordion-header" id="meritHeading">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#meritCollapse" aria-expanded="true" aria-controls="meritCollapse">
                                            Merit-based Scholarships
                                        </button>
                                    </h2>
                                    <div id="meritCollapse" class="accordion-collapse collapse show" aria-labelledby="meritHeading" data-bs-parent="#scholarshipAccordion">
                                        <div class="accordion-body">
                                            <p>For students who have scored 80% or above in their qualifying examination. Provides up to 50% waiver in tuition fee.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 mb-3 shadow-sm">
                                    <h2 class="accordion-header" id="needHeading">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#needCollapse" aria-expanded="false" aria-controls="needCollapse">
                                            Need-based Financial Aid
                                        </button>
                                    </h2>
                                    <div id="needCollapse" class="accordion-collapse collapse" aria-labelledby="needHeading" data-bs-parent="#scholarshipAccordion">
                                        <div class="accordion-body">
                                            <p>For economically disadvantaged students. Family income certificate required. Provides up to 30% waiver in total fees.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 shadow-sm">
                                    <h2 class="accordion-header" id="govtHeading">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#govtCollapse" aria-expanded="false" aria-controls="govtCollapse">
                                            Government Scholarships
                                        </button>
                                    </h2>
                                    <div id="govtCollapse" class="accordion-collapse collapse" aria-labelledby="govtHeading" data-bs-parent="#scholarshipAccordion">
                                        <div class="accordion-body">
                                            <p>The college facilitates various state and central government scholarships for eligible students. Our scholarship cell helps students in application process.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission Form Section -->
    <section class="py-5" id="admission-form">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Online Application <span>Form</span></h2>
                <p class="section-subtitle">Fill out the form below to apply online for admission</p>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="dob" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                                        <select class="form-select" id="gender" required>
                                            <option value="" selected disabled>Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="phone" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" rows="2" required></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="city" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="state" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="pincode" class="form-label">PIN Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="pincode" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="program" class="form-label">Program Applied For <span class="text-danger">*</span></label>
                                        <select class="form-select" id="program" required>
                                            <option value="" selected disabled>Select Program</option>
                                            <option value="ba">Bachelor of Arts (BA)</option>
                                            <option value="bsc-pcm">Bachelor of Science (B.Sc) - PCM</option>
                                            <option value="bsc-pcb">Bachelor of Science (B.Sc) - PCB</option>
                                            <option value="bed">Integrated B.Ed</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                        <select class="form-select" id="category" required>
                                            <option value="" selected disabled>Select Category</option>
                                            <option value="general">General</option>
                                            <option value="obc">OBC</option>
                                            <option value="sc">SC</option>
                                            <option value="st">ST</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="lastExam" class="form-label">Last Examination Passed <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lastExam" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="percentage" class="form-label">Percentage/CGPA <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="percentage" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="message" class="form-label">Additional Information</label>
                                    <textarea class="form-control" id="message" rows="3"></textarea>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="declaration" required>
                                    <label class="form-check-label" for="declaration">I declare that the information provided above is true and correct to the best of my knowledge.</label>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary px-5 py-2">Submit Application</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- footer  -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>