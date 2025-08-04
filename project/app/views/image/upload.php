<!-- File: app/views/image/upload.php -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-upload me-2"></i>
                    Upload Image for Enhancement
                </h4>
            </div>
            <div class="card-body">
                <form id="uploadForm" enctype="multipart/form-data">
                    <div class="upload-zone" id="uploadZone">
                        <div class="upload-zone-content">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-2">Drag and drop your image here, or click to browse</p>
                            <p class="text-muted small">Supports JPEG, PNG, TIFF, BMP up to 50MB</p>
                            <input type="file" name="image" id="imageInput" accept="image/*" hidden>
                        </div>
                    </div>

                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="previewImg" class="img-fluid rounded" style="max-height: 300px;">
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-arrow-right me-2"></i>
                                Continue to Enhancement
                            </button>
                            <button type="button" class="btn btn-secondary ms-2" onclick="resetUpload()">
                                <i class="fas fa-times me-2"></i>
                                Remove
                            </button>
                        </div>
                    </div>

                    <div id="uploadProgress" class="mt-3" style="display: none;">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                        <p class="text-center mt-2">Uploading image...</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>