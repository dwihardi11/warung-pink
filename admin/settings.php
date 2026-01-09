<?php
/**
 * Admin - Settings
 */
require_once 'includes/auth.php';

$db = getDB();
$message = '';
$messageType = '';

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'site_name' => $_POST['site_name'],
        'tagline' => $_POST['tagline'],
        'phone' => $_POST['phone'],
        'whatsapp' => $_POST['whatsapp'],
        'email' => $_POST['email'],
        'address' => $_POST['address'],
        'operating_hours' => $_POST['operating_hours'],
        'instagram' => $_POST['instagram'],
        'facebook' => $_POST['facebook'],
        'tiktok' => $_POST['tiktok'],
        'youtube' => $_POST['youtube'],
        'min_order' => $_POST['min_order'],
        'about_title' => $_POST['about_title'],
        'about_description' => $_POST['about_description'],
        'vision' => $_POST['vision']
    ];
    
    try {
        foreach ($settings as $key => $value) {
            $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        $message = 'Pengaturan berhasil disimpan!';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Get current settings
$settings = getAllSettings();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Warung Pink Admin</title>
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
                <div class="content-header">
                    <h1>Pengaturan Website</h1>
                    <p>Kelola informasi umum website</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="row g-4">
                        <!-- Informasi Umum -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Informasi Umum</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Website</label>
                                        <input type="text" class="form-control" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" class="form-control" name="tagline" value="<?php echo htmlspecialchars($settings['tagline'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Minimum Order (pax)</label>
                                        <input type="number" class="form-control" name="min_order" value="<?php echo htmlspecialchars($settings['min_order'] ?? '50'); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kontak -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-telephone me-2"></i>Informasi Kontak</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">No. Telepon</label>
                                            <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">No. WhatsApp (tanpa +)</label>
                                            <input type="text" class="form-control" name="whatsapp" value="<?php echo htmlspecialchars($settings['whatsapp'] ?? ''); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Alamat</label>
                                            <textarea class="form-control" name="address" rows="2"><?php echo htmlspecialchars($settings['address'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Jam Operasional</label>
                                            <input type="text" class="form-control" name="operating_hours" value="<?php echo htmlspecialchars($settings['operating_hours'] ?? ''); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Media -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-share me-2"></i>Social Media</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label"><i class="bi bi-instagram me-2"></i>Instagram URL</label>
                                        <input type="url" class="form-control" name="instagram" value="<?php echo htmlspecialchars($settings['instagram'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="bi bi-facebook me-2"></i>Facebook URL</label>
                                        <input type="url" class="form-control" name="facebook" value="<?php echo htmlspecialchars($settings['facebook'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="bi bi-tiktok me-2"></i>TikTok URL</label>
                                        <input type="url" class="form-control" name="tiktok" value="<?php echo htmlspecialchars($settings['tiktok'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="bi bi-youtube me-2"></i>YouTube URL</label>
                                        <input type="url" class="form-control" name="youtube" value="<?php echo htmlspecialchars($settings['youtube'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- About -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Tentang & Visi</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Judul About</label>
                                        <input type="text" class="form-control" name="about_title" value="<?php echo htmlspecialchars($settings['about_title'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi About</label>
                                        <textarea class="form-control" name="about_description" rows="3"><?php echo htmlspecialchars($settings['about_description'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Visi Perusahaan</label>
                                        <textarea class="form-control" name="vision" rows="3"><?php echo htmlspecialchars($settings['vision'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Save Button -->
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-lg me-2"></i>Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
