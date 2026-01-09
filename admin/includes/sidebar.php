<!-- Admin Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-flower1"></i>
        <span>Warung Pink</span>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="index.php" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="services.php" class="<?php echo $currentPage === 'services' ? 'active' : ''; ?>">
                    <i class="bi bi-box"></i>
                    <span>Paket Layanan</span>
                </a>
            </li>
            <li>
                <a href="gallery.php" class="<?php echo $currentPage === 'gallery' ? 'active' : ''; ?>">
                    <i class="bi bi-images"></i>
                    <span>Galeri Menu</span>
                </a>
            </li>
            <li>
                <a href="testimonials.php" class="<?php echo $currentPage === 'testimonials' ? 'active' : ''; ?>">
                    <i class="bi bi-chat-quote"></i>
                    <span>Testimonial</span>
                </a>
            </li>
            <li>
                <a href="messages.php" class="<?php echo $currentPage === 'messages' ? 'active' : ''; ?>">
                    <i class="bi bi-envelope"></i>
                    <span>Pesan Masuk</span>
                    <?php 
                    $db = getDB();
                    if ($db) {
                        $unread = $db->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
                        if ($unread > 0): 
                    ?>
                        <span class="badge"><?php echo $unread; ?></span>
                    <?php endif; } ?>
                </a>
            </li>
            <li>
                <a href="settings.php" class="<?php echo $currentPage === 'settings' ? 'active' : ''; ?>">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <a href="../" target="_blank">
            <i class="bi bi-eye"></i>
            <span>Lihat Website</span>
        </a>
    </div>
</aside>
