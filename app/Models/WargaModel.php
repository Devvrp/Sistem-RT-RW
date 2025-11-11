<?php
// app/Models/WargaModel.php

class WargaModel extends BaseModel {
    protected $table = 'warga';
    protected $softDelete = true;
    
    public function findByNik($nik) {
        $sql = "SELECT * FROM {$this->table} WHERE nik = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nik]);
        return $stmt->fetch();
    }
    
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE (nama LIKE ? OR nik LIKE ? OR alamat LIKE ?) 
                AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $param = "%$keyword%";
        $stmt->execute([$param, $param, $param]);
        return $stmt->fetchAll();
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN jenis_kelamin = 'L' THEN 1 ELSE 0 END) as laki_laki,
                SUM(CASE WHEN jenis_kelamin = 'P' THEN 1 ELSE 0 END) as perempuan
                FROM {$this->table} WHERE deleted_at IS NULL";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}

?>