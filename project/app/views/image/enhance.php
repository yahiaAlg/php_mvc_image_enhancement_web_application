<!-- File: app/views/image/enhance.php -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Original Image</h5>
            </div>
            <div class="card-body text-center">
                <img src="<?php echo str_replace(PUBLIC_PATH, '', $image['original_path']); ?>"
                    class="img-fluid rounded" style="max-height: 400px;">
                <div class="mt-2 text-muted">
                    <small><?php echo $image['dimensions']; ?> • <?php echo number_format($image['file_size'] / 1024, 1); ?> KB</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Enhancement Options</h5>
            </div>
            <div class="card-body">
                <form id="enhanceForm" data-image-id="<?php echo $image['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Enhancement Algorithm</label>
                        <select name="algorithm" class="form-select" required>
                            <option value="">Select Algorithm</option>
                            <option value="super_resolution">Super Resolution</option>
                            <option value="denoise">Noise Reduction</option>
                            <option value="sharpen">Image Sharpening</option>
                            <option value="contrast">Contrast Enhancement</option>
                            <option value="color_correction">Color Correction</option>
                        </select>
                    </div>

                    <div id="algorithmParameters">
                        <!-- Parameters will be loaded dynamically -->
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-magic me-2"></i>
                            Enhance Image
                        </button>
                    </div>
                </form>

                <div id="processingStatus" style="display: none;" class="mt-3">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Processing...</span>
                        </div>
                        <p class="mt-2">Processing your image...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>