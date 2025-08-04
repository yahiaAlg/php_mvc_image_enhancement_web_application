<?php
// File: app/models/Image.php

namespace App\Models;

class Image extends BaseModel
{
    protected $table = 'images';

    public function getByStatus($status)
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = ? ORDER BY upload_date DESC";
        return $this->db->fetchAll($sql, [$status]);
    }

    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    public function getWithProcessingHistory($id)
    {
        $sql = "SELECT i.*, ph.algorithm_used, ph.parameters, ph.processing_time, ph.created_at as processed_at
                FROM {$this->table} i
                LEFT JOIN processing_history ph ON i.id = ph.image_id
                WHERE i.id = ?";
        return $this->db->fetchAll($sql, [$id]);
    }
}
