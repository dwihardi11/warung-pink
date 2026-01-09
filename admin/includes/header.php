<!-- Admin Header -->
<header class="admin-header">
    <div class="header-left">
        <button class="btn-toggle-sidebar" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>
    
    <div class="header-right">
        <div class="dropdown">
            <button class="btn-user dropdown-toggle" data-bs-toggle="dropdown">
                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>
                <span class="user-name"><?php echo htmlspecialchars($adminName); ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text text-muted"><?php echo htmlspecialchars($adminUsername); ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</header>

<script>
document.getElementById('toggleSidebar')?.addEventListener('click', function() {
    document.querySelector('.admin-wrapper').classList.toggle('sidebar-collapsed');
});
</script>
