<!-- About Section -->
<?php 
$stats = getStatistics();
?>
<section id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Image -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&h=500&fit=crop" 
                         alt="Tentang <?php echo e($settings['site_name'] ?? 'Warung Pink Prasmanan'); ?>" 
                         class="img-fluid">
                </div>
            </div>
            
            <!-- Content -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-content">
                    <span class="section-subtitle">Tentang Kami</span>
                    <h2 class="section-title">
                        <?php echo e($settings['about_title'] ?? 'Berpengalaman Melayani Ribuan Pelanggan Sejak 2015'); ?>
                    </h2>
                    <p>
                        <strong><?php echo e($settings['site_name'] ?? 'Warung Pink Prasmanan'); ?></strong> 
                        <?php echo e($settings['about_description'] ?? 'adalah usaha catering prasmanan yang berdiri sejak tahun 2015 dengan komitmen menyajikan hidangan berkualitas tinggi untuk berbagai acara spesial Anda.'); ?>
                    </p>
                    <p>
                        Berawal dari dapur rumahan, kini kami telah berkembang menjadi penyedia jasa catering terpercaya 
                        yang telah melayani ratusan acara pernikahan, gathering kantor, ulang tahun, dan berbagai event lainnya 
                        di wilayah Jabodetabek.
                    </p>
                    
                    <!-- Features -->
                    <div class="about-features">
                        <div class="about-feature">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <h5>Bahan Berkualitas</h5>
                                <p>Menggunakan bahan segar pilihan</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <h5>Higienis & Halal</h5>
                                <p>Proses masak yang bersih & halal</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <h5>Tim Profesional</h5>
                                <p>Koki & pelayan berpengalaman</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <h5>Harga Bersaing</h5>
                                <p>Kualitas terbaik, harga terjangkau</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Counter Stats from Database -->
        <div class="row g-4 mt-5" data-aos="fade-up" data-aos-delay="200">
            <div class="col-6 col-md-3">
                <div class="counter-box">
                    <i class="bi bi-calendar-check"></i>
                    <div class="counter-number" data-count="<?php echo $stats['events_completed'] ?? 500; ?>">0</div>
                    <div class="counter-label">Event Sukses</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="counter-box">
                    <i class="bi bi-people-fill"></i>
                    <div class="counter-number" data-count="<?php echo $stats['happy_customers'] ?? 10000; ?>">0</div>
                    <div class="counter-label">Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="counter-box">
                    <i class="bi bi-egg-fried"></i>
                    <div class="counter-number" data-count="<?php echo $stats['menu_items'] ?? 50; ?>">0</div>
                    <div class="counter-label">Menu Pilihan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="counter-box">
                    <i class="bi bi-award-fill"></i>
                    <div class="counter-number" data-count="<?php echo $stats['years_experience'] ?? 10; ?>">0</div>
                    <div class="counter-label">Tahun Pengalaman</div>
                </div>
            </div>
        </div>
    </div>
</section>
