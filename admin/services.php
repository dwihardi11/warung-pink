<?php
/**
 * Admin - Manage Services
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
            'description' => trim($_POST['description']),
            'badge' => trim($_POST['badge']),
            'badge_color' => trim($_POST['badge_color']),
            'image' => trim($_POST['image']),
            'price' => (int)$_POST['price'],
            'features' => $_POST['features'],
            'is_popular' => isset($_POST['is_popular']) ? 1 : 0,
            'sort_order' => (int)$_POST['sort_order']
        ];
        
        try {
            if ($action === 'add') {
                $stmt = $db->prepare("INSERT INTO services (name, description, badge, badge_color, image, price, features, is_popular, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute(array_values($data));
                $message = 'Paket layanan berhasil ditambahkan!';
            } else {
                $stmt = $db->prepare("UPDATE services SET name=?, description=?, badge=?, badge_color=?, image=?, price=?, features=?, is_popular=?, sort_order=? WHERE id=?");
                $stmt->execute([...array_values($data), $id]);
                $message = 'Paket layanan berhasil diupdate!';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'];
        $db->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
        $message = 'Paket layanan berhasil dihapus!';
        $messageType = 'success';
    }
    
    if ($action === 'toggle') {
        $id = $_POST['id'];
        $db->prepare("UPDATE services SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
        $message = 'Status berhasil diubah!';
        $messageType = 'success';
    }
}

// Get services
$services = $db->query("SELECT * FROM services ORDER BY sort_order ASC")->fetchAll();

// Get edit data
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Layanan - Warung Pink Admin</title>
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
                        <h1>Paket Layanan</h1>
                        <p>Kelola paket prasmanan yang tampil di website</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal" onclick="resetForm()">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Paket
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
                                        <th>Nama Paket</th>
                                        <th>Harga</th>
                                        <th>Badge</th>
                                        <th>Status</th>
                                        <th width="150">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($services as $service): ?>
                                        <tr>
                                            <td><?php echo $service['sort_order']; ?></td>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($service['image']); ?>" class="img-preview" alt="">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($service['name']); ?></strong>
                                                <?php if ($service['is_popular']): ?>
                                                    <span class="badge bg-warning text-dark ms-2">Popular</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo formatRupiah($service['price']); ?></td>
                                            <td>
                                                <span class="badge" style="background: <?php echo $service['badge_color']; ?>">
                                                    <?php echo htmlspecialchars($service['badge']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="action" value="toggle">
                                                    <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                                    <button type="submit" class="btn btn-sm <?php echo $service['is_active'] ? 'btn-success' : 'btn-secondary'; ?>">
                                                        <?php echo $service['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <a href="?edit=<?php echo $service['id']; ?>" class="btn btn-action btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus paket ini?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="formId">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Tambah Paket Layanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Nama Paket *</label>
                                <input type="text" class="form-control" name="name" id="name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Urutan</label>
                                <input type="number" class="form-control" name="sort_order" id="sort_order" value="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="description" id="description" rows="2"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Badge (Label)</label>
                                <input type="text" class="form-control" name="badge" id="badge" placeholder="Contoh: Hemat, Terpopuler">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Warna Badge (CSS)</label>
                                <input type="text" class="form-control" name="badge_color" id="badge_color" value="linear-gradient(135deg, #FF6B9D, #C44569)">
                            </div>
                            <div class="col-12">
                                <label class="form-label">URL Gambar *</label>
                                <input type="url" class="form-control" name="image" id="image" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Harga (Rp) *</label>
                                <input type="number" class="form-control" name="price" id="price" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_popular" id="is_popular">
                                    <label class="form-check-label" for="is_popular">Tandai sebagai Populer</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Fitur (JSON Array)</label>
                                <textarea class="form-control" name="features" id="features" rows="3" placeholder='["Fitur 1", "Fitur 2", "Fitur 3"]'></textarea>
                                <small class="text-muted">Format: ["Fitur 1", "Fitur 2", "Fitur 3"]</small>
                            </div>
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
        function resetForm() {
            document.getElementById('formAction').value = 'add';
            document.getElementById('formId').value = '';
            document.getElementById('modalTitle').textContent = 'Tambah Paket Layanan';
            document.getElementById('formModal').querySelector('form').reset();
            document.getElementById('badge_color').value = 'linear-gradient(135deg, #FF6B9D, #C44569)';
        }
        
        <?php if ($editData): ?>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('formAction').value = 'edit';
            document.getElementById('formId').value = '<?php echo $editData['id']; ?>';
            document.getElementById('modalTitle').textContent = 'Edit Paket Layanan';
            document.getElementById('name').value = <?php echo json_encode($editData['name']); ?>;
            document.getElementById('description').value = <?php echo json_encode($editData['description']); ?>;
            document.getElementById('badge').value = <?php echo json_encode($editData['badge']); ?>;
            document.getElementById('badge_color').value = <?php echo json_encode($editData['badge_color']); ?>;
            document.getElementById('image').value = <?php echo json_encode($editData['image']); ?>;
            document.getElementById('price').value = <?php echo $editData['price']; ?>;
            document.getElementById('sort_order').value = <?php echo $editData['sort_order']; ?>;
            document.getElementById('features').value = <?php echo json_encode($editData['features']); ?>;
            document.getElementById('is_popular').checked = <?php echo $editData['is_popular'] ? 'true' : 'false'; ?>;
            new bootstrap.Modal(document.getElementById('formModal')).show();
        });
        <?php endif; ?>
    </script>
</body>
</html>
