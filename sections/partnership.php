<!-- Partnership Section -->
<?php 
$testimonials = getTestimonials();
?>
<section id="partnership">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Content -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-header text-start">
                    <span class="section-subtitle">Kerjasama Bisnis</span>
                    <h2 class="section-title">Mari <span>Bermitra</span> Bersama Kami</h2>
                    <p class="section-description text-start">
                        <?php echo e($settings['site_name'] ?? 'Warung Pink Prasmanan'); ?> membuka kesempatan kerjasama bagi perusahaan, venue, 
                        wedding organizer, dan investor yang ingin bertumbuh bersama.
                    </p>
                </div>
                
                <!-- Benefits -->
                <div class="partnership-benefits">
                    <div class="partnership-benefit" data-aos="fade-up" data-aos-delay="100">
                        <div class="partnership-benefit-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <h4>Profit Sharing Menarik</h4>
                            <p>Sistem bagi hasil yang transparan dan kompetitif untuk mitra bisnis kami.</p>
                        </div>
                    </div>
                    
                    <div class="partnership-benefit" data-aos="fade-up" data-aos-delay="200">
                        <div class="partnership-benefit-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h4>Kualitas Terjamin</h4>
                            <p>Standar kualitas tinggi yang konsisten untuk menjaga reputasi mitra.</p>
                        </div>
                    </div>
                    
                    <div class="partnership-benefit" data-aos="fade-up" data-aos-delay="300">
                        <div class="partnership-benefit-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div>
                            <h4>Support Penuh</h4>
                            <p>Tim support yang siap membantu koordinasi setiap event dengan mitra.</p>
                        </div>
                    </div>
                    
                    <div class="partnership-benefit" data-aos="fade-up" data-aos-delay="400">
                        <div class="partnership-benefit-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <div>
                            <h4>Eksekusi Cepat</h4>
                            <p>Proses yang efisien dan terorganisir untuk setiap kerjasama.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5" data-aos="fade-up" data-aos-delay="500">
                    <a href="#contact" class="btn btn-primary btn-lg">
                        <i class="bi bi-envelope-paper me-2"></i>Ajukan Kerjasama
                    </a>
                </div>
            </div>
            
            <!-- Testimonials from Database -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-4">
                    <?php if (!empty($testimonials)): ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <div class="col-12">
                                <div class="testimonial-card">
                                    <div class="testimonial-rating">
                                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                                            <i class="bi bi-star-fill"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="testimonial-text">
                                        "<?php echo e($testimonial['content']); ?>"
                                    </p>
                                    <div class="testimonial-author">
                                        <img src="<?php echo e($testimonial['photo']); ?>" 
                                             alt="<?php echo e($testimonial['name']); ?>">
                                        <div class="testimonial-author-info">
                                            <h5><?php echo e($testimonial['name']); ?></h5>
                                            <p><?php echo e($testimonial['position']); ?>, <?php echo e($testimonial['company']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Fallback -->
                        <div class="col-12">
                            <div class="testimonial-card">
                                <div class="testimonial-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <p class="testimonial-text">
                                    "Pelayanan sangat memuaskan, makanan selalu fresh dan enak!"
                                </p>
                                <div class="testimonial-author">
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop" alt="Customer">
                                    <div class="testimonial-author-info">
                                        <h5>Pelanggan Setia</h5>
                                        <p>Jakarta</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
