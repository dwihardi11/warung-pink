<?php
/**
 * Admin Dashboard
 * Warung Pink Prasmanan
 */
require_once 'includes/auth.php';

// Get statistics
$db = getDB();
$stats = [];

if ($db) {
    // Count services
    $stmt = $db->query("SELECT COUNT(*) FROM services WHERE is_active = 1");
    $stats['services'] = $stmt->fetchColumn();
    
    // Count gallery items
    $stmt = $db->query("SELECT COUNT(*) FROM gallery WHERE is_active = 1");
    $stats['gallery'] = $stmt->fetchColumn();
    
    // Count testimonials
    $stmt = $db->query("SELECT COUNT(*) FROM testimonials WHERE is_active = 1");
    $stats['testimonials'] = $stmt->fetchColumn();
    
    // Count messages
    $stmt = $db->query("SELECT COUNT(*) FROM messages");
    $stats['messages'] = $stmt->fetchColumn();
    
    // Count unread messages
    $stmt = $db->query("SELECT COUNT(*) FROM messages WHERE is_read = 0");
    $stats['unread'] = $stmt->fetchColumn();
    
    // Recent messages
    $stmt = $db->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
    $recentMessages = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Warung Pink Admin</title>
    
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
                    <h1>Dashboard</h1>
                    <p>Selamat datang kembali, <?php echo htmlspecialchars($adminName); ?>!</p>
                </div>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-pink">
                                <i class="bi bi-box"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['services'] ?? 0; ?></h3>
                                <p>Paket Layanan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-purple">
                                <i class="bi bi-images"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['gallery'] ?? 0; ?></h3>
                                <p>Item Galeri</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-orange">
                                <i class="bi bi-chat-quote"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['testimonials'] ?? 0; ?></h3>
                                <p>Testimonial</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-green">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['messages'] ?? 0; ?></h3>
                                <p>Pesan Masuk</p>
                                <?php if (($stats['unread'] ?? 0) > 0): ?>
                                    <span class="badge bg-danger"><?php echo $stats['unread']; ?> belum dibaca</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Messages -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Pesan Terbaru</h5>
                        <a href="messages.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Jenis Acara</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentMessages)): ?>
                                        <?php foreach ($recentMessages as $msg): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                                                </td>
                                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                                <td><?php echo htmlspecialchars($msg['event_type'] ?? '-'); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                                                <td>
                                                    <?php if ($msg['is_read']): ?>
                                                        <span class="badge bg-secondary">Dibaca</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success">Baru</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                Belum ada pesan masuk
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
