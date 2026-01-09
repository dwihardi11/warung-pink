<!-- Hero Section -->
<?php 
$stats = getStatistics();
?>
<section id="hero">
    <!-- Decorative Elements -->
    <div class="hero-decoration hero-decoration-1"></div>
    <div class="hero-decoration hero-decoration-2"></div>
    <div class="hero-decoration hero-decoration-3"></div>
    
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <?php echo e($settings['site_name'] ?? 'Warung Pink Prasmanan'); ?>
                        <span><?php echo e($settings['tagline'] ?? 'Catering Prasmanan Terbaik untuk Momen Spesial Anda'); ?></span>
                    </h1>
                    <p class="hero-description">
                        Nikmati hidangan prasmanan berkualitas dengan cita rasa autentik dan pelayanan profesional. 
                        Kami hadir untuk melengkapi setiap acara istimewa Anda.
                    </p>
                    <div class="hero-buttons">
                        <a href="#services" class="btn btn-white btn-lg">
                            <i class="bi bi-grid-fill me-2"></i>Lihat Paket
                        </a>
                        <a href="#contact" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-chat-dots-fill me-2"></i>Konsultasi Gratis
                        </a>
                    </div>
                    
                    <!-- Stats from Database -->
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number" data-count="<?php echo $stats['events_completed'] ?? 500; ?>">0+</span>
                            <span class="stat-label">Event Sukses</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" data-count="<?php echo $stats['menu_items'] ?? 50; ?>">0+</span>
                            <span class="stat-label">Menu Pilihan</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" data-count="<?php echo $stats['years_experience'] ?? 10; ?>">0+</span>
                            <span class="stat-label">Tahun Pengalaman</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left" data-aos-delay="200">
                <div class="hero-image text-center">
                    <img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=600&h=500&fit=crop" 
                         alt="<?php echo e($settings['site_name'] ?? 'Warung Pink Prasmanan'); ?> - Hidangan Lezat" 
                         class="img-fluid rounded-4">
                </div>
            </div>
        </div>
    </div>
</section>
