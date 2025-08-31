<?php
// Use absolute paths to avoid path issues
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_utils.php';

// Initialize CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verify CSRF token for POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['message'] = 'Invalid security token. Please try again.';
        $_SESSION['message_type'] = 'danger';
        header('Location: index.php?page=blogs');
        exit;
    }
}

// Handle POST request for adding or editing blog
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    error_log("Blog form submitted. Action: " . $_POST['action']);
    error_log("POST data: " . print_r($_POST, true));
    
    $action = $_POST['action'];
    
    // Get form data
    $title = $_POST['title'];
    $description = $_POST['description'];
    $institution = $_POST['institution'];
    $author = $_POST['author'] ?? 'Admin';
    $meta_title = $_POST['meta_title'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
    $meta_keywords = $_POST['meta_keywords'] ?? '';
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    
    // Handle image upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        error_log("Processing image upload: " . print_r($_FILES['image'], true));
        $upload_result = validateImageUpload($_FILES['image']);
        if (!$upload_result['success']) {
            error_log("Image upload failed: " . $upload_result['message']);
            $_SESSION['message'] = $upload_result['message'];
            $_SESSION['message_type'] = 'danger';
            header('Location: index.php?page=blogs');
            exit;
        }
        $image_path = $upload_result['filename'];
        error_log("Image uploaded successfully: " . $image_path);
    } else {
        error_log("No image uploaded or upload error: " . 
            (isset($_FILES['image']) ? $_FILES['image']['error'] : 'No file uploaded'));
    }
    
    try {
        $conn = getDbConnection();
        if (!$conn) {
            error_log("Failed to get database connection");
            throw new Exception("Database connection failed");
        }
        error_log("Database connection successful");
        
        if ($action === 'add_blog') {
            $sql = "INSERT INTO blogs (
                title, 
                description, 
                institution, 
                image_path, 
                is_visible, 
                created_at,
                updated_at,
                meta_title,
                meta_description,
                meta_keywords,
                author
            ) VALUES (?, ?, ?, ?, ?, NOW(), NOW(), ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error preparing statement: " . $conn->error);
            }
            if (!$stmt) {
                error_log("Failed to prepare statement: " . $conn->error);
                throw new Exception("Database error");
            }
            
            error_log("About to bind parameters for insert");
            if (!$stmt->bind_param("ssssissss", 
                $title,
                $description,
                $institution,
                $image_path,
                $is_visible,
                $meta_title,
                $meta_description,
                $meta_keywords,
                $author
            )) {
                error_log("Failed to bind parameters: " . $stmt->error);
                throw new Exception("Failed to bind parameters");
            }
        } elseif ($action === 'edit_blog') {
            $blog_id = intval($_POST['blog_id']);
            $sql = "UPDATE blogs SET 
                title = ?, 
                description = ?, 
                institution = ?, 
                image_path = CASE WHEN ? IS NOT NULL THEN ? ELSE image_path END, 
                is_visible = ?,
                updated_at = NOW(),
                meta_title = ?,
                meta_description = ?,
                meta_keywords = ?,
                author = ?
                WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                error_log("Failed to prepare statement: " . $conn->error);
                throw new Exception("Error preparing statement: " . $conn->error);
            }
            error_log("About to bind parameters for update. Types: sssssissssi");
            if (!$stmt->bind_param("sssssissssi", 
                $title,
                $description,
                $institution,
                $image_path,
                $image_path, // Need to bind twice because of the CASE WHEN
                $is_visible,
                $meta_title,
                $meta_description,
                $meta_keywords,
                $author,
                $blog_id
            )) {
                error_log("Failed to bind parameters: " . $stmt->error);
                throw new Exception("Failed to bind parameters");
            }
        } else {
            throw new Exception("Invalid action");
        }
        
        if (!$stmt->execute()) {
            error_log("SQL Error: " . $stmt->error);
            throw new Exception("Error executing statement: " . $stmt->error);
        }
        
        if ($stmt->affected_rows === 0) {
            error_log("Warning: No rows were affected by the " . $action . " operation");
        }
        
        $_SESSION['message'] = ($action === 'add_blog') ? 
            "Blog post added successfully!" : "Blog post updated successfully!";
        $_SESSION['message_type'] = 'success';
        
        $stmt->close();
        $conn->close();
        
        header('Location: index.php?page=blogs');
        exit;
        
    } catch (Exception $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['message_type'] = 'danger';
        
        if (isset($stmt)) $stmt->close();
        if (isset($conn)) $conn->close();
        
        header('Location: index.php?page=blogs');
        exit;
    }
}

// Handle delete blog
if (isset($_GET['action']) && $_GET['action'] === 'delete_blog' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $conn = getDbConnection();
    
    // Get image path before deleting
    $stmt = $conn->prepare("SELECT image_path FROM blogs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $image_path = $row['image_path'];
        // Delete the file if it exists
        if (!empty($image_path) && file_exists(__DIR__ . '/../uploads/' . $image_path)) {
            unlink(__DIR__ . '/../uploads/' . $image_path);
        }
    }
    
    // Delete from database
    $stmt = $conn->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Blog post deleted successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = 'danger';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: index.php?page=blogs');
    exit;
}

// Handle toggle visibility
if (isset($_GET['action']) && $_GET['action'] === 'toggle_blog' && isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);
    
    $conn = getDbConnection();
    
    $stmt = $conn->prepare("UPDATE blogs SET is_visible = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Blog visibility updated successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = 'danger';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: index.php?page=blogs');
    exit;
}

// Get all blogs
$conn = getDbConnection();
$blogs = [];
$institution = isset($_GET['institution']) ? $_GET['institution'] : 'all';
if ($institution !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM blogs WHERE institution = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $institution);
} else {
    $stmt = $conn->prepare("SELECT * FROM blogs ORDER BY created_at DESC");
}
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $blogs[] = $row;
}
$stmt->close();
$conn->close();
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-newspaper"></i> 
            Manage Blog Posts <?php echo $institution !== 'all' ? '- ' . ucfirst($institution) : ''; ?>
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBlogModal">
            <i class="fas fa-plus"></i> Add New Blog
        </button>
    </div>
    
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
    <?php endif; ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Blog Posts</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="blogsDataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Date</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blogs as $blog): ?>
                            <tr>
                                <td><?= htmlspecialchars($blog['title']) ?></td>
                                <td><?= htmlspecialchars($blog['author'] ?? 'Admin') ?></td>
                                <td><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                                <td><?= $blog['views'] ?? 0 ?></td>
                                <td>
                                    <span class="badge <?= ($blog['is_visible'] ?? 0) ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ($blog['is_visible'] ?? 0) ? 'Visible' : 'Hidden' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewBlogModal<?php echo $blog['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editBlogModal<?php echo $blog['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=blogs&action=toggle_blog&id=<?php echo $blog['id']; ?>&status=<?php echo ($blog['is_visible'] ?? 0) ? 0 : 1; ?>" 
                                       class="btn btn-sm <?php echo ($blog['is_visible'] ?? 0) ? 'btn-warning' : 'btn-success'; ?>">
                                        <i class="fas fa-<?php echo ($blog['is_visible'] ?? 0) ? 'eye-slash' : 'eye'; ?>"></i>
                                    </a>
                                    <a href="index.php?page=blogs&action=delete_blog&id=<?php echo $blog['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this blog post?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Blog Modal -->
<div class="modal fade" id="addBlogModal" tabindex="-1" aria-labelledby="addBlogModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBlogModalLabel">Add New Blog Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?page=blogs" method="post" enctype="multipart/form-data" id="addBlogForm">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="action" value="add_blog">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" class="form-control" id="author" name="author" value="Admin">
                    </div>
                    
                    <div class="mb-3">
                        <label for="institution" class="form-label">Institution</label>
                        <select class="form-select" id="institution" name="institution" required>
                            <?php 
                            $institutions = [
                                'school' => 'School',
                                'college' => 'College',
                                'pharmacy' => 'Pharmacy',
                                'foundation' => 'Foundation',
                                'main' => 'Main'
                            ];
                            foreach ($institutions as $key => $value): ?>
                                <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Content</label>
                        <textarea class="form-control ckeditor-textarea" id="description" name="description" rows="5" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Featured Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta_title" class="form-label">Meta Title (SEO)</label>
                        <input type="text" class="form-control" id="meta_title" name="meta_title" 
                               placeholder="Leave blank to use post title">
                        <div class="form-text">Recommended length: 50-60 characters</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta_description" class="form-label">Meta Description (SEO)</label>
                        <textarea class="form-control" id="meta_description" name="meta_description" rows="2"
                                placeholder="Leave blank to use post excerpt"></textarea>
                        <div class="form-text">Recommended length: 150-160 characters</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta_keywords" class="form-label">Meta Keywords (SEO)</label>
                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                               placeholder="Enter keywords separated by commas">
                        <div class="form-text">Example: education, school, learning</div>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" checked>
                        <label class="form-check-label" for="is_visible">Visible</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Blog</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Blog Modal -->
<?php foreach ($blogs as $blog): ?>
    <div class="modal fade" id="editBlogModal<?php echo $blog['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Blog Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="index.php?page=blogs" method="post" enctype="multipart/form-data" id="editBlogForm<?php echo $blog['id']; ?>">
                    <input type="hidden" name="action" value="edit_blog">
                    <input type="hidden" name="blog_id" value="<?php echo $blog['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_title_<?php echo $blog['id']; ?>" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit_title_<?php echo $blog['id']; ?>" 
                                   name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_author_<?php echo $blog['id']; ?>" class="form-label">Author</label>
                            <input type="text" class="form-control" id="edit_author_<?php echo $blog['id']; ?>" 
                                   name="author" value="<?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_institution_<?php echo $blog['id']; ?>" class="form-label">Institution</label>
                            <select class="form-select" id="edit_institution_<?php echo $blog['id']; ?>" name="institution" required>
                                <?php foreach ($institutions as $key => $value): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $blog['institution'] === $key ? 'selected' : ''; ?>>
                                        <?php echo $value; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_description_<?php echo $blog['id']; ?>" class="form-label">Content</label>
                            <textarea class="form-control ckeditor-textarea" id="edit_description_<?php echo $blog['id']; ?>" 
                                      name="description" rows="5" required><?php echo htmlspecialchars($blog['description']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_image_<?php echo $blog['id']; ?>" class="form-label">Featured Image</label>
                            <?php if (!empty($blog['image_path'])): ?>
                                <div class="mb-2">
                                    <img src="../uploads/<?php echo $blog['image_path']; ?>" 
                                         class="img-thumbnail" style="max-height: 100px" alt="Current image">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="edit_image_<?php echo $blog['id']; ?>" 
                                   name="image" accept="image/*">
                            <small class="form-text text-muted">Leave empty to keep current image</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_meta_title_<?php echo $blog['id']; ?>" class="form-label">Meta Title (SEO)</label>
                            <input type="text" class="form-control" id="edit_meta_title_<?php echo $blog['id']; ?>" 
                                   name="meta_title" value="<?php echo htmlspecialchars($blog['meta_title'] ?? ''); ?>" 
                                   placeholder="Leave blank to use post title">
                            <div class="form-text">Recommended length: 50-60 characters</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_meta_description_<?php echo $blog['id']; ?>" class="form-label">Meta Description (SEO)</label>
                            <textarea class="form-control" id="edit_meta_description_<?php echo $blog['id']; ?>" 
                                     name="meta_description" rows="2"><?php echo htmlspecialchars($blog['meta_description'] ?? ''); ?></textarea>
                            <div class="form-text">Recommended length: 150-160 characters</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_meta_keywords_<?php echo $blog['id']; ?>" class="form-label">Meta Keywords (SEO)</label>
                            <input type="text" class="form-control" id="edit_meta_keywords_<?php echo $blog['id']; ?>" 
                                   name="meta_keywords" value="<?php echo htmlspecialchars($blog['meta_keywords'] ?? ''); ?>" 
                                   placeholder="Enter keywords separated by commas">
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="edit_is_visible_<?php echo $blog['id']; ?>" 
                                   name="is_visible" <?php echo $blog['is_visible'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="edit_is_visible_<?php echo $blog['id']; ?>">Visible</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- View Blog Modal -->
    <div class="modal fade" id="viewBlogModal<?php echo $blog['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo htmlspecialchars($blog['title']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($blog['image_path'])): ?>
                        <div class="text-center mb-3">
                            <img src="../uploads/<?php echo $blog['image_path']; ?>" class="img-fluid rounded" alt="Blog image">
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <h6>Content:</h6>
                        <div class="blog-content">
                            <?php echo $blog['description']; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?></p>
                            <p><strong>Institution:</strong> <?php echo ucfirst($blog['institution']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Created:</strong> <?php echo date('F d, Y', strtotime($blog['created_at'])); ?></p>
                            <p><strong>Views:</strong> <?php echo $blog['views'] ?? 0; ?></p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6 class="mb-3">SEO Information</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <p><strong>Meta Title:</strong><br> 
                                   <?php echo htmlspecialchars($blog['meta_title'] ?? $blog['title']); ?></p>
                            </div>
                            <div class="col-md-12">
                                <p><strong>Meta Description:</strong><br>
                                   <?php echo htmlspecialchars($blog['meta_description'] ?? substr(strip_tags($blog['description']), 0, 160)); ?></p>
                            </div>
                            <div class="col-md-12">
                                <p><strong>Meta Keywords:</strong><br>
                                   <?php echo htmlspecialchars($blog['meta_keywords'] ?? ''); ?></p>
                            </div>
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

<!-- Include jQuery and DataTables first -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

<!-- Include CKEditor -->
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>

<script>
    // Initialize datatable
    $(document).ready(function() {
        $('#blogsDataTable').DataTable();
        
        // Initialize CKEditor for Add Blog Modal with specific configuration
        CKEDITOR.replace('description', {
            height: 300,
            removeButtons: '',
            toolbarGroups: [
                { name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
                { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
                { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
                { name: 'forms', groups: [ 'forms' ] },
                '/',
                { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
                { name: 'links', groups: [ 'links' ] },
                { name: 'insert', groups: [ 'insert' ] },
                '/',
                { name: 'styles', groups: [ 'styles' ] },
                { name: 'colors', groups: [ 'colors' ] },
                { name: 'tools', groups: [ 'tools' ] },
                { name: 'others', groups: [ 'others' ] },
                { name: 'about', groups: [ 'about' ] }
            ]
        });
        
        // Initialize CKEditor for Edit Blog Modals when they are shown
        $('body').on('shown.bs.modal', '.modal', function() {
            var textareaId = $(this).find('.ckeditor-textarea').attr('id');
            if (textareaId && textareaId !== 'description') {
                // Check if editor is already initialized
                if (!CKEDITOR.instances[textareaId]) {
                    CKEDITOR.replace(textareaId, {
                        height: 300,
                        removeButtons: '',
                        toolbarGroups: [
                            { name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
                            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
                            { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
                            { name: 'forms', groups: [ 'forms' ] },
                            '/',
                            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
                            { name: 'links', groups: [ 'links' ] },
                            { name: 'insert', groups: [ 'insert' ] },
                            '/',
                            { name: 'styles', groups: [ 'styles' ] },
                            { name: 'colors', groups: [ 'colors' ] },
                            { name: 'tools', groups: [ 'tools' ] },
                            { name: 'others', groups: [ 'others' ] }
                        ]
                    });
                }
            }
        });
        
        // Update textarea content before form submission
        $('#addBlogForm').on('submit', function(e) {
            try {
                console.log('Form submission started');
                for (var instance in CKEDITOR.instances) {
                    console.log('Updating CKEditor instance:', instance);
                    CKEDITOR.instances[instance].updateElement();
                }
                var formData = new FormData(this);
                console.log('Form data:', Object.fromEntries(formData.entries()));
                return true;
            } catch (error) {
                console.error('Error in form submission:', error);
                e.preventDefault();
                return false;
            }
        });
        
        // Update textarea content before form submission for each edit form
        <?php foreach ($blogs as $blog): ?>
            $('#editBlogForm<?php echo $blog['id']; ?>').on('submit', function() {
                for (var instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }
            });
        <?php endforeach; ?>
    });
</script>