<!-- File: app/views/image/result.php -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Enhancement Results</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Original Image</h5>
            </div>
            <div class="card-body text-center">
                <img src="<?php echo str_replace(PUBLIC_PATH, '', $image['original_path']); ?>"
                    class="img-fluid rounded" style="max-height: 400px;">
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Enhanced Image</h5>
            </div>
            <div class="card-body text-center">
                <?php if ($image['status'] === 'completed' && !empty($image['enhanced_path'])): ?>
                    <img src="<?php echo str_replace(PUBLIC_PATH, '', $image['enhanced_path']); ?>"
                        class="img-fluid rounded" style="max-height: 400px;">
                    <div class="mt-3">
                        <a href="<?php echo str_replace(PUBLIC_PATH, '', $image['enhanced_path']); ?>"
                            download class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>
                            Download Enhanced Image
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Enhancement is still processing or failed. Please try again.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($history)): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Processing History</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Algorithm</th>
                                    <th>Parameters</th>
                                    <th>Processing Time</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history as $record): ?>
                                    <tr>
                                        <td><?php echo ucwords(str_replace('_', ' ', $record['algorithm_used'])); ?></td>
                                        <td>
                                            <?php
                                            $params = json_decode($record['parameters'], true);
                                            if ($params) {
                                                foreach ($params as $key => $value) {
                                                    echo "<small>{$key}: {$value}</small><br>";
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo number_format($record['processing_time'], 3); ?>s</td>
                                        <td><?php echo date('M j, Y H:i', strtotime($record['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>