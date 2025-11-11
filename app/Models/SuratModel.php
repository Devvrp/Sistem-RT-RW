<?php
// app/Models/SuratModel.php

class SuratModel extends BaseModel {
    protected $table = 'surat';
    protected $softDelete = true;
    
    const STATUS_PENDING = 'pending';
    const STATUS_PROSES = 'proses';
    const STATUS_SELESAI = 'selesai';
    const STATUS_DITOLAK = 'ditolak';
    
    public function findByPemohon($userId) {
        $sql = "SELECT s.*, w.nama as nama_pemohon 
                FROM {$this->table} s
                LEFT JOIN warga w ON s.warga_id = w.id
                WHERE s.pemohon_id = ? AND s.deleted_at IS NULL
                ORDER BY s.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function findByStatus($status) {
        $sql = "SELECT s.*, w.nama as nama_pemohon, u.nama as diproses_oleh_nama
                FROM {$this->table} s
                LEFT JOIN warga w ON s.warga_id = w.id
                LEFT JOIN users u ON s.diproses_oleh = u.id
                WHERE s.status = ? AND s.deleted_at IS NULL
                ORDER BY s.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }
    
    public function getAllWithDetails() {
        $sql = "SELECT s.*, w.nama as nama_pemohon, w.nik, 
                u1.nama as nama_pemohon_user,
                u2.nama as diproses_oleh_nama
                FROM {$this->table} s
                LEFT JOIN warga w ON s.warga_id = w.id
                LEFT JOIN users u1 ON s.pemohon_id = u1.id
                LEFT JOIN users u2 ON s.diproses_oleh = u2.id
                WHERE s.deleted_at IS NULL
                ORDER BY s.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($id, $status, $userId, $catatan = null) {
        $data = [
            'status' => $status,
            'diproses_oleh' => $userId,
            'catatan' => $catatan
        ];
        
        if ($status === self::STATUS_SELESAI) {
            $data['tanggal_selesai'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($id, $data);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'proses' THEN 1 ELSE 0 END) as proses,
                SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
                SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak
                FROM {$this->table} WHERE deleted_at IS NULL";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}
?>