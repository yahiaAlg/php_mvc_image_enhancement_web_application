<?php
// File: app/models/ProcessingHistory.php

namespace App\Models;

class ProcessingHistory extends BaseModel
{
    protected $table = 'processing_history';

    public function addProcessingRecord($imageId, $algorithm, $parameters, $processingTime)
    {
        return $this->create([
            'image_id' => $imageId,
            'algorithm_used' => $algorithm,
            'parameters' => json_encode($parameters),
            'processing_time' => $processingTime
        ]);
    }

    public function getByImageId($imageId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE image_id = ? ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$imageId]);
    }
}
