<?php
// app/Models/UserModel.php

require_once __DIR__ . '/Database.php';

class UserModel extends BaseModel {
    protected $table = 'users';
    protected $softDelete = true;
    
    public function findByUsername($username) {
        $sql = "SELECT * FROM {$this->table} WHERE username = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    public function findByRole($role) {
        $sql = "SELECT * FROM {$this->table} WHERE role = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
    
    public function createUser($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->create($data);
    }
    
    public function updatePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        return $this->update($id, ['password' => $hashedPassword]);
    }
}
?>