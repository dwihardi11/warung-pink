<?php
/**
 * Admin - Manage Gallery
 */
require_once 'includes/auth.php';

$db = getDB();
$message = '';
$messageType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $_POST['id'] ?? null;
        $data = [
            'title' => trim($_POST['title']),
            'category' => trim($_POST['category']),
            'description' => trim($_POST['description']),
            'image' => trim($_POST['image']),
            'sort_order' => (int)$_POST['sort_order']
        ];
        
        try {
            if ($action === 'add') {
                $stmt = $db->prepare("INSERT INTO gallery (title, category, description, image, sort_order) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute(array_values($data));
                $message = 'Item galeri berhasil ditambahkan!';
            } else {
                $stmt = $db->prepare("UPDATE gallery SET title=?, category=?, description=?, image=?, sort_order=? WHERE id=?");
                $stmt->execute([...array_values($data), $id]);
                $message = 'Item galeri berhasil diupdate!';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $db->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
        $message = 'Item galeri berhasil dihapus!';
        $messageType = 'success';
    }
}

// Get gallery items
$gallery = $db->query("SELECT * FROM gallery ORDER BY sort_order ASC")->fetchAll();

$categories = ['lauk' => 'Lauk Pauk', 'sayur' => 'Sayuran', 'nasi' => 'Nasi & Mie', 'dessert' => 'Dessert'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Menu - Warung Pink Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <?php include 'includes/header.php'; ?>
            
            <div class="admin-content">
                <div class="content-header d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Galeri Menu</h1>
                        <p>Kelola gambar menu yang tampil di website</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Item
                    </button>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="60">#</th>
                                        <th>Gambar</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Deskripsi</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($gallery as $item): ?>
                                        <tr>
                                            <td><?php echo $item['sort_order']; ?></td>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($item['image']); ?>" class="img-preview" alt="">
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($item['title']); ?></strong></td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?php echo $categories[$item['category']] ?? $item['category']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($item['description']); ?></td>
                                            <td>
                                                <button class="btn btn-action btn-outline-primary" onclick="editItem(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus item ini?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" class="btn btn-action btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Form Modal -->
    <div class="modal fade" id="formModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="formId">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Tambah Item Galeri</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul *</label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori *</label>
                                <select class="form-select" name="category" id="category" required>
                                    <?php foreach ($categories as $val => $label): ?>
                                        <option value="<?php echo $val; ?>"><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Urutan</label>
                                <input type="number" class="form-control" name="sort_order" id="sort_order" value="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Singkat</label>
                            <input type="text" class="form-control" name="description" id="description">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">URL Gambar *</label>
                            <input type="url" class="form-control" name="image" id="image" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editItem(item) {
            document.getElementById('formAction').value = 'edit';
            document.getElementById('formId').value = item.id;
            document.getElementById('modalTitle').textContent = 'Edit Item Galeri';
            document.getElementById('title').value = item.title;
            document.getElementById('category').value = item.category;
            document.getElementById('description').value = item.description;
            document.getElementById('image').value = item.image;
            document.getElementById('sort_order').value = item.sort_order;
            new bootstrap.Modal(document.getElementById('formModal')).show();
        }
    </script>
</body>
</html>
