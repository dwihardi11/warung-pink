<!-- Contact Section -->
<?php 
$whatsapp = $settings['whatsapp'] ?? '6281234567890';
$phone = $settings['phone'] ?? '+62 812-3456-7890';
$email = $settings['email'] ?? 'info@warungpink.id';
$address = $settings['address'] ?? 'Jakarta Selatan';
$operatingHours = $settings['operating_hours'] ?? 'Senin - Sabtu: 08.00 - 20.00 WIB';

// Handle form submission
$formMessage = '';
$formSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'event_type' => $_POST['event_type'] ?? null,
        'event_date' => $_POST['event_date'] ?: null,
        'guests' => $_POST['guests'] ?: null,
        'message' => trim($_POST['message'] ?? '')
    ];
    
    // Validate
    if (empty($data['name']) || empty($data['email']) || empty($data['phone']) || empty($data['message'])) {
        $formMessage = 'Mohon lengkapi semua field yang wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $formMessage = 'Format email tidak valid.';
    } else {
        // Save to database
        if (saveMessage($data)) {
            $formSuccess = true;
            $formMessage = 'Pesan Anda berhasil terkirim! Kami akan segera menghubungi Anda.';
        } else {
            $formMessage = 'Terjadi kesalahan. Silakan coba lagi atau hubungi kami via WhatsApp.';
        }
    }
}
?>
<section id="contact">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">Hubungi Kami</span>
            <h2 class="section-title">Siap <span>Melayani</span> Anda</h2>
            <p class="section-description">
                Punya pertanyaan atau ingin konsultasi menu? Jangan ragu untuk menghubungi kami. 
                Tim kami siap membantu 24/7.
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-5" data-aos="fade-right">
                <div class="contact-info-card">
                    <h3>Informasi Kontak</h3>
                    <p>Hubungi kami melalui berbagai channel berikut untuk konsultasi gratis.</p>
                    
                    <div class="contact-info-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <h5>Alamat</h5>
                            <p><?php echo e($address); ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <h5>Telepon</h5>
                            <p><?php echo e($phone); ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <h5>Email</h5>
                            <p><?php echo e($email); ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <i class="bi bi-clock-fill"></i>
                        <div>
                            <h5>Jam Operasional</h5>
                            <p><?php echo nl2br(e($operatingHours)); ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-social">
                        <h5>Ikuti Kami</h5>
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
                            <?php if (!empty($settings['youtube'])): ?>
                            <a href="<?php echo e($settings['youtube']); ?>" target="_blank" aria-label="YouTube">
                                <i class="bi bi-youtube"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="contact-form-card">
                    <h3>Kirim Pesan</h3>
                    
                    <?php if ($formMessage): ?>
                        <div class="alert alert-<?php echo $formSuccess ? 'success' : 'danger'; ?> mb-4">
                            <?php echo e($formMessage); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form id="contactForm" method="POST" action="#contact">
                        <input type="hidden" name="contact_submit" value="1">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="contoh@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">No. WhatsApp *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       placeholder="08123456789" required>
                            </div>
                            <div class="col-md-6">
                                <label for="eventType" class="form-label">Jenis Acara</label>
                                <select class="form-select" id="eventType" name="event_type">
                                    <option value="">Pilih jenis acara</option>
                                    <option value="pernikahan">Pernikahan</option>
                                    <option value="ulang-tahun">Ulang Tahun</option>
                                    <option value="gathering-kantor">Gathering Kantor</option>
                                    <option value="arisan">Arisan</option>
                                    <option value="syukuran">Syukuran</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="eventDate" class="form-label">Tanggal Acara</label>
                                <input type="date" class="form-control" id="eventDate" name="event_date">
                            </div>
                            <div class="col-md-6">
                                <label for="guests" class="form-label">Jumlah Tamu</label>
                                <input type="number" class="form-control" id="guests" name="guests" 
                                       placeholder="Estimasi jumlah tamu" min="50">
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Pesan / Pertanyaan *</label>
                                <textarea class="form-control" id="message" name="message" rows="4" 
                                          placeholder="Ceritakan kebutuhan Anda..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-send-fill me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Map -->
        <div class="row mt-5" data-aos="fade-up">
            <div class="col-12">
                <div class="ratio ratio-21x9 rounded-4 overflow-hidden shadow-lg">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2904915990895!2d106.80244967604959!3d-6.227447561169792!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14e6e16d5c1%3A0x4c8b5e2e8d8e2000!2sKebayoran%20Baru%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi <?php echo e($settings['site_name'] ?? 'Warung Pink Prasmanan'); ?>">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
