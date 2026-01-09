<!-- Services Section -->
<?php 
$services = getServices();
$minOrder = $settings['min_order'] ?? 50;
$whatsapp = $settings['whatsapp'] ?? '6281234567890';
?>
<section id="services">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">Layanan Kami</span>
            <h2 class="section-title">Pilihan <span>Paket Prasmanan</span> Terbaik</h2>
            <p class="section-description">
                Temukan paket catering yang sesuai dengan kebutuhan dan budget acara Anda. 
                Setiap paket dapat disesuaikan sesuai keinginan.
            </p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $index => $service): ?>
                    <?php 
                    $features = json_decode($service['features'], true) ?? [];
                    $delay = ($index + 1) * 100;
                    ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                        <div class="service-card">
                            <div class="service-card-img">
                                <img src="<?php echo e($service['image']); ?>" 
                                     alt="<?php echo e($service['name']); ?>">
                                <?php if ($service['badge']): ?>
                                    <span class="service-badge" style="background: <?php echo e($service['badge_color']); ?>">
                                        <?php echo e($service['badge']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="service-card-body">
                                <h4><?php echo e($service['name']); ?></h4>
                                <p><?php echo e($service['description']); ?></p>
                                <ul class="service-features">
                                    <?php foreach ($features as $feature): ?>
                                        <li><i class="bi bi-check-lg"></i><?php echo e($feature); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="service-price">
                                    <span class="price-label">Mulai dari</span>
                                    <span class="price-value"><?php echo formatRupiah($service['price']); ?></span>
                                    <span class="price-unit">/ pax</span>
                                </div>
                                <a href="#contact" class="btn <?php echo $service['is_popular'] ? 'btn-primary' : 'btn-outline-primary'; ?> w-100">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback if no database -->
                <div class="col-12 text-center">
                    <p class="text-muted">Paket layanan sedang dimuat...</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Additional Info -->
        <div class="row mt-5" data-aos="fade-up">
            <div class="col-12 text-center">
                <p class="text-muted mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Minimum order <?php echo e($minOrder); ?> pax. Harga dapat berubah sesuai lokasi dan permintaan khusus. 
                    <strong>Konsultasi GRATIS!</strong>
                </p>
                <a href="https://wa.me/<?php echo e($whatsapp); ?>?text=Halo%20Warung%20Pink!%20Saya%20tertarik%20dengan%20paket%20prasmanan." 
                   class="btn btn-primary btn-lg" target="_blank">
                    <i class="bi bi-whatsapp me-2"></i>Konsultasi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
