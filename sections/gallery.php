<!-- Gallery Section -->
<?php 
$galleryItems = getGallery();
$categories = getGalleryCategories();

// Category labels
$categoryLabels = [
    'lauk' => 'Lauk Pauk',
    'sayur' => 'Sayuran',
    'nasi' => 'Nasi & Mie',
    'dessert' => 'Dessert'
];
?>
<section id="gallery">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-subtitle">Galeri Menu</span>
            <h2 class="section-title">Berbagai <span>Hidangan Lezat</span> Kami</h2>
            <p class="section-description">
                Lihat berbagai menu prasmanan kami yang menggugah selera. 
                Semua disiapkan dengan bahan segar dan resep rahasia warisan keluarga.
            </p>
        </div>
        
        <!-- Filter Buttons -->
        <div class="gallery-filter" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <?php foreach ($categories as $category): ?>
                <button class="filter-btn" data-filter="<?php echo e($category); ?>">
                    <?php echo e($categoryLabels[$category] ?? ucfirst($category)); ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Gallery Grid -->
        <div class="gallery-grid" data-aos="fade-up" data-aos-delay="100">
            <?php if (!empty($galleryItems)): ?>
                <?php foreach ($galleryItems as $item): ?>
                    <div class="gallery-item" data-category="<?php echo e($item['category']); ?>">
                        <img src="<?php echo e($item['image']); ?>" 
                             alt="<?php echo e($item['title']); ?>">
                        <div class="gallery-overlay">
                            <h5><?php echo e($item['title']); ?></h5>
                            <p><?php echo e($item['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback static items -->
                <div class="gallery-item" data-category="lauk">
                    <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400&h=300&fit=crop" alt="Ayam Goreng">
                    <div class="gallery-overlay">
                        <h5>Ayam Goreng Kremes</h5>
                        <p>Lauk Favorit</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
