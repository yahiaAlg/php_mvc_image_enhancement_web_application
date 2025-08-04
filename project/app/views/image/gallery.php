<!-- File: app/views/image/gallery.php -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Image Gallery</h2>
    </div>
</div>

<?php if (empty($images)): ?>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-images fa-3x mb-3"></i>
                <h4>No enhanced images yet</h4>
                <p>Upload and enhance your first image to see it here.</p>
                <a href="/upload" class="btn btn-primary">
                    <i class="fas fa-upload me-2"></i>
                    Upload Image
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($images as $image): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="<?php echo str_replace(PUBLIC_PATH, '', $image['enhanced_path']); ?>"
                        class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo htmlspecialchars($image['filename']); ?></h6>
                        <p class="card-text">
                            <small class="text-muted">
                                <?php echo $image['dimensions']; ?> •
                                <?php echo date('M j, Y', strtotime($image['upload_date'])); ?>
                            </small>
                        </p>
                        <div class="btn-group w-100">
                            <a href="/result/<?php echo $image['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>
                                View
                            </a>
                            <a href="<?php echo str_replace(PUBLIC_PATH, '', $image['enhanced_path']); ?>"
                                download class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i>
                                Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>