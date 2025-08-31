<?php
// Use absolute paths to avoid path issues
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_utils.php';

// Handle form submission for adding new carousel image
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $visibility = isset($_POST['visibility']) ? 1 : 0;
        $institution = sanitize($_POST['institution']);
        
        // Handle file upload
        $target_dir = __DIR__ . "/../uploads/carousel/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $upload_result = validateImageUpload($_FILES["image"]);
        if (!$upload_result['success']) {
            $_SESSION['message'] = $upload_result['message'];
            $_SESSION['message_type'] = 'danger';
            header('Location: ../index.php?page=carousel');
            exit;
        }
        
        $image_path = "carousel/" . $upload_result['filename'];
        
        // Get highest display order
        $conn = getDbConnection();
        $result = $conn->query("SELECT MAX(display_order) as max_order FROM carousel_images");
        $row = $result->fetch_assoc();
        $display_order = ($row['max_order'] ?? 0) + 1;
        
        // Save to database
        $stmt = $conn->prepare("INSERT INTO carousel_images (title, description, image_path, visibility, display_order, institution) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $title, $description, $image_path, $visibility, $display_order, $institution);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Carousel image added successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
            $_SESSION['message_type'] = 'danger';
        }
        
        $stmt->close();
        $conn->close();
        
        header('Location: ../index.php?page=carousel');
        exit();
    }
    
    // Handle delete action
    if ($_POST['action'] == 'delete' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $conn = getDbConnection();
        
        // Get image path before deleting
        $stmt = $conn->prepare("SELECT image_path FROM carousel_images WHERE id = ?");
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
        $stmt = $conn->prepare("DELETE FROM carousel_images WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Carousel image deleted successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
            $_SESSION['message_type'] = 'danger';
        }
        
        $stmt->close();
        $conn->close();
        
        header('Location: ../index.php?page=carousel');
        exit();
    }
    
    // Handle update action
    if ($_POST['action'] == 'update' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $visibility = isset($_POST['visibility']) ? 1 : 0;
        
        $conn = getDbConnection();
        
        // If new image is uploaded
        if ($_FILES['image']['size'] > 0) {
            $target_dir = __DIR__ . "/../uploads/carousel/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $upload_result = validateImageUpload($_FILES["image"]);
            if (!$upload_result['success']) {
                $_SESSION['message'] = $upload_result['message'];
                $_SESSION['message_type'] = 'danger';
                header('Location: ../index.php?page=carousel');
                exit;
            }
            
            $image_path = "carousel/" . $upload_result['filename'];
            
            // Get old image path
            $stmt = $conn->prepare("SELECT image_path FROM carousel_images WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $old_image = $row['image_path'];
                // Delete the old file if it exists
                if (!empty($old_image) && file_exists(__DIR__ . '/../uploads/' . $old_image)) {
                    unlink(__DIR__ . '/../uploads/' . $old_image);
                }
            }
            
            // Update with new image
            $stmt = $conn->prepare("UPDATE carousel_images SET title = ?, description = ?, image_path = ?, visibility = ? WHERE id = ?");
            $stmt->bind_param("sssii", $title, $description, $image_path, $visibility, $id);
        } else {
            // Update without changing image
            $stmt = $conn->prepare("UPDATE carousel_images SET title = ?, description = ?, visibility = ? WHERE id = ?");
            $stmt->bind_param("ssii", $title, $description, $visibility, $id);
        }
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Carousel image updated successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = "Error: " . $stmt->error;
            $_SESSION['message_type'] = 'danger';
        }
        
        $stmt->close();
        $conn->close();
        
        header('Location: ../index.php?page=carousel');
        exit();
    }
    
    // Handle reorder action
    if ($_POST['action'] == 'reorder' && isset($_POST['id']) && isset($_POST['direction'])) {
        $id = intval($_POST['id']);
        $direction = $_POST['direction'] === 'up' ? 1 : -1;
        
        $conn = getDbConnection();
        
        // Get current item
        $stmt = $conn->prepare("SELECT id, display_order FROM carousel_images WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $current = $result->fetch_assoc();
        
        if (!$current) {
            $_SESSION['message'] = "Item not found";
            $_SESSION['message_type'] = 'danger';
            header('Location: ../index.php?page=carousel');
            exit();
        }
        
        // Find adjacent item
        if ($direction > 0) {
            // Moving up (decreasing order number)
            $sql = "SELECT id, display_order FROM carousel_images WHERE display_order < ? ORDER BY display_order DESC LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $current['display_order']);
        } else {
            // Moving down (increasing order number)
            $sql = "SELECT id, display_order FROM carousel_images WHERE display_order > ? ORDER BY display_order ASC LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $current['display_order']);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $adjacent = $result->fetch_assoc();
        
        if (!$adjacent) {
            $_SESSION['message'] = "Cannot reorder further";
            $_SESSION['message_type'] = 'warning';
            header('Location: ../index.php?page=carousel');
            exit();
        }
        
        // Swap display_order values
        $conn->begin_transaction();
        
        try {
            // Update current item
            $stmt = $conn->prepare("UPDATE carousel_images SET display_order = ? WHERE id = ?");
            $stmt->bind_param("ii", $adjacent['display_order'], $current['id']);
            $stmt->execute();
            
            // Update adjacent item
            $stmt = $conn->prepare("UPDATE carousel_images SET display_order = ? WHERE id = ?");
            $stmt->bind_param("ii", $current['display_order'], $adjacent['id']);
            $stmt->execute();
            
            $conn->commit();
            $_SESSION['message'] = "Order updated successfully!";
            $_SESSION['message_type'] = 'success';
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['message'] = "Error: " . $e->getMessage();
            $_SESSION['message_type'] = 'danger';
        }
        
        header('Location: ../index.php?page=carousel');
        exit();
    }
}

// Get all carousel images
$conn = getDbConnection();
$carousel_images = [];
$institution = isset($_GET['institution']) ? $_GET['institution'] : 'all';

if ($institution !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM carousel_images WHERE institution = ? ORDER BY display_order ASC");
    $stmt->bind_param("s", $institution);
} else {
    $stmt = $conn->prepare("SELECT * FROM carousel_images ORDER BY display_order ASC");
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $carousel_images[] = $row;
}

$stmt->close();
$conn->close();
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-images"></i> 
            Manage Carousel Images <?php echo $institution !== 'all' ? '- ' . ucfirst($institution) : ''; ?>
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCarouselModal">
            <i class="fas fa-plus"></i> Add New Image
        </button>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Carousel Images</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="carouselDataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Institution</th>
                            <th>Visibility</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($carousel_images)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No carousel images found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($carousel_images as $image): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex">
                                            <form action="../index.php?page=carousel" method="post" class="me-1">
                                                <input type="hidden" name="action" value="reorder">
                                                <input type="hidden" name="id" value="<?php echo $image['id']; ?>">
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Move Up">
                                                    <i class="fas fa-arrow-up"></i>
                                                </button>
                                            </form>
                                            <form action="../index.php?page=carousel" method="post">
                                                <input type="hidden" name="action" value="reorder">
                                                <input type="hidden" name="id" value="<?php echo $image['id']; ?>">
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Move Down">
                                                    <i class="fas fa-arrow-down"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>
                                        <img src="../uploads/<?php echo $image['image_path']; ?>" alt="Carousel Image" class="img-thumbnail" style="width: 100px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td><?php echo htmlspecialchars($image['title']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($image['description'], 0, 50)) . (strlen($image['description']) > 50 ? '...' : ''); ?></td>
                                    <td><?php echo ucfirst($image['institution'] ?? 'main'); ?></td>
                                    <td>
                                        <span class="badge <?php echo $image['visibility'] ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo $image['visibility'] ? 'Visible' : 'Hidden'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editCarouselModal<?php echo $image['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCarouselModal<?php echo $image['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Carousel Modal -->
<div class="modal fade" id="addCarouselModal" tabindex="-1" aria-labelledby="addCarouselModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCarouselModalLabel">Add New Carousel Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../index.php?page=carousel" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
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
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        <div class="form-text">Max file size: 5MB. Accepted formats: JPG, JPEG, PNG, GIF.</div>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="visibility" name="visibility" checked>
                        <label class="form-check-label" for="visibility">Visible</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Image</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit & Delete Modals for each carousel image -->
<?php foreach ($carousel_images as $image): ?>
    <!-- Edit Modal -->
    <div class="modal fade" id="editCarouselModal<?php echo $image['id']; ?>" tabindex="-1" aria-labelledby="editCarouselModalLabel<?php echo $image['id']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCarouselModalLabel<?php echo $image['id']; ?>">Edit Carousel Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../index.php?page=carousel" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo $image['id']; ?>">
                        
                        <div class="mb-3">
                            <label for="title<?php echo $image['id']; ?>" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title<?php echo $image['id']; ?>" name="title" value="<?php echo htmlspecialchars($image['title']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description<?php echo $image['id']; ?>" class="form-label">Description</label>
                            <textarea class="form-control" id="description<?php echo $image['id']; ?>" name="description" rows="3"><?php echo htmlspecialchars($image['description']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="currentImage<?php echo $image['id']; ?>" class="form-label">Current Image</label>
                            <img src="../uploads/<?php echo $image['image_path']; ?>" alt="Current Image" class="img-fluid mb-2" style="max-height: 150px;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="image<?php echo $image['id']; ?>" class="form-label">New Image (Leave empty to keep current)</label>
                            <input type="file" class="form-control" id="image<?php echo $image['id']; ?>" name="image" accept="image/*">
                            <div class="form-text">Max file size: 5MB. Accepted formats: JPG, JPEG, PNG, GIF.</div>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="visibility<?php echo $image['id']; ?>" name="visibility" <?php echo $image['visibility'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="visibility<?php echo $image['id']; ?>">Visible</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Image</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteCarouselModal<?php echo $image['id']; ?>" tabindex="-1" aria-labelledby="deleteCarouselModalLabel<?php echo $image['id']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteCarouselModalLabel<?php echo $image['id']; ?>">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this carousel image?</p>
                    <div class="text-center">
                        <img src="../uploads/<?php echo $image['image_path']; ?>" alt="Carousel Image" class="img-fluid mb-2" style="max-height: 150px;">
                        <p><strong><?php echo htmlspecialchars($image['title']); ?></strong></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="../index.php?page=carousel" method="POST">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $image['id']; ?>">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#carouselDataTable').DataTable();
    });
</script>