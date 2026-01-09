<!-- Footer -->
<?php 
// Get settings if not already loaded
if (!isset($settings)) {
    require_once __DIR__ . '/../config/database.php';
    $settings = getAllSettings();
}

$siteName = $settings['site_name'] ?? 'Warung Pink Prasmanan';
$phone = $settings['phone'] ?? '+62 812-3456-7890';
$email = $settings['email'] ?? 'info@warungpink.id';
$address = $settings['address'] ?? 'Jakarta Selatan';
$whatsapp = $settings['whatsapp'] ?? '6281234567890';
?>
<footer>
    <div class="container">
        <div class="row g-4">
            <!-- Brand & Description -->
            <div class="col-lg-4 col-md-6">
                <a href="#hero" class="footer-brand">
                    <i class="bi bi-flower1 me-2"></i><?php echo e($siteName); ?>
                </a>
                <p class="footer-description">
                    Menyajikan hidangan prasmanan berkualitas dengan cita rasa istimewa untuk setiap momen spesial Anda. Dipercaya sejak 2015.
                </p>
                <div class="social-links">
                    <?php if (!empty($settings['instagram'])): ?>
                    <a href="<?php echo e($settings['instagram']); ?>" target="_blank" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($settings['facebook'])): ?>
                    <a href="<?php echo e($settings['facebook']); ?>" target="_blank" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($settings['tiktok'])): ?>
                    <a href="<?php echo e($settings['tiktok']); ?>" target="_blank" aria-label="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <?php endif; ?>
                    <a href="https://wa.me/<?php echo e($whatsapp); ?>" target="_blank" aria-label="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Menu Cepat</h5>
                <ul class="footer-links">
                    <li><a href="#hero">Beranda</a></li>
                    <li><a href="#about">Tentang Kami</a></li>
                    <li><a href="#services">Layanan</a></li>
                    <li><a href="#gallery">Galeri Menu</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </div>
            
            <!-- Services -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Layanan Kami</h5>
                <ul class="footer-links">
                    <li><a href="#services">Prasmanan Pernikahan</a></li>
                    <li><a href="#services">Catering Kantor</a></li>
                    <li><a href="#services">Prasmanan Ulang Tahun</a></li>
                    <li><a href="#services">Catering Arisan</a></li>
                    <li><a href="#partnership">Kerjasama Bisnis</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Kontak Kami</h5>
                <div class="footer-contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span><?php echo e($address); ?></span>
                </div>
                <div class="footer-contact-item">
                    <i class="bi bi-telephone-fill"></i>
                    <span><?php echo e($phone); ?></span>
                </div>
                <div class="footer-contact-item">
                    <i class="bi bi-envelope-fill"></i>
                    <span><?php echo e($email); ?></span>
                </div>
                <div class="footer-contact-item">
                    <i class="bi bi-clock-fill"></i>
                    <span><?php echo e($settings['operating_hours'] ?? 'Senin - Sabtu: 08.00 - 20.00 WIB'); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo e($siteName); ?>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>Made with <i class="bi bi-heart-fill text-pink"></i> in Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Floating Button -->
<div class="whatsapp-cta">
    <a href="https://wa.me/<?php echo e($whatsapp); ?>?text=Halo%20<?php echo urlencode($siteName); ?>!%20Saya%20ingin%20bertanya%20tentang%20layanan%20prasmanan." 
       class="whatsapp-btn" 
       target="_blank"
       aria-label="Chat WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span>Chat Sekarang</span>
    </a>
</div>
