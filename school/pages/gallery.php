<?php include '../includes/header.php'; ?>

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="container">
            <h1>Photo Gallery</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.html">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Gallery Categories -->
    <section class="gallery-categories py-5">
        <div class="container">
            <div class="gallery-filters mb-4">
                <button class="btn btn-outline-primary active" data-filter="all">All</button>
                <button class="btn btn-outline-primary" data-filter="campus">Campus</button>
                <button class="btn btn-outline-primary" data-filter="events">Events</button>
                <button class="btn btn-outline-primary" data-filter="sports">Sports</button>
                <button class="btn btn-outline-primary" data-filter="academic">Academic</button>
            </div>

            <div class="row g-4">
                <!-- Campus Images -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="campus">
                    <a href="https://placehold.co/800x600/campus1.jpg" data-lightbox="gallery" data-title="School Building">
                        <div class="gallery-card">
                            <img src="https://placehold.co/400x300/campus1.jpg" alt="School Building" class="img-fluid">
                            <div class="gallery-overlay">
                                <h4>Main Building</h4>
                                <p>Our state-of-the-art school building</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 gallery-item" data-category="campus">
                    <a href="https://placehold.co/800x600/campus2.jpg" data-lightbox="gallery" data-title="Science Lab">
                        <div class="gallery-card">
                            <img src="https://placehold.co/400x300/campus2.jpg" alt="Science Lab" class="img-fluid">
                            <div class="gallery-overlay">
                                <h4>Science Laboratory</h4>
                                <p>Modern science lab facilities</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Events Images -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                    <a href="https://placehold.co/800x600/event1.jpg" data-lightbox="gallery" data-title="Annual Day">
                        <div class="gallery-card">
                            <img src="https://placehold.co/400x300/event1.jpg" alt="Annual Day" class="img-fluid">
                            <div class="gallery-overlay">
                                <h4>Annual Day 2025</h4>
                                <p>Cultural performances by students</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Sports Images -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="sports">
                    <a href="https://placehold.co/800x600/sports1.jpg" data-lightbox="gallery" data-title="Sports Day">
                        <div class="gallery-card">
                            <img src="https://placehold.co/400x300/sports1.jpg" alt="Sports Day" class="img-fluid">
                            <div class="gallery-overlay">
                                <h4>Annual Sports Meet</h4>
                                <p>Students participating in athletics</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Academic Images -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="academic">
                    <a href="https://placehold.co/800x600/academic1.jpg" data-lightbox="gallery" data-title="Smart Class">
                        <div class="gallery-card">
                            <img src="https://placehold.co/400x300/academic1.jpg" alt="Smart Class" class="img-fluid">
                            <div class="gallery-overlay">
                                <h4>Smart Classrooms</h4>
                                <p>Interactive learning environment</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Add more gallery items for each category -->
            </div>
        </div>
    </section>

    <!-- Video Gallery -->
    <section class="video-gallery py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Video Gallery</h2>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="video-card">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/sample1" title="Campus Tour" allowfullscreen></iframe>
                        </div>
                        <h4 class="mt-3">Virtual Campus Tour</h4>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="video-card">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/sample2" title="Annual Day" allowfullscreen></iframe>
                        </div>
                        <h4 class="mt-3">Annual Day Celebrations 2025</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer will be included via JS -->
   <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="../js/main.js"></script>
</body>
</html>
