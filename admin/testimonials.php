<?php
/**
 * Admin - Manage Testimonials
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
            'name' => trim($_POST['name']),
            'position' => trim($_POST['position']),
            'company' => trim($_POST['company']),
            'photo' => trim($_POST['photo']),
            'content' => trim($_POST['content']),
            'rating' => (int)$_POST['rating']
        ];
        
        try {
            if ($action === 'add') {
                $stmt = $db->prepare("INSERT INTO testimonials (name, position, company, photo, content, rating) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute(array_values($data));
                $message = 'Testimonial berhasil ditambahkan!';
            } else {
                $stmt = $db->prepare("UPDATE testimonials SET name=?, position=?, company=?, photo=?, content=?, rating=? WHERE id=?");
                $stmt->execute([...array_values($data), $id]);
                $message = 'Testimonial berhasil diupdate!';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $db->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$id]);
        $message = 'Testimonial berhasil dihapus!';
        $messageType = 'success';
    }
}

// Get testimonials
$testimonials = $db->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonial - Warung Pink Admin</title>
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
                        <h1>Testimonial</h1>
                        <p>Kelola testimonial dari partner dan pelanggan</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Testimonial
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
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Posisi</th>
                                        <th>Rating</th>
                                        <th>Testimoni</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($testimonials as $item): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($item['photo']); ?>" 
                                                     style="width:50px;height:50px;border-radius:50%;object-fit:cover;" alt="">
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                            <td>
                                                <?php echo htmlspecialchars($item['position']); ?><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($item['company']); ?></small>
                                            </td>
                                            <td>
                                                <?php for ($i = 0; $i < $item['rating']; $i++): ?>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                <?php endfor; ?>
                                            </td>
                                            <td style="max-width:300px;">
                                                <?php echo htmlspecialchars(substr($item['content'], 0, 100)); ?>...
                                            </td>
                                            <td>
                                                <button class="btn btn-action btn-outline-primary" onclick="editItem(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus testimonial ini?')">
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
                        <h5 class="modal-title" id="modalTitle">Tambah Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama *</label>
                            <input type="text" class="form-control" name="name" id="name" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Posisi/Jabatan</label>
                                <input type="text" class="form-control" name="position" id="position">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Perusahaan</label>
                                <input type="text" class="form-control" name="company" id="company">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">URL Foto</label>
                            <input type="url" class="form-control" name="photo" id="photo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select class="form-select" name="rating" id="rating">
                                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4">⭐⭐⭐⭐ (4)</option>
                                <option value="3">⭐⭐⭐ (3)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi Testimonial *</label>
                            <textarea class="form-control" name="content" id="content" rows="4" required></textarea>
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
            document.getElementById('modalTitle').textContent = 'Edit Testimonial';
            document.getElementById('name').value = item.name;
            document.getElementById('position').value = item.position;
            document.getElementById('company').value = item.company;
            document.getElementById('photo').value = item.photo;
            document.getElementById('rating').value = item.rating;
            document.getElementById('content').value = item.content;
            new bootstrap.Modal(document.getElementById('formModal')).show();
        }
    </script>
</body>
</html>
