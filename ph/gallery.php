<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<div class="container-fluid bg-primary py-5 text-white text-center">
    <div class="container py-5">
        <h1 class="display-4 fw-bold" data-aos="fade-up">Photo Gallery</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Gallery</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Gallery Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5" data-aos="fade-up">
                <h2 class="section-heading">Explore Our Campus</h2>
                <p class="lead">Take a visual tour of our facilities, events, and student life at Sunrise College of Pharmacy</p>
            </div>
        </div>
        
        <!-- Gallery Filter -->
        <div class="row mb-5">
            <div class="col-12 text-center" data-aos="fade-up">
                <div class="gallery-filter">
                    <button class="btn btn-outline-primary active me-2 mb-2" data-filter="all">All</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="campus">Campus</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="laboratories">Laboratories</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="events">Events</button>
                    <button class="btn btn-outline-primary me-2 mb-2" data-filter="students">Student Life</button>
                </div>
            </div>
        </div>
        
        <div class="row gallery-container">
            <!-- Campus Images -->
            <div class="col-lg-4 col-md-6 mb-4 gallery-item campus" data-aos="fade-up">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1607237138185-eedd9c632b0b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="College Building" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1607237138185-eedd9c632b0b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Main Building</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item campus" data-aos="fade-up" data-aos-delay="100">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8M3x8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="Campus View" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8M3x8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Campus Grounds</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item campus" data-aos="fade-up" data-aos-delay="200">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NXx8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="Library Building" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NXx8Y29sbGVnZSUyMGNhbXB1c3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Library Building</h6>
            </div>
            
            <!-- Laboratory Images -->
            <div class="col-lg-4 col-md-6 mb-4 gallery-item laboratories" data-aos="fade-up">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTh8fHBoYXJtYWNldXRpY2FsJTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="Pharmaceutics Lab" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTh8fHBoYXJtYWNldXRpY2FsJTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Pharmaceutics Laboratory</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item laboratories" data-aos="fade-up" data-aos-delay="100">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1581091091758-8b287a889376?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTB8fHBoYXJtYWN5JTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="Pharmacology Lab" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1581091091758-8b287a889376?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTB8fHBoYXJtYWN5JTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Pharmacology Laboratory</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item laboratories" data-aos="fade-up" data-aos-delay="200">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTB8fHBoYXJtYWNldXRpY2FsJTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="Chemistry Lab" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTB8fHBoYXJtYWNldXRpY2FsJTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Pharmaceutical Chemistry Laboratory</h6>
            </div>
            
            <!-- Event Images -->
            <div class="col-lg-4 col-md-6 mb-4 gallery-item events" data-aos="fade-up">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NXx8Y29uZmVyZW5jZXxlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="Annual Conference" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8NXx8Y29uZmVyZW5jZXxlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Annual Pharmacy Conference</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item events" data-aos="fade-up" data-aos-delay="100">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTd8fHN0dWRlbnQlMjBldmVudHxlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="Cultural Fest" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTd8fHN0dWRlbnQlMjBldmVudHxlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Annual Cultural Festival</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item events" data-aos="fade-up" data-aos-delay="200">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1475721027785-f74ec9c7180a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Nnx8Z3JhZHVhdGlvbnxlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="Graduation Day" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1475721027785-f74ec9c7180a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Nnx8Z3JhZHVhdGlvbnxlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Graduation Ceremony</h6>
            </div>
            
            <!-- Student Life Images -->
            <div class="col-lg-4 col-md-6 mb-4 gallery-item students" data-aos="fade-up">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTB8fHN0dWRlbnRzJTIwc3R1ZHlpbmd8ZW58MHx8MHx8&auto=format&fit=crop&w=600&q=60" alt="Students Studying" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTB8fHN0dWRlbnRzJTIwc3R1ZHlpbmd8ZW58MHx8MHx8&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Library Study Session</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item students" data-aos="fade-up" data-aos-delay="100">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTR8fHN0dWRlbnRzJTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="Lab Work" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTR8fHN0dWRlbnRzJTIwbGFifGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Students in Laboratory</h6>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4 gallery-item students" data-aos="fade-up" data-aos-delay="200">
                <div class="position-relative overflow-hidden rounded shadow">
                    <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f8e1c1?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTJ8fHN0dWRlbnRzJTIwY2FtcHVzfGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="Campus Life" class="img-fluid w-100">
                    <div class="gallery-overlay">
                        <a href="https://images.unsplash.com/photo-1517486808906-6ca8b3f8e1c1?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTJ8fHN0dWRlbnRzJTIwY2FtcHVzfGVufDB8fDB8fA%3D%3D&auto=format&fit=crop&w=600&q=60" class="gallery-link">
                            <i class="fas fa-search-plus gallery-icon"></i>
                        </a>
                    </div>
                </div>
                <h6 class="mt-2 text-center">Campus Life</h6>
            </div>
        </div>
    </div>
</section>

<!-- Video Gallery Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-heading" data-aos="fade-up">Video Gallery</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="100">Watch videos showcasing our campus, facilities, and college events</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-up">
                <div class="card border-0 shadow h-100">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/ScMzIvxBSi4" title="Campus Tour" allowfullscreen></iframe>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Campus Tour</h5>
                        <p class="card-text">Take a virtual tour of our state-of-the-art campus and facilities.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow h-100">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/ScMzIvxBSi4" title="Annual Day Celebration" allowfullscreen></iframe>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Annual Day Celebration</h5>
                        <p class="card-text">Highlights from our most recent annual day celebration featuring cultural performances and award ceremonies.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Submit Photos Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <h2 class="section-heading">Share Your Memories</h2>
                <p>Are you a student or alumni with great photos of our college? Share your memories with us and they might be featured in our gallery!</p>
                <p>Submit your high-quality photos related to campus life, events, or academic activities. Please include details about when and where the photo was taken.</p>
                <a href="contact.php" class="btn btn-primary mt-3">Contact Us to Share Photos</a>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MTZ8fHBob3RvJTIwc2hhcmluZ3xlbnwwfHwwfHw%3D&auto=format&fit=crop&w=600&q=60" alt="Share Photos" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Gallery JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery filtering
    const filterButtons = document.querySelectorAll('.gallery-filter button');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            galleryItems.forEach(item => {
                if (filter === 'all' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Simple lightbox for gallery images
    const galleryLinks = document.querySelectorAll('.gallery-link');
    
    galleryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const imgSrc = this.getAttribute('href');
            const imgAlt = this.closest('.gallery-item').querySelector('img').getAttribute('alt');
            
            // Create modal with the image
            const modal = document.createElement('div');
            modal.classList.add('modal-gallery');
            modal.style.position = 'fixed';
            modal.style.top = '0';
            modal.style.left = '0';
            modal.style.width = '100%';
            modal.style.height = '100%';
            modal.style.backgroundColor = 'rgba(0,0,0,0.9)';
            modal.style.display = 'flex';
            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            modal.style.zIndex = '9999';
            
            modal.innerHTML = `
                <div style="position: relative; max-width: 90%; max-height: 90%;">
                    <span style="position: absolute; top: -40px; right: 0; color: white; font-size: 30px; cursor: pointer;">&times;</span>
                    <img src="${imgSrc}" alt="${imgAlt}" style="max-width: 100%; max-height: 80vh; display: block;">
                    <p style="color: white; text-align: center; margin-top: 10px;">${imgAlt}</p>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Close modal when clicking the close button
            modal.querySelector('span').addEventListener('click', function() {
                document.body.removeChild(modal);
            });
            
            // Close modal when clicking outside the image
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.removeChild(modal);
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>