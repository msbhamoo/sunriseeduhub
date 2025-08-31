<?php
// Handle add testimonial
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_testimonial') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $author_name = sanitize($_POST['author_name']);
    $author_position = isset($_POST['author_position']) ? sanitize($_POST['author_position']) : null;
    $testimonial_institution = sanitize($_POST['institution']);
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    
    // Handle image upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = validateImageUpload($_FILES['image']);
        if (!$upload_result['success']) {
            redirect('index.php?page=testimonials&institution=' . $institution, $upload_result['message'], 'danger');
            exit;
        }
        $image_path = $upload_result['filename'];
    }
    
    // Add testimonial to database
    $data = [
        'title' => $title,
        'description' => $description,
        'author_name' => $author_name,
        'institution' => $testimonial_institution,
        'is_visible' => $is_visible
    ];
    
    if ($author_position) {
        $data['author_position'] = $author_position;
    }
    
    if ($image_path) {
        $data['image_path'] = $image_path;
    }
    
    $result = addContent('testimonials', $data);
    
    if ($result === true) {
        redirect('index.php?page=testimonials&institution=' . $institution, 'Testimonial added successfully', 'success');
    } else {
        redirect('index.php?page=testimonials&institution=' . $institution, $result, 'danger');
    }
}

// Handle delete testimonial
if (isset($_GET['action']) && $_GET['action'] === 'delete_testimonial' && isset($_GET['id'])) {
    $testimonial_id = (int) $_GET['id'];
    $result = deleteContent('testimonials', $testimonial_id);
    
    if ($result === true) {
        redirect('index.php?page=testimonials&institution=' . $institution, 'Testimonial deleted successfully', 'success');
    } else {
        redirect('index.php?page=testimonials&institution=' . $institution, $result, 'danger');
    }
}

// Handle toggle visibility
if (isset($_GET['action']) && $_GET['action'] === 'toggle_testimonial' && isset($_GET['id']) && isset($_GET['visibility'])) {
    $testimonial_id = (int) $_GET['id'];
    $visibility = (int) $_GET['visibility'];
    $result = toggleVisibility('testimonials', $testimonial_id, $visibility);
    
    if ($result === true) {
        redirect('index.php?page=testimonials&institution=' . $institution, 'Testimonial visibility updated', 'success');
    } else {
        redirect('index.php?page=testimonials&institution=' . $institution, $result, 'danger');
    }
}

// Get all testimonials based on institution filter
$testimonials_list = getAllContent('testimonials', $institution);
?>

<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-quote-left"></i> 
            Manage Testimonials <?php echo $institution !== 'all' ? '- ' . ucfirst($institution) : ''; ?>
        </h1>
    </div>
    
    <!-- Add Testimonial Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-plus-circle"></i> Add New Testimonial
            </h6>
            <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#addTestimonialCollapse" aria-expanded="false" aria-controls="addTestimonialCollapse">
                <i class="fas fa-plus"></i> Toggle Form
            </button>
        </div>
        <div class="collapse" id="addTestimonialCollapse">
            <div class="card-body">
                <form action="index.php?page=testimonials&institution=<?php echo $institution; ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_testimonial">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="institution" class="form-label">Institution</label>
                            <select class="form-select" id="institution" name="institution" required>
                                <?php foreach ($institutions as $key => $value): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Testimonial Text</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="author_name" class="form-label">Author Name</label>
                            <input type="text" class="form-control" id="author_name" name="author_name" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="author_position" class="form-label">Author Position (Optional)</label>
                            <input type="text" class="form-control" id="author_position" name="author_position">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Author Image (Optional)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this, 'imagePreview')">
                            <div class="mt-2">
                                <img id="imagePreview" src="#" alt="Image Preview" class="preview-image" style="display: none;">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" checked>
                                <label class="form-check-label" for="is_visible">Visible</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Testimonial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Testimonials List Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> All Testimonials
                <?php if (count($testimonials_list) > 0): ?>
                    <span class="badge bg-primary ms-2"><?php echo count($testimonials_list); ?></span>
                <?php endif; ?>
            </h6>
        </div>
        <div class="card-body">
            <?php if (count($testimonials_list) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Institution</th>
                                <th>Image</th>
                                <th>Visibility</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($testimonials_list as $testimonial): ?>
                                <tr>
                                    <td><?php echo $testimonial['id']; ?></td>
                                    <td>
                                        <?php echo $testimonial['title']; ?>
                                    </td>
                                    <td>
                                        <?php echo $testimonial['author_name']; ?>
                                        <?php if (!empty($testimonial['author_position'])): ?>
                                            <br><small><?php echo $testimonial['author_position']; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo ucfirst($testimonial['institution']); ?></span>
                                    </td>
                                    <td>
                                        <?php if (!empty($testimonial['image_path'])): ?>
                                            <img src="<?php echo UPLOAD_DIR . $testimonial['image_path']; ?>" alt="Testimonial Image" class="preview-image">
                                        <?php else: ?>
                                            <span class="text-muted">No Image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($testimonial['is_visible']): ?>
                                            <a href="index.php?page=testimonials&action=toggle_testimonial&id=<?php echo $testimonial['id']; ?>&visibility=0&institution=<?php echo $institution; ?>" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Click to hide">
                                                <i class="fas fa-eye"></i> Visible
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?page=testimonials&action=toggle_testimonial&id=<?php echo $testimonial['id']; ?>&visibility=1&institution=<?php echo $institution; ?>" class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="Click to show">
                                                <i class="fas fa-eye-slash"></i> Hidden
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info btn-action" data-bs-toggle="modal" data-bs-target="#viewTestimonialModal<?php echo $testimonial['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="index.php?page=testimonials&action=delete_testimonial&id=<?php echo $testimonial['id']; ?>&institution=<?php echo $institution; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirmDelete(this.href);">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                
                                <!-- View Testimonial Modal -->
                                <div class="modal fade" id="viewTestimonialModal<?php echo $testimonial['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-quote-left"></i> <?php echo $testimonial['title']; ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-4">
                                                    <blockquote class="blockquote">
                                                        <p><?php echo nl2br($testimonial['description']); ?></p>
                                                        <footer class="blockquote-footer">
                                                            <?php echo $testimonial['author_name']; ?>
                                                            <?php if (!empty($testimonial['author_position'])): ?>
                                                                <cite title="Source Title">, <?php echo $testimonial['author_position']; ?></cite>
                                                            <?php endif; ?>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                                
                                                <?php if (!empty($testimonial['image_path'])): ?>
                                                    <div class="text-center mb-3">
                                                        <img src="<?php echo UPLOAD_DIR . $testimonial['image_path']; ?>" alt="Testimonial Image" style="max-width: 150px; max-height: 150px;" class="rounded-circle">
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong>Institution:</strong>
                                                        <p><span class="badge bg-info"><?php echo ucfirst($testimonial['institution']); ?></span></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Created:</strong>
                                                        <p><?php echo date('F d, Y H:i:s', strtotime($testimonial['created_at'])); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No testimonials found. Add a new testimonial to get started!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>