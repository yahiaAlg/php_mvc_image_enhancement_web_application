// File: public/assets/js/app.js
class ImageEnhancementApp {
constructor() {
this.initializeEventListeners();
this.initializeUploadZone();
this.initializeEnhancementForm();
}

    initializeEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            this.setupUploadHandlers();
            this.setupEnhancementHandlers();
        });
    }

    initializeUploadZone() {
        const uploadZone = document.getElementById('uploadZone');
        const imageInput = document.getElementById('imageInput');

        if (uploadZone && imageInput) {
            uploadZone.addEventListener('click', () => imageInput.click());

            uploadZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadZone.classList.add('dragover');
            });

            uploadZone.addEventListener('dragleave', () => {
                uploadZone.classList.remove('dragover');
            });

            uploadZone.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadZone.classList.remove('dragover');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    imageInput.files = files;
                    this.handleImageSelection(files[0]);
                }
            });

            imageInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    this.handleImageSelection(e.target.files[0]);
                }
            });
        }
    }

    handleImageSelection(file) {
        if (!this.validateImageFile(file)) {
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const previewImg = document.getElementById('previewImg');
            const imagePreview = document.getElementById('imagePreview');

            if (previewImg && imagePreview) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);
    }

    validateImageFile(file) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/tiff', 'image/bmp'];
        const maxSize = 50 * 1024 * 1024; // 50MB

        if (!allowedTypes.includes(file.type)) {
            this.showAlert('Please select a valid image file (JPEG, PNG, TIFF, BMP)', 'danger');
            return false;
        }

        if (file.size > maxSize) {
            this.showAlert('File size must be less than 50MB', 'danger');
            return false;
        }

        return true;
    }

    setupUploadHandlers() {
        const uploadForm = document.getElementById('uploadForm');

        if (uploadForm) {
            uploadForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleImageUpload();
            });
        }
    }

    async handleImageUpload() {
        const form = document.getElementById('uploadForm');
        const progressDiv = document.getElementById('uploadProgress');
        const progressBar = progressDiv.querySelector('.progress-bar');

        progressDiv.style.display = 'block';

        try {
            const formData = new FormData(form);

            const response = await fetch('/upload', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                this.showAlert('Image uploaded successfully!', 'success');
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1000);
            } else {
                throw new Error(result.error || 'Upload failed');
            }
        } catch (error) {
            this.showAlert('Upload failed: ' + error.message, 'danger');
            progressDiv.style.display = 'none';
        }
    }

    initializeEnhancementForm() {
        const algorithmSelect = document.querySelector('select[name="algorithm"]');

        if (algorithmSelect) {
            algorithmSelect.addEventListener('change', (e) => {
                this.loadAlgorithmParameters(e.target.value);
            });
        }
    }

    loadAlgorithmParameters(algorithm) {
        const parametersDiv = document.getElementById('algorithmParameters');
        if (!parametersDiv) return;

        let parametersHTML = '';

        switch (algorithm) {
            case 'super_resolution':
                parametersHTML = `
                    <div class="mb-3">
                        <label class="form-label">Scale Factor</label>
                        <select name="parameters[scale_factor]" class="form-select">
                            <option value="2">2x</option>
                            <option value="3">3x</option>
                            <option value="4">4x</option>
                        </select>
                    </div>
                `;
                break;
            case 'denoise':
                parametersHTML = `
                    <div class="mb-3">
                        <label class="form-label">Noise Reduction Strength</label>
                        <select name="parameters[strength]" class="form-select">
                            <option value="5">Light (5)</option>
                            <option value="10" selected>Medium (10)</option>
                            <option value="15">Strong (15)</option>
                            <option value="20">Very Strong (20)</option>
                        </select>
                    </div>
                `;
                break;
            case 'sharpen':
                parametersHTML = `
                    <div class="mb-3">
                        <label class="form-label">Sharpening Amount</label>
                        <select name="parameters[amount]" class="form-select">
                            <option value="0.5">Light (0.5)</option>
                            <option value="1.0" selected>Medium (1.0)</option>
                            <option value="1.5">Strong (1.5)</option>
                            <option value="2.0">Very Strong (2.0)</option>
                        </select>
                    </div>
                `;
                break;
            case 'contrast':
                parametersHTML = `
                    <div class="mb-3">
                        <label class="form-label">Contrast Enhancement</label>
                        <select name="parameters[clip_limit]" class="form-select">
                            <option value="1.0">Light (1.0)</option>
                            <option value="2.0" selected>Medium (2.0)</option>
                            <option value="3.0">Strong (3.0)</option>
                            <option value="4.0">Very Strong (4.0)</option>
                        </select>
                    </div>
                `;
                break;
            case 'color_correction':
                parametersHTML = `
                    <div class="mb-3">
                        <label class="form-label">Gamma Correction</label>
                        <select name="parameters[gamma]" class="form-select">
                            <option value="0.5">Darken (0.5)</option>
                            <option value="1.0" selected>Normal (1.0)</option>
                            <option value="1.5">Brighten (1.5)</option>
                            <option value="2.0">Very Bright (2.0)</option>
                        </select>
                    </div>
                `;
                break;
        }

        parametersDiv.innerHTML = parametersHTML;
    }

    setupEnhancementHandlers() {
        const enhanceForm = document.getElementById('enhanceForm');

        if (enhanceForm) {
            enhanceForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleImageEnhancement();
            });
        }
    }

    async handleImageEnhancement() {
        const form = document.getElementById('enhanceForm');
        const processingStatus = document.getElementById('processingStatus');
        const imageId = form.dataset.imageId;

        processingStatus.style.display = 'block';
        form.style.display = 'none';

        try {
            const formData = new FormData(form);

            const response = await fetch(`/enhance/${imageId}`, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                this.showAlert('Image enhanced successfully!', 'success');
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1000);
            } else {
                throw new Error(result.error || 'Enhancement failed');
            }
        } catch (error) {
            this.showAlert('Enhancement failed: ' + error.message, 'danger');
            processingStatus.style.display = 'none';
            form.style.display = 'block';
        }
    }

    showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';

        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alertDiv);

        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

}

// Global functions
function resetUpload() {
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');

    if (imageInput) imageInput.value = '';
    if (imagePreview) imagePreview.style.display = 'none';

}

// Initialize the application
new ImageEnhancementApp();