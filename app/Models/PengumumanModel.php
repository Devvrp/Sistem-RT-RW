<?php
// app/Models/PengumumanModel.php

class PengumumanModel extends BaseModel {
    protected $table = 'pengumuman';
    protected $softDelete = true;
    
    public function getActive() {
        $sql = "SELECT p.*, u.nama as created_by_name 
                FROM {$this->table} p
                LEFT JOIN users u ON p.created_by = u.id
                WHERE p.deleted_at IS NULL 
                AND (p.tanggal_mulai IS NULL OR p.tanggal_mulai <= CURDATE())
                AND (p.tanggal_selesai IS NULL OR p.tanggal_selesai >= CURDATE())
                ORDER BY p.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getAllWithCreator() {
        $sql = "SELECT p.*, u.nama as created_by_name 
                FROM {$this->table} p
                LEFT JOIN users u ON p.created_by = u.id
                WHERE p.deleted_at IS NULL
                ORDER BY p.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}

?>