<?php
/**
 * Admin - Messages
 */
require_once 'includes/auth.php';

$db = getDB();

// Mark as read
if (isset($_GET['read'])) {
    $db->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$_GET['read']]);
    header('Location: messages.php');
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM messages WHERE id = ?")->execute([$_GET['delete']]);
    header('Location: messages.php');
    exit;
}

// Get messages
$messages = $db->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Warung Pink Admin</title>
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
                    <h1>Pesan Masuk</h1>
                    <p>Lihat pesan dari calon pelanggan</p>
                </div>
                
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Nama</th>
                                        <th>Email / WhatsApp</th>
                                        <th>Jenis Acara</th>
                                        <th>Tanggal Acara</th>
                                        <th>Waktu</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($messages as $msg): ?>
                                        <tr class="<?php echo !$msg['is_read'] ? 'table-warning' : ''; ?>">
                                            <td>
                                                <?php if (!$msg['is_read']): ?>
                                                    <span class="badge bg-success">Baru</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Dibaca</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($msg['name']); ?></strong></td>
                                            <td>
                                                <?php echo htmlspecialchars($msg['email']); ?><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($msg['phone']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($msg['event_type'] ?? '-'); ?></td>
                                            <td><?php echo $msg['event_date'] ? date('d/m/Y', strtotime($msg['event_date'])) : '-'; ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                                            <td>
                                                <button class="btn btn-action btn-outline-primary" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $msg['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-action btn-outline-danger" onclick="return confirm('Yakin hapus pesan ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        
                                        <!-- Message Modal -->
                                        <div class="modal fade" id="msgModal<?php echo $msg['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Pesan dari <?php echo htmlspecialchars($msg['name']); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($msg['email']); ?></p>
                                                        <p><strong>WhatsApp:</strong> <?php echo htmlspecialchars($msg['phone']); ?></p>
                                                        <p><strong>Jenis Acara:</strong> <?php echo htmlspecialchars($msg['event_type'] ?? '-'); ?></p>
                                                        <p><strong>Tanggal Acara:</strong> <?php echo $msg['event_date'] ? date('d/m/Y', strtotime($msg['event_date'])) : '-'; ?></p>
                                                        <p><strong>Jumlah Tamu:</strong> <?php echo $msg['guests'] ?? '-'; ?> pax</p>
                                                        <hr>
                                                        <p><strong>Pesan:</strong></p>
                                                        <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <?php if (!$msg['is_read']): ?>
                                                            <a href="?read=<?php echo $msg['id']; ?>" class="btn btn-secondary">Tandai Dibaca</a>
                                                        <?php endif; ?>
                                                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $msg['phone']); ?>" target="_blank" class="btn btn-success">
                                                            <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($messages)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">Belum ada pesan masuk</td>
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
