<?php
// Use absolute paths to avoid path issues
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_utils.php';

// Handle add news
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_news') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $author = sanitize($_POST['author']);
    $news_institution = sanitize($_POST['institution']);
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = validateImageUpload($_FILES['image']);
        if (!$upload_result['success']) {
            $_SESSION['message'] = $upload_result['message'];
            $_SESSION['message_type'] = 'danger';
            header('Location: ../index.php?page=news');
            exit;
        }
        $image_path = $upload_result['filename'];
    }
    
    // Add news to database
    $data = [
        'title' => $title,
        'description' => $description,
        'author' => $author,
        'institution' => $news_institution,
        'is_visible' => $is_visible,
        'is_active' => $is_active,
    ];
    
    if ($image_path) {
        $data['image_path'] = $image_path;
    }
    
    $conn = getDbConnection();
    
    $columns = implode(", ", array_keys($data));
    $placeholders = implode(", ", array_fill(0, count($data), "?"));
    
    $sql = "INSERT INTO news ($columns) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $_SESSION['message'] = "Error preparing statement: " . $conn->error;
        $_SESSION['message_type'] = 'danger';
        header('Location: ../index.php?page=news');
        exit;
    }
    
    $types = '';
    $values = [];
    
    foreach ($data as $value) {
        if (is_int($value)) {
            $types .= 'i';
        } elseif (is_float($value)) {
            $types .= 'd';
        } else {
            $types .= 's';
        }
        $values[] = $value;
    }
    
    // Bind parameters dynamically
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "News article added successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = 'danger';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: ../index.php?page=news');
    exit;
}

// Handle delete news
if (isset($_GET['action']) && $_GET['action'] === 'delete_news' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $conn = getDbConnection();
    
    // Get image path before deleting
    $stmt = $conn->prepare("SELECT image_path FROM news WHERE id = ?");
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
    $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "News article deleted successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = 'danger';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: ../index.php?page=news');
    exit;
}

// Handle toggle status
if (isset($_GET['action']) && $_GET['action'] === 'toggle_news' && isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);
    
    $conn = getDbConnection();
    
    $stmt = $conn->prepare("UPDATE news SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "News status updated successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        $_SESSION['message_type'] = 'danger';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: ../index.php?page=news');
    exit;
}

// Get all news
$conn = getDbConnection();
$news_items = [];
$institution = isset($_GET['institution']) ? $_GET['institution'] : 'all';

if ($institution !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM news WHERE institution = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $institution);
} else {
    $stmt = $conn->prepare("SELECT * FROM news ORDER BY created_at DESC");
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $news_items[] = $row;
}

$stmt->close();
$conn->close();
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-newspaper"></i> 
            Manage News Articles <?php echo $institution !== 'all' ? '- ' . ucfirst($institution) : ''; ?>
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewsModal">
            <i class="fas fa-plus"></i> Add New Article
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All News Articles</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="newsDataTable" width="100%" cellspacing="0">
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
                        <?php foreach ($news_items as $news): ?>
                            <tr>
                                <td><?= htmlspecialchars($news['title']) ?></td>
                                <td><?= htmlspecialchars($news['author'] ?? 'Admin') ?></td>
                                <td><?= date('M d, Y', strtotime($news['created_at'])) ?></td>
                                <td><?= $news['views'] ?? 0 ?></td>
                                <td>
                                    <span class="badge <?= ($news['is_active'] ?? 0) ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ($news['is_active'] ?? 0) ? 'Published' : 'Draft' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewNewsModal<?php echo $news['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editNewsModal<?php echo $news['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../index.php?page=news&action=toggle_news&id=<?php echo $news['id']; ?>&status=<?php echo ($news['is_active'] ?? 0) ? 0 : 1; ?>" class="btn btn-sm <?php echo ($news['is_active'] ?? 0) ? 'btn-warning' : 'btn-success'; ?>">
                                        <i class="fas fa-<?php echo ($news['is_active'] ?? 0) ? 'eye-slash' : 'eye'; ?>"></i>
                                    </a>
                                    <a href="../index.php?page=news&action=delete_news&id=<?php echo $news['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this news article?');">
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

<!-- Add News Modal -->
<div class="modal fade" id="addNewsModal" tabindex="-1" aria-labelledby="addNewsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNewsModalLabel">Add New News Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../index.php?page=news" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_news">
                    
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
                        <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Featured Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" checked>
                        <label class="form-check-label" for="is_visible">Visible</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                        <label class="form-check-label" for="is_active">Published</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Article</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View/Edit Modals for each news article -->
<?php foreach ($news_items as $news): ?>
    <!-- View News Modal -->
    <div class="modal fade" id="viewNewsModal<?php echo $news['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo htmlspecialchars($news['title']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($news['image_path'])): ?>
                        <div class="text-center mb-3">
                            <img src="../uploads/<?php echo $news['image_path']; ?>" class="img-fluid rounded" alt="News image">
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <h6>Content:</h6>
                        <p><?php echo nl2br(htmlspecialchars($news['description'])); ?></p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($news['author'] ?? 'Admin'); ?></p>
                            <p><strong>Institution:</strong> <?php echo ucfirst($news['institution']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Created:</strong> <?php echo date('F d, Y', strtotime($news['created_at'])); ?></p>
                            <p><strong>Views:</strong> <?php echo $news['views'] ?? 0; ?></p>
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

<script>
    // Initialize datatable
    $(document).ready(function() {
        $('#newsDataTable').DataTable();
    });
</script>