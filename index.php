<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Warung Pink Prasmanan - Catering prasmanan terbaik untuk acara Anda. Hidangan lezat dengan pelayanan profesional.">
    <meta name="keywords" content="prasmanan, catering, warung pink, catering jakarta, prasmanan murah, catering enak">
    <meta name="author" content="Warung Pink Prasmanan">
    
    <?php 
    // Include database configuration
    require_once __DIR__ . '/config/database.php';
    
    // Get settings
    $settings = getAllSettings();
    $siteName = $settings['site_name'] ?? 'Warung Pink Prasmanan';
    $tagline = $settings['tagline'] ?? 'Catering Prasmanan Terbaik';
    ?>
    
    <title><?php echo e($siteName); ?> | <?php echo e($tagline); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <?php include 'sections/hero.php'; ?>
        <?php include 'sections/about.php'; ?>
        <?php include 'sections/vision-mission.php'; ?>
        <?php include 'sections/services.php'; ?>
        <?php include 'sections/gallery.php'; ?>
        <?php include 'sections/partnership.php'; ?>
        <?php include 'sections/contact.php'; ?>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>
