<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Sunrise College for Higher Studies</title>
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
            <h1 class="display-5 fw-bold mb-3">Our Courses</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Courses</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Course Tabs Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Undergraduate <span>Programs</span></h2>
                <p class="section-subtitle">Discover our comprehensive range of undergraduate programs designed to prepare you for success</p>
            </div>

            <!-- Course Tabs Navigation -->
            <ul class="nav nav-pills course-tabs flex-column flex-md-row justify-content-center" id="courseTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="ba-tab" data-bs-toggle="tab" data-bs-target="#ba" type="button" role="tab" aria-controls="ba" aria-selected="true">
                        Bachelor of Arts (BA)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bsc-tab" data-bs-toggle="tab" data-bs-target="#bsc" type="button" role="tab" aria-controls="bsc" aria-selected="false">
                        Bachelor of Science (B.Sc)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="bed-tab" data-bs-toggle="tab" data-bs-target="#bed" type="button" role="tab" aria-controls="bed" aria-selected="false">
                        Integrated B.Ed
                    </button>
                </li>
            </ul>

            <!-- Course Tabs Content -->
            <div class="tab-content course-content" id="courseTabsContent">
                <!-- BA Program -->
                <div class="tab-pane fade show active" id="ba" role="tabpanel" aria-labelledby="ba-tab">
                    <div class="course-header">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h3 class="mb-3">Bachelor of Arts (BA)</h3>
                                <p class="lead mb-3">A three-year undergraduate program focused on humanities and social sciences.</p>
                                <div class="d-flex flex-wrap">
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-clock me-2 text-primary"></i>
                                        <span>Duration: 3 Years</span>
                                    </div>
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-book me-2 text-primary"></i>
                                        <span>Semesters: 6</span>
                                    </div>
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-award me-2 text-primary"></i>
                                        <span>Degree: University Affiliated</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                                <a href="admissions.html" class="btn btn-primary px-4 py-2">Apply Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="course-detail-card">
                                <h5><i class="bi bi-info-circle"></i> Program Overview</h5>
                                <p>The Bachelor of Arts (BA) program at Sunrise College offers a comprehensive education in humanities and social sciences. Students can choose from a variety of subjects including History, Political Science, Economics, Geography, Hindi Literature, English Literature, and Sociology.</p>
                                <p>Our BA program is designed to develop critical thinking, analytical skills, and communication abilities that are valuable in various professional settings. The curriculum combines theoretical knowledge with practical applications to ensure a well-rounded education.</p>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-list-check"></i> Subjects Offered</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Hindi Literature</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> English Literature</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> History</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Political Science</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Economics</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Geography</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sociology</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Public Administration</li>
                                        </ul>
                                    </div>
                                </div>
                                <p class="mt-3">Students are required to select three main subjects from the available options.</p>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-person-badge"></i> Eligibility Criteria</h5>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> 10+2 or equivalent from a recognized board</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Minimum 45% aggregate marks in qualifying examination (40% for reserved categories)</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Selection based on merit and/or entrance exam as per university guidelines</li>
                                </ul>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-briefcase"></i> Career Prospects</h5>
                                <p>A BA degree opens up a wide range of career opportunities including:</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Civil Services</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Teaching & Education</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Journalism & Media</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Content Writing</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Social Work</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Human Resources</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Public Relations</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Research & Analysis</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="course-detail-card">
                                <h5><i class="bi bi-calendar-event"></i> Academic Calendar</h5>
                                <div class="mb-3">
                                    <div class="fw-bold">Application Start</div>
                                    <p>June - July</p>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-bold">Academic Session Begins</div>
                                    <p>August - September</p>
                                </div>
                                <div>
                                    <div class="fw-bold">First Semester Exams</div>
                                    <p>December - January</p>
                                </div>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-star"></i> Program Highlights</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Experienced faculty with expertise in their fields</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Regular seminars and workshops by industry experts</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Comprehensive library with extensive collection</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Career counseling and guidance</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B.Sc Program -->
                <div class="tab-pane fade" id="bsc" role="tabpanel" aria-labelledby="bsc-tab">
                    <div class="course-header">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h3 class="mb-3">Bachelor of Science (B.Sc)</h3>
                                <p class="lead mb-3">A three-year undergraduate program focused on scientific disciplines.</p>
                                <div class="d-flex flex-wrap">
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-clock me-2 text-primary"></i>
                                        <span>Duration: 3 Years</span>
                                    </div>
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-book me-2 text-primary"></i>
                                        <span>Semesters: 6</span>
                                    </div>
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-award me-2 text-primary"></i>
                                        <span>Degree: University Affiliated</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                                <a href="admissions.html" class="btn btn-primary px-4 py-2">Apply Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="course-detail-card">
                                <h5><i class="bi bi-info-circle"></i> Program Overview</h5>
                                <p>The Bachelor of Science (B.Sc) program at Sunrise College offers comprehensive education in scientific disciplines. We offer two main streams: Physical Sciences (PCM: Physics, Chemistry, Mathematics) and Biological Sciences (PCB: Physics, Chemistry, Biology).</p>
                                <p>Our B.Sc program emphasizes both theoretical knowledge and practical applications through well-equipped laboratories. The curriculum is designed to develop analytical thinking, problem-solving abilities, and research skills essential for careers in science and technology.</p>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-list-check"></i> Streams Offered</h5>
                                <div class="accordion" id="streamAccordion">
                                    <div class="accordion-item border-0 mb-3">
                                        <h2 class="accordion-header" id="pcmHeading">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#pcmCollapse" aria-expanded="true" aria-controls="pcmCollapse">
                                                PCM (Physics, Chemistry, Mathematics)
                                            </button>
                                        </h2>
                                        <div id="pcmCollapse" class="accordion-collapse collapse show" aria-labelledby="pcmHeading" data-bs-parent="#streamAccordion">
                                            <div class="accordion-body">
                                                <p>The PCM stream focuses on:</p>
                                                <ul class="list-unstyled">
                                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Advanced Physics with practical applications</li>
                                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Organic, Inorganic, and Physical Chemistry</li>
                                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pure and Applied Mathematics</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-0">
                                        <h2 class="accordion-header" id="pcbHeading">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pcbCollapse" aria-expanded="false" aria-controls="pcbCollapse">
                                                PCB (Physics, Chemistry, Biology)
                                            </button>
                                        </h2>
                                        <div id="pcbCollapse" class="accordion-collapse collapse" aria-labelledby="pcbHeading" data-bs-parent="#streamAccordion">
                                            <div class="accordion-body">
                                                <p>The PCB stream focuses on:</p>
                                                <ul class="list-unstyled">
                                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Core Physics principles and applications</li>
                                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> General and Biochemistry</li>
                                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Botany, Zoology, and Microbiology</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-person-badge"></i> Eligibility Criteria</h5>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> 10+2 with Science stream (PCM/PCB) from a recognized board</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Minimum 50% aggregate marks in qualifying examination (45% for reserved categories)</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="course-detail-card">
                                <h5><i class="bi bi-star"></i> Program Highlights</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Well-equipped physics, chemistry, and biology laboratories</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Experienced faculty with research background</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Regular scientific seminars and workshops</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Integrated B.Ed Program -->
                <div class="tab-pane fade" id="bed" role="tabpanel" aria-labelledby="bed-tab">
                    <div class="course-header">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h3 class="mb-3">Integrated Bachelor of Education (B.Ed)</h3>
                                <p class="lead mb-3">A four-year integrated program preparing students for teaching careers.</p>
                                <div class="d-flex flex-wrap">
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-clock me-2 text-primary"></i>
                                        <span>Duration: 4 Years</span>
                                    </div>
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-book me-2 text-primary"></i>
                                        <span>Semesters: 8</span>
                                    </div>
                                    <div class="me-4 mb-2">
                                        <i class="bi bi-award me-2 text-primary"></i>
                                        <span>Degree: University Affiliated</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                                <a href="admissions.html" class="btn btn-primary px-4 py-2">Apply Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="course-detail-card">
                                <h5><i class="bi bi-info-circle"></i> Program Overview</h5>
                                <p>The Integrated Bachelor of Education (B.Ed) program at Sunrise College is a comprehensive four-year program that combines undergraduate education with professional teacher training. This program is designed for students who aspire to become teachers right after their higher secondary education.</p>
                                <p>Our integrated B.Ed program offers a perfect blend of subject knowledge and pedagogical skills, preparing students for successful teaching careers. The program includes theoretical coursework, practical teaching experience, and educational research components.</p>
                            </div>

                            <div class="course-detail-card">
                                <h5><i class="bi bi-list-check"></i> Program Structure</h5>
                                <p>The four-year integrated B.Ed program is structured as follows:</p>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Year</th>
                                                <th>Focus Areas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>First Year</td>
                                                <td>Foundation courses in education and core subjects</td>
                                            </tr>
                                            <tr>
                                                <td>Second Year</td>
                                                <td>Advanced subject knowledge and teaching methodologies</td>
                                            </tr>
                                            <tr>
                                                <td>Third Year</td>
                                                <td>Specialized teaching methods and classroom management</td>
                                            </tr>
                                            <tr>
                                                <td>Fourth Year</td>
                                                <td>Teaching practice, educational research, and internship</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="course-detail-card">
                                <h5><i class="bi bi-star"></i> Program Highlights</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> NCTE recognized program</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Experienced education faculty</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Teaching practice in partner schools</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Placement assistance after graduation</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!-- footer  -->
    <?php include 'includes/footer.php'; ?>
   </body>

</html>